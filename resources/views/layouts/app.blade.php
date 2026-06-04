<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Jadwal Les')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <nav class="bg-blue-600 text-white shadow-lg">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-3">
                <div class="flex items-center space-x-4">
                    <a href="{{ route('dashboard') }}" class="text-xl font-bold">📚 Jadwal Les</a>
                    <div class="hidden md:flex space-x-4">
                        <a href="{{ route('dashboard') }}" class="hover:bg-blue-700 px-3 py-2 rounded">Dashboard</a>
                        <a href="{{ route('jadwal.index') }}" class="hover:bg-blue-700 px-3 py-2 rounded">Jadwal</a>
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('users.index') }}" class="hover:bg-blue-700 px-3 py-2 rounded">Kelola User</a>
                        @endif
                        @if(auth()->user()->isGuru())
                            <a href="{{ route('jadwal.create') }}" class="hover:bg-blue-700 px-3 py-2 rounded">Buat Jadwal</a>
                        @endif
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('notifikasi.index') }}" class="relative hover:bg-blue-700 px-3 py-2 rounded">
                        <i class="fas fa-bell"></i>
                        @if(($notifikasiBelumDibaca ?? 0) > 0)
                            <span class="absolute -top-1 -right-1 bg-red-500 text-xs rounded-full px-1">{{ $notifikasiBelumDibaca }}</span>
                        @endif
                    </a>
                    <div class="relative group">
                        <button class="flex items-center space-x-2 hover:bg-blue-700 px-3 py-2 rounded">
                            <i class="fas fa-user"></i>
                            <span>{{ auth()->user()->name }}</span>
                            <i class="fas fa-chevron-down text-xs"></i>
                        </button>
                        <div class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg hidden group-hover:block z-50">
                            <div class="py-1">
                                <div class="px-4 py-2 text-sm text-gray-700 border-b">
                                    <div>{{ auth()->user()->name }}</div>
                                    <div class="text-xs text-gray-500">
                                        @if(auth()->user()->isAdmin())
                                            Admin
                                        @elseif(auth()->user()->isGuru())
                                            Guru
                                        @else
                                            Siswa
                                        @endif
                                    </div>
                                </div>
                                <!-- LINK PROFIL -->
                                <a href="{{ route('profile.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-user-circle mr-2"></i> Profil Saya
                                </a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100">
                                        <i class="fas fa-sign-out-alt mr-2"></i> Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <main class="container mx-auto px-4 py-8">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif
        
        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif
        
        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        
        @yield('content')
    </main>
</body>
</html>