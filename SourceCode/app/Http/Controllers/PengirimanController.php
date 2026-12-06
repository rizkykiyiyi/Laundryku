<?php

namespace App\Http\Controllers;

use App\Models\Kurir;
use App\Models\Pengiriman;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PengirimanController extends Controller
{
    public function index(Request $r)
    {
        $pengiriman = Pengiriman::with('pesanan.pelanggan', 'kurir', 'zona')
            ->when($r->jenis, fn ($q, $v) => $q->where('jenis', $v))
            ->when($r->status, fn ($q, $v) => $q->where('status', $v))
            ->orderBy('jadwal')->orderBy('id')->paginate(10)->withQueryString();

        return view('pengiriman.index', compact('pengiriman'));
    }

    public function edit(Pengiriman $pengiriman)
    {
        $pengiriman->load('pesanan.pelanggan', 'zona');
        $kurir = Kurir::where('aktif', true)->orWhere('id', $pengiriman->kurir_id)->orderBy('nama')->get();

        return view('pengiriman.form', compact('pengiriman', 'kurir'));
    }

    public function update(Request $r, Pengiriman $pengiriman)
    {
        $pengiriman->update($r->validate([
            'kurir_id' => 'nullable|exists:kurir,id',
            'alamat' => 'required|string|max:255',
            'jadwal' => 'required|date',
            'status' => ['required', Rule::in(Pengiriman::STATUS)],
        ]));

        return redirect()->route('pengiriman.index')->with('success', 'Data pengiriman berhasil diubah.');
    }

    public function destroy(Pengiriman $pengiriman)
    {
        $pesanan = $pengiriman->pesanan;
        $pengiriman->delete();
        $pesanan->hitungTotal();

        return back()->with('success', 'Pengiriman dihapus dan total pesanan dihitung ulang.');
    }
}
