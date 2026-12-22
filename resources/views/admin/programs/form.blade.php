@extends('layouts.admin')

@section('title', $isEdit ? 'Edit Program Studi' : 'Tambah Program Studi')
@section('page_title', $isEdit ? 'Edit Program Studi' : 'Tambah Program Studi')

@section('content')
    <div class="bg-white rounded-3xl border border-obsidian/10 p-6 sm:p-8 max-w-3xl">
        @if($errors->any())
            <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-xs text-rose-700 space-y-1">
                @foreach($errors->all() as $error) <p>&bull; {{ $error }}</p> @endforeach
            </div>
        @endif

        <form method="POST" action="{{ $isEdit ? route('admin.study-programs.update', $program) : route('admin.study-programs.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @if($isEdit) @method('PUT') @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-muted mb-1.5">Nama Program Studi *</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $program->name) }}" required class="w-full rounded-xl border border-obsidian/15 bg-alabaster px-4 py-2.5 text-sm">
                </div>
                <div>
                    <label for="degree" class="block text-xs font-semibold uppercase tracking-wider text-muted mb-1.5">Jenjang *</label>
                    <select id="degree" name="degree" class="w-full rounded-xl border border-obsidian/15 bg-alabaster px-4 py-2.5 text-sm">
                        <option value="D3" @selected(old('degree', $program->degree) === 'D3')>D3</option>
                        <option value="D4" @selected(old('degree', $program->degree) === 'D4')>D4</option>
                    </select>
                </div>
                <div>
                    <label for="accreditation" class="block text-xs font-semibold uppercase tracking-wider text-muted mb-1.5">Akreditasi *</label>
                    <input id="accreditation" name="accreditation" type="text" value="{{ old('accreditation', $program->accreditation) }}" required class="w-full rounded-xl border border-obsidian/15 bg-alabaster px-4 py-2.5 text-sm">
                </div>
                <div>
                    <label for="sort_order" class="block text-xs font-semibold uppercase tracking-wider text-muted mb-1.5">Urutan Tampil *</label>
                    <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $program->sort_order) }}" required class="w-full rounded-xl border border-obsidian/15 bg-alabaster px-4 py-2.5 text-sm">
                </div>
                <div>
                    <label for="image" class="block text-xs font-semibold uppercase tracking-wider text-muted mb-1.5">Foto (Opsional)</label>
                    <input id="image" name="image" type="file" accept="image/*" class="block w-full text-sm text-muted">
                </div>
            </div>

            <div>
                <label for="short_description" class="block text-xs font-semibold uppercase tracking-wider text-muted mb-1.5">Deskripsi Singkat *</label>
                <textarea id="short_description" name="short_description" rows="2" required class="w-full rounded-xl border border-obsidian/15 bg-alabaster px-4 py-2.5 text-sm">{{ old('short_description', $program->short_description) }}</textarea>
            </div>
            <div>
                <label for="description" class="block text-xs font-semibold uppercase tracking-wider text-muted mb-1.5">Deskripsi Lengkap *</label>
                <textarea id="description" name="description" rows="4" required class="w-full rounded-xl border border-obsidian/15 bg-alabaster px-4 py-2.5 text-sm">{{ old('description', $program->description) }}</textarea>
            </div>
            <div>
                <label for="career_prospects" class="block text-xs font-semibold uppercase tracking-wider text-muted mb-1.5">Prospek Karier</label>
                <textarea id="career_prospects" name="career_prospects" rows="2" class="w-full rounded-xl border border-obsidian/15 bg-alabaster px-4 py-2.5 text-sm">{{ old('career_prospects', $program->career_prospects) }}</textarea>
            </div>

            <label class="inline-flex items-center gap-2 text-sm">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $program->is_active)) class="rounded">
                <span>Aktif ditampilkan di portal publik</span>
            </label>

            <div class="pt-4 border-t border-obsidian/10 flex gap-3">
                <button type="submit" class="px-6 py-2.5 rounded-full bg-obsidian text-alabaster text-sm font-semibold">Simpan</button>
                <a href="{{ route('admin.study-programs.index') }}" class="px-5 py-2.5 rounded-full border border-obsidian/15 text-sm font-semibold text-muted">Batal</a>
            </div>
        </form>
    </div>
@endsection
