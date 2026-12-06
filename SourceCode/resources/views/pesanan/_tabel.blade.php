<div class="bg-white border border-slate-200 rounded overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-laut-soft text-left"><tr>
            <th class="p-3">Kode</th><th class="p-3">Pelanggan</th><th class="p-3">Masuk</th><th class="p-3">Estimasi</th><th class="p-3">Status</th><th class="p-3 text-right">Total</th><th class="p-3"></th>
        </tr></thead>
        <tbody>
        @forelse ($daftar as $p)
            <tr class="border-t border-slate-100">
                <td class="p-3">
                    <div class="font-medium">{{ $p->kode_pesanan }}</div>
                    <div class="text-xs text-slate-500">{{ $p->pengiriman->contains('jenis', 'jemput') ? 'Antar-jemput' : ($p->pengiriman->isNotEmpty() ? 'Diantar' : 'Datang sendiri') }}</div>
                </td>
                <td class="p-3">{{ $p->pelanggan->nama }}</td>
                <td class="p-3">{{ $p->tanggal_masuk->format('d/m/Y') }}</td>
                <td class="p-3">{{ $p->estimasi_selesai->format('d/m/Y') }}</td>
                <td class="p-3"><span class="px-2 py-0.5 rounded text-xs {{ \App\Models\Pesanan::BADGE[$p->status] }}">{{ ucfirst($p->status) }}</span></td>
                <td class="p-3 text-right">Rp {{ number_format($p->total, 0, ',', '.') }}</td>
                <td class="p-3 text-right"><a href="{{ route('pesanan.show', $p) }}" class="text-laut hover:underline">Lihat</a></td>
            </tr>
        @empty
            <tr><td colspan="7" class="p-6 text-center text-slate-500">Belum ada pesanan. Tambahkan pesanan pertama.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
