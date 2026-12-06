<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    private function rules(): array
    {
        return [
            'nama_layanan' => 'required|string|max:100',
            'harga_per_kg' => 'required|integer|min:1000|max:1000000',
            'durasi_hari' => 'required|integer|min:1|max:30',
        ];
    }

    public function index()
    {
        return view('layanan.index', ['layanan' => Layanan::orderBy('nama_layanan')->get()]);
    }

    public function create()
    {
        return view('layanan.form', ['layanan' => new Layanan(['durasi_hari' => 2])]);
    }

    public function store(Request $r)
    {
        Layanan::create($r->validate($this->rules()));
        return redirect()->route('layanan.index')->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit(Layanan $layanan)
    {
        return view('layanan.form', compact('layanan'));
    }

    public function update(Request $r, Layanan $layanan)
    {
        $layanan->update($r->validate($this->rules()));
        return redirect()->route('layanan.index')->with('success', 'Layanan berhasil diubah.');
    }

    public function destroy(Layanan $layanan)
    {
        try {
            $layanan->delete();
        } catch (QueryException $e) {
            return back()->with('error', 'Layanan tidak bisa dihapus karena sudah dipakai di pesanan.');
        }
        return redirect()->route('layanan.index')->with('success', 'Layanan berhasil dihapus.');
    }
}
