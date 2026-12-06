@extends('layouts.app')
@section('title', 'Pesanan')
@section('content')
<div class="flex flex-wrap items-center justify-between gap-3 mb-4">
    <h1 class="text-2xl font-bold text-laut">Pesanan</h1>
    <a href="{{ route('pesanan.create') }}" class="bg-laut hover:bg-laut-dark text-white text-sm px-4 py-2 rounded">Tambah pesanan</a>
</div>
<form method="GET" class="mb-4 flex flex-wrap gap-2">
    <input name="q" value="{{ request('q') }}" placeholder="Cari kode atau nama pelanggan" class="rounded border border-slate-300 px-3 py-2 text-sm w-72">
    <select name="status" class="rounded border border-slate-300 px-3 py-2 text-sm">
        <option value="">Semua status</option>
        @foreach (\App\Models\Pesanan::STATUS as $s)
            <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
        @endforeach
    </select>
    <button class="border border-slate-300 bg-white text-sm px-4 py-2 rounded">Cari</button>
</form>
@include('pesanan._tabel', ['daftar' => $pesanan])
<div class="mt-4">{{ $pesanan->links() }}</div>
@endsection
