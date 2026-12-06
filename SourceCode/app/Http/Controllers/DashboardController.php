<?php

namespace App\Http\Controllers;

use App\Models\Pengiriman;
use App\Models\Pesanan;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'masukHariIni' => Pesanan::whereDate('tanggal_masuk', today())->count(),
            'kirimHariIni' => Pengiriman::whereDate('jadwal', today())->where('status', '!=', 'selesai')->count(),
            'diproses' => Pesanan::where('status', 'diproses')->count(),
            'siapDiambil' => Pesanan::where('status', 'selesai')->count(),
            'pendapatan' => Pesanan::where('tanggal_masuk', '>=', now()->startOfMonth())->sum('total'),
            'terbaru' => Pesanan::with('pelanggan', 'pengiriman')->latest('id')->take(5)->get(),
        ]);
    }
}
