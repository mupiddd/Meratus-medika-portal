@extends('layouts.public')

@section('title', 'Masuk Portal Admin')

@section('content')
    <section class="py-16 px-4">
        <div class="max-w-md mx-auto bg-white rounded-3xl border border-obsidian/10 shadow-xl p-7 sm:p-9">
            <div class="text-center mb-7">
                <img src="{{ asset('images/logo-meratus-medika.png') }}" alt="Logo Meratus Medika" class="w-16 h-16 mx-auto rounded-xl border border-gold/40 p-0.5 mb-3">
                <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-gold">Portal Manajemen Konten</p>
                <h1 class="font-editorial text-3xl font-semibold text-obsidian mt-1">Masuk ke Panel Admin</h1>
                <p class="text-xs text-muted mt-1">Khusus Administrator dan Editor Akademi Keperawatan Meratus Medika.</p>
            </div>

            @if($errors->any())
                <div class="mb-5 p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-xs text-rose-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-muted mb-1.5">Email Institusi</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="email"
                        placeholder="admin@meratusmedika.ac.id"
                        class="w-full rounded-xl border border-obsidian/15 bg-alabaster px-4 py-2.5 text-sm text-ink focus:border-gold focus:bg-white focus:outline-none"
                    >
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-muted mb-1.5">Kata Sandi</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        required
                        autocomplete="current-password"
                        placeholder="••••••••"
                        class="w-full rounded-xl border border-obsidian/15 bg-alabaster px-4 py-2.5 text-sm text-ink focus:border-gold focus:bg-white focus:outline-none"
                    >
                </div>

                <label class="inline-flex items-center gap-2 text-xs text-muted cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-obsidian/20 text-obsidian focus:ring-gold">
                    <span>Ingat sesi saya di perangkat ini</span>
                </label>

                <button type="submit" class="w-full py-3 rounded-full bg-obsidian text-alabaster text-sm font-semibold hover:bg-obsidian-soft transition shadow-md">
                    Masuk ke Dashboard
                </button>
            </form>
        </div>
    </section>
@endsection
