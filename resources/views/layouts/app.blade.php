<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') | {{ config('app.name', 'Magangin') }}</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Tailwind CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body {
            font-family: 'Poppins', 'Inter', sans-serif;
            background-color: #F8FAFC;
        }
    </style>
</head>
<body class="h-screen flex overflow-hidden">

    <!-- Mobile Sidebar Backdrop -->
    <div id="sidebar-backdrop" class="fixed inset-0 z-20 bg-slate-900/50 backdrop-blur-sm hidden lg:hidden" onclick="toggleSidebar()"></div>

    <!-- Left Sidebar -->
    <aside id="main-sidebar" class="fixed inset-y-0 left-0 z-30 w-64 bg-slate-900 text-white flex flex-col transform -translate-x-full lg:translate-x-0 lg:static transition-transform duration-300 ease-in-out">
        <!-- Brand Header -->
        <div class="h-16 flex items-center px-6 border-b border-slate-800 bg-slate-950">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-primary flex items-center justify-center shadow-lg shadow-blue-500/30">
                    <i class="fa-solid fa-graduation-cap text-lg text-white"></i>
                </div>
                <div>
                    <h1 class="text-lg font-bold tracking-tight text-white leading-none">Magangin</h1>
                    <span class="text-xs text-slate-500 font-medium">Monitoring PKL</span>
                </div>
            </div>
        </div>

        <!-- Navigation Menu -->
        <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
            @php
                $role = Auth::user()->role;
                $route = Route::currentRouteName();
            @endphp

            @if($role === 'admin')
                <!-- ADMIN MENU -->
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all {{ $route === 'admin.dashboard' ? 'bg-primary text-white font-medium shadow-md shadow-blue-500/20' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                    <i class="fa-solid fa-chart-pie w-5 text-center"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('admin.kelas.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all {{ str_contains($route, 'admin.kelas') ? 'bg-primary text-white font-medium shadow-md shadow-blue-500/20' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                    <i class="fa-solid fa-chalkboard-user w-5 text-center"></i>
                    <span>Kelola Kelas</span>
                </a>
                <a href="{{ route('admin.periode.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all {{ str_contains($route, 'admin.periode') ? 'bg-primary text-white font-medium shadow-md shadow-blue-500/20' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                    <i class="fa-solid fa-calendar-days w-5 text-center"></i>
                    <span>Kelola Periode</span>
                </a>
                <a href="{{ route('admin.lokasi.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all {{ str_contains($route, 'admin.lokasi') ? 'bg-primary text-white font-medium shadow-md shadow-blue-500/20' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                    <i class="fa-solid fa-location-dot w-5 text-center"></i>
                    <span>Kelola Lokasi</span>
                </a>
                <a href="{{ route('admin.guru.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all {{ str_contains($route, 'admin.guru') ? 'bg-primary text-white font-medium shadow-md shadow-blue-500/20' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                    <i class="fa-solid fa-user-tie w-5 text-center"></i>
                    <span>Kelola Guru</span>
                </a>
                <a href="{{ route('admin.industri.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all {{ str_contains($route, 'admin.industri') ? 'bg-primary text-white font-medium shadow-md shadow-blue-500/20' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                    <i class="fa-solid fa-building w-5 text-center"></i>
                    <span>Kelola Industri</span>
                </a>
                <a href="{{ route('admin.siswa.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all {{ str_contains($route, 'admin.siswa') ? 'bg-primary text-white font-medium shadow-md shadow-blue-500/20' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                    <i class="fa-solid fa-user-graduate w-5 text-center"></i>
                    <span>Kelola Siswa</span>
                </a>
                <a href="{{ route('admin.assignments.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all {{ str_contains($route, 'admin.assignments') ? 'bg-primary text-white font-medium shadow-md shadow-blue-500/20' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                    <i class="fa-solid fa-link w-5 text-center"></i>
                    <span>Mapping & Jadwal</span>
                </a>
            @elseif($role === 'guru')
                <!-- GURU MENU -->
                <a href="{{ route('guru.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all {{ $route === 'guru.dashboard' ? 'bg-primary text-white font-medium shadow-md shadow-blue-500/20' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                    <i class="fa-solid fa-chart-pie w-5 text-center"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('guru.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all {{ str_contains($route, 'guru.kelas') || str_contains($route, 'guru.siswa') ? 'bg-primary text-white font-medium shadow-md shadow-blue-500/20' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                    <i class="fa-solid fa-screen-users w-5 text-center"></i>
                    <span>Kelas Binaan</span>
                </a>
                <a href="{{ route('guru.profil') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all {{ $route === 'guru.profil' ? 'bg-primary text-white font-medium shadow-md shadow-blue-500/20' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                    <i class="fa-solid fa-user w-5 text-center"></i>
                    <span>Profil Saya</span>
                </a>
            @elseif($role === 'industri')
                <!-- INDUSTRI MENU -->
                <a href="{{ route('industri.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all {{ $route === 'industri.dashboard' ? 'bg-primary text-white font-medium shadow-md shadow-blue-500/20' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                    <i class="fa-solid fa-chart-pie w-5 text-center"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('industri.profil') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all {{ $route === 'industri.profil' ? 'bg-primary text-white font-medium shadow-md shadow-blue-500/20' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                    <i class="fa-solid fa-user-tie w-5 text-center"></i>
                    <span>Profil Pembimbing</span>
                </a>
            @elseif($role === 'siswa')
                <!-- SISWA MENU -->
                <a href="{{ route('siswa.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all {{ $route === 'siswa.dashboard' ? 'bg-primary text-white font-medium shadow-md shadow-blue-500/20' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                    <i class="fa-solid fa-house w-5 text-center"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('siswa.jurnal.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all {{ str_contains($route, 'siswa.jurnal') ? 'bg-primary text-white font-medium shadow-md shadow-blue-500/20' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                    <i class="fa-solid fa-book w-5 text-center"></i>
                    <span>Jurnal Harian</span>
                </a>
                <a href="{{ route('siswa.izin.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all {{ str_contains($route, 'siswa.izin') ? 'bg-primary text-white font-medium shadow-md shadow-blue-500/20' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                    <i class="fa-solid fa-envelope-open-text w-5 text-center"></i>
                    <span>Ajukan Izin</span>
                </a>
                <a href="{{ route('siswa.profil') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all {{ $route === 'siswa.profil' ? 'bg-primary text-white font-medium shadow-md shadow-blue-500/20' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                    <i class="fa-solid fa-circle-user w-5 text-center"></i>
                    <span>Profil & Kontak</span>
                </a>
            @endif
        </nav>

        <!-- Sidebar Footer -->
        <div class="p-4 border-t border-slate-800 bg-slate-950/50">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-full bg-slate-800 flex items-center justify-center text-primary font-bold">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
                <div class="overflow-hidden">
                    <h4 class="text-sm font-semibold truncate">{{ Auth::user()->name }}</h4>
                    <span class="text-xs text-slate-500 uppercase font-bold tracking-wider">{{ $role }}</span>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-danger hover:text-white text-slate-300 font-medium transition-all text-sm">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Right Area Container -->
    <div class="flex-1 flex flex-col overflow-hidden">
        
        <!-- Top Navbar -->
        <header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-6 z-10">
            <!-- Mobile Toggle Button & Title -->
            <div class="flex items-center gap-4">
                <button class="text-slate-500 hover:text-slate-700 focus:outline-none lg:hidden" onclick="toggleSidebar()">
                    <i class="fa-solid fa-bars text-xl"></i>
                </button>
                <h2 class="text-lg font-semibold text-slate-800 hidden sm:block">@yield('page-title', 'Dashboard')</h2>
            </div>

            <!-- Navbar Actions -->
            <div class="flex items-center gap-4">
                <!-- App Tagline -->
                <span class="text-xs text-slate-400 italic hidden md:inline-block">Monitoring PKL Jadi Lebih Mudah</span>

                <!-- Notifications Badge (Static layout for design) -->
                <div class="relative">
                    <button class="w-10 h-10 rounded-full bg-slate-50 border border-slate-200 flex items-center justify-center text-slate-500 hover:bg-slate-100 transition-all">
                        <i class="fa-regular fa-bell text-lg"></i>
                    </button>
                    <span class="absolute top-1.5 right-1.5 w-2.5 h-2.5 bg-danger border-2 border-white rounded-full"></span>
                </div>

                <!-- Vertical Divider -->
                <div class="h-6 w-px bg-slate-200"></div>

                <!-- User Info Badge -->
                <div class="flex items-center gap-2">
                    <div class="text-right hidden sm:block">
                        <p class="text-sm font-semibold text-slate-800 leading-none">{{ Auth::user()->name }}</p>
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">{{ $role }}</span>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Body Scroll Container -->
        <main class="flex-1 overflow-y-auto p-6 bg-slate-50">
            @if(session('success'))
                <div class="mb-6 p-4 bg-emerald-50 border-l-4 border-emerald-500 rounded-r-xl flex items-center justify-between animate-fade-in shadow-sm">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-circle-check text-emerald-500 text-lg"></i>
                        <span class="text-sm text-emerald-800 font-medium">{{ session('success') }}</span>
                    </div>
                    <button class="text-emerald-400 hover:text-emerald-600 focus:outline-none" onclick="this.parentElement.remove()">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 p-4 bg-rose-50 border-l-4 border-rose-500 rounded-r-xl flex items-center justify-between animate-fade-in shadow-sm">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-circle-xmark text-rose-500 text-lg"></i>
                        <span class="text-sm text-rose-800 font-medium">{{ session('error') }}</span>
                    </div>
                    <button class="text-rose-400 hover:text-rose-600 focus:outline-none" onclick="this.parentElement.remove()">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <!-- Sidebar Script -->
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('main-sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            
            if (sidebar.classList.contains('-translate-x-full')) {
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('hidden');
            } else {
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('hidden');
            }
        }
    </script>
</body>
</html>
