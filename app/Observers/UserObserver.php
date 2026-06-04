<?php

namespace App\Observers;

use App\Models\User;
use App\Models\JadwalLes;
use App\Models\Notifikasi;
use Illuminate\Support\Facades\DB;

class UserObserver
{
    /**
     * Handle the User "deleting" event (sebelum dihapus)
     */
    public function deleting(User $user): void
    {
        // Hanya jika yang dihapus adalah mahasiswa
        if ($user->isMahasiswa()) {
            // Ambil semua kelas yang diikuti mahasiswa ini
            $kelasDiikuti = JadwalLes::whereHas('mahasiswas', function($q) use ($user) {
                $q->where('mahasiswa_id', $user->id);
            })->get();
            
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
    }
}