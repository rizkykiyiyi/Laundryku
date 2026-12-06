@extends('layouts.app')
@section('title', 'Zona ongkir')
@section('content')
<div class="flex items-center justify-between mb-4">
    <h1 class="text-2xl font-bold text-laut">Zona ongkir</h1>
    <a href="{{ route('zona.create') }}" class="bg-laut hover:bg-laut-dark text-white text-sm px-4 py-2 rounded">Tambah zona</a>
</div>
<div class="bg-white border border-slate-200 rounded overflow-x-auto max-w-3xl">
    <table class="w-full text-sm">
        <thead class="bg-laut-soft text-left"><tr>
            <th class="p-3">Zona</th><th class="p-3">Tarif per pengiriman</th><th class="p-3">Dipakai</th><th class="p-3"></th>
        </tr></thead>
        <tbody>
        @forelse ($zona as $z)
            <tr class="border-t border-slate-100">
                <td class="p-3 font-medium">{{ $z->nama_zona }}</td>
                <td class="p-3">Rp {{ number_format($z->tarif, 0, ',', '.') }}</td>
                <td class="p-3">{{ $z->pengiriman_count }}x</td>
                <td class="p-3 text-right whitespace-nowrap">
                    <a href="{{ route('zona.edit', $z) }}" class="text-laut hover:underline mr-3">Ubah</a>
                    <form method="POST" action="{{ route('zona.destroy', $z) }}" class="inline" onsubmit="return confirm('Hapus zona ini?')">
                        @csrf @method('DELETE')
                        <button class="text-red-600 hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="4" class="p-6 text-center text-slate-500">Belum ada zona. Tambahkan zona agar pesanan bisa diantar.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
