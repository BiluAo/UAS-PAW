@extends('layouts.app')

@section('title', 'Tambah User')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-lg shadow p-6">
        <h1 class="text-2xl font-bold mb-6">➕ Tambah User Baru</h1>
        
        <form method="POST" action="{{ route('users.store') }}">
            @csrf
            
            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Username</label>
                <input type="text" name="username" value="{{ old('username') }}" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Password</label>
                <input type="password" name="password" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Role</label>
                <select name="role" id="role" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" required>
                    <option value="">Pilih Role</option>
                    <option value="admin">Admin</option>
                    <option value="guru">Guru</option>
                    <option value="mahasiswa">Mahasiswa</option>
                </select>
            </div>
            
            <div class="mb-4" id="nis_nip_field">
                <label class="block text-gray-700 font-bold mb-2">NIS/NIP</label>
                <input type="text" name="nis_nip" value="{{ old('nis_nip') }}"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
            </div>
            
            <div class="mb-4 hidden" id="kelas_field">
                <label class="block text-gray-700 font-bold mb-2">Kelas</label>
                <input type="text" name="kelas" value="{{ old('kelas') }}"
                    placeholder="Contoh: XII IPA 1"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
            </div>
            
            <div class="mb-6 hidden" id="mata_pelajaran_field">
                <label class="block text-gray-700 font-bold mb-2">Mata Pelajaran</label>
                <input type="text" name="mata_pelajaran" value="{{ old('mata_pelajaran') }}"
                    placeholder="Contoh: Matematika, Fisika, dll"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
            </div>
            
            <div class="flex space-x-3">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                    Simpan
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