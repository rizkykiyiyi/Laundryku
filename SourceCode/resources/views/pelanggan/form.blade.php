@extends('layouts.app')
@section('title', $pelanggan->exists ? 'Ubah pelanggan' : 'Tambah pelanggan')
@section('content')
<h1 class="text-2xl font-bold text-laut mb-4">{{ $pelanggan->exists ? 'Ubah pelanggan' : 'Tambah pelanggan' }}</h1>
<form method="POST" action="{{ $pelanggan->exists ? route('pelanggan.update', $pelanggan) : route('pelanggan.store') }}" class="bg-white border border-slate-200 rounded p-5 max-w-lg space-y-3">
    @csrf
    @if ($pelanggan->exists) @method('PUT') @endif
    <div>
        <label class="block text-sm mb-1">Nama</label>
        <input name="nama" value="{{ old('nama', $pelanggan->nama) }}" required class="w-full rounded border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-sm mb-1">No. HP</label>
        <input name="no_hp" value="{{ old('no_hp', $pelanggan->no_hp) }}" required class="w-full rounded border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-sm mb-1">Alamat</label>
        <textarea name="alamat" rows="3" class="w-full rounded border border-slate-300 px-3 py-2 text-sm">{{ old('alamat', $pelanggan->alamat) }}</textarea>
    </div>
    <div class="flex gap-2">
        <button class="bg-laut hover:bg-laut-dark text-white text-sm px-4 py-2 rounded">Simpan</button>
        <a href="{{ route('pelanggan.index') }}" class="border border-slate-300 text-sm px-4 py-2 rounded">Batal</a>
    </div>
</form>
@endsection
