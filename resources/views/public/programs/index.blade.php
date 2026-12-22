@extends('layouts.public')

@section('title', 'Program Studi')

@section('content')
    <section class="bg-obsidian text-alabaster py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="text-xs font-semibold uppercase tracking-[0.22em] text-gold mb-2">Akademik</p>
            <h1 class="font-editorial text-4xl sm:text-5xl font-semibold text-white">Program Studi</h1>
            <p class="text-sm sm:text-base text-alabaster/75 mt-3 max-w-2xl">
                Pilih jenjang pendidikan vokasi (D3) maupun sarjana terapan (D4) di Akademi Keperawatan Meratus Medika yang dirancang selaras kebutuhan industri kesehatan masa kini.
            </p>
        </div>
    </section>

    <section class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-center gap-2.5 mb-8">
                <a href="{{ route('programs.index') }}"
                   class="px-4 py-2 rounded-full text-xs font-semibold border transition {{ $degree === '' ? 'bg-obsidian text-alabaster border-obsidian' : 'bg-white text-obsidian border-obsidian/15 hover:border-gold' }}">
                    Semua Jenjang
                </a>
                <a href="{{ route('programs.index', ['degree' => 'D3']) }}"
                   class="px-4 py-2 rounded-full text-xs font-semibold border transition {{ $degree === 'D3' ? 'bg-obsidian text-alabaster border-obsidian' : 'bg-white text-obsidian border-obsidian/15 hover:border-gold' }}">
                    Diploma 3 (D3)
                </a>
                <a href="{{ route('programs.index', ['degree' => 'D4']) }}"
                   class="px-4 py-2 rounded-full text-xs font-semibold border transition {{ $degree === 'D4' ? 'bg-obsidian text-alabaster border-obsidian' : 'bg-white text-obsidian border-obsidian/15 hover:border-gold' }}">
                    Sarjana Terapan (D4)
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($programs as $program)
                    <article class="bg-white rounded-3xl overflow-hidden border border-obsidian/10 hover:border-gold hover:shadow-lg transition flex flex-col">
                        <div class="h-44 bg-obsidian relative overflow-hidden">
                            <img src="{{ $program->image_url ?? asset('images/hero-campus.jpg') }}" alt="{{ $program->name }}" class="w-full h-full object-cover">
                            <span class="absolute top-3 left-3 px-3 py-1 rounded-full text-xs font-bold bg-obsidian/90 text-gold">
                                {{ $program->degree }}
                            </span>
                            <span class="absolute top-3 right-3 px-3 py-1 rounded-full text-[11px] font-semibold bg-white/95 text-obsidian">
                                {{ $program->accreditation }}
                            </span>
                        </div>
                        <div class="p-6 flex-1 flex flex-col">
                            <h2 class="font-editorial text-2xl font-semibold text-obsidian mb-2">
                                <a href="{{ route('programs.show', $program->slug) }}" class="hover:text-gold transition">{{ $program->name }}</a>
                            </h2>
                            <p class="text-sm text-muted leading-relaxed mb-5">{{ $program->short_description }}</p>
                            <div class="mt-auto pt-4 border-t border-obsidian/8 flex items-center justify-between text-xs">
                                <span class="text-muted">{{ $program->trainings_count }} Pelatihan Terkait</span>
                                <a href="{{ route('programs.show', $program->slug) }}" class="font-semibold text-obsidian hover:text-gold transition">Detail Prodi &rarr;</a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection
