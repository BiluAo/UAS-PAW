@extends('layouts.app')

@section('title', 'Edit User')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-lg shadow p-6">
        <h1 class="text-2xl font-bold mb-6">✏️ Edit User</h1>
        
        <form method="POST" action="{{ route('users.update', $user->id) }}">
            @csrf
            @method('PUT')
            
            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Username</label>
                <input type="text" name="username" value="{{ old('username', $user->username) }}" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
            </div>
            
            <!-- PASSWORD (Bisa diisi kosong) -->
            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Password <span class="text-gray-400 text-sm">(Kosongkan jika tidak diubah)</span></label>
                <input type="password" name="password"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                <p class="text-xs text-gray-500 mt-1">Minimal 6 karakter. Isi hanya jika ingin mengganti password.</p>
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Role</label>
                <select name="role" id="role" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" required>
                    <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="guru" {{ $user->role == 'guru' ? 'selected' : '' }}>Guru</option>
                    <option value="mahasiswa" {{ $user->role == 'mahasiswa' ? 'selected' : '' }}>Mahasiswa</option>
                </select>
            </div>
            
            <!-- NIS/NIP (Untuk Semua Role) -->
            <div class="mb-4" id="nis_nip_field">
                <label class="block text-gray-700 font-bold mb-2">NIS/NIP <span class="text-gray-400 text-sm">(Nomor Induk Siswa/Guru)</span></label>
                <input type="text" name="nis_nip" value="{{ old('nis_nip', $user->nis_nip) }}"
                    placeholder="Contoh: NIS: 2024001, NIP: 198001012010011001"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
            </div>
            
            <!-- Field untuk Mahasiswa (Kelas) -->
            <div class="mb-4 {{ $user->role != 'mahasiswa' ? 'hidden' : '' }}" id="kelas_field">
                <label class="block text-gray-700 font-bold mb-2">Kelas</label>
                <input type="text" name="kelas" value="{{ old('kelas', $user->kelas) }}"
                    placeholder="Contoh: XII IPA 1"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
            </div>
            
            <!-- Field untuk Guru (Mata Pelajaran) -->
            <div class="mb-6 {{ $user->role != 'guru' ? 'hidden' : '' }}" id="mata_pelajaran_field">
                <label class="block text-gray-700 font-bold mb-2">Mata Pelajaran</label>
                <input type="text" name="mata_pelajaran" value="{{ old('mata_pelajaran', $user->mata_pelajaran) }}"
                    placeholder="Contoh: Matematika, Fisika, Bahasa Inggris"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
            </div>
            
            <!-- Informasi Password Tersimpan (Hanya Admin yang Bisa Lihat) -->
            <div class="mb-4 p-3 bg-gray-50 rounded-lg border border-gray-200">
                <label class="block text-gray-700 font-bold mb-1">🔐 Informasi Password Tersimpan</label>
                <div class="text-sm text-gray-600">
                    <span class="font-mono">••••••••</span>
                    <span class="text-xs text-gray-400 ml-2">(Tersimpan dalam bentuk terenkripsi)</span>
                </div>
                <p class="text-xs text-gray-500 mt-2">
                    ⚠️ Password tidak dapat dilihat langsung karena disimpan dalam bentuk terenkripsi untuk keamanan.
                    Gunakan form di atas untuk mereset password user.
                </p>
            </div>
            
            <div class="flex space-x-3">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                    Update
                </button>
                <a href="{{ route('users.index') }}" class="bg-gray-400 text-white px-6 py-2 rounded hover:bg-gray-500">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    document.getElementById('role').addEventListener('change', function() {
        const kelasField = document.getElementById('kelas_field');
        const mapelField = document.getElementById('mata_pelajaran_field');
        const nisField = document.getElementById('nis_nip_field');
        
        kelasField.classList.add('hidden');
        mapelField.classList.add('hidden');
        
        if (this.value === 'mahasiswa') {
            kelasField.classList.remove('hidden');
        } else if (this.value === 'guru') {
            mapelField.classList.remove('hidden');
        }
    });
</script>
@endsection