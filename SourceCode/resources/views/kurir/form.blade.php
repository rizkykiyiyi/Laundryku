@extends('layouts.app')
@section('title', $kurir->exists ? 'Ubah kurir' : 'Tambah kurir')
@section('content')
<h1 class="text-2xl font-bold text-laut mb-4">{{ $kurir->exists ? 'Ubah kurir' : 'Tambah kurir' }}</h1>
<form method="POST" action="{{ $kurir->exists ? route('kurir.update', $kurir) : route('kurir.store') }}" class="bg-white border border-slate-200 rounded p-5 max-w-lg space-y-3">
    @csrf
    @if ($kurir->exists) @method('PUT') @endif
    <div>
        <label class="block text-sm mb-1">Nama</label>
        <input name="nama" value="{{ old('nama', $kurir->nama) }}" required class="w-full rounded border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-sm mb-1">No. HP</label>
        <input name="no_hp" value="{{ old('no_hp', $kurir->no_hp) }}" required class="w-full rounded border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-sm mb-1">Plat kendaraan</label>
        <input name="plat_kendaraan" value="{{ old('plat_kendaraan', $kurir->plat_kendaraan) }}" required class="w-full rounded border border-slate-300 px-3 py-2 text-sm">
    </div>
    <label class="flex items-center gap-2 text-sm">
        <input type="checkbox" name="aktif" value="1" @checked(old('aktif', $kurir->aktif))> Kurir aktif (bisa ditugaskan)
    </label>
    <div class="flex gap-2">
        <button class="bg-laut hover:bg-laut-dark text-white text-sm px-4 py-2 rounded">Simpan</button>
        <a href="{{ route('kurir.index') }}" class="border border-slate-300 text-sm px-4 py-2 rounded">Batal</a>
    </div>
</form>
@endsection
