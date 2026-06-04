<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\JadwalLes;
use App\Models\Notifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index()
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized access');
        }
        
        $users = User::paginate(10);
        return view('users.index', compact('users'));
    }

    public function create()
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized access');
        }
        
        return view('users.create');
    }

    public function store(Request $request)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized access');
        }
        
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|unique:users',
            'password' => 'required|string|min:6',
            'role' => 'required|in:admin,guru,mahasiswa',
            'nis_nip' => 'nullable|unique:users',
            'kelas' => 'nullable|required_if:role,mahasiswa',
            'mata_pelajaran' => 'nullable|required_if:role,guru',
        ]);
        
        User::create([
            'name' => $request->name,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'nis_nip' => $request->nis_nip,
            'kelas' => $request->kelas,
            'mata_pelajaran' => $request->mata_pelajaran,
        ]);
        
        return redirect()->route('users.index')->with('success', '✅ User berhasil ditambahkan');
    }

    public function edit($id)
    {
    if (!auth()->user()->isAdmin()) {
        abort(403, 'Unauthorized access');
    }
    
    $user = User::findOrFail($id);
    return view('users.edit', compact('user'));
}

    public function update(Request $request, $id)
    {
    if (!auth()->user()->isAdmin()) {
        abort(403, 'Unauthorized access');
    }
    
    $user = User::findOrFail($id);
    
    $request->validate([
        'name' => 'required|string|max:255',
        'username' => 'required|string|unique:users,username,' . $id,
        'role' => 'required|in:admin,guru,mahasiswa',
        'nis_nip' => 'nullable|string|unique:users,nis_nip,' . $id,
        'kelas' => 'nullable|required_if:role,mahasiswa',
        'mata_pelajaran' => 'nullable|required_if:role,guru',
        'password' => 'nullable|string|min:6',
    ]);
    
    $updateData = [
        'name' => $request->name,
        'username' => $request->username,
        'role' => $request->role,
        'nis_nip' => $request->nis_nip,
        'kelas' => $request->kelas,
        'mata_pelajaran' => $request->mata_pelajaran,
    ];
    
    // Jika password diisi, update password
    if ($request->filled('password')) {
        $updateData['password'] = Hash::make($request->password);
    }
    
    $user->update($updateData);
    
    return redirect()->route('users.index')->with('success', '✅ User berhasil diupdate');
}

    public function destroy($id)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized access');
        }
        
        $user = User::findOrFail($id);
        
        if ($user->id == auth()->id()) {
            return back()->with('error', '⚠️ Tidak dapat menghapus akun sendiri.');
        }
        
        $jumlahKelas = 0;
        
        // JIKA YANG DIHAPUS ADALAH MAHASISWA
        if ($user->isMahasiswa()) {
            // Ambil semua kelas yang diikuti mahasiswa ini
            $kelasDiikuti = JadwalLes::whereHas('mahasiswas', function($q) use ($user) {
                $q->where('mahasiswa_id', $user->id);
            })->get();
            
            $jumlahKelas = $kelasDiikuti->count();
            
            // Untuk setiap kelas, kurangi terisi dan hapus pendaftaran
            foreach ($kelasDiikuti as $kelas) {
                // Hapus dari pivot table
                DB::table('jadwal_mahasiswa')
                    ->where('jadwal_id', $kelas->id)
                    ->where('mahasiswa_id', $user->id)
                    ->delete();
                
                // Kurangi jumlah terisi
                $kelas->decrement('terisi');
                
                // Update status kelas jika perlu
                if ($kelas->terisi < $kelas->kuota) {
                    $kelas->update(['status' => 'tersedia']);
                }
                
                // Kirim notifikasi ke guru
                Notifikasi::create([
                    'user_id' => $kelas->guru_id,
                    'judul' => '⚠️ Siswa Keluar (Akun Dihapus)',
                    'pesan' => $user->name . ' telah dihapus dan otomatis keluar dari kelas ' . $kelas->mata_pelajaran . '. Sisa kuota: ' . $kelas->sisaKuota(),
                    'tipe' => 'warning'
                ]);
            }
        }
        
        // JIKA YANG DIHAPUS ADALAH GURU
        if ($user->isGuru()) {
            // Ambil semua kelas yang dibuat oleh guru ini
            $kelasDibuat = JadwalLes::where('guru_id', $user->id)->get();
            $jumlahKelas = $kelasDibuat->count();
            
            foreach ($kelasDibuat as $kelas) {
                // Kirim notifikasi ke semua mahasiswa yang terdaftar
                $mahasiswas = DB::table('jadwal_mahasiswa')
                    ->where('jadwal_id', $kelas->id)
                    ->get();
                    
                foreach ($mahasiswas as $mhs) {
                    Notifikasi::create([
                        'user_id' => $mhs->mahasiswa_id,
                        'judul' => '❌ Guru Dihapus - Kelas Dibatalkan',
                        'pesan' => 'Guru ' . $user->name . ' telah dihapus. Kelas ' . $kelas->mata_pelajaran . ' dibatalkan.',
                        'tipe' => 'danger'
                    ]);
                }
                
                // Hapus semua pendaftaran
                DB::table('jadwal_mahasiswa')->where('jadwal_id', $kelas->id)->delete();
                
                // Hapus kelas
                $kelas->delete();
            }
        }
        
        // Hapus user
        $user->delete();
        
        $pesan = '✅ User berhasil dihapus.';
        if ($jumlahKelas > 0) {
            $pesan .= ' ' . $jumlahKelas . ' kelas telah diperbarui.';
        }
        
        return redirect()->route('users.index')->with('success', $pesan);
    }
}