<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalLes extends Model
{
    use HasFactory;

    protected $table = 'jadwal_les';
    
    protected $fillable = [
        'guru_id',
        'mata_pelajaran',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'status',
        'keterangan',
        'tempat',
        'kuota',
        'terisi'
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function guru()
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    // Relasi ke mahasiswa melalui tabel pivot
    public function mahasiswas()
    {
        return $this->belongsToMany(User::class, 'jadwal_mahasiswa', 'jadwal_id', 'mahasiswa_id')
                    ->withPivot('status', 'tanggal_daftar')
                    ->withTimestamps();
    }

    // Mahasiswa yang terdaftar (aktif)
    public function mahasiswaTerdaftar()
    {
        return $this->belongsToMany(User::class, 'jadwal_mahasiswa', 'jadwal_id', 'mahasiswa_id')
                    ->wherePivot('status', 'terdaftar');
    }

    // Cek apakah mahasiswa sudah terdaftar (DIPERBAIKI)
    public function isTerdaftar($mahasiswa_id)
    {
        return $this->mahasiswas()->where('mahasiswa_id', $mahasiswa_id)->exists();
    }

    // Cek bentrok jadwal
    public function cekBentrokan($guru_id, $tanggal, $jam_mulai, $jam_selesai, $exclude_id = null)
    {
        $query = self::where('guru_id', $guru_id)
            ->where('tanggal', $tanggal)
            ->where(function($q) use ($jam_mulai, $jam_selesai) {
                $q->where(function($q2) use ($jam_mulai, $jam_selesai) {
                    $q2->where('jam_mulai', '<', $jam_selesai)
                       ->where('jam_selesai', '>', $jam_mulai);
                });
            })
            ->whereNotIn('status', ['dibatalkan', 'selesai']);

        if ($exclude_id) {
            $query->where('id', '!=', $exclude_id);
        }

        return $query->exists();
    }
    
    // Cek kuota
    public function cekKuota()
    {
        return $this->terisi < $this->kuota;
    }

    // Cek apakah sudah penuh
    public function isPenuh()
    {
        return $this->terisi >= $this->kuota;
    }

    // Tambah jumlah terisi
    public function tambahTerisi()
    {
        $this->terisi++;
        $this->save();
    }

    // Kurang jumlah terisi
    public function kurangiTerisi()
    {
        $this->terisi--;
        $this->save();
    }

    // Sisa kuota
    public function sisaKuota()
    {
        return $this->kuota - $this->terisi;
    }
}