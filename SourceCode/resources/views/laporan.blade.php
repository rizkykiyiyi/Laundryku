@extends('layouts.app')
@section('title', 'Laporan')
@section('content')
<h1 class="text-2xl font-bold text-laut mb-4">Laporan pendapatan</h1>
<form method="GET" class="mb-4 flex flex-wrap items-end gap-2">
    <div>
        <label class="block text-sm mb-1">Dari</label>
        <input type="date" name="dari" value="{{ $dari }}" class="rounded border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-sm mb-1">Sampai</label>
        <input type="date" name="sampai" value="{{ $sampai }}" class="rounded border border-slate-300 px-3 py-2 text-sm">
    </div>
    <button class="bg-laut hover:bg-laut-dark text-white text-sm px-4 py-2 rounded">Tampilkan</button>
</form>

<div class="grid grid-cols-3 gap-3 mb-6 max-w-2xl">
    <div class="bg-white border border-slate-200 rounded p-4">
        <div class="text-sm text-slate-500">Jumlah pesanan</div>
        <div class="text-xl font-bold">{{ $pesanan->count() }}</div>
    </div>
    <div class="bg-white border border-slate-200 rounded p-4">
        <div class="text-sm text-slate-500">Total pendapatan (cucian + ongkir)</div>
        <div class="text-xl font-bold">Rp {{ number_format($pesanan->sum('total'), 0, ',', '.') }}</div>
    </div>
    <div class="bg-white border border-slate-200 rounded p-4">
        <div class="text-sm text-slate-500">Dari ongkir</div>
        <div class="text-xl font-bold">Rp {{ number_format($ongkir, 0, ',', '.') }}</div>
    </div>
</div>

<h2 class="font-bold mb-2">Per layanan (hanya cucian)</h2>
<div class="bg-white border border-slate-200 rounded overflow-x-auto mb-6 max-w-xl">
    <table class="w-full text-sm">
        <thead class="bg-laut-soft text-left"><tr><th class="p-3">Layanan</th><th class="p-3 text-right">Berat</th><th class="p-3 text-right">Pendapatan</th></tr></thead>
        <tbody>
        @forelse ($perLayanan as $l)
            <tr class="border-t border-slate-100">
                <td class="p-3">{{ $l->nama_layanan }}</td>
                <td class="p-3 text-right">{{ rtrim(rtrim(number_format($l->kg, 2, '.', ''), '0'), '.') }} kg</td>
                <td class="p-3 text-right">Rp {{ number_format($l->pendapatan, 0, ',', '.') }}</td>
            </tr>
        @empty
            <tr><td colspan="3" class="p-4 text-center text-slate-500">Tidak ada transaksi pada periode ini.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

<h2 class="font-bold mb-2">Daftar pesanan</h2>
@include('pesanan._tabel', ['daftar' => $pesanan])
@endsection
