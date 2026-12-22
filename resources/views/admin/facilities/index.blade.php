@extends('layouts.admin')

@section('title', 'Fasilitas Laboratorium')
@section('page_title', 'Manajemen Fasilitas Laboratorium')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <form method="GET" class="flex gap-2 flex-1 max-w-md">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari laboratorium..." class="rounded-xl border border-obsidian/15 bg-white px-3.5 py-2 text-sm flex-1">
            <button type="submit" class="px-4 py-2 rounded-xl bg-obsidian text-alabaster text-xs font-semibold">Cari</button>
        </form>
        <a href="{{ route('admin.facilities.create') }}" class="px-5 py-2.5 rounded-full bg-obsidian text-alabaster text-xs font-semibold text-center shrink-0">+ Tambah Fasilitas</a>
    </div>

    <div class="bg-white rounded-3xl border border-obsidian/10 overflow-hidden shadow-xs">
        <div tabindex="0" role="region" aria-label="Daftar Fasilitas Laboratorium" class="table-scroll-region">
            <table class="w-full text-left text-sm">
                <thead class="bg-alabaster border-b border-obsidian/10 text-xs uppercase tracking-wider text-muted">
                    <tr>
                        <th class="px-5 py-3.5">Nama Fasilitas</th>
                        <th class="px-5 py-3.5">Kategori</th>
                        <th class="px-5 py-3.5">Lokasi</th>
                        <th class="px-5 py-3.5">Kapasitas</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-obsidian/8">
                    @foreach($facilities as $facility)
                        <tr class="hover:bg-alabaster/50">
                            <td class="px-5 py-4 font-semibold text-obsidian">{{ $facility->name }}</td>
                            <td class="px-5 py-4 text-xs text-muted">{{ $facility->category }}</td>
                            <td class="px-5 py-4 text-xs text-muted">{{ $facility->location }}</td>
                            <td class="px-5 py-4 font-semibold">{{ $facility->capacity }}</td>
                            <td class="px-5 py-4 text-right whitespace-nowrap space-x-2">
                                <a href="{{ route('admin.facilities.edit', $facility) }}" class="text-xs font-semibold text-obsidian hover:text-gold">Edit</a>
                                <form method="POST" action="{{ route('admin.facilities.destroy', $facility) }}" class="inline" onsubmit="return confirm('Hapus fasilitas ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">{{ $facilities->links() }}</div>
@endsection
