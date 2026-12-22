@extends('layouts.admin')

@section('title', $isEdit ? 'Edit Fasilitas' : 'Tambah Fasilitas')
@section('page_title', $isEdit ? 'Edit Fasilitas Laboratorium' : 'Tambah Fasilitas Laboratorium')

@section('content')
    <div class="bg-white rounded-3xl border border-obsidian/10 p-6 sm:p-8 max-w-3xl">
        @if($errors->any())
            <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-xs text-rose-700 space-y-1">
                @foreach($errors->all() as $error) <p>&bull; {{ $error }}</p> @endforeach
            </div>
        @endif

        <form method="POST" action="{{ $isEdit ? route('admin.facilities.update', $facility) : route('admin.facilities.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @if($isEdit) @method('PUT') @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-muted mb-1.5">Nama Laboratorium / Fasilitas *</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $facility->name) }}" required class="w-full rounded-xl border border-obsidian/15 bg-alabaster px-4 py-2.5 text-sm">
                </div>
                <div>
                    <label for="category" class="block text-xs font-semibold uppercase tracking-wider text-muted mb-1.5">Kategori *</label>
                    <input id="category" name="category" type="text" value="{{ old('category', $facility->category) }}" required class="w-full rounded-xl border border-obsidian/15 bg-alabaster px-4 py-2.5 text-sm">
                </div>
                <div>
                    <label for="capacity" class="block text-xs font-semibold uppercase tracking-wider text-muted mb-1.5">Kapasitas *</label>
                    <input id="capacity" name="capacity" type="number" min="1" value="{{ old('capacity', $facility->capacity) }}" required class="w-full rounded-xl border border-obsidian/15 bg-alabaster px-4 py-2.5 text-sm">
                </div>
                <div class="md:col-span-2">
                    <label for="location" class="block text-xs font-semibold uppercase tracking-wider text-muted mb-1.5">Lokasi Gedung/Lantai *</label>
                    <input id="location" name="location" type="text" value="{{ old('location', $facility->location) }}" required class="w-full rounded-xl border border-obsidian/15 bg-alabaster px-4 py-2.5 text-sm">
                </div>
            </div>

            <div>
                <label for="description" class="block text-xs font-semibold uppercase tracking-wider text-muted mb-1.5">Deskripsi Fasilitas *</label>
                <textarea id="description" name="description" rows="4" required class="w-full rounded-xl border border-obsidian/15 bg-alabaster px-4 py-2.5 text-sm">{{ old('description', $facility->description) }}</textarea>
            </div>

            <div>
                <label for="image" class="block text-xs font-semibold uppercase tracking-wider text-muted mb-1.5">Foto Laboratorium (Opsional)</label>
                <input id="image" name="image" type="file" accept="image/*" class="block w-full text-sm text-muted">
            </div>

            <label class="inline-flex items-center gap-2 text-sm">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $facility->is_active)) class="rounded">
                <span>Tampilkan di portal publik</span>
            </label>

            <div class="pt-4 border-t border-obsidian/10 flex gap-3">
                <button type="submit" class="px-6 py-2.5 rounded-full bg-obsidian text-alabaster text-sm font-semibold">Simpan</button>
                <a href="{{ route('admin.facilities.index') }}" class="px-5 py-2.5 rounded-full border border-obsidian/15 text-sm font-semibold text-muted">Batal</a>
            </div>
        </form>
    </div>
@endsection
