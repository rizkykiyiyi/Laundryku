@extends('layouts.app')
@section('title', 'Kurir')
@section('content')
<div class="flex flex-wrap items-center justify-between gap-3 mb-4">
    <h1 class="text-2xl font-bold text-laut">Kurir</h1>
    <a href="{{ route('kurir.create') }}" class="bg-laut hover:bg-laut-dark text-white text-sm px-4 py-2 rounded">Tambah kurir</a>
</div>
<form method="GET" class="mb-4 flex gap-2">
    <input name="q" value="{{ request('q') }}" placeholder="Cari nama atau plat kendaraan" class="rounded border border-slate-300 px-3 py-2 text-sm w-72">
    <button class="border border-slate-300 bg-white text-sm px-4 py-2 rounded">Cari</button>
</form>
<div class="bg-white border border-slate-200 rounded overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-laut-soft text-left"><tr>
            <th class="p-3">Nama</th><th class="p-3">No. HP</th><th class="p-3">Plat</th><th class="p-3">Status</th><th class="p-3">Pengiriman</th><th class="p-3"></th>
        </tr></thead>
        <tbody>
        @forelse ($kurir as $k)
            <tr class="border-t border-slate-100">
                <td class="p-3 font-medium">{{ $k->nama }}</td>
                <td class="p-3">{{ $k->no_hp }}</td>
                <td class="p-3">{{ $k->plat_kendaraan }}</td>
                <td class="p-3"><span class="px-2 py-0.5 rounded text-xs {{ $k->aktif ? 'bg-teal-100 text-teal-800' : 'bg-slate-200 text-slate-600' }}">{{ $k->aktif ? 'Aktif' : 'Nonaktif' }}</span></td>
                <td class="p-3">{{ $k->pengiriman_count }}</td>
                <td class="p-3 text-right whitespace-nowrap">
                    <a href="{{ route('kurir.edit', $k) }}" class="text-laut hover:underline mr-3">Ubah</a>
                    <form method="POST" action="{{ route('kurir.destroy', $k) }}" class="inline" onsubmit="return confirm('Hapus kurir ini?')">
                        @csrf @method('DELETE')
                        <button class="text-red-600 hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="p-6 text-center text-slate-500">Belum ada kurir. Tambahkan kurir pertama.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
