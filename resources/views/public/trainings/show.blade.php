@extends('layouts.public')

@section('title', $training->title)

@section('content')
    <section class="bg-obsidian text-alabaster py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="text-xs text-alabaster/65 mb-4 flex flex-wrap items-center gap-2">
                <a href="{{ route('home') }}" class="hover:text-gold">Beranda</a>
                <span>/</span>
                <a href="{{ route('trainings.index') }}" class="hover:text-gold">Pelatihan &amp; Sertifikasi</a>
                <span>/</span>
                <span class="text-gold line-clamp-1">{{ $training->title }}</span>
            </nav>

            <div class="flex flex-wrap items-center gap-2 mb-3">
                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $training->status === 'open' ? 'bg-mint text-white' : 'bg-gold text-obsidian' }}">
                    {{ $training->status_label }}
                </span>
                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-white/10 text-gold">
                    {{ $training->certification_type }}
                </span>
                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-white/10 text-alabaster">
                    {{ $training->mode_label }}
                </span>
            </div>

            <h1 class="font-editorial text-3xl sm:text-5xl font-semibold text-white max-w-4xl leading-tight">
                {{ $training->title }}
            </h1>
            <p class="text-sm text-alabaster/75 mt-3">
                Diselenggarakan oleh <strong class="text-gold">{{ $training->organizer }}</strong>
                @if($training->studyProgram)
                    &bull; Program Studi {{ $training->studyProgram->name }}
                @endif
            </p>
        </div>
    </section>

    <section class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-8 space-y-6">
                <div class="bg-white rounded-3xl overflow-hidden border border-obsidian/10">
                    <img src="{{ $training->poster_url ?? asset('images/lab-clinical.jpg') }}" alt="{{ $training->title }}" class="w-full h-64 sm:h-96 object-cover">
                    <div class="p-6 sm:p-8 space-y-6">
                        <div>
                            <h2 class="font-editorial text-3xl font-semibold text-obsidian mb-3">Deskripsi Pelatihan</h2>
                            <p class="text-sm sm:text-base text-muted leading-relaxed whitespace-pre-line">{{ $training->description }}</p>
                        </div>

                        @if($training->syllabus)
                            <div class="pt-6 border-t border-obsidian/10">
                                <h3 class="font-editorial text-2xl font-semibold text-obsidian mb-3">Silabus &amp; Materi Kompetensi</h3>
                                <div class="rounded-2xl bg-alabaster border border-obsidian/10 p-5 text-sm text-ink leading-relaxed whitespace-pre-line">{{ $training->syllabus }}</div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Sticky Detail Card --}}
            <aside class="lg:col-span-4 space-y-6">
                <div class="bg-white rounded-3xl p-6 border border-gold/40 shadow-sm space-y-5 lg:sticky lg:top-24">
                    <div class="flex items-center justify-between pb-4 border-b border-obsidian/10">
                        <div>
                            <span class="block text-xs uppercase tracking-wider text-muted">Biaya Investasi</span>
                            <span class="font-editorial text-3xl font-bold text-obsidian">{{ $training->formatted_fee }}</span>
                        </div>
                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-mint-soft text-obsidian">
                            Kuota {{ $training->quota }}
                        </span>
                    </div>

                    <dl class="space-y-3 text-sm">
                        <div>
                            <dt class="text-xs text-muted">Tanggal Pelaksanaan</dt>
                            <dd class="font-semibold text-obsidian">{{ $training->start_date->translatedFormat('d F Y') }} – {{ $training->end_date->translatedFormat('d F Y') }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-muted">Jam Pelatihan</dt>
                            <dd class="font-semibold text-obsidian">{{ $training->schedule_time }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-muted">Lokasi / Media</dt>
                            <dd class="font-semibold text-obsidian">{{ $training->location }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-muted">Instruktur Utama</dt>
                            <dd class="font-semibold text-obsidian">{{ $training->instructor }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-muted">Penyelenggara</dt>
                            <dd class="font-semibold text-obsidian">{{ $training->organizer }}</dd>
                        </div>
                    </dl>

                    @if($training->status === 'open' || $training->status === 'ongoing')
                        <div class="pt-2 space-y-2.5" x-data="{ showInfo: false }">
                            @if($training->registration_link)
                                <a href="{{ $training->registration_link }}" target="_blank" rel="noopener noreferrer"
                                   class="block w-full text-center px-5 py-3 rounded-full bg-obsidian text-alabaster text-sm font-semibold hover:bg-obsidian-soft transition">
                                    Daftar Pelatihan Sekarang
                                </a>
                            @endif
                            <button type="button" @click="showInfo = !showInfo"
                                    class="block w-full text-center px-5 py-2.5 rounded-full border border-gold text-obsidian text-xs font-semibold hover:bg-gold-soft/40 transition">
                                Panduan Pendaftaran Sekretariat
                            </button>
                            <div x-show="showInfo" x-cloak class="p-4 rounded-2xl bg-alabaster text-xs text-muted border border-obsidian/10 leading-relaxed">
                                Pendaftaran juga dilayani langsung di Ruang Pusat Sertifikasi Meratus Medika ({{ $siteSetting->operating_hours ?? 'Senin - Jumat' }}) atau telepon {{ $siteSetting->phone ?? '(0511) 327-8890' }}.
                            </div>
                        </div>
                    @else
                        <div class="p-3.5 rounded-2xl bg-alabaster text-center text-xs font-semibold text-muted border border-obsidian/10">
                            Pendaftaran untuk batch ini sudah ditutup / selesai.
                        </div>
                    @endif
                </div>
            </aside>
        </div>

        @if($relatedTrainings->isNotEmpty())
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-14">
                <h2 class="font-editorial text-3xl font-semibold text-obsidian mb-6">Jadwal Pelatihan Lainnya</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($relatedTrainings as $item)
                        <a href="{{ route('trainings.show', $item->slug) }}" class="bg-white rounded-3xl p-5 border border-obsidian/10 hover:border-gold transition">
                            <span class="text-[11px] font-semibold uppercase tracking-wider text-gold">{{ $item->certification_type }}</span>
                            <h3 class="font-editorial text-xl font-semibold text-obsidian mt-1 mb-2">{{ $item->title }}</h3>
                            <p class="text-xs text-muted">{{ $item->start_date->translatedFormat('d M Y') }} &bull; {{ $item->formatted_fee }}</p>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </section>
@endsection
