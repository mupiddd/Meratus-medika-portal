@extends('layouts.admin')

@section('title', $isEdit ? 'Edit Pengguna' : 'Tambah Pengguna')
@section('page_title', $isEdit ? 'Edit Pengguna' : 'Tambah Pengguna Baru')

@section('content')
    <div class="bg-white rounded-3xl border border-obsidian/10 p-6 sm:p-8 max-w-xl">
        @if($errors->any())
            <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-xs text-rose-700 space-y-1">
                @foreach($errors->all() as $error) <p>&bull; {{ $error }}</p> @endforeach
            </div>
        @endif

        <form method="POST" action="{{ $isEdit ? route('admin.users.update', $user) : route('admin.users.store') }}" class="space-y-4">
            @csrf
            @if($isEdit) @method('PUT') @endif

            <div>
                <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-muted mb-1.5">Nama Lengkap *</label>
                <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required class="w-full rounded-xl border border-obsidian/15 bg-alabaster px-4 py-2.5 text-sm">
            </div>
            <div>
                <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-muted mb-1.5">Email *</label>
                <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required class="w-full rounded-xl border border-obsidian/15 bg-alabaster px-4 py-2.5 text-sm">
            </div>
            <div>
                <label for="role" class="block text-xs font-semibold uppercase tracking-wider text-muted mb-1.5">Role *</label>
                <select id="role" name="role" class="w-full rounded-xl border border-obsidian/15 bg-alabaster px-4 py-2.5 text-sm">
                    <option value="editor" @selected(old('role', $user->role) === 'editor')>Editor (Berita, Pengumuman &amp; Pelatihan)</option>
                    <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin (Akses Penuh Semua Modul)</option>
                </select>
            </div>
            <div>
                <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-muted mb-1.5">
                    Kata Sandi {{ $isEdit ? '(Kosongkan jika tidak diubah)' : '*' }}
                </label>
                <input id="password" name="password" type="password" {{ $isEdit ? '' : 'required' }} class="w-full rounded-xl border border-obsidian/15 bg-alabaster px-4 py-2.5 text-sm">
            </div>
            <div>
                <label for="password_confirmation" class="block text-xs font-semibold uppercase tracking-wider text-muted mb-1.5">Konfirmasi Kata Sandi</label>
                <input id="password_confirmation" name="password_confirmation" type="password" {{ $isEdit ? '' : 'required' }} class="w-full rounded-xl border border-obsidian/15 bg-alabaster px-4 py-2.5 text-sm">
            </div>

            <div class="pt-4 border-t border-obsidian/10 flex gap-3">
                <button type="submit" class="px-6 py-2.5 rounded-full bg-obsidian text-alabaster text-sm font-semibold">Simpan</button>
                <a href="{{ route('admin.users.index') }}" class="px-5 py-2.5 rounded-full border border-obsidian/15 text-sm font-semibold text-muted">Batal</a>
            </div>
        </form>
    </div>
@endsection
