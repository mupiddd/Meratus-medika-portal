@extends('layouts.public')

@section('title', 'Profil & Visi-Misi')

@section('content')
    <section class="bg-obsidian text-alabaster py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="text-xs font-semibold uppercase tracking-[0.22em] text-gold mb-2">Tentang Institusi</p>
            <h1 class="font-editorial text-4xl sm:text-5xl font-semibold text-white">
                Profil {{ $siteSetting->institution_name ?? 'Akademi Keperawatan Meratus Medika' }}
            </h1>
            <p class="text-base text-alabaster/75 mt-3 max-w-2xl">
                {{ $siteSetting->tagline ?? 'Excellence in Modern Healthcare & Clinical Mastery' }}
            </p>
        </div>
    </section>

    <section class="py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <div class="lg:col-span-7 bg-white rounded-3xl p-7 sm:p-9 border border-obsidian/10 space-y-5">
                    <span class="text-xs font-semibold uppercase tracking-[0.2em] text-gold">Sejarah &amp; Identitas</span>
                    <h2 class="font-editorial text-3xl font-semibold text-obsidian">Dedikasi untuk Pendidikan Kesehatan Modern</h2>
                    <p class="text-sm sm:text-base text-muted leading-relaxed whitespace-pre-line">
                        {{ $siteSetting->history ?? '' }}
                    </p>
                    <hr class="border-obsidian/10">
                    <span class="text-xs font-semibold uppercase tracking-[0.2em] text-gold block">Sambutan Direktur</span>
                    <blockquote class="border-l-2 border-gold pl-5 text-sm sm:text-base text-ink leading-relaxed">
                        "{{ $siteSetting->director_message ?? '' }}"
                    </blockquote>
                    <p class="text-sm font-semibold text-obsidian">
                        {{ $siteSetting->director_name ?? '' }} — <span class="font-normal text-muted">{{ $siteSetting->director_title ?? '' }}</span>
                    </p>
                </div>

                <div class="lg:col-span-5 space-y-6">
                    <div class="bg-obsidian text-alabaster rounded-3xl p-7 border border-gold/30">
                        <span class="text-xs font-semibold uppercase tracking-[0.2em] text-gold">Visi</span>
                        <h3 class="font-editorial text-2xl font-semibold text-white mt-2 mb-3">Arah Masa Depan</h3>
                        <p class="text-sm text-alabaster/85 leading-relaxed">{{ $siteSetting->vision ?? '' }}</p>
                    </div>

                    <div class="bg-white rounded-3xl p-7 border border-obsidian/10">
                        <span class="text-xs font-semibold uppercase tracking-[0.2em] text-gold">Misi</span>
                        <h3 class="font-editorial text-2xl font-semibold text-obsidian mt-2 mb-4">Komitmen Utama</h3>
                        <ol class="space-y-3">
                            @foreach(($siteSetting?->mission_list ?? []) as $index => $mission)
                                <li class="flex gap-3 text-sm text-muted leading-relaxed">
                                    <span class="w-6 h-6 rounded-full bg-gold-soft text-obsidian text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">{{ $index + 1 }}</span>
                                    <span>{{ $mission }}</span>
                                </li>
                            @endforeach
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
