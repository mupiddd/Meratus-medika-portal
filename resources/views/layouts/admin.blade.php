<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — Admin Meratus Medika</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-alabaster text-ink antialiased min-h-screen" x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false">
    <div class="min-h-screen flex">
        {{-- Mobile Sidebar Backdrop --}}
        <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" class="fixed inset-0 z-40 bg-obsidian/60 backdrop-blur-xs lg:hidden"></div>

        {{-- Sidebar --}}
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
               class="fixed inset-y-0 left-0 z-50 w-68 bg-obsidian text-alabaster flex flex-col transition-transform duration-200 lg:static lg:shrink-0 border-r border-gold/20">
            <div class="p-5 border-b border-white/10 flex items-center justify-between gap-3">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 min-w-0">
                    <img src="{{ asset('images/logo-meratus-medika.png') }}" alt="Logo Meratus Medika" class="w-10 h-10 rounded-lg bg-white p-0.5 shrink-0">
                    <div class="min-w-0">
                        <p class="font-editorial text-lg font-bold tracking-wide text-white truncate">MERATUS MEDIKA</p>
                        <span class="inline-block text-[10px] font-semibold uppercase tracking-widest px-2 py-0.5 rounded-full {{ auth()->user()->isAdmin() ? 'bg-gold/20 text-gold' : 'bg-mint/20 text-mint' }}">
                            {{ auth()->user()->isAdmin() ? 'Administrator' : 'Editor Konten' }}
                        </span>
                    </div>
                </a>
                <button type="button" @click="sidebarOpen = false" class="lg:hidden p-1.5 rounded-lg text-alabaster/70 hover:text-white" aria-label="Tutup sidebar">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <nav aria-label="Menu Admin" class="flex-1 px-3 py-5 space-y-1 overflow-y-auto text-sm">
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.dashboard') ? 'bg-white/10 text-gold font-semibold border-l-2 border-gold' : 'text-alabaster/80 hover:bg-white/5 hover:text-white' }}">
                    <span>Dashboard</span>
                </a>

                <p class="px-3.5 pt-4 pb-1 text-[10px] font-semibold uppercase tracking-[0.2em] text-alabaster/45">Konten &amp; Modul Khusus</p>
                <a href="{{ route('admin.trainings.index') }}"
                   class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.trainings.*') ? 'bg-white/10 text-gold font-semibold border-l-2 border-gold' : 'text-alabaster/80 hover:bg-white/5 hover:text-white' }}">
                    <span>Pelatihan &amp; Sertifikasi</span>
                    <span class="w-2 h-2 rounded-full bg-mint"></span>
                </a>
                <a href="{{ route('admin.articles.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.articles.*') ? 'bg-white/10 text-gold font-semibold border-l-2 border-gold' : 'text-alabaster/80 hover:bg-white/5 hover:text-white' }}">
                    <span>Berita &amp; Pengumuman</span>
                </a>

                @if(auth()->user()->isAdmin())
                    <p class="px-3.5 pt-4 pb-1 text-[10px] font-semibold uppercase tracking-[0.2em] text-alabaster/45">Data Master (Admin)</p>
                    <a href="{{ route('admin.study-programs.index') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.study-programs.*') ? 'bg-white/10 text-gold font-semibold border-l-2 border-gold' : 'text-alabaster/80 hover:bg-white/5 hover:text-white' }}">
                        <span>Program Studi</span>
                    </a>
                    <a href="{{ route('admin.facilities.index') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.facilities.*') ? 'bg-white/10 text-gold font-semibold border-l-2 border-gold' : 'text-alabaster/80 hover:bg-white/5 hover:text-white' }}">
                        <span>Fasilitas Laboratorium</span>
                    </a>
                    <a href="{{ route('admin.settings.edit') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.settings.*') ? 'bg-white/10 text-gold font-semibold border-l-2 border-gold' : 'text-alabaster/80 hover:bg-white/5 hover:text-white' }}">
                        <span>Profil &amp; Visi-Misi</span>
                    </a>
                    <a href="{{ route('admin.users.index') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.users.*') ? 'bg-white/10 text-gold font-semibold border-l-2 border-gold' : 'text-alabaster/80 hover:bg-white/5 hover:text-white' }}">
                        <span>Manajemen Pengguna</span>
                    </a>
                @endif
            </nav>

            <div class="p-4 border-t border-white/10 space-y-2.5">
                <div class="text-xs">
                    <p class="font-semibold text-white truncate">{{ auth()->user()->name }}</p>
                    <p class="text-alabaster/60 truncate">{{ auth()->user()->email }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full py-2 rounded-xl bg-white/10 hover:bg-rose-600/80 text-xs font-semibold text-alabaster transition">
                        Keluar (Logout)
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main Content Area --}}
        <div class="flex-1 flex flex-col min-w-0">
            <header class="sticky top-0 z-30 h-16 bg-white/95 backdrop-blur border-b border-obsidian/10 px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button" @click="sidebarOpen = true" class="lg:hidden p-2 rounded-xl border border-obsidian/15 text-obsidian" aria-label="Buka menu admin">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg>
                    </button>
                    <h1 class="font-editorial text-xl sm:text-2xl font-semibold text-obsidian truncate">@yield('page_title', 'Dashboard')</h1>
                </div>

                <a href="{{ route('home') }}" target="_blank" class="px-3.5 py-1.5 rounded-full border border-gold/60 text-xs font-semibold text-obsidian hover:bg-gold-soft/40 transition shrink-0">
                    Lihat Website &nearr;
                </a>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto">
                @if(session('success'))
                    <div class="mb-6 p-4 rounded-2xl bg-mint-soft border border-mint/30 text-sm text-obsidian font-medium">
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-sm text-rose-700 font-medium">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
