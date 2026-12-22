@extends('layouts.admin')

@section('title', 'Profil & Visi-Misi')
@section('page_title', 'Pengaturan Profil Institusi')

@section('content')
    <div class="bg-white rounded-3xl border border-obsidian/10 p-6 sm:p-8 max-w-4xl">
        @if($errors->any())
            <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-xs text-rose-700 space-y-1">
                @foreach($errors->all() as $error) <p>&bull; {{ $error }}</p> @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="institution_name" class="block text-xs font-semibold uppercase tracking-wider text-muted mb-1.5">Nama Institusi *</label>
                    <input id="institution_name" name="institution_name" type="text" value="{{ old('institution_name', $setting->institution_name) }}" required class="w-full rounded-xl border border-obsidian/15 bg-alabaster px-4 py-2.5 text-sm">
                </div>
                <div>
                    <label for="tagline" class="block text-xs font-semibold uppercase tracking-wider text-muted mb-1.5">Tagline *</label>
                    <input id="tagline" name="tagline" type="text" value="{{ old('tagline', $setting->tagline) }}" required class="w-full rounded-xl border border-obsidian/15 bg-alabaster px-4 py-2.5 text-sm">
                </div>
                <div>
                    <label for="director_name" class="block text-xs font-semibold uppercase tracking-wider text-muted mb-1.5">Nama Direktur *</label>
                    <input id="director_name" name="director_name" type="text" value="{{ old('director_name', $setting->director_name) }}" required class="w-full rounded-xl border border-obsidian/15 bg-alabaster px-4 py-2.5 text-sm">
                </div>
                <div>
                    <label for="director_title" class="block text-xs font-semibold uppercase tracking-wider text-muted mb-1.5">Jabatan Direktur *</label>
                    <input id="director_title" name="director_title" type="text" value="{{ old('director_title', $setting->director_title) }}" required class="w-full rounded-xl border border-obsidian/15 bg-alabaster px-4 py-2.5 text-sm">
                </div>
            </div>

            <div>
                <label for="director_message" class="block text-xs font-semibold uppercase tracking-wider text-muted mb-1.5">Sambutan Direktur *</label>
                <textarea id="director_message" name="director_message" rows="4" required class="w-full rounded-xl border border-obsidian/15 bg-alabaster px-4 py-2.5 text-sm">{{ old('director_message', $setting->director_message) }}</textarea>
            </div>
            <div>
                <label for="vision" class="block text-xs font-semibold uppercase tracking-wider text-muted mb-1.5">Visi Institusi *</label>
                <textarea id="vision" name="vision" rows="3" required class="w-full rounded-xl border border-obsidian/15 bg-alabaster px-4 py-2.5 text-sm">{{ old('vision', $setting->vision) }}</textarea>
            </div>
            <div>
                <label for="mission" class="block text-xs font-semibold uppercase tracking-wider text-muted mb-1.5">Misi Institusi (Satu baris per butir) *</label>
                <textarea id="mission" name="mission" rows="5" required class="w-full rounded-xl border border-obsidian/15 bg-alabaster px-4 py-2.5 text-sm">{{ old('mission', $setting->mission) }}</textarea>
            </div>
            <div>
                <label for="history" class="block text-xs font-semibold uppercase tracking-wider text-muted mb-1.5">Sejarah Singkat</label>
                <textarea id="history" name="history" rows="3" class="w-full rounded-xl border border-obsidian/15 bg-alabaster px-4 py-2.5 text-sm">{{ old('history', $setting->history) }}</textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label for="address" class="block text-xs font-semibold uppercase tracking-wider text-muted mb-1.5">Alamat Kampus *</label>
                    <input id="address" name="address" type="text" value="{{ old('address', $setting->address) }}" required class="w-full rounded-xl border border-obsidian/15 bg-alabaster px-4 py-2.5 text-sm">
                </div>
                <div>
                    <label for="phone" class="block text-xs font-semibold uppercase tracking-wider text-muted mb-1.5">Telepon *</label>
                    <input id="phone" name="phone" type="text" value="{{ old('phone', $setting->phone) }}" required class="w-full rounded-xl border border-obsidian/15 bg-alabaster px-4 py-2.5 text-sm">
                </div>
                <div>
                    <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-muted mb-1.5">Email *</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $setting->email) }}" required class="w-full rounded-xl border border-obsidian/15 bg-alabaster px-4 py-2.5 text-sm">
                </div>
                <div>
                    <label for="operating_hours" class="block text-xs font-semibold uppercase tracking-wider text-muted mb-1.5">Jam Layanan *</label>
                    <input id="operating_hours" name="operating_hours" type="text" value="{{ old('operating_hours', $setting->operating_hours) }}" required class="w-full rounded-xl border border-obsidian/15 bg-alabaster px-4 py-2.5 text-sm">
                </div>
                <div>
                    <label for="director_photo" class="block text-xs font-semibold uppercase tracking-wider text-muted mb-1.5">Foto Direktur (Opsional)</label>
                    <input id="director_photo" name="director_photo" type="file" accept="image/*" class="block w-full text-sm text-muted">
                </div>
            </div>

            <div class="pt-4 border-t border-obsidian/10">
                <button type="submit" class="px-6 py-2.5 rounded-full bg-obsidian text-alabaster text-sm font-semibold">Simpan Pengaturan</button>
            </div>
        </form>
    </div>
@endsection
