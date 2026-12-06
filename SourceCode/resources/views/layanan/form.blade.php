@extends('layouts.app')
@section('title', $layanan->exists ? 'Ubah layanan' : 'Tambah layanan')
@section('content')
<h1 class="text-2xl font-bold text-laut mb-4">{{ $layanan->exists ? 'Ubah layanan' : 'Tambah layanan' }}</h1>
<form method="POST" action="{{ $layanan->exists ? route('layanan.update', $layanan) : route('layanan.store') }}" class="bg-white border border-slate-200 rounded p-5 max-w-lg space-y-3">
    @csrf
    @if ($layanan->exists) @method('PUT') @endif
    <div>
        <label class="block text-sm mb-1">Nama layanan</label>
        <input name="nama_layanan" value="{{ old('nama_layanan', $layanan->nama_layanan) }}" required class="w-full rounded border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-sm mb-1">Harga per kg (Rp)</label>
        <input type="number" name="harga_per_kg" value="{{ old('harga_per_kg', $layanan->harga_per_kg) }}" required class="w-full rounded border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-sm mb-1">Durasi pengerjaan (hari)</label>
        <input type="number" name="durasi_hari" value="{{ old('durasi_hari', $layanan->durasi_hari) }}" required class="w-full rounded border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div class="flex gap-2">
        <button class="bg-laut hover:bg-laut-dark text-white text-sm px-4 py-2 rounded">Simpan</button>
        <a href="{{ route('layanan.index') }}" class="border border-slate-300 text-sm px-4 py-2 rounded">Batal</a>
    </div>
</form>
@endsection
