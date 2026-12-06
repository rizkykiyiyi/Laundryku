@extends('layouts.app')
@section('title', 'Ubah pengiriman')
@section('content')
<h1 class="text-2xl font-bold text-laut mb-4">Ubah pengiriman</h1>
<form method="POST" action="{{ route('pengiriman.update', $pengiriman) }}" class="bg-white border border-slate-200 rounded p-5 max-w-lg space-y-3">
    @csrf @method('PUT')
    <div class="text-sm bg-laut-soft rounded p-3 space-y-0.5">
        <div><span class="text-slate-500">Pesanan:</span> {{ $pengiriman->pesanan->kode_pesanan }} ({{ $pengiriman->pesanan->pelanggan->nama }})</div>
        <div><span class="text-slate-500">Jenis:</span> {{ ucfirst($pengiriman->jenis) }}</div>
        <div><span class="text-slate-500">Zona:</span> {{ $pengiriman->zona->nama_zona }}, ongkir Rp {{ number_format($pengiriman->ongkir, 0, ',', '.') }}</div>
        <div class="text-slate-500">Zona dan ongkir diubah lewat menu Ubah di halaman pesanan.</div>
    </div>
    <div>
        <label class="block text-sm mb-1">Kurir</label>
        <select name="kurir_id" class="w-full rounded border border-slate-300 px-3 py-2 text-sm">
            <option value="">Belum ditugaskan</option>
            @foreach ($kurir as $k)
                <option value="{{ $k->id }}" @selected(old('kurir_id', $pengiriman->kurir_id) == $k->id)>{{ $k->nama }} ({{ $k->plat_kendaraan }})</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm mb-1">Alamat</label>
        <input name="alamat" value="{{ old('alamat', $pengiriman->alamat) }}" required class="w-full rounded border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div class="grid grid-cols-2 gap-3">
        <div>
            <label class="block text-sm mb-1">Jadwal</label>
            <input type="date" name="jadwal" value="{{ old('jadwal', $pengiriman->jadwal->toDateString()) }}" required class="w-full rounded border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm mb-1">Status</label>
            <select name="status" class="w-full rounded border border-slate-300 px-3 py-2 text-sm">
                @foreach (\App\Models\Pengiriman::STATUS as $s)
                    <option value="{{ $s }}" @selected(old('status', $pengiriman->status) === $s)>{{ ucfirst(str_replace('_', ' ', $s)) }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="flex gap-2">
        <button class="bg-laut hover:bg-laut-dark text-white text-sm px-4 py-2 rounded">Simpan</button>
        <a href="{{ route('pengiriman.index') }}" class="border border-slate-300 text-sm px-4 py-2 rounded">Batal</a>
    </div>
</form>
@endsection
