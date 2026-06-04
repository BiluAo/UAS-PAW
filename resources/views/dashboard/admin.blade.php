@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Dashboard Admin</h1>
        <p class="text-gray-600">Selamat datang, {{ auth()->user()->name }}</p>
    </div>

    <!-- CARDS STATISTIK (BISA DIKLIK) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Card Total Guru -->
        <div id="btnGuru"
            class="bg-white rounded-lg shadow p-6 cursor-pointer hover:shadow-lg transition transform hover:-translate-y-1">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Guru</p>
                    <p class="text-3xl font-bold text-blue-600">{{ $totalGuru }}</p>
                </div>
                <i class="fas fa-chalkboard-user text-4xl text-blue-500 opacity-50"></i>
            </div>
            <div class="mt-2 text-xs text-gray-400">
                Klik untuk lihat detail
            </div>
        </div>

        <!-- Card Total Mahasiswa -->
        <div id="btnMahasiswa"
            class="bg-white rounded-lg shadow p-6 cursor-pointer hover:shadow-lg transition transform hover:-translate-y-1">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Mahasiswa</p>
                    <p class="text-3xl font-bold text-green-600">{{ $totalMahasiswa }}</p>
                </div>
                <i class="fas fa-users text-4xl text-green-500 opacity-50"></i>
            </div>
            <div class="mt-2 text-xs text-gray-400">
                Klik untuk lihat detail
            </div>
        </div>

        <!-- Card Total Jadwal -->
        <div id="btnJadwal"
            class="bg-white rounded-lg shadow p-6 cursor-pointer hover:shadow-lg transition transform hover:-translate-y-1">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Jadwal</p>
                    <p class="text-3xl font-bold text-purple-600">{{ $totalJadwal }}</p>
                </div>
                <i class="fas fa-calendar text-4xl text-purple-500 opacity-50"></i>
            </div>
            <div class="mt-2 text-xs text-gray-400">
                Klik untuk lihat detail
            </div>
        </div>

        <!-- Card Jadwal Hari Ini -->
        <div id="btnJadwalHariIni"
            class="bg-white rounded-lg shadow p-6 cursor-pointer hover:shadow-lg transition transform hover:-translate-y-1">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Jadwal Hari Ini</p>
                    <p class="text-3xl font-bold text-orange-600">{{ $jadwalHariIni }}</p>
                </div>
                <i class="fas fa-clock text-4xl text-orange-500 opacity-50"></i>
            </div>
            <div class="mt-2 text-xs text-gray-400">
                Klik untuk lihat detail
            </div>
        </div>
    </div>

    <!-- MODAL DAFTAR GURU -->
    <div id="modalGuru" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl mx-4">
            <div class="flex justify-between items-center p-4 border-b">
                <h2 class="text-xl font-bold text-gray-800">👨‍🏫 Daftar Guru</h2>
                <button onclick="closeModal('modalGuru')" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-2xl"></i>
                </button>
            </div>
            <div class="p-4 max-h-96 overflow-y-auto">
                @if($listGuru->count() > 0)
                    <table class="min-w-full">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-2 text-left">No</th>
                                <th class="px-4 py-2 text-left">Nama Guru</th>
                                <th class="px-4 py-2 text-left">NIP</th>
                                <th class="px-4 py-2 text-left">Mata Pelajaran</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($listGuru as $index => $guru)
                                <tr class="border-b">
                                    <td class="px-4 py-2">{{ $loop->iteration }}</td>
                                    <td class="px-4 py-2">{{ $guru->name }}</td>
                                    <td class="px-4 py-2">{{ $guru->nis_nip ?? '-' }}</td>
                                    <td class="px-4 py-2">{{ $guru->mata_pelajaran ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="text-gray-500 text-center py-4">Belum ada data guru.</p>
                @endif
            </div>
            <div class="p-4 border-t">
                <button onclick="closeModal('modalGuru')" class="bg-blue-600 text-white px-4 py-2 rounded">Tutup</button>
            </div>
        </div>
    </div>

    <!-- MODAL DAFTAR MAHASISWA -->
    <div id="modalMahasiswa" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl mx-4">
            <div class="flex justify-between items-center p-4 border-b">
                <h2 class="text-xl font-bold text-gray-800">👨‍🎓 Daftar Mahasiswa</h2>
                <button onclick="closeModal('modalMahasiswa')" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-2xl"></i>
                </button>
            </div>
            <div class="p-4 max-h-96 overflow-y-auto">
                @if($listMahasiswa->count() > 0)
                    <table class="min-w-full">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-2 text-left">No</th>
                                <th class="px-4 py-2 text-left">Nama Mahasiswa</th>
                                <th class="px-4 py-2 text-left">NIS</th>
                                <th class="px-4 py-2 text-left">Kelas</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($listMahasiswa as $index => $mhs)
                                <tr class="border-b">
                                    <td class="px-4 py-2">{{ $loop->iteration }}</td>
                                    <td class="px-4 py-2">{{ $mhs->name }}</td>
                                    <td class="px-4 py-2">{{ $mhs->nis_nip ?? '-' }}</td>
                                    <td class="px-4 py-2">{{ $mhs->kelas ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="text-gray-500 text-center py-4">Belum ada data mahasiswa.</p>
                @endif
            </div>
            <div class="p-4 border-t">
                <button onclick="closeModal('modalMahasiswa')"
                    class="bg-blue-600 text-white px-4 py-2 rounded">Tutup</button>
            </div>
        </div>
    </div>

    <!-- MODAL DAFTAR JADWAL -->
    <div id="modalJadwal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-4xl mx-4">
            <div class="flex justify-between items-center p-4 border-b">
                <h2 class="text-xl font-bold text-gray-800">📋 Semua Jadwal Les</h2>
                <button onclick="closeModal('modalJadwal')" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-2xl"></i>
                </button>
            </div>
            <div class="p-4 max-h-96 overflow-y-auto">
                @if($listJadwal->count() > 0)
                    <table class="min-w-full">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-2 text-left">No</th>
                                <th class="px-4 py-2 text-left">Guru</th>
                                <th class="px-4 py-2 text-left">Mata Pelajaran</th>
                                <th class="px-4 py-2 text-left">Tanggal</th>
                                <th class="px-4 py-2 text-left">Jam</th>
                                <th class="px-4 py-2 text-left">Terisi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($listJadwal as $index => $j)
                                <tr class="border-b">
                                    <td class="px-4 py-2">{{ $loop->iteration }}</td>
                                    <td class="px-4 py-2">{{ $j->guru->name ?? '-' }}</td>
                                    <td class="px-4 py-2">{{ $j->mata_pelajaran }}</td>
                                    <td class="px-4 py-2">{{ \Carbon\Carbon::parse($j->tanggal)->format('d/m/Y') }}</td>
                                    <td class="px-4 py-2">{{ $j->jam_mulai }} - {{ $j->jam_selesai }}</td>
                                    <td class="px-4 py-2">{{ $j->mahasiswas->count() }}/{{ $j->kuota }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="text-gray-500 text-center py-4">Belum ada data jadwal.</p>
                @endif
            </div>
            <div class="p-4 border-t">
                <button onclick="closeModal('modalJadwal')" class="bg-blue-600 text-white px-4 py-2 rounded">Tutup</button>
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
                @if($listJadwalHariIni->count() > 0)
                    <table class="min-w-full">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-2 text-left">No</th>
                                <th class="px-4 py-2 text-left">Guru</th>
                                <th class="px-4 py-2 text-left">Mata Pelajaran</th>
                                <th class="px-4 py-2 text-left">Jam</th>
                                <th class="px-4 py-2 text-left">Tempat</th>
                                <th class="px-4 py-2 text-left">Siswa Terdaftar</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($listJadwalHariIni as $index => $j)
                                <tr class="border-b">
                                    <td class="px-4 py-2">{{ $loop->iteration }}</td>
                                    <td class="px-4 py-2">{{ $j->guru->name ?? '-' }}</td>
                                    <td class="px-4 py-2">{{ $j->mata_pelajaran }}</td>
                                    <td class="px-4 py-2">{{ $j->jam_mulai }} - {{ $j->jam_selesai }}</td>
                                    <td class="px-4 py-2">{{ $j->tempat ?? '-' }}</td>
                                    <td class="px-4 py-2">{{ $j->mahasiswas->count() }}/{{ $j->kuota }} siswa</td>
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

    <!-- JADWAL TERBARU -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold">📋 Jadwal Terbaru</h2>
            <a href="{{ route('jadwal.index') }}" class="text-blue-600 text-sm hover:underline">Lihat semua →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="px-4 py-2 text-left">Guru</th>
                        <th class="px-4 py-2 text-left">Mata Pelajaran</th>
                        <th class="px-4 py-2 text-left">Tanggal</th>
                        <th class="px-4 py-2 text-left">Jam</th>
                        <th class="px-4 py-2 text-left">Status</th>
                        <th class="px-4 py-2 text-left">Terisi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jadwalTerbaru as $j)
                        <tr class="border-b">
                            <td class="px-4 py-2">{{ $j->guru->name ?? '-' }}</td>
                            <td class="px-4 py-2">{{ $j->mata_pelajaran }}</td>
                            <td class="px-4 py-2">{{ \Carbon\Carbon::parse($j->tanggal)->format('d/m/Y') }}</td>
                            <td class="px-4 py-2">{{ $j->jam_mulai }} - {{ $j->jam_selesai }}</td>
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
                            <td class="px-4 py-2">{{ $j->mahasiswas->count() }}/{{ $j->kuota }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-gray-500">Belum ada jadwal</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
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
        document.getElementById('btnGuru').addEventListener('click', function () {
            openModal('modalGuru');
        });

        document.getElementById('btnMahasiswa').addEventListener('click', function () {
            openModal('modalMahasiswa');
        });

        document.getElementById('btnJadwal').addEventListener('click', function () {
            openModal('modalJadwal');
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