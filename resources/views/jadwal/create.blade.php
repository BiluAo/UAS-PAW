@extends('layouts.app')

@section('title', 'Tambah Jadwal')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-lg shadow p-6">
            <h1 class="text-2xl font-bold mb-6">➕ Tambah Jadwal Baru</h1>

            <form method="POST" action="{{ route('jadwal.store') }}">
                @csrf

                @if(auth()->user()->isAdmin())
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Pilih Guru</label>
                        <select name="guru_id"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500"
                            required>
                            <option value="">Pilih Guru</option>
                            @foreach($guruList as $guru)
                                <option value="{{ $guru->id }}">{{ $guru->name }} ({{ $guru->mata_pelajaran }})</option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div class="mb-4">
                    <label class="block text-gray-700 font-bold mb-2">Mata Pelajaran</label>
                    <input type="text" name="mata_pelajaran" value="{{ old('mata_pelajaran') }}" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 font-bold mb-2">Tanggal</label>
                    <input type="date" name="tanggal" value="{{ old('tanggal') }}" required min="{{ date('Y-m-d') }}"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                </div>

                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-700 font-bold mb-2">Jam Mulai</label>
                        <input type="time" name="jam_mulai" value="{{ old('jam_mulai') }}" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-bold mb-2">Jam Selesai</label>
                        <input type="time" name="jam_selesai" value="{{ old('jam_selesai') }}" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 font-bold mb-2">Tempat</label>
                    <input type="text" name="tempat" value="{{ old('tempat') }}"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500"
                        placeholder="Contoh: Ruang A101, Online via Zoom, dll">
                </div>

                <!-- TAMBAHKAN INPUT KUOTA DI SINI -->
                <div class="mb-4">
                    <label class="block text-gray-700 font-bold mb-2">Kuota Maksimal Siswa</label>
                    <input type="number" name="kuota" value="{{ old('kuota', 25) }}" min="1" max="100" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                    <p class="text-xs text-gray-500 mt-1">Maksimal 100 siswa. Default: 25 siswa</p>
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 font-bold mb-2">Keterangan</label>
                    <textarea name="keterangan" rows="3"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">{{ old('keterangan') }}</textarea>
                </div>

                <div class="flex space-x-3">
                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                        Simpan
                    </button>
                    <a href="{{ route('jadwal.index') }}"
                        class="bg-gray-400 text-white px-6 py-2 rounded hover:bg-gray-500">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection