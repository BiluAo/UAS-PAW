@extends('layouts.app')

@section('title', 'Dashboard Guru')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Dashboard Guru</h1>
        <p class="text-gray-600">Selamat datang, {{ auth()->user()->name }}</p>
        @if(auth()->user()->mata_pelajaran)
            <p class="text-sm text-blue-600 mt-1">Mata Pelajaran: {{ auth()->user()->mata_pelajaran }}</p>
        @endif
    </div>

    <!-- CARDS STATISTIK (BISA DIKLIK) -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <!-- Card Total Jadwal -->
        <div id="btnTotalJadwal"
            class="bg-white rounded-lg shadow p-6 cursor-pointer hover:shadow-lg transition transform hover:-translate-y-1">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Jadwal Dibuat</p>
                    <p class="text-3xl font-bold text-blue-600">{{ $totalJadwal }}</p>
                </div>
                <i class="fas fa-calendar-alt text-4xl text-blue-500 opacity-50"></i>
            </div>
            <div class="mt-2 text-xs text-gray-400">
                Klik untuk lihat semua jadwal
            </div>
        </div>

        <!-- Card Jadwal Terisi -->
        <div id="btnJadwalTerisi"
            class="bg-white rounded-lg shadow p-6 cursor-pointer hover:shadow-lg transition transform hover:-translate-y-1">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Pendaftar</p>
                    <p class="text-3xl font-bold text-green-600">{{ $jadwalTerisi }}</p>
                </div>
                <i class="fas fa-users text-4xl text-green-500 opacity-50"></i>
            </div>
            <div class="mt-2 text-xs text-gray-400">
                Klik untuk lihat daftar siswa
            </div>
        </div>

        <!-- Card Jadwal Hari Ini -->
        <div id="btnJadwalHariIni"
            class="bg-white rounded-lg shadow p-6 cursor-pointer hover:shadow-lg transition transform hover:-translate-y-1">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Jadwal Hari Ini</p>
                    <p class="text-3xl font-bold text-orange-600">{{ $jadwalHariIni->count() }}</p>
                </div>
                <i class="fas fa-clock text-4xl text-orange-500 opacity-50"></i>
            </div>
            <div class="mt-2 text-xs text-gray-400">
                Klik untuk lihat detail
            </div>
        </div>
    </div>

    <!-- MODAL SEMUA JADWAL -->
    <div id="modalTotalJadwal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-4xl mx-4">
            <div class="flex justify-between items-center p-4 border-b">
                <h2 class="text-xl font-bold text-gray-800">📋 Semua Jadwal Yang Anda Buat</h2>
                <button onclick="closeModal('modalTotalJadwal')" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-2xl"></i>
                </button>
            </div>
            <div class="p-4 max-h-96 overflow-y-auto">
                @if($listJadwal->count() > 0)
                    <table class="min-w-full">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-2 text-left">No</th>
                                <th class="px-4 py-2 text-left">Mata Pelajaran</th>
                                <th class="px-4 py-2 text-left">Tanggal</th>
                                <th class="px-4 py-2 text-left">Jam</th>
                                <th class="px-4 py-2 text-left">Kuota</th>
                                <th class="px-4 py-2 text-left">Terisi</th>
                                <th class="px-4 py-2 text-left">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($listJadwal as $index => $j)
                                <tr class="border-b">
                                    <td class="px-4 py-2">{{ $loop->iteration }}</td>
                                    <td class="px-4 py-2">{{ $j->mata_pelajaran }}</td>
                                    <td class="px-4 py-2">{{ \Carbon\Carbon::parse($j->tanggal)->format('d/m/Y') }}</td>
                                    <td class="px-4 py-2">{{ $j->jam_mulai }} - {{ $j->jam_selesai }}</td>
                                    <td class="px-4 py-2">{{ $j->kuota }}</td>
                                    <td class="px-4 py-2">{{ $j->mahasiswas->count() }}</td>
                                    <td class="px-4 py-2">
                                        <span class="px-2 py-1 rounded text-xs 
                                                @if($j->status == 'tersedia') bg-green-100 text-green-800
                                                @elseif($j->status == 'dipesan') bg-blue-100 text-blue-800
                                                @elseif($j->status == 'selesai') bg-gray-100 text-gray-800
                                                @else bg-red-100 text-red-800
                                                @endif">
                                            {{ $j->status }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="text-gray-500 text-center py-4">Anda belum membuat jadwal.</p>
                @endif
            </div>
            <div class="p-4 border-t">
                <button onclick="closeModal('modalTotalJadwal')"
                    class="bg-blue-600 text-white px-4 py-2 rounded">Tutup</button>
            </div>
        </div>
    </div>

    <!-- MODAL DAFTAR SISWA TERDAFTAR -->
    <div id="modalJadwalTerisi" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-3xl mx-4">
            <div class="flex justify-between items-center p-4 border-b">
                <h2 class="text-xl font-bold text-gray-800">👨‍🎓 Daftar Siswa Yang Mendaftar</h2>
                <button onclick="closeModal('modalJadwalTerisi')" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-2xl"></i>
                </button>
            </div>
            <div class="p-4 max-h-96 overflow-y-auto">
                @if($listMahasiswaTerdaftar->count() > 0)
                    <table class="min-w-full">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-2 text-left">No</th>
                                <th class="px-4 py-2 text-left">Nama Siswa</th>
                                <th class="px-4 py-2 text-left">NIS</th>
                                <th class="px-4 py-2 text-left">Kelas</th>
                                <th class="px-4 py-2 text-left">Mata Pelajaran</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($listMahasiswaTerdaftar as $index => $mhs)
                                <tr class="border-b">
                                    <td class="px-4 py-2">{{ $loop->iteration }}</td>
                                    <td class="px-4 py-2">{{ $mhs->name }}</td>
                                    <td class="px-4 py-2">{{ $mhs->nis_nip ?? '-' }}</td>
                                    <td class="px-4 py-2">{{ $mhs->kelas ?? '-' }}</td>
                                    <td class="px-4 py-2">{{ $mhs->mata_pelajaran }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="text-gray-500 text-center py-4">Belum ada siswa yang mendaftar ke kelas Anda.</p>
                @endif
            </div>
            <div class="p-4 border-t">
                <button onclick="closeModal('modalJadwalTerisi')"
                    class="bg-blue-600 text-white px-4 py-2 rounded">Tutup</button>
            </div>
        </div>
    </div>

    <!-- MODAL JADWAL HARI INI -->
    <div id="modalJadwalHariIni" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-4xl mx-4">
            <div class="flex justify-between items-center p-4 border-b">
                <h2 class="text-xl font-bold text-gray-800">📅 Jadwal Hari Ini
                    ({{ \Carbon\Carbon::today()->format('d/m/Y') }})</h2>
                <button onclick="closeModal('modalJadwalHariIni')" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-2xl"></i>
                </button>
            </div>
            <div class="p-4 max-h-96 overflow-y-auto">
                @if($jadwalHariIni->count() > 0)
                    <table class="min-w-full">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-2 text-left">No</th>
                                <th class="px-4 py-2 text-left">Mata Pelajaran</th>
                                <th class="px-4 py-2 text-left">Jam</th>
                                <th class="px-4 py-2 text-left">Tempat</th>
                                <th class="px-4 py-2 text-left">Siswa Terdaftar</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($jadwalHariIni as $index => $j)
                                <tr class="border-b">
                                    <td class="px-4 py-2">{{ $loop->iteration }}</td>
                                    <td class="px-4 py-2">{{ $j->mata_pelajaran }}</td>
                                    <td class="px-4 py-2">{{ $j->jam_mulai }} - {{ $j->jam_selesai }}</td>
                                    <td class="px-4 py-2">{{ $j->tempat ?? '-' }}</td>
                                    <td class="px-4 py-2">
                                        @foreach($j->mahasiswas as $siswa)
                                            <span
                                                class="inline-block bg-gray-100 rounded px-2 py-1 text-xs mb-1">{{ $siswa->name }}</span>
                                        @endforeach
                                        @if($j->mahasiswas->count() == 0)
                                            <span class="text-gray-400">Belum ada siswa</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="text-gray-500 text-center py-4">Tidak ada jadwal hari ini.</p>
                @endif
            </div>
            <div class="p-4 border-t">
                <button onclick="closeModal('modalJadwalHariIni')"
                    class="bg-blue-600 text-white px-4 py-2 rounded">Tutup</button>
            </div>
        </div>
    </div>

    <!-- GRID JADWAL HARI INI & MENDATANG -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-bold mb-4">📅 Jadwal Hari Ini</h2>
            @if($jadwalHariIni->isEmpty())
                <p class="text-gray-500">Tidak ada jadwal hari ini.</p>
            @else
                @foreach($jadwalHariIni as $j)
                    <div class="border-l-4 border-blue-500 pl-3 mb-3">
                        <div class="font-semibold">{{ $j->mata_pelajaran }}</div>
                        <div class="text-sm text-gray-600">{{ $j->jam_mulai }} - {{ $j->jam_selesai }}</div>
                        <div class="text-sm text-gray-600">Siswa: {{ $j->mahasiswas->count() }}/{{ $j->kuota }}</div>
                    </div>
                @endforeach
            @endif
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-bold mb-4">📆 Jadwal Mendatang</h2>
            @if($jadwalMendatang->isEmpty())
                <p class="text-gray-500">Tidak ada jadwal mendatang.</p>
            @else
                @foreach($jadwalMendatang as $j)
                    <div class="border-l-4 border-green-500 pl-3 mb-3">
                        <div class="font-semibold">{{ $j->mata_pelajaran }}</div>
                        <div class="text-sm text-gray-600">{{ \Carbon\Carbon::parse($j->tanggal)->format('d/m/Y') }} |
                            {{ $j->jam_mulai }} - {{ $j->jam_selesai }}</div>
                        <div class="text-sm text-gray-600">Siswa: {{ $j->mahasiswas->count() }}/{{ $j->kuota }}</div>
                    </div>
                @endforeach
            @endif
        </div>
    </div>

    <script>
        // Fungsi untuk membuka modal
        function openModal(modalId) {
            document.getElementById(modalId).classList.remove('hidden');
            document.getElementById(modalId).classList.add('flex');
        }

        // Fungsi untuk menutup modal
        function closeModal(modalId) {
            document.getElementById(modalId).classList.add('hidden');
            document.getElementById(modalId).classList.remove('flex');
        }

        // Event listener untuk card
        document.getElementById('btnTotalJadwal').addEventListener('click', function () {
            openModal('modalTotalJadwal');
        });

        document.getElementById('btnJadwalTerisi').addEventListener('click', function () {
            openModal('modalJadwalTerisi');
        });

        document.getElementById('btnJadwalHariIni').addEventListener('click', function () {
            openModal('modalJadwalHariIni');
        });

        // Tutup modal dengan ESC
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                document.querySelectorAll('[id^="modal"]').forEach(modal => {
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                });
            }
        });
    </script>
@endsection