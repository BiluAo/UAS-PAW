<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('profile.index', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        
        $rules = [
            'name' => 'required|string|max:255',
        ];
        
        // Validasi khusus untuk mahasiswa
        if ($user->isMahasiswa()) {
            $rules['kelas'] = 'nullable|string|max:255';
        }
        
        // Validasi khusus untuk guru
        if ($user->isGuru()) {
            $rules['mata_pelajaran'] = 'nullable|string|max:255';
        }
        
        $request->validate($rules);
        
        // Update data
        $user->name = $request->name;
        
        if ($user->isMahasiswa()) {
            $user->kelas = $request->kelas;
        }
        
        if ($user->isGuru()) {
            $user->mata_pelajaran = $request->mata_pelajaran;
        }
        
        $user->save();
        
        return redirect()->route('profile.index')->with('success', '✅ Profil berhasil diupdate.');
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:6|different:current_password',
            'confirm_password' => 'required|same:new_password',
        ]);
        
        $user = Auth::user();
        
        // Cek password lama
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->with('error', '❌ Password lama salah!');
        }
        
        // Update password
        $user->password = Hash::make($request->new_password);
        $user->save();
        
        return redirect()->route('profile.index')->with('success', '✅ Password berhasil diubah.');
    }
}