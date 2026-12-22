<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Beranda') — {{ $siteSetting->institution_name ?? 'Akademi Keperawatan Meratus Medika' }}</title>
    <meta name="description" content="@yield('meta_description', 'Portal resmi Akademi Keperawatan Meratus Medika — Pendidikan kesehatan modern, 6 program studi unggulan, 4 laboratorium terpadu, serta pusat jadwal pelatihan dan sertifikasi kompetensi.')">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-alabaster text-ink antialiased min-h-screen flex flex-col" x-data="{ mobileMenuOpen: false }" @keydown.escape.window="mobileMenuOpen = false">
    {{-- Sticky Top Navbar --}}
    <header class="sticky top-0 z-40 bg-alabaster/95 backdrop-blur-md border-b border-obsidian/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20 gap-3">
                {{-- Brand Identity --}}
                <a href="{{ route('home') }}" class="flex items-center gap-3 min-w-0 group">
                    <img
                        src="{{ asset('images/logo-meratus-medika.png') }}"
                        alt="Logo Akademi Keperawatan Meratus Medika"
                        class="h-11 w-11 rounded-lg object-cover border border-gold/40 bg-white shrink-0 shadow-xs"
                    >
                    <div class="min-w-0 leading-tight">
                        <span class="block font-editorial text-lg sm:text-xl font-bold tracking-wide text-obsidian truncate group-hover:text-obsidian-soft transition">
                            MERATUS MEDIKA
                        </span>
                        <span class="block text-[10px] sm:text-[11px] uppercase tracking-[0.2em] text-muted truncate">
                            Akademi Keperawatan
                        </span>
                    </div>
                </a>

                {{-- Desktop Navigation --}}
                <nav aria-label="Navigasi Utama" class="hidden lg:flex items-center gap-7 text-sm font-medium text-muted">
                    <a href="{{ route('home') }}"
                       class="py-1 hover:text-obsidian transition {{ request()->routeIs('home') ? 'nav-link-active' : '' }}"
                       @if(request()->routeIs('home')) aria-current="page" @endif>
                        Beranda
                    </a>
                    <a href="{{ route('profile') }}"
                       class="py-1 hover:text-obsidian transition {{ request()->routeIs('profile') ? 'nav-link-active' : '' }}"
                       @if(request()->routeIs('profile')) aria-current="page" @endif>
                        Profil
                    </a>
                    <a href="{{ route('programs.index') }}"
                       class="py-1 hover:text-obsidian transition {{ request()->routeIs('programs.*') ? 'nav-link-active' : '' }}"
                       @if(request()->routeIs('programs.*')) aria-current="page" @endif>
                        Program Studi
                    </a>
                    <a href="{{ route('facilities.index') }}"
                       class="py-1 hover:text-obsidian transition {{ request()->routeIs('facilities.*') ? 'nav-link-active' : '' }}"
                       @if(request()->routeIs('facilities.*')) aria-current="page" @endif>
                        Fasilitas
                    </a>
                    <a href="{{ route('trainings.index') }}"
                       class="py-1 hover:text-obsidian transition flex items-center gap-1.5 {{ request()->routeIs('trainings.*') ? 'nav-link-active' : '' }}"
                       @if(request()->routeIs('trainings.*')) aria-current="page" @endif>
                        <span>Pelatihan &amp; Sertifikasi</span>
                        <span class="inline-block w-1.5 h-1.5 rounded-full bg-mint" aria-hidden="true"></span>
                    </a>
                    <a href="{{ route('articles.index') }}"
                       class="py-1 hover:text-obsidian transition {{ request()->routeIs('articles.*', 'news.*', 'announcements.*') ? 'nav-link-active' : '' }}"
                       @if(request()->routeIs('articles.*', 'news.*', 'announcements.*')) aria-current="page" @endif>
                        Berita
                    </a>
                </nav>

                {{-- Desktop Actions --}}
                <div class="hidden lg:flex items-center gap-3 shrink-0">
                    <a href="{{ route('trainings.index') }}"
                       class="px-4 py-2 text-xs font-semibold tracking-wide uppercase rounded-full border border-gold text-obsidian hover:bg-gold/15 transition">
                        Jadwal Pelatihan
                    </a>
                    @auth
                        <a href="{{ route('admin.dashboard') }}"
                           class="px-5 py-2.5 text-xs font-semibold tracking-wide uppercase rounded-full bg-obsidian text-alabaster hover:bg-obsidian-soft transition shadow-xs">
                            Dashboard Admin
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="px-5 py-2.5 text-xs font-semibold tracking-wide uppercase rounded-full bg-obsidian text-alabaster hover:bg-obsidian-soft transition shadow-xs">
                            Portal Admin
                        </a>
                    @endauth
                </div>

                {{-- Mobile Hamburger Trigger (360px friendly) --}}
                <button
                    type="button"
                    @click="mobileMenuOpen = !mobileMenuOpen"
                    :aria-expanded="mobileMenuOpen.toString()"
                    aria-controls="mobile-nav-drawer"
                    aria-label="Buka menu navigasi"
                    class="lg:hidden inline-flex items-center justify-center p-2.5 rounded-xl border border-obsidian/15 bg-white text-obsidian hover:bg-gold-soft/40 transition shrink-0"
                >
                    <svg x-show="!mobileMenuOpen" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                    <svg x-show="mobileMenuOpen" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        {{-- Mobile Navigation Drawer --}}
        <div
            id="mobile-nav-drawer"
            x-show="mobileMenuOpen"
            x-cloak
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-2"
            class="lg:hidden border-t border-obsidian/10 bg-white shadow-xl"
        >
            <nav aria-label="Navigasi Mobile" class="px-4 py-4 space-y-1">
                @php
                    $mobileLinks = [
                        ['label' => 'Beranda', 'route' => 'home', 'match' => 'home'],
                        ['label' => 'Profil & Visi-Misi', 'route' => 'profile', 'match' => 'profile'],
                        ['label' => 'Program Studi (6 Prodi)', 'route' => 'programs.index', 'match' => 'programs.*'],
                        ['label' => 'Fasilitas Laboratorium', 'route' => 'facilities.index', 'match' => 'facilities.*'],
                        ['label' => 'Pelatihan & Sertifikasi', 'route' => 'trainings.index', 'match' => 'trainings.*'],
                        ['label' => 'Berita & Pengumuman', 'route' => 'articles.index', 'match' => 'articles.*'],
                    ];
                @endphp
                @foreach($mobileLinks as $item)
                    <a href="{{ route($item['route']) }}"
                       @click="mobileMenuOpen = false"
                       class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs($item['match']) ? 'bg-obsidian text-alabaster' : 'text-ink hover:bg-alabaster' }}"
                       @if(request()->routeIs($item['match'])) aria-current="page" @endif>
                        <span>{{ $item['label'] }}</span>
                        @if($item['route'] === 'trainings.index')
                            <span class="text-[10px] font-semibold uppercase tracking-wider px-2 py-0.5 rounded-full bg-mint text-white">Unggulan</span>
                        @endif
                    </a>
                @endforeach

                <div class="pt-3 mt-3 border-t border-obsidian/10 flex flex-col gap-2">
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="w-full text-center px-4 py-2.5 rounded-xl bg-obsidian text-alabaster text-sm font-semibold">
                            Buka Dashboard Admin
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="w-full text-center px-4 py-2.5 rounded-xl bg-obsidian text-alabaster text-sm font-semibold">
                            Masuk Portal Admin
                        </a>
                    @endauth
                </div>
            </nav>
        </div>
    </header>

    {{-- Main Page Content --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Luxury Minimal Footer --}}
    <footer class="bg-obsidian text-alabaster/90 mt-20 border-t border-gold/30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-16">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
                <div class="lg:col-span-2 space-y-4">
                    <div class="flex items-center gap-3">
                        <img
                            src="{{ asset('images/logo-meratus-medika.png') }}"
                            alt="Logo Meratus Medika"
                            class="h-12 w-12 rounded-lg object-cover bg-white p-0.5 border border-gold/50"
                        >
                        <div>
                            <p class="font-editorial text-2xl font-semibold tracking-wide text-white">MERATUS MEDIKA</p>
                            <p class="text-[11px] uppercase tracking-[0.22em] text-gold">Akademi Keperawatan</p>
                        </div>
                    </div>
                    <p class="text-sm text-alabaster/75 max-w-md leading-relaxed">
                        {{ $siteSetting->tagline ?? 'Excellence in Modern Healthcare & Clinical Mastery' }}. Mencetak tenaga kesehatan generasi baru yang tangguh secara klinis, adaptif secara digital, dan bersertifikasi nasional.
                    </p>
                    <div class="inline-flex items-center gap-2 text-xs text-gold/90 bg-white/5 border border-gold/25 rounded-full px-3.5 py-1.5">
                        <span class="w-2 h-2 rounded-full bg-mint"></span>
                        <span>{{ $siteSetting->operating_hours ?? 'Senin - Jumat, 08.00 - 16.30 WITA' }}</span>
                    </div>
                </div>

                <div>
                    <h3 class="font-editorial text-lg font-semibold text-white mb-4">Navigasi Portal</h3>
                    <ul class="space-y-2.5 text-sm text-alabaster/75">
                        <li><a href="{{ route('profile') }}" class="hover:text-gold transition">Profil &amp; Visi-Misi</a></li>
                        <li><a href="{{ route('programs.index') }}" class="hover:text-gold transition">6 Program Studi</a></li>
                        <li><a href="{{ route('facilities.index') }}" class="hover:text-gold transition">4 Laboratorium Terpadu</a></li>
                        <li><a href="{{ route('trainings.index') }}" class="hover:text-gold transition">Jadwal Pelatihan &amp; Sertifikasi</a></li>
                        <li><a href="{{ route('news.index') }}" class="hover:text-gold transition">Berita Kampus</a></li>
                        <li><a href="{{ route('announcements.index') }}" class="hover:text-gold transition">Pengumuman Akademik</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="font-editorial text-lg font-semibold text-white mb-4">Kontak Kampus</h3>
                    <ul class="space-y-3 text-sm text-alabaster/75">
                        <li class="leading-relaxed">
                            <span class="block text-[11px] uppercase tracking-wider text-gold mb-0.5">Alamat</span>
                            {{ $siteSetting->address ?? 'Jl. Kesehatan Meratus Raya No. 88, Banjarmasin, Kalimantan Selatan' }}
                        </li>
                        <li>
                            <span class="block text-[11px] uppercase tracking-wider text-gold mb-0.5">Telepon &amp; WhatsApp</span>
                            {{ $siteSetting->phone ?? '(0511) 327-8890' }}
                        </li>
                        <li>
                            <span class="block text-[11px] uppercase tracking-wider text-gold mb-0.5">Email Resmi</span>
                            {{ $siteSetting->email ?? 'info@meratusmedika.ac.id' }}
                        </li>
                    </ul>
                </div>
            </div>

            <div class="mt-12 pt-6 border-t border-white/10 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-alabaster/60">
                <p>&copy; {{ date('Y') }} {{ $siteSetting->institution_name ?? 'Akademi Keperawatan Meratus Medika' }}. Seluruh hak cipta dilindungi.</p>
                <p>Portal Resmi Institusi &bull; Dikembangkan dengan Laravel 13, Tailwind CSS &amp; Alpine.js</p>
            </div>
        </div>
    </footer>
</body>
</html>
