@extends('layouts.public')

@section('title', 'Jadwal Pelatihan & Sertifikasi')

@section('content')
    <section class="bg-obsidian text-alabaster py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="text-xs text-alabaster/65 mb-4 flex items-center gap-2">
                <a href="{{ route('home') }}" class="hover:text-gold">Beranda</a>
                <span>/</span>
                <span class="text-gold">Jadwal Pelatihan &amp; Sertifikasi</span>
            </nav>
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4">
                <div>
                    <span class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.22em] text-gold">
                        Modul Unggulan Akademi Keperawatan
                    </span>
                    <h1 class="font-editorial text-4xl sm:text-5xl font-semibold text-white mt-2">
                        Jadwal Pelatihan &amp; Sertifikasi
                    </h1>
                    <p class="text-sm sm:text-base text-alabaster/75 mt-3 max-w-2xl">
                        Temukan jadwal resmi pelatihan klinis, workshop keterampilan, dan uji sertifikasi profesi kesehatan terakreditasi di Akademi Keperawatan Meratus Medika.
                    </p>
                </div>
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 border border-gold/40 text-xs font-semibold text-gold self-start lg:self-auto shrink-0">
                    <span class="w-2 h-2 rounded-full bg-mint"></span>
                    <span>{{ $openCount }} Jadwal Aktif Tersedia</span>
                </div>
            </div>
        </div>
    </section>

    <section class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Floating Filter & Search Bar --}}
            <form method="GET" action="{{ route('trainings.index') }}" class="bg-white rounded-3xl p-5 sm:p-6 border border-obsidian/10 shadow-sm mb-10">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3.5">
                    <div class="lg:col-span-4">
                        <label for="q" class="block text-[11px] font-semibold uppercase tracking-wider text-muted mb-1.5">Cari Pelatihan</label>
                        <input
                            type="text"
                            id="q"
                            name="q"
                            value="{{ $search }}"
                            placeholder="Contoh: BTCLS, Gizi, Anestesi..."
                            class="w-full rounded-xl border border-obsidian/15 bg-alabaster px-3.5 py-2.5 text-sm text-ink focus:border-gold focus:bg-white focus:outline-none"
                        >
                    </div>

                    <div class="lg:col-span-3">
                        <label for="study_program_id" class="block text-[11px] font-semibold uppercase tracking-wider text-muted mb-1.5">Program Studi</label>
                        <select id="study_program_id" name="study_program_id" class="w-full rounded-xl border border-obsidian/15 bg-alabaster px-3 py-2.5 text-sm text-ink focus:border-gold focus:bg-white focus:outline-none">
                            <option value="">Semua Program Studi</option>
                            @foreach($studyPrograms as $prog)
                                <option value="{{ $prog->id }}" @selected($studyProgramId === $prog->id)>{{ $prog->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="lg:col-span-2">
                        <label for="mode" class="block text-[11px] font-semibold uppercase tracking-wider text-muted mb-1.5">Metode</label>
                        <select id="mode" name="mode" class="w-full rounded-xl border border-obsidian/15 bg-alabaster px-3 py-2.5 text-sm text-ink focus:border-gold focus:bg-white focus:outline-none">
                            <option value="">Semua Metode</option>
                            <option value="offline" @selected($mode === 'offline')>Offline</option>
                            <option value="hybrid" @selected($mode === 'hybrid')>Hybrid</option>
                            <option value="online" @selected($mode === 'online')>Online</option>
                        </select>
                    </div>

                    <div class="lg:col-span-2">
                        <label for="status" class="block text-[11px] font-semibold uppercase tracking-wider text-muted mb-1.5">Status</label>
                        <select id="status" name="status" class="w-full rounded-xl border border-obsidian/15 bg-alabaster px-3 py-2.5 text-sm text-ink focus:border-gold focus:bg-white focus:outline-none">
                            <option value="">Semua Status</option>
                            <option value="open" @selected($status === 'open')>Pendaftaran Dibuka</option>
                            <option value="ongoing" @selected($status === 'ongoing')>Sedang Berlangsung</option>
                            <option value="closed" @selected($status === 'closed')>Ditutup</option>
                            <option value="completed" @selected($status === 'completed')>Selesai</option>
                        </select>
                    </div>

                    <div class="lg:col-span-1 flex items-end">
                        <button type="submit" class="w-full px-4 py-2.5 rounded-xl bg-obsidian text-alabaster text-sm font-semibold hover:bg-obsidian-soft transition">
                            Filter
                        </button>
                    </div>
                </div>

                @if($search || $studyProgramId || $mode || $status || $certType)
                    <div class="mt-4 pt-3 border-t border-obsidian/8 flex flex-wrap items-center justify-between gap-2 text-xs">
                        <p class="text-muted">Menampilkan <strong class="text-obsidian">{{ $trainings->total() }}</strong> jadwal sesuai filter aktif.</p>
                        <a href="{{ route('trainings.index') }}" class="font-semibold text-gold hover:text-obsidian">Reset Filter</a>
                    </div>
                @endif
            </form>

            {{-- Training Cards Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($trainings as $training)
                    <article class="bg-white rounded-3xl border border-obsidian/10 overflow-hidden shadow-xs hover:shadow-xl hover:border-gold/60 transition flex flex-col">
                        <div class="relative h-48 bg-obsidian overflow-hidden">
                            <img src="{{ $training->poster_url ?? asset('images/lab-clinical.jpg') }}" alt="{{ $training->title }}" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-obsidian/75 via-transparent to-transparent"></div>
                            <div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
                                @php
                                    $statusClass = match($training->status) {
                                        'open' => 'bg-mint text-white',
                                        'ongoing' => 'bg-gold text-obsidian',
                                        'closed' => 'bg-rose-600 text-white',
                                        default => 'bg-slate-600 text-white',
                                    };
                                @endphp
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold {{ $statusClass }}">
                                    {{ $training->status_label }}
                                </span>
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-obsidian/85 text-gold">
                                    {{ strtoupper($training->mode) }}
                                </span>
                            </div>
                            <span class="absolute bottom-3 left-3 text-[11px] font-semibold uppercase tracking-wider text-white">
                                {{ $training->certification_type }}
                            </span>
                        </div>

                        <div class="p-6 flex-1 flex flex-col">
                            <div class="flex items-center justify-between gap-2 text-[11px] font-semibold text-gold uppercase tracking-wider mb-1.5">
                                <span>{{ $training->studyProgram?->name ?? 'Lintas Prodi' }}</span>
                                <span class="text-muted normal-case font-medium">{{ $training->organizer }}</span>
                            </div>

                            <h2 class="font-editorial text-2xl font-semibold text-obsidian leading-snug mb-3">
                                <a href="{{ route('trainings.show', $training->slug) }}" class="hover:text-gold transition">
                                    {{ $training->title }}
                                </a>
                            </h2>

                            <div class="space-y-1.5 text-xs text-muted mb-5">
                                <p><strong class="text-ink">Tanggal:</strong> {{ $training->start_date->translatedFormat('d M Y') }} – {{ $training->end_date->translatedFormat('d M Y') }}</p>
                                <p><strong class="text-ink">Waktu:</strong> {{ $training->schedule_time }}</p>
                                <p class="truncate"><strong class="text-ink">Lokasi:</strong> {{ $training->location }}</p>
                                <p><strong class="text-ink">Kuota:</strong> {{ $training->quota }} Peserta</p>
                            </div>

                            <div class="mt-auto pt-4 border-t border-obsidian/8 flex items-center justify-between gap-3">
                                <div>
                                    <span class="block text-[10px] uppercase tracking-wider text-muted">Biaya Pelatihan</span>
                                    <span class="text-base font-bold {{ $training->fee === 0 ? 'text-mint' : 'text-obsidian' }}">{{ $training->formatted_fee }}</span>
                                </div>
                                <a href="{{ route('trainings.show', $training->slug) }}"
                                   class="px-4 py-2 rounded-full bg-obsidian text-alabaster text-xs font-semibold hover:bg-obsidian-soft transition">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full bg-white rounded-3xl p-12 text-center border border-obsidian/10">
                        <p class="font-editorial text-2xl font-semibold text-obsidian mb-2">Jadwal Tidak Ditemukan</p>
                        <p class="text-sm text-muted mb-4">Coba ubah kata kunci pencarian atau reset filter untuk melihat semua jadwal pelatihan.</p>
                        <a href="{{ route('trainings.index') }}" class="inline-block px-5 py-2.5 rounded-full bg-obsidian text-alabaster text-xs font-semibold">
                            Tampilkan Semua Jadwal
                        </a>
                    </div>
                @endforelse
            </div>

            {{-- Pagination --}}
            @if($trainings->hasPages())
                <div class="mt-10">
                    {{ $trainings->links() }}
                </div>
            @endif

            {{-- Quick Info Callout Banner (from Stitch Rev 2) --}}
            <div class="mt-12 rounded-3xl bg-obsidian text-alabaster p-7 sm:p-9 border border-gold/30 flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="space-y-1.5 max-w-2xl">
                    <span class="text-xs font-semibold uppercase tracking-[0.2em] text-gold">Informasi Pendaftaran &amp; Kerjasama</span>
                    <h3 class="font-editorial text-2xl sm:text-3xl font-semibold text-white">Butuh Jadwal Pelatihan In-House untuk Rumah Sakit atau Klinik?</h3>
                    <p class="text-sm text-alabaster/75">
                        Pusat Sertifikasi Meratus Medika menerima pendaftaran kolektif mahasiswa, alumni, maupun instansi layanan kesehatan. Hubungi kami di {{ $siteSetting->phone ?? '(0511) 327-8890' }}.
                    </p>
                </div>
                <a href="{{ route('profile') }}" class="px-6 py-3 rounded-full bg-gold text-obsidian text-xs font-bold uppercase tracking-wider hover:bg-gold-soft transition shrink-0 self-start md:self-auto">
                    Hubungi Sekretariat
                </a>
            </div>
        </div>
    </section>
@endsection
