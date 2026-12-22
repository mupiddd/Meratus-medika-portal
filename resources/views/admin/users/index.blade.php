@extends('layouts.admin')

@section('title', 'Manajemen Pengguna')
@section('page_title', 'Manajemen Pengguna (Khusus Admin)')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <form method="GET" class="flex gap-2 flex-1 max-w-md">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama atau email..." class="rounded-xl border border-obsidian/15 bg-white px-3.5 py-2 text-sm flex-1">
            <button type="submit" class="px-4 py-2 rounded-xl bg-obsidian text-alabaster text-xs font-semibold">Cari</button>
        </form>
        <a href="{{ route('admin.users.create') }}" class="px-5 py-2.5 rounded-full bg-obsidian text-alabaster text-xs font-semibold text-center shrink-0">+ Tambah Pengguna</a>
    </div>

    <div class="bg-white rounded-3xl border border-obsidian/10 overflow-hidden shadow-xs">
        <div tabindex="0" role="region" aria-label="Daftar Pengguna" class="table-scroll-region">
            <table class="w-full text-left text-sm">
                <thead class="bg-alabaster border-b border-obsidian/10 text-xs uppercase tracking-wider text-muted">
                    <tr>
                        <th class="px-5 py-3.5">Nama</th>
                        <th class="px-5 py-3.5">Email</th>
                        <th class="px-5 py-3.5">Peran (Role)</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-obsidian/8">
                    @foreach($users as $item)
                        <tr class="hover:bg-alabaster/50">
                            <td class="px-5 py-4 font-semibold text-obsidian">{{ $item->name }}</td>
                            <td class="px-5 py-4 text-xs text-muted">{{ $item->email }}</td>
                            <td class="px-5 py-4">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $item->role === 'admin' ? 'bg-obsidian text-gold' : 'bg-mint-soft text-obsidian' }}">
                                    {{ strtoupper($item->role) }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right whitespace-nowrap space-x-2">
                                <a href="{{ route('admin.users.edit', $item) }}" class="text-xs font-semibold text-obsidian hover:text-gold">Edit</a>
                                @if(auth()->id() !== $item->id)
                                    <form method="POST" action="{{ route('admin.users.destroy', $item) }}" class="inline" onsubmit="return confirm('Hapus pengguna ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline">Hapus</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">{{ $users->links() }}</div>
@endsection
