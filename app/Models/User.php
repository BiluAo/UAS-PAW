<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'password',
        'role',
        'nis_nip',
        'kelas',
        'mata_pelajaran'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'password' => 'hashed',
    ];

    // Relasi ke jadwal sebagai guru (satu guru punya banyak jadwal)
    public function jadwalSebagaiGuru()
    {
        return $this->hasMany(JadwalLes::class, 'guru_id');
    }

    // [DEPRECATED] Relasi lama ke jadwal sebagai mahasiswa (sudah tidak dipakai)
    // public function jadwalSebagaiMahasiswa()
    // {
    //     return $this->hasMany(JadwalLes::class, 'mahasiswa_id');
    // }

    // Relasi MANY-TO-MANY ke jadwal yang diikuti (via pivot table jadwal_mahasiswa)
    public function jadwalDiikuti()
    {
        return $this->belongsToMany(JadwalLes::class, 'jadwal_mahasiswa', 'mahasiswa_id', 'jadwal_id')
                    ->withPivot('status', 'tanggal_daftar')
                    ->withTimestamps();
    }

    // Relasi ke jadwal yang dibuat (sebagai guru)
    public function jadwalDibuat()
    {
        return $this->hasMany(JadwalLes::class, 'guru_id');
    }

    // Relasi ke notifikasi
    public function notifikasi()
    {
        return $this->hasMany(Notifikasi::class);
    }

    // Cek role
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isGuru()
    {
        return $this->role === 'guru';
    }

    public function isMahasiswa()
    {
        return $this->role === 'mahasiswa';
    }
}