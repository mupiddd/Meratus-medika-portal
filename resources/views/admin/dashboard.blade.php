@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard Portal')

@section('content')
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-3xl p-5 border border-obsidian/10">
            <p class="text-xs font-semibold uppercase tracking-wider text-muted">Pelatihan Aktif</p>
            <p class="font-editorial text-4xl font-bold text-obsidian mt-1">{{ $counts['trainings_open'] }}</p>
            <p class="text-xs text-mint font-medium mt-1">Dari {{ $counts['trainings_total'] }} total jadwal</p>
        </div>
        <div class="bg-white rounded-3xl p-5 border border-obsidian/10">
            <p class="text-xs font-semibold uppercase tracking-wider text-muted">Berita &amp; Pengumuman</p>
            <p class="font-editorial text-4xl font-bold text-obsidian mt-1">{{ $counts['articles'] }}</p>
            <p class="text-xs text-muted mt-1">Artikel terpublikasi</p>
        </div>
        <div class="bg-white rounded-3xl p-5 border border-obsidian/10">
            <p class="text-xs font-semibold uppercase tracking-wider text-muted">Program Studi</p>
            <p class="font-editorial text-4xl font-bold text-obsidian mt-1">{{ $counts['programs'] }}</p>
            <p class="text-xs text-gold font-medium mt-1">Jenjang D3 &amp; D4</p>
        </div>
        <div class="bg-white rounded-3xl p-5 border border-obsidian/10">
            <p class="text-xs font-semibold uppercase tracking-wider text-muted">Fasilitas Lab</p>
            <p class="font-editorial text-4xl font-bold text-obsidian mt-1">{{ $counts['facilities'] }}</p>
            <p class="text-xs text-muted mt-1">{{ auth()->user()->isAdmin() ? $counts['users'] . ' Pengguna terdaftar' : 'Akses Editor aktif' }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-7 bg-white rounded-3xl border border-obsidian/10 p-6">
            <div class="flex items-center justify-between gap-3 mb-4">
                <h2 class="font-editorial text-2xl font-semibold text-obsidian">Jadwal Pelatihan &amp; Sertifikasi</h2>
                <a href="{{ route('admin.trainings.create') }}" class="px-3.5 py-1.5 rounded-full bg-obsidian text-alabaster text-xs font-semibold shrink-0 whitespace-nowrap">+ Tambah</a>
            </div>
            <div class="divide-y divide-obsidian/8">
                @foreach($upcomingTrainings as $training)
                    <div class="py-3.5 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-obsidian truncate">{{ $training->title }}</p>
                            <p class="text-xs text-muted">{{ $training->start_date->translatedFormat('d M Y') }} &bull; {{ $training->certification_type }} &bull; {{ $training->formatted_fee }}</p>
                        </div>
                        <a href="{{ route('admin.trainings.edit', $training) }}" class="text-xs font-semibold text-gold hover:text-obsidian shrink-0">Edit</a>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="lg:col-span-5 bg-white rounded-3xl border border-obsidian/10 p-6">
            <div class="flex items-center justify-between gap-3 mb-4">
                <h2 class="font-editorial text-2xl font-semibold text-obsidian">Berita &amp; Pengumuman Terbaru</h2>
                <a href="{{ route('admin.articles.create') }}" class="px-3.5 py-1.5 rounded-full bg-obsidian text-alabaster text-xs font-semibold shrink-0 whitespace-nowrap">+ Tambah</a>
            </div>
            <div class="divide-y divide-obsidian/8">
                @foreach($recentArticles as $article)
                    <div class="py-3.5 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-obsidian truncate">{{ $article->title }}</p>
                            <p class="text-xs text-muted">{{ $article->category_label }} &bull; {{ optional($article->published_at)->translatedFormat('d M Y') }}</p>
                        </div>
                        <a href="{{ route('admin.articles.edit', $article) }}" class="text-xs font-semibold text-gold hover:text-obsidian shrink-0">Edit</a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
