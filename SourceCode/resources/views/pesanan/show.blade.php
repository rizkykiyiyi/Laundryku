@extends('layouts.app')
@section('title', $pesanan->kode_pesanan)
@section('content')
<div class="flex flex-wrap items-center justify-between gap-3 mb-4">
    <h1 class="text-2xl font-bold text-laut">{{ $pesanan->kode_pesanan }}</h1>
    <div class="flex gap-2">
        <a href="{{ route('pesanan.edit', $pesanan) }}" class="border border-slate-300 bg-white text-sm px-4 py-2 rounded">Ubah</a>
        <form method="POST" action="{{ route('pesanan.destroy', $pesanan) }}" onsubmit="return confirm('Hapus pesanan ini?')">
            @csrf @method('DELETE')
            <button class="border border-red-300 text-red-700 bg-white text-sm px-4 py-2 rounded">Hapus</button>
        </form>
    </div>
</div>

@php $urutan = \App\Models\Pesanan::STATUS; $idx = array_search($pesanan->status, $urutan); @endphp
<ol class="flex items-center mb-5 text-sm overflow-x-auto">
    @foreach ($urutan as $i => $s)
        <li class="flex items-center {{ $loop->last ? '' : 'flex-1' }}">
            <span class="flex items-center gap-2 whitespace-nowrap">
                <span class="w-7 h-7 rounded-full grid place-items-center text-xs font-bold {{ $i <= $idx ? 'bg-laut text-white' : 'bg-slate-200 text-slate-500' }}">{{ $i < $idx ? '✓' : $i + 1 }}</span>
                <span class="{{ $i <= $idx ? 'font-medium text-laut' : 'text-slate-500' }}">{{ ucfirst($s) }}</span>
            </span>
            @unless ($loop->last)
                <span class="flex-1 min-w-4 h-0.5 mx-3 {{ $i < $idx ? 'bg-laut' : 'bg-slate-200' }}"></span>
            @endunless
        </li>
    @endforeach
</ol>

<div class="grid md:grid-cols-3 gap-4">
    <div class="bg-white border border-slate-200 rounded p-4 text-sm space-y-1">
        <div><span class="text-slate-500">Pelanggan:</span> {{ $pesanan->pelanggan->nama }}</div>
        <div><span class="text-slate-500">No. HP:</span> {{ $pesanan->pelanggan->no_hp }}</div>
        <div><span class="text-slate-500">Masuk:</span> {{ $pesanan->tanggal_masuk->format('d/m/Y') }}</div>
        <div><span class="text-slate-500">Estimasi selesai:</span> {{ $pesanan->estimasi_selesai->format('d/m/Y') }}</div>
        <div><span class="text-slate-500">Catatan:</span> {{ $pesanan->catatan ?? '-' }}</div>
        <div class="pt-2"><span class="px-2 py-0.5 rounded text-xs {{ \App\Models\Pesanan::BADGE[$pesanan->status] }}">{{ ucfirst($pesanan->status) }}</span></div>
    </div>

    <div class="md:col-span-2 space-y-4">
        <div class="bg-white border border-slate-200 rounded overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-laut-soft text-left"><tr>
                    <th class="p-3">Layanan</th><th class="p-3 text-right">Berat</th><th class="p-3 text-right">Harga/kg</th><th class="p-3 text-right">Subtotal</th>
                </tr></thead>
                <tbody>
                @foreach ($pesanan->detail as $d)
                    <tr class="border-t border-slate-100">
                        <td class="p-3">{{ $d->layanan->nama_layanan }}</td>
                        <td class="p-3 text-right">{{ rtrim(rtrim($d->berat_kg, '0'), '.') }} kg</td>
                        <td class="p-3 text-right">Rp {{ number_format($d->harga_satuan, 0, ',', '.') }}</td>
                        <td class="p-3 text-right">Rp {{ number_format($d->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
                    @if ($pesanan->pengiriman->isNotEmpty())
                        <tr class="border-t border-slate-100">
                            <td class="p-3" colspan="3">Subtotal cucian</td>
                            <td class="p-3 text-right">Rp {{ number_format($pesanan->detail->sum('subtotal'), 0, ',', '.') }}</td>
                        </tr>
                        <tr class="border-t border-slate-100">
                            <td class="p-3" colspan="3">Ongkir ({{ $pesanan->pengiriman->count() }} pengiriman)</td>
                            <td class="p-3 text-right">Rp {{ number_format($pesanan->pengiriman->sum('ongkir'), 0, ',', '.') }}</td>
                        </tr>
                    @endif
                    <tr class="border-t border-slate-200 font-bold">
                        <td class="p-3" colspan="3">Total</td>
                        <td class="p-3 text-right">Rp {{ number_format($pesanan->total, 0, ',', '.') }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="bg-white border border-slate-200 rounded p-4">
            <div class="text-sm font-medium mb-2">Pengiriman</div>
            @forelse ($pesanan->pengiriman->sortBy(fn ($k) => $k->jenis === 'jemput' ? 0 : 1) as $k)
                <div class="flex flex-wrap items-center justify-between gap-2 text-sm py-2 border-t border-slate-100 first:border-0">
                    <div>
                        <span class="font-medium">{{ ucfirst($k->jenis) }}</span>, {{ $k->jadwal->format('d/m/Y') }}
                        <div class="text-slate-500">{{ $k->zona->nama_zona }} · {{ $k->alamat }} · Kurir: {{ $k->kurir->nama ?? 'belum ditugaskan' }}</div>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="px-2 py-0.5 rounded text-xs {{ \App\Models\Pengiriman::BADGE[$k->status] }}">{{ ucfirst(str_replace('_', ' ', $k->status)) }}</span>
                        <a href="{{ route('pengiriman.edit', $k) }}" class="text-laut hover:underline">Ubah</a>
                    </div>
                </div>
            @empty
                <div class="text-sm text-slate-500">Datang sendiri, tanpa pengiriman.</div>
            @endforelse
        </div>

        <div class="bg-white border border-slate-200 rounded p-4">
            <div class="text-sm font-medium mb-2">Ubah status</div>
            <div class="flex flex-wrap gap-2">
                @foreach (\App\Models\Pesanan::STATUS as $s)
                    <form method="POST" action="{{ route('pesanan.status', $pesanan) }}">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="{{ $s }}">
                        <button @disabled($pesanan->status === $s) class="text-sm px-3 py-1.5 rounded border {{ $pesanan->status === $s ? 'bg-laut text-white border-laut' : 'border-slate-300 hover:bg-laut-soft' }}">{{ ucfirst($s) }}</button>
                    </form>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
