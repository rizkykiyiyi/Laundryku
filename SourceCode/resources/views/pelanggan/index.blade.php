@extends('layouts.app')
@section('title', 'Pelanggan')
@section('content')
<div class="flex flex-wrap items-center justify-between gap-3 mb-4">
    <h1 class="text-2xl font-bold text-laut">Pelanggan</h1>
    <a href="{{ route('pelanggan.create') }}" class="bg-laut hover:bg-laut-dark text-white text-sm px-4 py-2 rounded">Tambah pelanggan</a>
</div>
<form method="GET" class="mb-4 flex gap-2">
    <input name="q" value="{{ request('q') }}" placeholder="Cari nama atau nomor HP" class="rounded border border-slate-300 px-3 py-2 text-sm w-72">
    <button class="border border-slate-300 bg-white text-sm px-4 py-2 rounded">Cari</button>
</form>
<div class="bg-white border border-slate-200 rounded overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-laut-soft text-left"><tr>
            <th class="p-3">Nama</th><th class="p-3">No. HP</th><th class="p-3">Alamat</th><th class="p-3">Pesanan</th><th class="p-3"></th>
        </tr></thead>
        <tbody>
        @forelse ($pelanggan as $p)
            <tr class="border-t border-slate-100">
                <td class="p-3 font-medium">{{ $p->nama }}</td>
                <td class="p-3">{{ $p->no_hp }}</td>
                <td class="p-3">{{ $p->alamat ?? '-' }}</td>
                <td class="p-3">{{ $p->pesanan_count }}</td>
                <td class="p-3 text-right whitespace-nowrap">
                    <a href="{{ route('pelanggan.edit', $p) }}" class="text-laut hover:underline mr-3">Ubah</a>
                    <form method="POST" action="{{ route('pelanggan.destroy', $p) }}" class="inline" onsubmit="return confirm('Hapus pelanggan ini?')">
                        @csrf @method('DELETE')
                        <button class="text-red-600 hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="p-6 text-center text-slate-500">Belum ada pelanggan. Tambahkan pelanggan pertama.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $pelanggan->links() }}</div>
@endsection
