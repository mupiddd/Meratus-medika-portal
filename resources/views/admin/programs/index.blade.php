@extends('layouts.admin')

@section('title', 'Program Studi')
@section('page_title', 'Manajemen Program Studi')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <form method="GET" class="flex gap-2 flex-1 max-w-md">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari program studi..." class="rounded-xl border border-obsidian/15 bg-white px-3.5 py-2 text-sm flex-1">
            <button type="submit" class="px-4 py-2 rounded-xl bg-obsidian text-alabaster text-xs font-semibold">Cari</button>
        </form>
        <a href="{{ route('admin.study-programs.create') }}" class="px-5 py-2.5 rounded-full bg-obsidian text-alabaster text-xs font-semibold text-center shrink-0">+ Tambah Prodi</a>
    </div>

    <div class="bg-white rounded-3xl border border-obsidian/10 overflow-hidden shadow-xs">
        <div tabindex="0" role="region" aria-label="Daftar Program Studi" class="table-scroll-region">
            <table class="w-full text-left text-sm">
                <thead class="bg-alabaster border-b border-obsidian/10 text-xs uppercase tracking-wider text-muted">
                    <tr>
                        <th class="px-5 py-3.5">Program Studi</th>
                        <th class="px-5 py-3.5">Jenjang</th>
                        <th class="px-5 py-3.5">Akreditasi</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-obsidian/8">
                    @foreach($programs as $program)
                        <tr class="hover:bg-alabaster/50">
                            <td class="px-5 py-4">
                                <p class="font-semibold text-obsidian">{{ $program->name }}</p>
                                <p class="text-xs text-muted">{{ $program->slug }}</p>
                            </td>
                            <td class="px-5 py-4 font-semibold">{{ $program->degree }}</td>
                            <td class="px-5 py-4 text-xs text-muted">{{ $program->accreditation }}</td>
                            <td class="px-5 py-4 text-xs font-semibold">{{ $program->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                            <td class="px-5 py-4 text-right whitespace-nowrap space-x-2">
                                <a href="{{ route('admin.study-programs.edit', $program) }}" class="text-xs font-semibold text-obsidian hover:text-gold">Edit</a>
                                <form method="POST" action="{{ route('admin.study-programs.destroy', $program) }}" class="inline" onsubmit="return confirm('Hapus program studi ini?')">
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

    <div class="mt-6">{{ $programs->links() }}</div>
@endsection
