@extends('layouts.public')

@section('title', $program->name)

@section('content')
    <section class="bg-obsidian text-alabaster py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="text-xs text-alabaster/65 mb-4 flex items-center gap-2">
                <a href="{{ route('home') }}" class="hover:text-gold">Beranda</a>
                <span>/</span>
                <a href="{{ route('programs.index') }}" class="hover:text-gold">Program Studi</a>
                <span>/</span>
                <span class="text-gold">{{ $program->name }}</span>
            </nav>
            <div class="flex flex-wrap items-center gap-2.5 mb-3">
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-gold text-obsidian">Jenjang {{ $program->degree }}</span>
                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-white/10 text-alabaster">Akreditasi: {{ $program->accreditation }}</span>
            </div>
            <h1 class="font-editorial text-4xl sm:text-5xl font-semibold text-white">{{ $program->name }}</h1>
        </div>
    </section>

    <section class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-8 space-y-6">
                <div class="bg-white rounded-3xl overflow-hidden border border-obsidian/10">
                    <img src="{{ $program->image_url ?? asset('images/hero-campus.jpg') }}" alt="{{ $program->name }}" class="w-full h-64 sm:h-80 object-cover">
                    <div class="p-6 sm:p-8 space-y-5">
                        <h2 class="font-editorial text-3xl font-semibold text-obsidian">Deskripsi Program Studi</h2>
                        <p class="text-sm sm:text-base text-muted leading-relaxed whitespace-pre-line">{{ $program->description }}</p>

                        @if($program->career_prospects)
                            <div class="pt-4 border-t border-obsidian/10">
                                <h3 class="font-editorial text-2xl font-semibold text-obsidian mb-3">Prospek Karier Lulusan</h3>
                                <p class="text-sm text-muted leading-relaxed">{{ $program->career_prospects }}</p>
                            </div>
                        @endif
                    </div>
                </div>

                @if($relatedTrainings->isNotEmpty())
                    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-obsidian/10">
                        <h3 class="font-editorial text-2xl font-semibold text-obsidian mb-4">Pelatihan &amp; Sertifikasi Terkait</h3>
                        <div class="space-y-3">
                            @foreach($relatedTrainings as $training)
                                <a href="{{ route('trainings.show', $training->slug) }}"
                                   class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 p-4 rounded-2xl bg-alabaster border border-obsidian/8 hover:border-gold transition">
                                    <div>
                                        <p class="text-sm font-semibold text-obsidian">{{ $training->title }}</p>
                                        <p class="text-xs text-muted mt-0.5">{{ $training->start_date->translatedFormat('d M Y') }} &bull; {{ $training->location }}</p>
                                    </div>
                                    <span class="text-xs font-semibold text-gold shrink-0">{{ $training->formatted_fee }} &rarr;</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <aside class="lg:col-span-4 space-y-5">
                <div class="bg-white rounded-3xl p-6 border border-obsidian/10">
                    <h3 class="font-editorial text-2xl font-semibold text-obsidian mb-4">Program Studi Lainnya</h3>
                    <ul class="space-y-2">
                        @foreach($otherPrograms as $other)
                            <li>
                                <a href="{{ route('programs.show', $other->slug) }}"
                                   class="flex items-center justify-between px-3.5 py-2.5 rounded-xl bg-alabaster hover:bg-gold-soft/50 text-sm font-medium text-obsidian transition">
                                    <span>{{ $other->name }}</span>
                                    <span class="text-xs font-bold text-gold">{{ $other->degree }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </aside>
        </div>
    </section>
@endsection
