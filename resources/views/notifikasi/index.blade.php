@extends('layouts.app')

@section('title', 'Notifikasi')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">🔔 Notifikasi</h1>
    <form action="{{ route('notifikasi.baca-semua') }}" method="POST">
        @csrf
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            <i class="fas fa-check-double"></i> Baca Semua
        </button>
    </form>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    @forelse($notifikasi as $n)
    <div class="border-b hover:bg-gray-50 {{ !$n->dibaca ? 'bg-blue-50' : '' }}">
        <div class="p-4">
            <div class="flex justify-between items-start">
                <div class="flex-1">
                    <div class="flex items-center space-x-2 mb-1">
                        @if($n->tipe == 'success')
                            <i class="fas fa-check-circle text-green-500"></i>
                        @elseif($n->tipe == 'warning')
                            <i class="fas fa-exclamation-triangle text-yellow-500"></i>
                        @elseif($n->tipe == 'danger')
                            <i class="fas fa-times-circle text-red-500"></i>
                        @else
                            <i class="fas fa-info-circle text-blue-500"></i>
                        @endif
                        <h3 class="font-semibold text-gray-800">{{ $n->judul }}</h3>
                        @if(!$n->dibaca)
                            <span class="bg-red-500 text-white text-xs px-2 py-1 rounded">Baru</span>
                        @endif
                    </div>
                    <p class="text-gray-600 mb-2">{{ $n->pesan }}</p>
                    <div class="text-sm text-gray-400">{{ $n->created_at->diffForHumans() }}</div>
                </div>
                <div class="flex space-x-2">
                    @if(!$n->dibaca)
                        <form action="{{ route('notifikasi.baca', $n->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="text-blue-600 hover:text-blue-800 text-sm">
                                <i class="fas fa-check"></i> Baca
                            </button>
                        </form>
                    @endif
                    <form action="{{ route('notifikasi.hapus', $n->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-800 text-sm" onclick="return confirm('Hapus notifikasi?')">
                            <i class="fas fa-trash"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="p-8 text-center text-gray-500">
        <i class="fas fa-bell-slash text-4xl mb-2"></i>
        <p>Belum ada notifikasi</p>
    </div>
    @endforelse
    
    <div class="px-4 py-3">
        {{ $notifikasi->links() }}
    </div>
</div>
@endsection