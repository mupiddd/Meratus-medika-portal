@extends('layouts.public')

@section('title', 'Beranda')

@section('content')
    {{-- 1. HERO SECTION (Editorial Luxury meets Fresh Gen-Z Healthcare) --}}
    <section class="relative overflow-hidden bg-alabaster pt-10 pb-16 sm:pt-14 sm:pb-24">
        <div class="absolute inset-x-0 top-0 h-64 bg-gradient-to-b from-gold-soft/40 to-transparent pointer-events-none" aria-hidden="true"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                <div class="lg:col-span-7 space-y-6">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white border border-gold/40 shadow-2xs">
                        <span class="w-2 h-2 rounded-full bg-mint"></span>
                        <span class="text-[11px] font-semibold uppercase tracking-[0.16em] text-obsidian">
                            Akademi Keperawatan Meratus Medika &bull; Terakreditasi
                        </span>
                    </div>

                    <h1 class="font-editorial text-4xl sm:text-5xl lg:text-6xl font-semibold text-obsidian leading-[1.08] tracking-tight">
                        Mencetak Tenaga Kesehatan
                        <span class="italic text-gold">Unggul, Modern</span>
                        &amp; Berkelas Global
                    </h1>

                    <p class="text-base sm:text-lg text-muted leading-relaxed max-w-2xl">
                        Kampus kesehatan pilihan generasi baru dengan 6 program studi vokasi &amp; sarjana terapan, 4 laboratorium simulasi klinis mutakhir, serta pusat <strong class="font-semibold text-obsidian">Pelatihan &amp; Sertifikasi Kompetensi</strong> berstandar nasional.
                    </p>

                    <div class="flex flex-col sm:flex-row gap-3.5 pt-2">
                        <a href="{{ route('trainings.index') }}"
                           class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-full bg-obsidian text-alabaster text-sm font-semibold hover:bg-obsidian-soft transition shadow-md">
                            <span>Jelajahi Pelatihan &amp; Sertifikasi</span>
                            <svg class="w-4 h-4 text-gold" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                            </svg>
                        </a>
                        <a href="{{ route('programs.index') }}"
                           class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-full bg-white border border-obsidian/20 text-obsidian text-sm font-semibold hover:border-gold hover:bg-gold-soft/30 transition">
                            Lihat 6 Program Studi
                        </a>
                    </div>

                    {{-- Glassmorphic Stats Bar --}}
                    <div class="grid grid-cols-3 gap-3 sm:gap-4 pt-4 max-w-xl">
                        <div class="rounded-2xl bg-white/85 backdrop-blur border border-obsidian/10 p-3.5 sm:p-4 shadow-2xs">
                            <p class="font-editorial text-2xl sm:text-3xl font-bold text-obsidian">{{ $stats['programs'] }}</p>
                            <p class="text-[11px] sm:text-xs text-muted font-medium mt-0.5">Program Studi</p>
                        </div>
                        <div class="rounded-2xl bg-white/85 backdrop-blur border border-obsidian/10 p-3.5 sm:p-4 shadow-2xs">
                            <p class="font-editorial text-2xl sm:text-3xl font-bold text-obsidian">{{ $stats['facilities'] }}</p>
                            <p class="text-[11px] sm:text-xs text-muted font-medium mt-0.5">Lab Terpadu</p>
                        </div>
                        <div class="rounded-2xl bg-mint-soft/80 backdrop-blur border border-mint/25 p-3.5 sm:p-4 shadow-2xs">
                            <p class="font-editorial text-2xl sm:text-3xl font-bold text-obsidian">{{ $stats['open_trainings'] }}+</p>
                            <p class="text-[11px] sm:text-xs text-obsidian/80 font-medium mt-0.5">Jadwal Aktif</p>
                        </div>
                    </div>
                </div>

                {{-- Hero Editorial Photo Frame --}}
                <div class="lg:col-span-5">
                    <div class="relative rounded-3xl overflow-hidden border border-gold/40 bg-obsidian shadow-2xl">
                        <img
                            src="{{ asset('images/hero-campus.jpg') }}"
                            alt="Mahasiswa Akademi Keperawatan Meratus Medika di Laboratorium Simulasi Klinik"
                            class="w-full h-80 sm:h-[460px] object-cover"
                        >
                        <div class="absolute inset-0 bg-gradient-to-t from-obsidian/85 via-obsidian/20 to-transparent"></div>
                        <div class="absolute bottom-4 left-4 right-4 bg-white/95 backdrop-blur-md rounded-2xl p-4 border border-gold/30 shadow-lg">
                            <div class="flex items-center justify-between gap-2 mb-1.5">
                                <span class="inline-flex items-center gap-1.5 text-[11px] font-semibold uppercase tracking-wider text-mint">
                                    <span class="w-2 h-2 rounded-full bg-mint"></span>
                                    Sertifikasi Mendatang
                                </span>
                                <span class="text-[11px] font-semibold text-gold uppercase tracking-wider">Terakreditasi</span>
                            </div>
                            @if($featuredTrainings->isNotEmpty())
                                <p class="text-sm font-bold text-obsidian line-clamp-1">{{ $featuredTrainings->first()->title }}</p>
                                <p class="text-xs text-muted mt-0.5">
                                    {{ $featuredTrainings->first()->start_date->translatedFormat('d M Y') }} &bull; {{ $featuredTrainings->first()->formatted_fee }}
                                </p>
                            @else
                                <p class="text-sm font-bold text-obsidian">Pelatihan &amp; Sertifikasi BTCLS Nasional</p>
                                <p class="text-xs text-muted mt-0.5">Pendaftaran Terbuka untuk Mahasiswa &amp; Praktisi</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. SAMBUTAN DIREKTUR --}}
    <section class="py-16 bg-white border-y border-obsidian/8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                <div class="lg:col-span-4">
                    <div class="rounded-3xl overflow-hidden border border-gold/35 bg-obsidian p-6 text-alabaster relative shadow-lg">
                        <div class="flex items-center justify-between mb-6">
                            <span class="text-[11px] uppercase tracking-[0.22em] text-gold font-semibold">Sambutan Direktur</span>
                            <img src="{{ asset('images/logo-meratus-medika.png') }}" alt="Emblem Meratus Medika" class="w-10 h-10 rounded-lg bg-white p-0.5">
                        </div>
                        @if($siteSetting?->director_photo_path && file_exists(public_path($siteSetting->director_photo_path)))
                            <img src="{{ $siteSetting->director_photo_url }}" alt="{{ $siteSetting->director_name }}" class="w-full h-64 object-cover rounded-2xl mb-5 border border-gold/30">
                        @else
                            <div class="w-full h-56 rounded-2xl mb-5 bg-obsidian-soft border border-gold/30 flex flex-col items-center justify-center p-6 text-center">
                                <div class="w-20 h-20 rounded-full bg-gold/15 border border-gold/50 flex items-center justify-center mb-3">
                                    <span class="font-editorial text-3xl font-bold text-gold">RP</span>
                                </div>
                                <p class="text-xs uppercase tracking-[0.2em] text-gold/90">Pimpinan Institusi</p>
                            </div>
                        @endif
                        <p class="font-editorial text-2xl font-semibold text-white">{{ $siteSetting->director_name ?? 'Ns. dr. H. Rahmadani Pratama, M.Kep.' }}</p>
                        <p class="text-xs text-alabaster/70 mt-1">{{ $siteSetting->director_title ?? 'Direktur Akademi Keperawatan Meratus Medika' }}</p>
                    </div>
                </div>

                <div class="lg:col-span-8 space-y-5">
                    <p class="text-xs font-semibold uppercase tracking-[0.22em] text-gold">Pesan Kepemimpinan</p>
                    <h2 class="font-editorial text-3xl sm:text-4xl font-semibold text-obsidian leading-tight">
                        Memadukan Keunggulan Klinis dengan Semangat Generasi Baru Kesehatan
                    </h2>
                    <blockquote class="border-l-2 border-gold pl-5 text-base text-muted leading-relaxed">
                        "{{ $siteSetting->director_message ?? 'Selamat datang di portal resmi Akademi Keperawatan Meratus Medika.' }}"
                    </blockquote>
                    <div class="pt-2">
                        <a href="{{ route('profile') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-obsidian hover:text-gold transition">
                            <span>Baca Profil Lengkap &amp; Sejarah Kampus</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. MODUL KHUSUS UNGGULAN: JADWAL PELATIHAN & SERTIFIKASI --}}
    <section class="py-16 sm:py-20 bg-alabaster">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
                <div>
                    <span class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.22em] text-gold">
                        <span class="w-6 h-px bg-gold"></span>
                        Modul Unggulan Kampus
                    </span>
                    <h2 class="font-editorial text-3xl sm:text-4xl font-semibold text-obsidian mt-2">
                        Jadwal Pelatihan &amp; Sertifikasi Kompetensi
                    </h2>
                    <p class="text-sm sm:text-base text-muted mt-2 max-w-2xl">
                        Tingkatkan daya saing karier kesehatan Anda melalui agenda pelatihan klinis dan sertifikasi terakreditasi nasional yang rutin diselenggarakan Meratus Medika.
                    </p>
                </div>
                <a href="{{ route('trainings.index') }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-obsidian text-alabaster text-xs font-semibold uppercase tracking-wider hover:bg-obsidian-soft transition self-start md:self-auto shrink-0">
                    <span>Semua Jadwal ({{ $stats['total_trainings'] }})</span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($featuredTrainings as $training)
                    <article class="bg-white rounded-3xl border border-obsidian/10 overflow-hidden shadow-xs hover:shadow-xl hover:border-gold/50 transition flex flex-col">
                        <div class="relative h-48 bg-obsidian overflow-hidden">
                            <img
                                src="{{ $training->poster_url ?? asset('images/lab-clinical.jpg') }}"
                                alt="{{ $training->title }}"
                                class="w-full h-full object-cover"
                            >
                            <div class="absolute inset-0 bg-gradient-to-t from-obsidian/70 via-transparent to-transparent"></div>
                            <div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold {{ $training->status === 'open' ? 'bg-mint text-white' : 'bg-gold text-obsidian' }}">
                                    {{ $training->status_label }}
                                </span>
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-obsidian/85 text-gold backdrop-blur">
                                    {{ strtoupper($training->mode) }}
                                </span>
                            </div>
                            <span class="absolute bottom-3 left-3 text-[11px] font-semibold uppercase tracking-wider text-alabaster/95">
                                {{ $training->certification_type }}
                            </span>
                        </div>

                        <div class="p-6 flex-1 flex flex-col">
                            @if($training->studyProgram)
                                <span class="text-[11px] font-semibold text-gold uppercase tracking-wider mb-1.5">
                                    {{ $training->studyProgram->name }}
                                </span>
                            @endif
                            <h3 class="font-editorial text-2xl font-semibold text-obsidian leading-snug mb-3">
                                <a href="{{ route('trainings.show', $training->slug) }}" class="hover:text-gold transition">
                                    {{ $training->title }}
                                </a>
                            </h3>

                            <dl class="space-y-2 text-xs text-muted mb-5">
                                <div class="flex items-center justify-between gap-2">
                                    <dt class="font-medium text-ink">Tanggal</dt>
                                    <dd>{{ $training->start_date->translatedFormat('d M Y') }} – {{ $training->end_date->translatedFormat('d M Y') }}</dd>
                                </div>
                                <div class="flex items-center justify-between gap-2">
                                    <dt class="font-medium text-ink">Lokasi</dt>
                                    <dd class="truncate max-w-[180px] text-right">{{ $training->location }}</dd>
                                </div>
                                <div class="flex items-center justify-between gap-2">
                                    <dt class="font-medium text-ink">Kuota</dt>
                                    <dd class="font-semibold text-obsidian">{{ $training->quota }} Peserta</dd>
                                </div>
                            </dl>

                            <div class="mt-auto pt-4 border-t border-obsidian/8 flex items-center justify-between gap-3">
                                <div>
                                    <span class="block text-[10px] uppercase tracking-wider text-muted">Investasi</span>
                                    <span class="text-sm font-bold text-obsidian">{{ $training->formatted_fee }}</span>
                                </div>
                                <a href="{{ route('trainings.show', $training->slug) }}"
                                   class="px-4 py-2 rounded-full bg-alabaster border border-obsidian/15 text-xs font-semibold text-obsidian hover:bg-obsidian hover:text-alabaster transition">
                                    Detail Jadwal
                                </a>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full bg-white rounded-2xl p-8 text-center text-muted border border-obsidian/10">
                        Belum ada jadwal pelatihan yang aktif saat ini.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- 4. VISI & MISI (Dark Obsidian Luxury Band) --}}
    <section class="py-16 sm:py-20 bg-obsidian text-alabaster">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">
                <div class="lg:col-span-5 space-y-4">
                    <span class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.22em] text-gold">
                        <span class="w-6 h-px bg-gold"></span>
                        Arah Strategis
                    </span>
                    <h2 class="font-editorial text-3xl sm:text-4xl font-semibold text-white">Visi Institusi</h2>
                    <p class="text-base sm:text-lg text-alabaster/85 leading-relaxed border-l-2 border-gold pl-5">
                        {{ $siteSetting->vision ?? 'Menjadi institusi pendidikan tinggi kesehatan yang unggul, modern, dan berdaya saing global.' }}
                    </p>
                </div>

                <div class="lg:col-span-7">
                    <h3 class="font-editorial text-2xl sm:text-3xl font-semibold text-white mb-5">Misi Akademi Keperawatan Meratus Medika</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach(($siteSetting?->mission_list ?? []) as $index => $mission)
                            <div class="rounded-2xl bg-white/5 border border-gold/20 p-5">
                                <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-gold/20 text-gold text-xs font-bold mb-3">
                                    0{{ $index + 1 }}
                                </span>
                                <p class="text-sm text-alabaster/85 leading-relaxed">{{ $mission }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 5. PROGRAM STUDI (6 Prodi Resmi) --}}
    <section class="py-16 sm:py-20 bg-alabaster">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
                <div>
                    <span class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.22em] text-gold">
                        <span class="w-6 h-px bg-gold"></span>
                        Pendidikan Vokasi &amp; Sarjana Terapan
                    </span>
                    <h2 class="font-editorial text-3xl sm:text-4xl font-semibold text-obsidian mt-2">
                        Program Studi Meratus Medika
                    </h2>
                </div>
                <a href="{{ route('programs.index') }}" class="text-sm font-semibold text-obsidian hover:text-gold transition">
                    Lihat Seluruh Program Studi &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($studyPrograms as $program)
                    <a href="{{ route('programs.show', $program->slug) }}"
                       class="group bg-white rounded-3xl p-6 border border-obsidian/10 hover:border-gold hover:shadow-lg transition flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-4">
                                <span class="px-3 py-1 rounded-full text-xs font-bold tracking-wider {{ $program->degree === 'D4' ? 'bg-obsidian text-gold' : 'bg-gold-soft text-obsidian' }}">
                                    Jenjang {{ $program->degree }}
                                </span>
                                <span class="text-[11px] font-medium text-muted">{{ $program->accreditation }}</span>
                            </div>
                            <h3 class="font-editorial text-2xl font-semibold text-obsidian group-hover:text-gold transition mb-2.5">
                                {{ $program->name }}
                            </h3>
                            <p class="text-sm text-muted leading-relaxed">
                                {{ $program->short_description }}
                            </p>
                        </div>
                        <div class="mt-6 pt-4 border-t border-obsidian/8 flex items-center justify-between text-xs font-semibold text-obsidian">
                            <span>Pelajari Kurikulum &amp; Karier</span>
                            <span class="group-hover:translate-x-1 transition">&rarr;</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 6. FASILITAS LABORATORIUM (4 Lab Resmi) --}}
    <section class="py-16 sm:py-20 bg-white border-y border-obsidian/8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
                <div>
                    <span class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.22em] text-gold">
                        <span class="w-6 h-px bg-gold"></span>
                        Infrastruktur Praktik Klinis
                    </span>
                    <h2 class="font-editorial text-3xl sm:text-4xl font-semibold text-obsidian mt-2">
                        Fasilitas Laboratorium Modern
                    </h2>
                </div>
                <a href="{{ route('facilities.index') }}" class="text-sm font-semibold text-obsidian hover:text-gold transition">
                    Jelajahi Semua Fasilitas &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($facilities as $facility)
                    <article class="group rounded-3xl overflow-hidden border border-obsidian/10 bg-alabaster hover:border-gold hover:shadow-lg transition flex flex-col sm:flex-row">
                        <div class="sm:w-44 h-48 sm:h-auto shrink-0 bg-obsidian overflow-hidden">
                            <img
                                src="{{ $facility->image_url ?? asset('images/lab-clinical.jpg') }}"
                                alt="{{ $facility->name }}"
                                class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                            >
                        </div>
                        <div class="p-6 flex flex-col justify-between flex-1">
                            <div>
                                <div class="flex items-center justify-between gap-2 text-[11px] font-semibold uppercase tracking-wider text-gold mb-1.5">
                                    <span>{{ $facility->category }}</span>
                                    <span class="text-muted">Kapasitas {{ $facility->capacity }}</span>
                                </div>
                                <h3 class="font-editorial text-2xl font-semibold text-obsidian group-hover:text-gold transition mb-2">
                                    <a href="{{ route('facilities.show', $facility->slug) }}">{{ $facility->name }}</a>
                                </h3>
                                <p class="text-xs text-muted leading-relaxed line-clamp-3">{{ $facility->description }}</p>
                            </div>
                            <p class="mt-4 text-xs font-medium text-obsidian/80">
                                Lokasi: {{ $facility->location }}
                            </p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 7. BERITA & PENGUMUMAN TERBARU (Interactive Tabs via Alpine.js) --}}
    <section class="py-16 sm:py-20 bg-alabaster" x-data="{ tab: 'semua' }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
                <div>
                    <span class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.22em] text-gold">
                        <span class="w-6 h-px bg-gold"></span>
                        Warta &amp; Informasi Akademik
                    </span>
                    <h2 class="font-editorial text-3xl sm:text-4xl font-semibold text-obsidian mt-2">
                        Berita &amp; Pengumuman Terbaru
                    </h2>
                </div>

                {{-- Alpine Tab Switcher --}}
                <div class="inline-flex p-1 rounded-full bg-white border border-obsidian/10 self-start sm:self-auto" role="tablist" aria-label="Filter Berita dan Pengumuman">
                    <button type="button" role="tab" @click="tab = 'semua'" :aria-selected="(tab === 'semua').toString()"
                            :class="tab === 'semua' ? 'bg-obsidian text-alabaster' : 'text-muted hover:text-obsidian'"
                            class="px-4 py-1.5 rounded-full text-xs font-semibold transition">
                        Semua
                    </button>
                    <button type="button" role="tab" @click="tab = 'berita'" :aria-selected="(tab === 'berita').toString()"
                            :class="tab === 'berita' ? 'bg-obsidian text-alabaster' : 'text-muted hover:text-obsidian'"
                            class="px-4 py-1.5 rounded-full text-xs font-semibold transition">
                        Berita
                    </button>
                    <button type="button" role="tab" @click="tab = 'pengumuman'" :aria-selected="(tab === 'pengumuman').toString()"
                            :class="tab === 'pengumuman' ? 'bg-obsidian text-alabaster' : 'text-muted hover:text-obsidian'"
                            class="px-4 py-1.5 rounded-full text-xs font-semibold transition">
                        Pengumuman
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                {{-- Berita Column --}}
                <div x-show="tab === 'semua' || tab === 'berita'" :class="tab === 'berita' ? 'lg:col-span-12' : 'lg:col-span-7'" class="space-y-5">
                    <div class="flex items-center justify-between">
                        <h3 class="font-editorial text-2xl font-semibold text-obsidian">Berita Kampus</h3>
                        <a href="{{ route('news.index') }}" class="text-xs font-semibold text-gold hover:text-obsidian transition">Semua Berita &rarr;</a>
                    </div>
                    <div class="grid grid-cols-1 {{ $latestNews->count() > 1 ? 'sm:grid-cols-2' : '' }} gap-5">
                        @foreach($latestNews as $news)
                            <article class="bg-white rounded-3xl border border-obsidian/10 overflow-hidden hover:border-gold transition flex flex-col">
                                <img src="{{ $news->image_url ?? asset('images/hero-campus.jpg') }}" alt="{{ $news->title }}" class="w-full h-44 object-cover">
                                <div class="p-5 flex-1 flex flex-col">
                                    <span class="text-[11px] font-semibold uppercase tracking-wider text-gold">
                                        {{ optional($news->published_at)->translatedFormat('d M Y') }}
                                    </span>
                                    <h4 class="font-editorial text-xl font-semibold text-obsidian mt-1 mb-2 leading-snug">
                                        <a href="{{ route('articles.show', $news->slug) }}" class="hover:text-gold transition">{{ $news->title }}</a>
                                    </h4>
                                    <p class="text-xs text-muted line-clamp-3 mb-4">{{ $news->excerpt }}</p>
                                    <a href="{{ route('articles.show', $news->slug) }}" class="mt-auto text-xs font-semibold text-obsidian hover:text-gold transition">
                                        Baca Selengkapnya &rarr;
                                    </a>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>

                {{-- Pengumuman Column --}}
                <div x-show="tab === 'semua' || tab === 'pengumuman'" :class="tab === 'pengumuman' ? 'lg:col-span-12' : 'lg:col-span-5'" class="space-y-5">
                    <div class="flex items-center justify-between">
                        <h3 class="font-editorial text-2xl font-semibold text-obsidian">Pengumuman Akademik</h3>
                        <a href="{{ route('announcements.index') }}" class="text-xs font-semibold text-gold hover:text-obsidian transition">Semua Pengumuman &rarr;</a>
                    </div>
                    <div class="bg-white rounded-3xl border border-obsidian/10 divide-y divide-obsidian/8 overflow-hidden">
                        @foreach($latestAnnouncements as $announcement)
                            <article class="p-5 hover:bg-alabaster/70 transition">
                                <div class="flex items-center gap-2 mb-1.5">
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold uppercase tracking-wider bg-mint-soft text-obsidian">Pengumuman</span>
                                    <span class="text-[11px] text-muted">{{ optional($announcement->published_at)->translatedFormat('d M Y') }}</span>
                                </div>
                                <h4 class="font-editorial text-xl font-semibold text-obsidian leading-snug mb-1.5">
                                    <a href="{{ route('articles.show', $announcement->slug) }}" class="hover:text-gold transition">{{ $announcement->title }}</a>
                                </h4>
                                <p class="text-xs text-muted line-clamp-2">{{ $announcement->excerpt }}</p>
                            </article>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
