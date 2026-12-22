@extends('layouts.admin')

@section('title', $isEdit ? 'Edit Konten' : 'Tambah Konten')
@section('page_title', $isEdit ? 'Edit Berita / Pengumuman' : 'Tambah Berita / Pengumuman')

@section('content')
    <div class="bg-white rounded-3xl border border-obsidian/10 p-6 sm:p-8 max-w-4xl">
        @if($errors->any())
            <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-xs text-rose-700 space-y-1">
                @foreach($errors->all() as $error)
                    <p>&bull; {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ $isEdit ? route('admin.articles.update', $article) : route('admin.articles.store') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @if($isEdit) @method('PUT') @endif

            <div>
                <label for="title" class="block text-xs font-semibold uppercase tracking-wider text-muted mb-1.5">Judul *</label>
                <input id="title" name="title" type="text" value="{{ old('title', $article->title) }}" required class="w-full rounded-xl border border-obsidian/15 bg-alabaster px-4 py-2.5 text-sm">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="category" class="block text-xs font-semibold uppercase tracking-wider text-muted mb-1.5">Kategori *</label>
                    <select id="category" name="category" required class="w-full rounded-xl border border-obsidian/15 bg-alabaster px-4 py-2.5 text-sm">
                        <option value="berita" @selected(old('category', $article->category) === 'berita')>Berita Kampus</option>
                        <option value="pengumuman" @selected(old('category', $article->category) === 'pengumuman')>Pengumuman Akademik</option>
                    </select>
                </div>
                <div>
                    <label for="published_at" class="block text-xs font-semibold uppercase tracking-wider text-muted mb-1.5">Tanggal Terbit</label>
                    <input id="published_at" name="published_at" type="datetime-local" value="{{ old('published_at', optional($article->published_at)->format('Y-m-d\TH:i')) }}" class="w-full rounded-xl border border-obsidian/15 bg-alabaster px-4 py-2.5 text-sm">
                </div>
            </div>

            <div>
                <label for="excerpt" class="block text-xs font-semibold uppercase tracking-wider text-muted mb-1.5">Ringkasan Singkat *</label>
                <textarea id="excerpt" name="excerpt" rows="2" required class="w-full rounded-xl border border-obsidian/15 bg-alabaster px-4 py-2.5 text-sm">{{ old('excerpt', $article->excerpt) }}</textarea>
            </div>

            <div>
                <label for="body" class="block text-xs font-semibold uppercase tracking-wider text-muted mb-1.5">Isi Konten *</label>
                <textarea id="body" name="body" rows="7" required class="w-full rounded-xl border border-obsidian/15 bg-alabaster px-4 py-2.5 text-sm">{{ old('body', $article->body) }}</textarea>
            </div>

            <div>
                <label for="image" class="block text-xs font-semibold uppercase tracking-wider text-muted mb-1.5">Gambar Sampul (Opsional, maks 2MB)</label>
                <input id="image" name="image" type="file" accept="image/*" class="block w-full text-sm text-muted">
                @if($article->image_url)
                    <img src="{{ $article->image_url }}" alt="Sampul saat ini" class="mt-3 h-28 rounded-xl border border-obsidian/10 object-cover">
                @endif
            </div>

            <label class="inline-flex items-center gap-2 text-sm text-ink">
                <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $article->is_published)) class="rounded border-obsidian/20">
                <span>Publikasikan ke halaman publik</span>
            </label>

            <div class="pt-4 border-t border-obsidian/10 flex items-center gap-3">
                <button type="submit" class="px-6 py-2.5 rounded-full bg-obsidian text-alabaster text-sm font-semibold">{{ $isEdit ? 'Simpan Perubahan' : 'Terbitkan' }}</button>
                <a href="{{ route('admin.articles.index') }}" class="px-5 py-2.5 rounded-full border border-obsidian/15 text-sm font-semibold text-muted">Batal</a>
            </div>
        </form>
    </div>
@endsection
