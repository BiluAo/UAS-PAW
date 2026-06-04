@extends('layouts.app')

@section('title', 'Manajemen Jadwal')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">📋 Manajemen Jadwal</h1>
    @if(auth()->user()->isGuru() || auth()->user()->isAdmin())
    <a href="{{ route('jadwal.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
        <i class="fas fa-plus"></i> Tambah Jadwal
    </a>
    @endif
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-3 text-left">No</th>
                    <th class="px-4 py-3 text-left">Guru</th>
                    <th class="px-4 py-3 text-left">Siswa Terdaftar</th>
                    <th class="px-4 py-3 text-left">Mata Pelajaran</th>
                    <th class="px-4 py-3 text-left">Tanggal</th>
                    <th class="px-4 py-3 text-left">Jam</th>
                    <th class="px-4 py-3 text-left">Status</th>
                    <th class="px-4 py-3 text-left">Kuota</th>
                    <th class="px-4 py-3 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($jadwal as $index => $j)
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-4 py-3">{{ $jadwal->firstItem() + $index }}</td>
                    <td class="px-4 py-3">{{ $j->guru->name ?? '-' }}</td>
                    
                    <!-- KOLOM SISWA TERDAFTAR (MULTIPLE) -->
                    <td class="px-4 py-3">
                        @if($j->mahasiswas && $j->mahasiswas->count() > 0)
                            <div class="text-sm">
                                <span class="font-bold text-blue-600">{{ $j->mahasiswas->count() }} siswa</span>
                                <div class="text-xs text-gray-500 mt-1 max-w-[200px]">
                                    @foreach($j->mahasiswas->take(3) as $siswa)
                                        <div class="truncate">
                                            👨‍🎓 {{ $siswa->name }}
                                        </div>
                                    @endforeach
                                    @if($j->mahasiswas->count() > 3)
                                        <div class="text-blue-500 mt-1">
                                            +{{ $j->mahasiswas->count() - 3 }} siswa lainnya
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @else
                            <span class="text-gray-400 text-sm">Belum ada siswa</span>
                        @endif
                    </td>
                    
                    <td class="px-4 py-3">{{ $j->mata_pelajaran }}</td>
                    <td class="px-4 py-3">{{ \Carbon\Carbon::parse($j->tanggal)->format('d/m/Y') }}</td>
                    <td class="px-4 py-3">{{ $j->jam_mulai }} - {{ $j->jam_selesai }}</td>
                    
                    <td class="px-4 py-3">
                        <span class="px-2 py-1 rounded text-xs 
                            @if($j->status == 'tersedia') bg-green-100 text-green-800
                            @elseif($j->status == 'dipesan') bg-blue-100 text-blue-800
                            @elseif($j->status == 'selesai') bg-gray-100 text-gray-800
                            @else bg-red-100 text-red-800
                            @endif">
                            {{ $j->status }}
                        </span>
                    </td>
                    
                    <!-- KOLOM KUOTA DENGAN PROGRESS BAR -->
                    <td class="px-4 py-3">
                        @if($j->kuota)
                            <div class="text-sm min-w-[120px]">
                                <div class="flex justify-between mb-1">
                                    <span class="font-bold {{ $j->isPenuh() ? 'text-red-600' : 'text-green-600' }}">
                                        {{ $j->terisi }}/{{ $j->kuota }}
                                    </span>
                                    <span class="text-xs text-gray-500">{{ round(($j->terisi / $j->kuota) * 100) }}%</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    <div class="bg-blue-600 h-2 rounded-full" style="width: {{ ($j->terisi / $j->kuota) * 100 }}%"></div>
                                </div>
                                @if($j->isPenuh())
                                    <span class="text-xs text-red-500 font-bold mt-1 block">⚠️ Kelas Penuh!</span>
                                @else
                                    <span class="text-xs text-gray-500 mt-1 block">💺 Sisa: {{ $j->sisaKuota() }} kursi</span>
                                @endif
                            </div>
                        @else
                            <span class="text-gray-400 text-sm">-</span>
                        @endif
                    </td>
                    
                    <td class="px-4 py-3">
                        <div class="flex flex-wrap gap-2">
                            <!-- TOMBOL PESAN UNTUK MAHASISWA -->
                            @if(auth()->user()->isMahasiswa() && $j->status == 'tersedia')
                                @php
                                    $sudahTerdaftar = $j->mahasiswas && $j->mahasiswas->contains('id', auth()->id());
                                @endphp
                                
                                @if($sudahTerdaftar)
                                    <button disabled class="bg-gray-400 text-white px-3 py-1 rounded text-sm cursor-not-allowed" title="Sudah terdaftar">
                                        ✅ Terdaftar
                                    </button>
                                @elseif($j->isPenuh())
                                    <button disabled class="bg-gray-400 text-white px-3 py-1 rounded text-sm cursor-not-allowed" title="Kelas penuh">
                                        ❌ Penuh
                                    </button>
                                @else
                                    <form action="{{ route('jadwal.pesan', $j->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="bg-green-500 text-white px-3 py-1 rounded text-sm hover:bg-green-600 transition">
                                            ✅ Daftar ({{ $j->sisaKuota() }})
                                        </button>
                                    </form>
                                @endif
                            @endif

                            <!-- TOMBOL EDIT UNTUK GURU/ADMIN -->
                            @if((auth()->user()->isGuru() && $j->guru_id == auth()->id()) || auth()->user()->isAdmin())
                                @if($j->status != 'dipesan')
                                    <a href="{{ route('jadwal.edit', $j->id) }}" class="bg-yellow-500 text-white px-3 py-1 rounded text-sm hover:bg-yellow-600">
                                        ✏️ Edit
                                    </a>
                                @endif
                                @if(auth()->user()->isAdmin())
                                    <form action="{{ route('jadwal.destroy', $j->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600" onclick="return confirm('Hapus jadwal ini?')">
                                            🗑️ Hapus
                                        </button>
                                    </form>
                                @endif
                            @endif

                            <!-- TOMBOL SELESAI UNTUK GURU -->
                            @if((auth()->user()->isGuru() && $j->guru_id == auth()->id() && $j->status == 'dipesan'))
                                <form action="{{ route('jadwal.selesai', $j->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="bg-blue-500 text-white px-3 py-1 rounded text-sm hover:bg-blue-600">
                                        ✅ Selesai
                                    </button>
                                </form>
                            @endif

                            <!-- TOMBOL BATAL UNTUK MAHASISWA (jika sudah terdaftar) -->
                            @if(auth()->user()->isMahasiswa() && $j->mahasiswas && $j->mahasiswas->contains('id', auth()->id()) && $j->status != 'selesai')
                                <form action="{{ route('jadwal.batal', $j->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600" onclick="return confirm('Batalkan pendaftaran?')">
                                        ❌ Batal
                                    </button>
                                </form>
                            @endif
                            
                            <!-- TOMBOL BATAL UNTUK GURU -->
                            @if((auth()->user()->isGuru() && $j->guru_id == auth()->id()) && $j->status == 'tersedia')
                                <form action="{{ route('jadwal.batal', $j->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600" onclick="return confirm('Batalkan kelas ini?')">
                                        ❌ Batal Kelas
                                    </button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="px-4 py-8 text-center text-gray-500">
                        <i class="fas fa-calendar-times text-4xl mb-2 block"></i>
                        Belum ada data jadwal.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-4 py-3">
        {{ $jadwal->links() }}
    </div>
</div>
@endsection