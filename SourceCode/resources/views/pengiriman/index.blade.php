@extends('layouts.app')
@section('title', 'Pengiriman')
@section('content')
<h1 class="text-2xl font-bold text-laut mb-1">Pengiriman</h1>
<p class="text-sm text-slate-500 mb-4">Pengiriman dibuat dari form pesanan. Di sini kamu menugaskan kurir dan memperbarui statusnya.</p>
<form method="GET" class="mb-4 flex flex-wrap gap-2">
    <select name="jenis" class="rounded border border-slate-300 px-3 py-2 text-sm">
        <option value="">Semua jenis</option>
        <option value="jemput" @selected(request('jenis') === 'jemput')>Jemput</option>
        <option value="antar" @selected(request('jenis') === 'antar')>Antar</option>
    </select>
    <select name="status" class="rounded border border-slate-300 px-3 py-2 text-sm">
        <option value="">Semua status</option>
        @foreach (\App\Models\Pengiriman::STATUS as $s)
            <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst(str_replace('_', ' ', $s)) }}</option>
        @endforeach
    </select>
    <button class="border border-slate-300 bg-white text-sm px-4 py-2 rounded">Terapkan</button>
</form>
<div class="bg-white border border-slate-200 rounded overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-laut-soft text-left"><tr>
            <th class="p-3">Pesanan</th><th class="p-3">Jenis</th><th class="p-3">Alamat</th><th class="p-3">Zona</th><th class="p-3">Kurir</th><th class="p-3">Jadwal</th><th class="p-3 text-right">Ongkir</th><th class="p-3">Status</th><th class="p-3"></th>
        </tr></thead>
        <tbody>
        @forelse ($pengiriman as $k)
            <tr class="border-t border-slate-100">
                <td class="p-3"><a href="{{ route('pesanan.show', $k->pesanan) }}" class="text-laut hover:underline font-medium">{{ $k->pesanan->kode_pesanan }}</a><div class="text-slate-500">{{ $k->pesanan->pelanggan->nama }}</div></td>
                <td class="p-3">{{ ucfirst($k->jenis) }}</td>
                <td class="p-3">{{ $k->alamat }}</td>
                <td class="p-3">{{ $k->zona->nama_zona }}</td>
                <td class="p-3">{{ $k->kurir->nama ?? '-' }}</td>
                <td class="p-3">{{ $k->jadwal->format('d/m/Y') }}</td>
                <td class="p-3 text-right">Rp {{ number_format($k->ongkir, 0, ',', '.') }}</td>
                <td class="p-3"><span class="px-2 py-0.5 rounded text-xs {{ \App\Models\Pengiriman::BADGE[$k->status] }}">{{ ucfirst(str_replace('_', ' ', $k->status)) }}</span></td>
                <td class="p-3 text-right whitespace-nowrap">
                    <a href="{{ route('pengiriman.edit', $k) }}" class="text-laut hover:underline mr-3">Ubah</a>
                    <form method="POST" action="{{ route('pengiriman.destroy', $k) }}" class="inline" onsubmit="return confirm('Hapus pengiriman ini? Total pesanan akan dihitung ulang.')">
                        @csrf @method('DELETE')
                        <button class="text-red-600 hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="9" class="p-6 text-center text-slate-500">Belum ada pengiriman. Pilih antar atau antar-jemput saat membuat pesanan.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $pengiriman->links() }}</div>
@endsection
