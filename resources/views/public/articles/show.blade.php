@extends('layouts.public')

@section('title', $article->title)

@section('content')
    <article class="py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="text-xs text-muted mb-5 flex items-center gap-2">
                <a href="{{ route('home') }}" class="hover:text-gold">Beranda</a>
                <span>/</span>
                <a href="{{ route('articles.index') }}" class="hover:text-gold">Berita &amp; Pengumuman</a>
                <span>/</span>
                <span class="text-obsidian font-medium">{{ $article->category_label }}</span>
            </nav>

            <div class="flex items-center gap-3 mb-3">
                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $article->category === 'pengumuman' ? 'bg-mint-soft text-obsidian' : 'bg-gold-soft text-obsidian' }}">
                    {{ $article->category_label }}
                </span>
                <span class="text-xs text-muted">{{ optional($article->published_at)->translatedFormat('d F Y') }}</span>
                @if($article->author)
                    <span class="text-xs text-muted">&bull; Oleh {{ $article->author->name }}</span>
                @endif
            </div>

            <h1 class="font-editorial text-3xl sm:text-5xl font-semibold text-obsidian leading-tight mb-6">
                {{ $article->title }}
            </h1>

            @if($article->image_url)
                <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="w-full h-64 sm:h-96 object-cover rounded-3xl border border-obsidian/10 mb-8">
            @endif

            <div class="bg-white rounded-3xl p-6 sm:p-10 border border-obsidian/10 space-y-5 text-base text-ink leading-relaxed whitespace-pre-line">
                {{ $article->body }}
            </div>

            @if($relatedArticles->isNotEmpty())
                <div class="mt-14">
                    <h2 class="font-editorial text-3xl font-semibold text-obsidian mb-5">Bacaan Terkait</h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        @foreach($relatedArticles as $item)
                            <a href="{{ route('articles.show', $item->slug) }}" class="bg-white rounded-2xl p-5 border border-obsidian/10 hover:border-gold transition">
                                <span class="text-[11px] font-semibold uppercase tracking-wider text-gold">{{ $item->category_label }}</span>
                                <h3 class="font-editorial text-xl font-semibold text-obsidian mt-1">{{ $item->title }}</h3>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </article>
@endsection
