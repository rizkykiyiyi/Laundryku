@extends('layouts.app')
@section('title', $zona->exists ? 'Ubah zona' : 'Tambah zona')
@section('content')
<h1 class="text-2xl font-bold text-laut mb-4">{{ $zona->exists ? 'Ubah zona ongkir' : 'Tambah zona ongkir' }}</h1>
<form method="POST" action="{{ $zona->exists ? route('zona.update', $zona) : route('zona.store') }}" class="bg-white border border-slate-200 rounded p-5 max-w-lg space-y-3">
    @csrf
    @if ($zona->exists) @method('PUT') @endif
    <div>
        <label class="block text-sm mb-1">Nama zona</label>
        <input name="nama_zona" value="{{ old('nama_zona', $zona->nama_zona) }}" required placeholder="Contoh: Radius 3 km" class="w-full rounded border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-sm mb-1">Tarif per pengiriman (Rp)</label>
        <input type="number" name="tarif" value="{{ old('tarif', $zona->tarif) }}" required class="w-full rounded border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div class="flex gap-2">
        <button class="bg-laut hover:bg-laut-dark text-white text-sm px-4 py-2 rounded">Simpan</button>
        <a href="{{ route('zona.index') }}" class="border border-slate-300 text-sm px-4 py-2 rounded">Batal</a>
    </div>
</form>
@endsection
