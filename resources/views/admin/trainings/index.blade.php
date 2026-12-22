@extends('layouts.admin')

@section('title', 'Jadwal Pelatihan & Sertifikasi')
@section('page_title', 'Manajemen Pelatihan & Sertifikasi')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <form method="GET" class="flex flex-wrap gap-2 flex-1">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari pelatihan atau penyelenggara..." class="rounded-xl border border-obsidian/15 bg-white px-3.5 py-2 text-sm flex-1 min-w-[200px]">
            <select name="status" class="rounded-xl border border-obsidian/15 bg-white px-3 py-2 text-sm">
                <option value="">Semua Status</option>
                <option value="open" @selected($status === 'open')>Dibuka</option>
                <option value="ongoing" @selected($status === 'ongoing')>Berlangsung</option>
                <option value="closed" @selected($status === 'closed')>Ditutup</option>
                <option value="completed" @selected($status === 'completed')>Selesai</option>
            </select>
            <button type="submit" class="px-4 py-2 rounded-xl bg-obsidian text-alabaster text-xs font-semibold">Cari</button>
        </form>

        <a href="{{ route('admin.trainings.create') }}" class="px-5 py-2.5 rounded-full bg-obsidian text-alabaster text-xs font-semibold hover:bg-obsidian-soft transition text-center shrink-0">
            + Tambah Jadwal Pelatihan
        </a>
    </div>

    <div class="bg-white rounded-3xl border border-obsidian/10 overflow-hidden shadow-xs">
        <div tabindex="0" role="region" aria-label="Daftar Jadwal Pelatihan dan Sertifikasi" class="table-scroll-region">
            <table class="w-full text-left text-sm">
                <thead class="bg-alabaster border-b border-obsidian/10 text-xs uppercase tracking-wider text-muted">
                    <tr>
                        <th class="px-5 py-3.5">Pelatihan &amp; Sertifikasi</th>
                        <th class="px-5 py-3.5">Jadwal &amp; Mode</th>
                        <th class="px-5 py-3.5">Kuota &amp; Biaya</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-obsidian/8">
                    @forelse($trainings as $training)
                        <tr class="hover:bg-alabaster/50">
                            <td class="px-5 py-4 max-w-xs">
                                <p class="font-semibold text-obsidian">{{ $training->title }}</p>
                                <p class="text-xs text-muted">{{ $training->certification_type }} &bull; {{ $training->studyProgram?->name ?? 'Lintas Prodi' }}</p>
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                <p class="text-obsidian font-medium">{{ $training->start_date->translatedFormat('d M Y') }}</p>
                                <p class="text-xs text-muted">{{ strtoupper($training->mode) }} &bull; {{ $training->schedule_time }}</p>
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                <p class="font-semibold text-obsidian">{{ $training->formatted_fee }}</p>
                                <p class="text-xs text-muted">Kuota: {{ $training->quota }}</p>
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $training->status === 'open' ? 'bg-mint-soft text-obsidian' : 'bg-gold-soft text-obsidian' }}">
                                    {{ $training->status_label }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right whitespace-nowrap space-x-2">
                                <a href="{{ route('admin.trainings.edit', $training) }}" class="text-xs font-semibold text-obsidian hover:text-gold">Edit</a>
                                <form method="POST" action="{{ route('admin.trainings.destroy', $training) }}" class="inline" onsubmit="return confirm('Hapus jadwal pelatihan ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-8 text-center text-muted">Belum ada data jadwal pelatihan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">{{ $trainings->links() }}</div>
@endsection
