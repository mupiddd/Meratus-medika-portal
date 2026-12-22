@extends('layouts.public')

@section('title', $category === 'pengumuman' ? 'Pengumuman Akademik' : ($category === 'berita' ? 'Berita Kampus' : 'Berita & Pengumuman'))

@section('content')
    <section class="bg-obsidian text-alabaster py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="text-xs font-semibold uppercase tracking-[0.22em] text-gold mb-2">Informasi Kampus</p>
            <h1 class="font-editorial text-4xl sm:text-5xl font-semibold text-white">
                @if($category === 'pengumuman')
                    Pengumuman Akademik
                @elseif($category === 'berita')
                    Berita Kampus
                @else
                    Berita &amp; Pengumuman
                @endif
            </h1>
            <p class="text-sm sm:text-base text-alabaster/75 mt-3 max-w-2xl">
                Ikuti perkembangan prestasi mahasiswa, inovasi laboratorium, serta pengumuman akademik resmi Akademi Keperawatan Meratus Medika.
            </p>
        </div>
    </section>

    <section class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('articles.index') }}" class="px-4 py-2 rounded-full text-xs font-semibold border transition {{ $category === '' ? 'bg-obsidian text-alabaster border-obsidian' : 'bg-white text-obsidian border-obsidian/15 hover:border-gold' }}">Semua</a>
                    <a href="{{ route('news.index') }}" class="px-4 py-2 rounded-full text-xs font-semibold border transition {{ $category === 'berita' ? 'bg-obsidian text-alabaster border-obsidian' : 'bg-white text-obsidian border-obsidian/15 hover:border-gold' }}">Berita Kampus</a>
                    <a href="{{ route('announcements.index') }}" class="px-4 py-2 rounded-full text-xs font-semibold border transition {{ $category === 'pengumuman' ? 'bg-obsidian text-alabaster border-obsidian' : 'bg-white text-obsidian border-obsidian/15 hover:border-gold' }}">Pengumuman</a>
                </div>

                <form method="GET" action="{{ route('articles.index') }}" class="flex gap-2 w-full md:w-80">
                    @if($category)
                        <input type="hidden" name="category" value="{{ $category }}">
                    @endif
                    <input type="text" name="q" value="{{ $search }}" placeholder="Cari berita atau pengumuman..." class="flex-1 rounded-full border border-obsidian/15 bg-white px-4 py-2 text-sm focus:border-gold focus:outline-none">
                    <button type="submit" class="px-4 py-2 rounded-full bg-obsidian text-alabaster text-xs font-semibold">Cari</button>
                </form>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($articles as $article)
                    <article class="bg-white rounded-3xl border border-obsidian/10 overflow-hidden hover:border-gold hover:shadow-lg transition flex flex-col">
                        <div class="h-44 bg-obsidian relative overflow-hidden">
                            <img src="{{ $article->image_url ?? asset('images/hero-campus.jpg') }}" alt="{{ $article->title }}" class="w-full h-full object-cover">
                            <span class="absolute top-3 left-3 px-3 py-1 rounded-full text-[11px] font-semibold {{ $article->category === 'pengumuman' ? 'bg-mint text-white' : 'bg-obsidian/90 text-gold' }}">
                                {{ $article->category_label }}
                            </span>
                        </div>
                        <div class="p-6 flex-1 flex flex-col">
                            <span class="text-xs text-muted">{{ optional($article->published_at)->translatedFormat('d M Y') }}</span>
                            <h2 class="font-editorial text-2xl font-semibold text-obsidian mt-1 mb-2.5 leading-snug">
                                <a href="{{ route('articles.show', $article->slug) }}" class="hover:text-gold transition">{{ $article->title }}</a>
                            </h2>
                            <p class="text-sm text-muted line-clamp-3 mb-5">{{ $article->excerpt }}</p>
                            <a href="{{ route('articles.show', $article->slug) }}" class="mt-auto text-xs font-semibold text-obsidian hover:text-gold transition">
                                Baca Selengkapnya &rarr;
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full bg-white rounded-3xl p-12 text-center border border-obsidian/10 text-muted">
                        Belum ada artikel yang cocok dengan pencarian Anda.
                    </div>
                @endforelse
            </div>

            @if($articles->hasPages())
                <div class="mt-10">{{ $articles->links() }}</div>
            @endif
        </div>
    </section>
@endsection
