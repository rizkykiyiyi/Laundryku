<?php

namespace App\Http\Controllers;

use App\Models\DetailPesanan;
use App\Models\Pengiriman;
use App\Models\Pesanan;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $r)
    {
        $r->validate(['dari' => 'nullable|date', 'sampai' => 'nullable|date|after_or_equal:dari']);

        $dari = $r->input('dari', now()->startOfMonth()->toDateString());
        $sampai = $r->input('sampai', now()->toDateString());

        $pesanan = Pesanan::with('pelanggan')
            ->whereBetween('tanggal_masuk', [$dari, $sampai])
            ->orderBy('tanggal_masuk')->get();

        $perLayanan = DetailPesanan::join('pesanan', 'pesanan.id', '=', 'detail_pesanan.pesanan_id')
            ->join('layanan', 'layanan.id', '=', 'detail_pesanan.layanan_id')
            ->whereBetween('pesanan.tanggal_masuk', [$dari, $sampai])
            ->groupBy('layanan.nama_layanan')
            ->selectRaw('layanan.nama_layanan, SUM(detail_pesanan.berat_kg) as kg, SUM(detail_pesanan.subtotal) as pendapatan')
            ->get();

        $ongkir = Pengiriman::whereHas('pesanan', fn ($q) => $q->whereBetween('tanggal_masuk', [$dari, $sampai]))->sum('ongkir');

        return view('laporan', compact('dari', 'sampai', 'pesanan', 'perLayanan', 'ongkir'));
    }
}
