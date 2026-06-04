@extends('layouts.app')

@section('title', 'Dashboard Siswa')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Dashboard Siswa</h1>
    <p class="text-gray-600">Selamat datang, {{ auth()->user()->name }}</p>
    @if(auth()->user()->kelas)
        <p class="text-sm text-green-600 mt-1">Kelas: {{ auth()->user()->kelas }}</p>
    @endif
</div>

<!-- CARDS STATISTIK (BISA DIKLIK) -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <!-- Card Total Les Diikuti -->
    <div id="btnTotalLes" class="bg-white rounded-lg shadow p-6 cursor-pointer hover:shadow-lg transition transform hover:-translate-y-1">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Total Les Diikuti</p>
                <p class="text-3xl font-bold text-blue-600">{{ $totalJadwal }}</p>
            </div>
            <i class="fas fa-book-open text-4xl text-blue-500 opacity-50"></i>
        </div>
        <div class="mt-2 text-xs text-gray-400">
            Klik untuk lihat detail
        </div>
    </div>
    
    <!-- Card Jadwal Hari Ini -->
    <div id="btnJadwalHariIni" class="bg-white rounded-lg shadow p-6 cursor-pointer hover:shadow-lg transition transform hover:-translate-y-1">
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
    
    <!-- Card Jadwal Mendatang -->
    <div id="btnJadwalMendatang" class="bg-white rounded-lg shadow p-6 cursor-pointer hover:shadow-lg transition transform hover:-translate-y-1">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Jadwal Mendatang</p>
                <p class="text-3xl font-bold text-green-600">{{ $jadwalMendatang->count() }}</p>
            </div>
            <i class="fas fa-calendar-week text-4xl text-green-500 opacity-50"></i>
        </div>
        <div class="mt-2 text-xs text-gray-400">
            Klik untuk lihat detail
        </div>
    </div>
</div>

<!-- MODAL JADWAL DIikuti -->
<div id="modalTotalLes" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-4xl mx-4">
        <div class="flex justify-between items-center p-4 border-b">
            <h2 class="text-xl font-bold text-gray-800">📋 Jadwal Yang Saya Ikuti</h2>
            <button onclick="closeModal('modalTotalLes')" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-2xl"></i>
            </button>
        </div>
        <div class="p-4 max-h-96 overflow-y-auto">
            @if($listJadwalDiikuti->count() > 0)
                <table class="min-w-full">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-2 text-left">No</th>
                            <th class="px-4 py-2 text-left">Guru</th>
                            <th class="px-4 py-2 text-left">Mata Pelajaran</th>
                            <th class="px-4 py-2 text-left">Tanggal</th>
                            <th class="px-4 py-2 text-left">Jam</th>
                            <th class="px-4 py-2 text-left">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($listJadwalDiikuti as $index => $j)
                        <tr class="border-b">
                            <td class="px-4 py-2">{{ $loop->iteration }}</td>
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
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-gray-500 text-center py-4">Anda belum mengikuti kelas apapun.</p>
            @endif
        </div>
        <div class="p-4 border-t">
            <button onclick="closeModal('modalTotalLes')" class="bg-blue-600 text-white px-4 py-2 rounded">Tutup</button>
        </div>
    </div>
</div>

<!-- MODAL JADWAL HARI INI -->
<div id="modalJadwalHariIni" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-4xl mx-4">
        <div class="flex justify-between items-center p-4 border-b">
            <h2 class="text-xl font-bold text-gray-800">📅 Jadwal Hari Ini ({{ \Carbon\Carbon::today()->format('d/m/Y') }})</h2>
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
                            <th class="px-4 py-2 text-left">Guru</th>
                            <th class="px-4 py-2 text-left">Mata Pelajaran</th>
                            <th class="px-4 py-2 text-left">Jam</th>
                            <th class="px-4 py-2 text-left">Tempat</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($jadwalHariIni as $index => $j)
                        <tr class="border-b">
                            <td class="px-4 py-2">{{ $loop->iteration }}</td>
                            <td class="px-4 py-2">{{ $j->guru->name ?? '-' }}</td>
                            <td class="px-4 py-2">{{ $j->mata_pelajaran }}</td>
                            <td class="px-4 py-2">{{ $j->jam_mulai }} - {{ $j->jam_selesai }}</td>
                            <td class="px-4 py-2">{{ $j->tempat ?? '-' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-gray-500 text-center py-4">Tidak ada jadwal hari ini.</p>
            @endif
        </div>
        <div class="p-4 border-t">
            <button onclick="closeModal('modalJadwalHariIni')" class="bg-blue-600 text-white px-4 py-2 rounded">Tutup</button>
        </div>
    </div>
</div>

<!-- MODAL JADWAL MENDATANG -->
<div id="modalJadwalMendatang" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-4xl mx-4">
        <div class="flex justify-between items-center p-4 border-b">
            <h2 class="text-xl font-bold text-gray-800">📆 Jadwal Mendatang</h2>
            <button onclick="closeModal('modalJadwalMendatang')" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-2xl"></i>
            </button>
        </div>
        <div class="p-4 max-h-96 overflow-y-auto">
            @if($jadwalMendatang->count() > 0)
                <table class="min-w-full">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-2 text-left">No</th>
                            <th class="px-4 py-2 text-left">Guru</th>
                            <th class="px-4 py-2 text-left">Mata Pelajaran</th>
                            <th class="px-4 py-2 text-left">Tanggal</th>
                            <th class="px-4 py-2 text-left">Jam</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($jadwalMendatang as $index => $j)
                        <tr class="border-b">
                            <td class="px-4 py-2">{{ $loop->iteration }}</td>
                            <td class="px-4 py-2">{{ $j->guru->name ?? '-' }}</td>
                            <td class="px-4 py-2">{{ $j->mata_pelajaran }}</td>
                            <td class="px-4 py-2">{{ \Carbon\Carbon::parse($j->tanggal)->format('d/m/Y') }}</td>
                            <td class="px-4 py-2">{{ $j->jam_mulai }} - {{ $j->jam_selesai }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-gray-500 text-center py-4">Tidak ada jadwal mendatang.</p>
            @endif
        </div>
        <div class="p-4 border-t">
            <button onclick="closeModal('modalJadwalMendatang')" class="bg-blue-600 text-white px-4 py-2 rounded">Tutup</button>
        </div>
    </div>
</div>

<!-- TABEL JADWAL TERSEDIA -->
<div class="bg-white rounded-lg shadow p-6 mb-6">
    <h2 class="text-xl font-bold mb-4">🎯 Jadwal Tersedia untuk Dipesan</h2>
    @if($jadwalTersedia->isEmpty())
        <p class="text-gray-500">Tidak ada jadwal tersedia saat ini.</p>
    @else
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="px-4 py-2 text-left">Guru</th>
                        <th class="px-4 py-2 text-left">Mata Pelajaran</th>
                        <th class="px-4 py-2 text-left">Tanggal</th>
                        <th class="px-4 py-2 text-left">Jam</th>
                        <th class="px-4 py-2 text-left">Tempat</th>
                        <th class="px-4 py-2 text-left">Kuota</th>
                        <th class="px-4 py-2 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($jadwalTersedia as $j)
                    <tr class="border-b">
                        <td class="px-4 py-2">{{ $j->guru->name }}</td>
                        <td class="px-4 py-2">{{ $j->mata_pelajaran }}</td>
                        <td class="px-4 py-2">{{ \Carbon\Carbon::parse($j->tanggal)->format('d/m/Y') }}</td>
                        <td class="px-4 py-2">{{ $j->jam_mulai }} - {{ $j->jam_selesai }}</td>
                        <td class="px-4 py-2">{{ $j->tempat ?? '-' }}</td>
                        <td class="px-4 py-2">
                            <div class="text-sm">
                                <span class="font-bold {{ $j->isPenuh() ? 'text-red-600' : 'text-green-600' }}">
                                    {{ $j->terisi }}/{{ $j->kuota }}
                                </span>
                                <div class="w-full bg-gray-200 rounded-full h-1.5 mt-1">
                                    <div class="bg-blue-600 h-1.5 rounded-full" style="width: {{ ($j->terisi / $j->kuota) * 100 }}%"></div>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-2">
                            @if($j->isPenuh())
                                <button disabled class="bg-gray-400 text-white px-3 py-1 rounded text-sm cursor-not-allowed">
                                    Penuh
                                </button>
                            @else
                                <form action="{{ route('jadwal.pesan', $j->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="bg-green-500 text-white px-3 py-1 rounded text-sm hover:bg-green-600">
                                        Daftar ({{ $j->sisaKuota() }})
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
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
                <div class="text-sm text-gray-600">Guru: {{ $j->guru->name }}</div>
                <div class="text-sm text-gray-600">Tempat: {{ $j->tempat ?? '-' }}</div>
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
                <div class="text-sm text-gray-600">{{ \Carbon\Carbon::parse($j->tanggal)->format('d/m/Y') }} | {{ $j->jam_mulai }} - {{ $j->jam_selesai }}</div>
                <div class="text-sm text-gray-600">Guru: {{ $j->guru->name }}</div>
            </div>
            @endforeach
        @endif
    </div>
</div>

<script>
    function openModal(modalId) {
        document.getElementById(modalId).classList.remove('hidden');
        document.getElementById(modalId).classList.add('flex');
    }
    
    function closeModal(modalId) {
        document.getElementById(modalId).classList.add('hidden');
        document.getElementById(modalId).classList.remove('flex');
    }
    
    document.getElementById('btnTotalLes').addEventListener('click', function() {
        openModal('modalTotalLes');
    });
    
    document.getElementById('btnJadwalHariIni').addEventListener('click', function() {
        openModal('modalJadwalHariIni');
    });
    
    document.getElementById('btnJadwalMendatang').addEventListener('click', function() {
        openModal('modalJadwalMendatang');
    });
    
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            document.querySelectorAll('[id^="modal"]').forEach(modal => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            });
        }
    });
</script>
@endsection