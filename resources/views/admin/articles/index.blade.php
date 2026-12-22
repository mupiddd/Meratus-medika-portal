@extends('layouts.admin')

@section('title', 'Berita & Pengumuman')
@section('page_title', 'Manajemen Berita & Pengumuman')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <form method="GET" class="flex flex-wrap gap-2 flex-1">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari judul berita/pengumuman..." class="rounded-xl border border-obsidian/15 bg-white px-3.5 py-2 text-sm flex-1 min-w-[200px]">
            <select name="category" class="rounded-xl border border-obsidian/15 bg-white px-3 py-2 text-sm">
                <option value="">Semua Kategori</option>
                <option value="berita" @selected($category === 'berita')>Berita</option>
                <option value="pengumuman" @selected($category === 'pengumuman')>Pengumuman</option>
            </select>
            <button type="submit" class="px-4 py-2 rounded-xl bg-obsidian text-alabaster text-xs font-semibold">Cari</button>
        </form>
        <a href="{{ route('admin.articles.create') }}" class="px-5 py-2.5 rounded-full bg-obsidian text-alabaster text-xs font-semibold text-center shrink-0">+ Tambah Konten</a>
    </div>

    <div class="bg-white rounded-3xl border border-obsidian/10 overflow-hidden shadow-xs">
        <div tabindex="0" role="region" aria-label="Daftar Berita dan Pengumuman" class="table-scroll-region">
            <table class="w-full text-left text-sm">
                <thead class="bg-alabaster border-b border-obsidian/10 text-xs uppercase tracking-wider text-muted">
                    <tr>
                        <th class="px-5 py-3.5">Judul</th>
                        <th class="px-5 py-3.5">Kategori</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5">Tanggal</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-obsidian/8">
                    @forelse($articles as $article)
                        <tr class="hover:bg-alabaster/50">
                            <td class="px-5 py-4 max-w-sm">
                                <p class="font-semibold text-obsidian">{{ $article->title }}</p>
                                <p class="text-xs text-muted truncate">{{ $article->slug }}</p>
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $article->category === 'pengumuman' ? 'bg-mint-soft text-obsidian' : 'bg-gold-soft text-obsidian' }}">{{ $article->category_label }}</span>
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap text-xs font-semibold">
                                {{ $article->is_published ? 'Terbit' : 'Draf' }}
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap text-xs text-muted">{{ optional($article->published_at)->translatedFormat('d M Y') }}</td>
                            <td class="px-5 py-4 text-right whitespace-nowrap space-x-2">
                                <a href="{{ route('admin.articles.edit', $article) }}" class="text-xs font-semibold text-obsidian hover:text-gold">Edit</a>
                                <form method="POST" action="{{ route('admin.articles.destroy', $article) }}" class="inline" onsubmit="return confirm('Hapus konten ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-8 text-center text-muted">Belum ada berita atau pengumuman.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">{{ $articles->links() }}</div>
@endsection
