<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotifikasiController extends Controller
{
    public function index()
    {
        $notifikasi = Notifikasi::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(20);
            
        return view('notifikasi.index', compact('notifikasi'));
    }
    
    public function baca($id)
    {
        $notifikasi = Notifikasi::where('user_id', Auth::id())
            ->where('id', $id)
            ->firstOrFail();
            
        $notifikasi->update(['dibaca' => true]);
        
        return redirect()->back();
    }
    
    public function bacaSemua()
    {
        Notifikasi::where('user_id', Auth::id())
            ->where('dibaca', false)
            ->update(['dibaca' => true]);
            
        return redirect()->back()->with('success', '✅ Semua notifikasi telah ditandai dibaca.');
    }
    
    public function hapus($id)
    {
        $notifikasi = Notifikasi::where('user_id', Auth::id())
            ->where('id', $id)
            ->firstOrFail();
            
        $notifikasi->delete();
        
        return redirect()->back()->with('success', '✅ Notifikasi dihapus.');
    }
}