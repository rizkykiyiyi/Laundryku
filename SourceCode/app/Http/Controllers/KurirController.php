<?php

namespace App\Http\Controllers;

use App\Models\Kurir;
use Illuminate\Http\Request;

class KurirController extends Controller
{
    private function rules(): array
    {
        return [
            'nama' => 'required|string|max:100',
            'no_hp' => 'required|string|max:20',
            'plat_kendaraan' => 'required|string|max:15',
        ];
    }

    public function index(Request $r)
    {
        $kurir = Kurir::withCount('pengiriman')
            ->when($r->q, fn ($q, $v) => $q->where(fn ($w) => $w->where('nama', 'like', "%$v%")->orWhere('plat_kendaraan', 'like', "%$v%")))
            ->orderBy('nama')->get();

        return view('kurir.index', compact('kurir'));
    }

    public function create()
    {
        return view('kurir.form', ['kurir' => new Kurir(['aktif' => true])]);
    }

    public function store(Request $r)
    {
        Kurir::create($r->validate($this->rules()) + ['aktif' => $r->boolean('aktif')]);
        return redirect()->route('kurir.index')->with('success', 'Kurir berhasil ditambahkan.');
    }

    public function edit(Kurir $kurir)
    {
        return view('kurir.form', compact('kurir'));
    }

    public function update(Request $r, Kurir $kurir)
    {
        $kurir->update($r->validate($this->rules()) + ['aktif' => $r->boolean('aktif')]);
        return redirect()->route('kurir.index')->with('success', 'Data kurir berhasil diubah.');
    }

    public function destroy(Kurir $kurir)
    {
        $kurir->delete(); // pengiriman terkait tidak ikut terhapus, kurir-nya menjadi kosong (nullOnDelete)
        return redirect()->route('kurir.index')->with('success', 'Kurir berhasil dihapus.');
    }
}
