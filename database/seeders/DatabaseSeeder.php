<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Buat Admin
        User::create([
            'name' => 'Administrator',
            'username' => 'admin',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'nis_nip' => 'ADM001',
        ]);
        
        // Buat Guru
        User::create([
            'name' => 'Budi Santoso, S.Pd',
            'username' => 'guru',
            'password' => Hash::make('guru123'),
            'role' => 'guru',
            'nis_nip' => '198001012010011001',
            'mata_pelajaran' => 'Matematika'
        ]);
        
        User::create([
            'name' => 'Siti Aminah, S.Si',
            'username' => 'guru_fisika',
            'password' => Hash::make('guru123'),
            'role' => 'guru',
            'nis_nip' => '198502152011012002',
            'mata_pelajaran' => 'Fisika'
        ]);
        
        // Buat Mahasiswa
        User::create([
            'name' => 'Ani Wijaya',
            'username' => 'mahasiswa',
            'password' => Hash::make('siswa123'),
            'role' => 'mahasiswa',
            'nis_nip' => '2024001',
            'kelas' => 'XII IPA 1'
        ]);
        
        User::create([
            'name' => 'Bambang Prakoso',
            'username' => 'siswa1',
            'password' => Hash::make('siswa123'),
            'role' => 'mahasiswa',
            'nis_nip' => '2024002',
            'kelas' => 'XII IPA 2'
        ]);
        
        $this->command->info('✅ Database seeding berhasil!');
        $this->command->info('Akun yang tersedia:');
        $this->command->info('Admin - username: admin, password: admin123');
        $this->command->info('Guru - username: guru, password: guru123');
        $this->command->info('Mahasiswa - username: mahasiswa, password: siswa123');
    }
}