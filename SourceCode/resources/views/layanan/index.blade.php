@extends('layouts.app')
@section('title', 'Layanan')
@section('content')
<div class="flex items-center justify-between mb-4">
    <h1 class="text-2xl font-bold text-laut">Layanan dan harga</h1>
    <a href="{{ route('layanan.create') }}" class="bg-laut hover:bg-laut-dark text-white text-sm px-4 py-2 rounded">Tambah layanan</a>
</div>
<div class="bg-white border border-slate-200 rounded overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-laut-soft text-left"><tr>
            <th class="p-3">Layanan</th><th class="p-3">Harga per kg</th><th class="p-3">Durasi</th><th class="p-3"></th>
        </tr></thead>
        <tbody>
        @forelse ($layanan as $l)
            <tr class="border-t border-slate-100">
                <td class="p-3 font-medium">{{ $l->nama_layanan }}</td>
                <td class="p-3">Rp {{ number_format($l->harga_per_kg, 0, ',', '.') }}</td>
                <td class="p-3">{{ $l->durasi_hari }} hari</td>
                <td class="p-3 text-right whitespace-nowrap">
                    <a href="{{ route('layanan.edit', $l) }}" class="text-laut hover:underline mr-3">Ubah</a>
                    <form method="POST" action="{{ route('layanan.destroy', $l) }}" class="inline" onsubmit="return confirm('Hapus layanan ini?')">
                        @csrf @method('DELETE')
                        <button class="text-red-600 hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="4" class="p-6 text-center text-slate-500">Belum ada layanan. Tambahkan layanan agar pesanan bisa dibuat.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
