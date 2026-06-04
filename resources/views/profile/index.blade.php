@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">👤 Profil Saya</h1>
        <p class="text-gray-600">Kelola data diri dan password Anda</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Sidebar Info -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow p-6 text-center">
                <div class="w-24 h-24 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-user-graduate text-4xl text-blue-600"></i>
                </div>
                <h2 class="text-xl font-bold text-gray-800">{{ auth()->user()->name }}</h2>
                <p class="text-gray-500 mb-2">@ {{ auth()->user()->username }}</p>
                <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold
                    @if(auth()->user()->role == 'admin') bg-red-100 text-red-800
                    @elseif(auth()->user()->role == 'guru') bg-blue-100 text-blue-800
                    @else bg-green-100 text-green-800
                    @endif">
                    {{ ucfirst(auth()->user()->role) }}
                </span>
                
                <div class="mt-4 pt-4 border-t text-left">
                    <div class="text-sm text-gray-600 mb-2">
                        <i class="fas fa-calendar-alt w-5"></i> Bergabung sejak:
                        <span class="font-medium">{{ auth()->user()->created_at->format('d/m/Y') }}</span>
                    </div>
                    <div class="text-sm text-gray-600">
                        <i class="fas fa-clock w-5"></i> Terakhir update:
                        <span class="font-medium">{{ auth()->user()->updated_at->diffForHumans() }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Edit Profil -->
        <div class="lg:col-span-2">
            <!-- Form Data Diri -->
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4 pb-2 border-b">📝 Edit Data Diri</h3>
                
                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Username</label>
                        <input type="text" value="{{ $user->username }}" disabled
                            class="w-full px-3 py-2 border border-gray-200 rounded-lg bg-gray-100 text-gray-500">
                        <p class="text-xs text-gray-500 mt-1">Username tidak dapat diubah</p>
                    </div>
                    
                    @if($user->isMahasiswa())
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Kelas</label>
                        <input type="text" name="kelas" value="{{ old('kelas', $user->kelas) }}" 
                            placeholder="Contoh: XII IPA 1"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                    </div>
                    @endif
                    
                    @if($user->isGuru())
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Mata Pelajaran</label>
                        <input type="text" name="mata_pelajaran" value="{{ old('mata_pelajaran', $user->mata_pelajaran) }}" 
                            placeholder="Contoh: Matematika, Fisika, Bahasa Inggris"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                    </div>
                    @endif
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Role</label>
                        <input type="text" value="{{ ucfirst($user->role) }}" disabled
                            class="w-full px-3 py-2 border border-gray-200 rounded-lg bg-gray-100 text-gray-500">
                    </div>
                    
                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                        💾 Simpan Perubahan
                    </button>
                </form>
            </div>
            
            <!-- Form Ganti Password -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4 pb-2 border-b">🔒 Ganti Password</h3>
                
                <form method="POST" action="{{ route('profile.change-password') }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Password Lama</label>
                        <input type="password" name="current_password" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Password Baru</label>
                        <input type="password" name="new_password" required minlength="6"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                        <p class="text-xs text-gray-500 mt-1">Minimal 6 karakter</p>
                    </div>
                    
                    <div class="mb-6">
                        <label class="block text-gray-700 font-bold mb-2">Konfirmasi Password Baru</label>
                        <input type="password" name="confirm_password" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                    </div>
                    
                    <button type="submit" class="bg-yellow-600 text-white px-6 py-2 rounded-lg hover:bg-yellow-700 transition">
                        🔑 Ganti Password
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection