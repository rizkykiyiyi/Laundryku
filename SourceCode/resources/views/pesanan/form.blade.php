@extends('layouts.app')
@section('title', $pesanan->exists ? 'Ubah pesanan' : 'Tambah pesanan')
@section('content')
@php
    $awal = old('items', $pesanan->exists
        ? $pesanan->detail->map(fn ($d) => ['layanan_id' => $d->layanan_id, 'berat_kg' => (float) $d->berat_kg])->values()->all()
        : [['layanan_id' => '', 'berat_kg' => '']]);
    $harga = $layanan->pluck('harga_per_kg', 'id');
    $tarif = $zona->pluck('tarif', 'id');
    $kirim = $pesanan->exists ? $pesanan->pengiriman->first() : null;
    $mode = old('mode', $pesanan->exists
        ? ($pesanan->pengiriman->contains('jenis', 'jemput') ? 'antar_jemput' : ($pesanan->pengiriman->isNotEmpty() ? 'antar' : 'sendiri'))
        : 'sendiri');
    $zonaDipilih = (string) old('zona_id', $kirim->zona_id ?? '');
    $cls = 'w-full rounded border border-slate-300 px-3 py-2 text-sm';
@endphp
<h1 class="text-2xl font-bold text-laut mb-4">{{ $pesanan->exists ? 'Ubah pesanan '.$pesanan->kode_pesanan : 'Tambah pesanan' }}</h1>
<form method="POST" action="{{ $pesanan->exists ? route('pesanan.update', $pesanan) : route('pesanan.store') }}"
      x-data="pesananForm({{ Js::from($awal) }}, {{ Js::from($harga) }}, {{ Js::from($tarif) }}, {{ Js::from($mode) }}, {{ Js::from($zonaDipilih) }})"
      class="bg-white border border-slate-200 rounded p-5 max-w-3xl space-y-4">
    @csrf
    @if ($pesanan->exists) @method('PUT') @endif

    <div class="grid md:grid-cols-2 gap-3">
        <div class="md:col-span-2">
            <label class="block text-sm mb-1">Pelanggan</label>
            <select name="pelanggan_id" required class="{{ $cls }}">
                <option value="">Pilih pelanggan</option>
                @foreach ($pelanggan as $p)
                    <option value="{{ $p->id }}" @selected(old('pelanggan_id', $pesanan->pelanggan_id) == $p->id)>{{ $p->nama }} ({{ $p->no_hp }})</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm mb-1">Tanggal masuk</label>
            <input type="date" name="tanggal_masuk" value="{{ old('tanggal_masuk', optional($pesanan->tanggal_masuk)->toDateString() ?? now()->toDateString()) }}" required class="{{ $cls }}">
        </div>
        <div>
            <label class="block text-sm mb-1">Estimasi selesai</label>
            <input type="date" name="estimasi_selesai" value="{{ old('estimasi_selesai', optional($pesanan->estimasi_selesai)->toDateString() ?? now()->addDays(2)->toDateString()) }}" required class="{{ $cls }}">
        </div>
        @if ($pesanan->exists)
            <div>
                <label class="block text-sm mb-1">Status</label>
                <select name="status" class="{{ $cls }}">
                    @foreach (\App\Models\Pesanan::STATUS as $s)
                        <option value="{{ $s }}" @selected(old('status', $pesanan->status) === $s)>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
            </div>
        @endif
        <div class="md:col-span-2">
            <label class="block text-sm mb-1">Catatan</label>
            <input name="catatan" value="{{ old('catatan', $pesanan->catatan) }}" placeholder="Contoh: pisahkan pakaian putih" class="{{ $cls }}">
        </div>
    </div>

    <div>
        <div class="text-sm font-medium mb-2">Item cucian</div>
        <template x-for="(it, i) in items" :key="i">
            <div class="flex flex-wrap items-center gap-2 mb-2">
                <select :name="`items[${i}][layanan_id]`" x-model="it.layanan_id" required class="flex-1 min-w-48 rounded border border-slate-300 px-3 py-2 text-sm">
                    <option value="">Pilih layanan</option>
                    @foreach ($layanan as $l)
                        <option value="{{ $l->id }}">{{ $l->nama_layanan }} (Rp {{ number_format($l->harga_per_kg, 0, ',', '.') }}/kg)</option>
                    @endforeach
                </select>
                <input type="number" step="0.1" min="0.1" :name="`items[${i}][berat_kg]`" x-model="it.berat_kg" required placeholder="kg" class="w-24 rounded border border-slate-300 px-3 py-2 text-sm">
                <span class="w-28 text-sm text-right" x-text="rp(sub(it))"></span>
                <button type="button" @click="remove(i)" class="text-red-600 text-sm hover:underline">Hapus</button>
            </div>
        </template>
        <button type="button" @click="add()" class="text-sm text-laut hover:underline">Tambah item</button>
    </div>

    <div>
        <div class="text-sm font-medium mb-2">Cara pelanggan menerima cucian</div>
        <div class="flex flex-wrap gap-4 text-sm mb-3">
            <label class="flex items-center gap-2"><input type="radio" name="mode" value="sendiri" x-model="mode"> Datang sendiri</label>
            <label class="flex items-center gap-2"><input type="radio" name="mode" value="antar" x-model="mode"> Diantar saja</label>
            <label class="flex items-center gap-2"><input type="radio" name="mode" value="antar_jemput" x-model="mode"> Antar-jemput</label>
        </div>
        <div x-show="mode !== 'sendiri'" class="grid md:grid-cols-2 gap-3 border border-slate-200 rounded p-3 bg-laut-soft/40">
            <div>
                <label class="block text-sm mb-1">Zona ongkir</label>
                <select name="zona_id" x-model="zona" class="{{ $cls }}">
                    <option value="">Pilih zona</option>
                    @foreach ($zona as $z)
                        <option value="{{ $z->id }}">{{ $z->nama_zona }} (Rp {{ number_format($z->tarif, 0, ',', '.') }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm mb-1">Kurir (boleh dikosongkan dulu)</label>
                <select name="kurir_id" class="{{ $cls }}">
                    <option value="">Belum ditugaskan</option>
                    @foreach ($kurir as $k)
                        <option value="{{ $k->id }}" @selected(old('kurir_id', $kirim->kurir_id ?? '') == $k->id)>{{ $k->nama }} ({{ $k->plat_kendaraan }})</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm mb-1">Alamat jemput / antar</label>
                <input name="alamat_kirim" value="{{ old('alamat_kirim', $kirim->alamat ?? '') }}" class="{{ $cls }}">
            </div>
            <p class="md:col-span-2 text-xs text-slate-500">Jemput dijadwalkan pada tanggal masuk, antar pada estimasi selesai. Antar-jemput dihitung dua kali ongkir.</p>
        </div>
    </div>

    <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 pt-3">
        <div class="text-sm">
            <div>Cucian: <span x-text="rp(cucian)"></span> · Ongkir: <span x-text="rp(ongkir)"></span></div>
            <div class="font-bold text-base">Total: <span x-text="rp(total)"></span></div>
        </div>
        <div class="flex gap-2">
            <button class="bg-laut hover:bg-laut-dark text-white text-sm px-4 py-2 rounded">Simpan pesanan</button>
            <a href="{{ route('pesanan.index') }}" class="border border-slate-300 text-sm px-4 py-2 rounded">Batal</a>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    function pesananForm(items, harga, tarif, mode, zona) {
        return {
            items, harga, tarif, mode, zona,
            add() { this.items.push({ layanan_id: '', berat_kg: '' }); },
            remove(i) { if (this.items.length > 1) this.items.splice(i, 1); },
            sub(it) { return (this.harga[it.layanan_id] || 0) * (parseFloat(it.berat_kg) || 0); },
            get cucian() { return this.items.reduce((s, it) => s + this.sub(it), 0); },
            get ongkir() {
                const n = this.mode === 'antar_jemput' ? 2 : (this.mode === 'antar' ? 1 : 0);
                return n * (this.tarif[this.zona] || 0);
            },
            get total() { return this.cucian + this.ongkir; },
            rp(n) { return 'Rp ' + Math.round(n).toLocaleString('id-ID'); },
        };
    }
</script>
@endpush
