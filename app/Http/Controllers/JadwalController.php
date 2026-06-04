<?php

namespace App\Http\Controllers;

use App\Models\JadwalLes;
use App\Models\Notifikasi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class JadwalController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            $jadwal = JadwalLes::with(['guru', 'mahasiswas'])->orderBy('tanggal', 'desc')->paginate(10);
        } elseif ($user->isGuru()) {
            $jadwal = JadwalLes::with('mahasiswas')
                ->where('guru_id', $user->id)
                ->orderBy('tanggal', 'desc')
                ->paginate(10);
        } else {
            // Mahasiswa: ambil jadwal dimana dia terdaftar
            $jadwal = JadwalLes::whereHas('mahasiswas', function($q) use ($user) {
                $q->where('mahasiswa_id', $user->id);
            })->with(['guru', 'mahasiswas'])
              ->orderBy('tanggal', 'desc')
              ->paginate(10);
        }

        return view('jadwal.index', compact('jadwal'));
    }

    public function create()
    {
        if (!Auth::user()->isGuru() && !Auth::user()->isAdmin()) {
            abort(403, 'Hanya guru yang dapat membuat jadwal.');
        }

        $guruList = Auth::user()->isAdmin() ? User::where('role', 'guru')->get() : null;
        return view('jadwal.create', compact('guruList'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'mata_pelajaran' => 'required|string|max:255',
            'tanggal' => 'required|date|after_or_equal:today',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
            'tempat' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string',
            'kuota' => 'nullable|integer|min:1|max:100',
        ]);

        $guru_id = $request->guru_id ?? Auth::id();

        // Cek bentrok jadwal
        $jadwal = new JadwalLes();
        if ($jadwal->cekBentrokan($guru_id, $request->tanggal, $request->jam_mulai, $request->jam_selesai)) {
            return back()->with('error', '❌ Jadwal bentrok! Guru sudah memiliki jadwal di waktu yang sama.')->withInput();
        }

        JadwalLes::create([
            'guru_id' => $guru_id,
            'mata_pelajaran' => $request->mata_pelajaran,
            'tanggal' => $request->tanggal,
            'jam_mulai' => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
            'tempat' => $request->tempat,
            'keterangan' => $request->keterangan,
            'status' => 'tersedia',
            'kuota' => $request->kuota ?? 25,
            'terisi' => 0
        ]);

        return redirect()->route('jadwal.index')->with('success', '✅ Jadwal berhasil dibuat.');
    }

    public function edit($id)
    {
        $jadwal = JadwalLes::findOrFail($id);

        if (Auth::user()->isGuru() && $jadwal->guru_id != Auth::id()) {
            abort(403);
        }

        if ($jadwal->status == 'dipesan' && !Auth::user()->isAdmin()) {
            return back()->with('error', '⚠️ Jadwal yang sudah dipesan tidak dapat diubah.');
        }

        return view('jadwal.edit', compact('jadwal'));
    }

    public function update(Request $request, $id)
    {
        $jadwal = JadwalLes::findOrFail($id);

        if (Auth::user()->isGuru() && $jadwal->guru_id != Auth::id()) {
            abort(403);
        }

        $request->validate([
            'mata_pelajaran' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
            'tempat' => 'nullable|string|max:255',
        ]);

        // Cek bentrok jadwal
        $cek = new JadwalLes();
        if ($cek->cekBentrokan($jadwal->guru_id, $request->tanggal, $request->jam_mulai, $request->jam_selesai, $id)) {
            return back()->with('error', '❌ Jadwal bentrok! Silakan pilih waktu lain.')->withInput();
        }

        $jadwal->update([
            'mata_pelajaran' => $request->mata_pelajaran,
            'tanggal' => $request->tanggal,
            'jam_mulai' => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
            'tempat' => $request->tempat,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('jadwal.index')->with('success', '✅ Jadwal berhasil diupdate.');
    }

    public function pesan($id)
    {
        $jadwal = JadwalLes::findOrFail($id);
        $user = Auth::user();
        
        if (!$user->isMahasiswa()) {
            abort(403, 'Hanya mahasiswa yang dapat memesan jadwal.');
        }
        
        if ($jadwal->status != 'tersedia') {
            return back()->with('error', '⚠️ Jadwal sudah tidak tersedia.');
        }
        
        if ($jadwal->tanggal < Carbon::today()) {
            return back()->with('error', '⚠️ Tidak dapat memesan jadwal yang sudah lewat.');
        }
        
        // CEK KUOTA
        if ($jadwal->isPenuh()) {
            return back()->with('error', '❌ Maaf, kelas sudah penuh! Kuota maksimal ' . $jadwal->kuota . ' siswa.');
        }
        
        // CEK APAKAH SUDAH TERDAFTAR
        $sudahTerdaftar = DB::table('jadwal_mahasiswa')
            ->where('jadwal_id', $jadwal->id)
            ->where('mahasiswa_id', $user->id)
            ->exists();
            
        if ($sudahTerdaftar) {
            return back()->with('error', '⚠️ Anda sudah terdaftar di kelas ini.');
        }
        
        // Daftarkan mahasiswa ke kelas
        DB::table('jadwal_mahasiswa')->insert([
            'jadwal_id' => $jadwal->id,
            'mahasiswa_id' => $user->id,
            'status' => 'terdaftar',
            'tanggal_daftar' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        // Tambah jumlah terisi
        $jadwal->increment('terisi');
        
        // Jika kuota penuh, ubah status jadi dipesan
        if ($jadwal->isPenuh()) {
            $jadwal->update(['status' => 'dipesan']);
        }
        
        // Kirim notifikasi ke guru
        Notifikasi::create([
            'user_id' => $jadwal->guru_id,
            'judul' => '📘 Siswa Baru Terdaftar',
            'pesan' => $user->name . ' telah mendaftar ke kelas ' . $jadwal->mata_pelajaran . '. Sekarang terisi ' . $jadwal->terisi . '/' . $jadwal->kuota . ' siswa.',
            'tipe' => 'success'
        ]);
        
        return redirect()->route('jadwal.index')->with('success', '✅ Berhasil mendaftar ke kelas! Sisa kuota: ' . $jadwal->sisaKuota());
    }

    public function batal($id)
    {
        $jadwal = JadwalLes::findOrFail($id);
        $user = Auth::user();
        
        // Cek apakah mahasiswa terdaftar
        $pendaftaran = DB::table('jadwal_mahasiswa')
            ->where('jadwal_id', $jadwal->id)
            ->where('mahasiswa_id', $user->id)
            ->first();
        
        if ($jadwal->status == 'selesai') {
            return back()->with('error', '⚠️ Tidak dapat membatalkan jadwal yang sudah selesai.');
        }
        
        // Mahasiswa membatalkan pendaftaran sendiri
        if ($user->isMahasiswa() && $pendaftaran) {
            // Hapus pendaftaran mahasiswa
            DB::table('jadwal_mahasiswa')
                ->where('jadwal_id', $jadwal->id)
                ->where('mahasiswa_id', $user->id)
                ->delete();
            
            // Kurangi jumlah terisi
            $jadwal->decrement('terisi');
            
            // Update status jadwal
            if ($jadwal->terisi < $jadwal->kuota) {
                $jadwal->update(['status' => 'tersedia']);
            }
            
            Notifikasi::create([
                'user_id' => $jadwal->guru_id,
                'judul' => '⚠️ Siswa Membatalkan',
                'pesan' => $user->name . ' telah membatalkan pendaftaran. Sisa kuota: ' . $jadwal->sisaKuota(),
                'tipe' => 'warning'
            ]);
            
            return redirect()->route('jadwal.index')->with('success', '✅ Berhasil membatalkan pendaftaran.');
        }
        
        // Guru atau Admin membatalkan seluruh kelas
        if ($user->isGuru() && $jadwal->guru_id == $user->id || $user->isAdmin()) {
            // Hapus semua pendaftaran
            DB::table('jadwal_mahasiswa')->where('jadwal_id', $jadwal->id)->delete();
            $jadwal->update([
                'status' => 'dibatalkan',
                'terisi' => 0
            ]);
            
            Notifikasi::create([
                'user_id' => $user->id,
                'judul' => '❌ Kelas Dibatalkan',
                'pesan' => 'Kelas ' . $jadwal->mata_pelajaran . ' telah dibatalkan.',
                'tipe' => 'danger'
            ]);
            
            return redirect()->route('jadwal.index')->with('success', '✅ Kelas dibatalkan.');
        }
        
        return redirect()->route('jadwal.index')->with('error', 'Tidak dapat membatalkan.');
    }

    public function selesai($id)
    {
        $jadwal = JadwalLes::findOrFail($id);

        if (!Auth::user()->isGuru() || $jadwal->guru_id != Auth::id()) {
            abort(403);
        }

        if ($jadwal->status != 'dipesan') {
            return back()->with('error', '⚠️ Hanya jadwal yang dipesan yang dapat ditandai selesai.');
        }

        $jadwal->update(['status' => 'selesai']);

        // Kirim notifikasi ke semua mahasiswa yang terdaftar
        $mahasiswas = DB::table('jadwal_mahasiswa')
            ->where('jadwal_id', $jadwal->id)
            ->get();
            
        foreach ($mahasiswas as $mhs) {
            Notifikasi::create([
                'user_id' => $mhs->mahasiswa_id,
                'judul' => '✅ Les Selesai',
                'pesan' => 'Jadwal les ' . $jadwal->mata_pelajaran . ' telah selesai. Terima kasih!',
                'tipe' => 'success'
            ]);
        }

        return redirect()->route('jadwal.index')->with('success', '✅ Jadwal ditandai selesai.');
    }

    public function destroy($id)
    {
        $jadwal = JadwalLes::findOrFail($id);

        if (!Auth::user()->isAdmin()) {
            abort(403);
        }
        
        // Hapus semua pendaftaran terkait
        DB::table('jadwal_mahasiswa')->where('jadwal_id', $jadwal->id)->delete();
        $jadwal->delete();

        return redirect()->route('jadwal.index')->with('success', '✅ Jadwal berhasil dihapus.');
    }
}