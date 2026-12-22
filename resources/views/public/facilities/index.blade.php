@extends('layouts.public')

@section('title', 'Fasilitas Laboratorium')

@section('content')
    <section class="bg-obsidian text-alabaster py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="text-xs font-semibold uppercase tracking-[0.22em] text-gold mb-2">Sarana &amp; Prasarana</p>
            <h1 class="font-editorial text-4xl sm:text-5xl font-semibold text-white">Fasilitas Laboratorium</h1>
            <p class="text-sm sm:text-base text-alabaster/75 mt-3 max-w-2xl">
                Laboratorium modern terintegrasi untuk praktik klinis, uji kompetensi OSCE, dan pelatihan sertifikasi di Akademi Keperawatan Meratus Medika.
            </p>
        </div>
    </section>

    <section class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-2 gap-7">
            @foreach($facilities as $facility)
                <article class="bg-white rounded-3xl overflow-hidden border border-obsidian/10 hover:border-gold hover:shadow-lg transition flex flex-col">
                    <div class="h-56 bg-obsidian overflow-hidden">
                        <img src="{{ $facility->image_url ?? asset('images/lab-clinical.jpg') }}" alt="{{ $facility->name }}" class="w-full h-full object-cover">
                    </div>
                    <div class="p-6 sm:p-7 flex-1 flex flex-col">
                        <div class="flex items-center justify-between gap-2 text-xs font-semibold text-gold mb-2">
                            <span class="uppercase tracking-wider">{{ $facility->category }}</span>
                            <span class="px-2.5 py-0.5 rounded-full bg-mint-soft text-obsidian">Kapasitas {{ $facility->capacity }} Org</span>
                        </div>
                        <h2 class="font-editorial text-2xl sm:text-3xl font-semibold text-obsidian mb-2.5">
                            <a href="{{ route('facilities.show', $facility->slug) }}" class="hover:text-gold transition">{{ $facility->name }}</a>
                        </h2>
                        <p class="text-sm text-muted leading-relaxed mb-5">{{ $facility->description }}</p>
                        <div class="mt-auto pt-4 border-t border-obsidian/8 flex items-center justify-between text-xs">
                            <span class="text-muted">{{ $facility->location }}</span>
                            <a href="{{ route('facilities.show', $facility->slug) }}" class="font-semibold text-obsidian hover:text-gold transition">Detail Lab &rarr;</a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
@endsection
