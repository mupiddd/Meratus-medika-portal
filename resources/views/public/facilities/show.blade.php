@extends('layouts.public')

@section('title', $facility->name)

@section('content')
    <section class="bg-obsidian text-alabaster py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="text-xs text-alabaster/65 mb-4 flex items-center gap-2">
                <a href="{{ route('home') }}" class="hover:text-gold">Beranda</a>
                <span>/</span>
                <a href="{{ route('facilities.index') }}" class="hover:text-gold">Fasilitas</a>
                <span>/</span>
                <span class="text-gold">{{ $facility->name }}</span>
            </nav>
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-gold mb-2">{{ $facility->category }}</p>
            <h1 class="font-editorial text-4xl sm:text-5xl font-semibold text-white">{{ $facility->name }}</h1>
        </div>
    </section>

    <section class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-8 bg-white rounded-3xl overflow-hidden border border-obsidian/10">
                <img src="{{ $facility->image_url ?? asset('images/lab-clinical.jpg') }}" alt="{{ $facility->name }}" class="w-full h-64 sm:h-96 object-cover">
                <div class="p-6 sm:p-8 space-y-5">
                    <div class="grid grid-cols-2 gap-4 p-4 rounded-2xl bg-alabaster border border-obsidian/8 text-sm">
                        <div>
                            <span class="block text-xs text-muted">Lokasi Ruang</span>
                            <span class="font-semibold text-obsidian">{{ $facility->location }}</span>
                        </div>
                        <div>
                            <span class="block text-xs text-muted">Kapasitas Praktikum</span>
                            <span class="font-semibold text-obsidian">{{ $facility->capacity }} Mahasiswa / Sesi</span>
                        </div>
                    </div>
                    <h2 class="font-editorial text-3xl font-semibold text-obsidian">Spesifikasi &amp; Fungsi Laboratorium</h2>
                    <p class="text-sm sm:text-base text-muted leading-relaxed whitespace-pre-line">{{ $facility->description }}</p>
                </div>
            </div>

            <aside class="lg:col-span-4">
                <div class="bg-white rounded-3xl p-6 border border-obsidian/10">
                    <h3 class="font-editorial text-2xl font-semibold text-obsidian mb-4">Fasilitas Lainnya</h3>
                    <ul class="space-y-2.5">
                        @foreach($otherFacilities as $other)
                            <li>
                                <a href="{{ route('facilities.show', $other->slug) }}"
                                   class="block p-3.5 rounded-2xl bg-alabaster hover:bg-gold-soft/45 transition">
                                    <p class="text-sm font-semibold text-obsidian">{{ $other->name }}</p>
                                    <p class="text-xs text-muted mt-0.5">{{ $other->location }}</p>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </aside>
        </div>
    </section>
@endsection
