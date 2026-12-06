<?php

namespace App\Http\Controllers;

use App\Models\ZonaOngkir;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class ZonaOngkirController extends Controller
{
    private function rules(): array
    {
        return [
            'nama_zona' => 'required|string|max:100',
            'tarif' => 'required|integer|min:0|max:1000000',
        ];
    }

    public function index()
    {
        return view('zona.index', ['zona' => ZonaOngkir::withCount('pengiriman')->orderBy('tarif')->get()]);
    }

    public function create()
    {
        return view('zona.form', ['zona' => new ZonaOngkir]);
    }

    public function store(Request $r)
    {
        ZonaOngkir::create($r->validate($this->rules()));
        return redirect()->route('zona.index')->with('success', 'Zona ongkir berhasil ditambahkan.');
    }

    public function edit(ZonaOngkir $zona)
    {
        return view('zona.form', compact('zona'));
    }

    public function update(Request $r, ZonaOngkir $zona)
    {
        $zona->update($r->validate($this->rules()));
        return redirect()->route('zona.index')->with('success', 'Zona ongkir berhasil diubah.');
    }

    public function destroy(ZonaOngkir $zona)
    {
        try {
            $zona->delete();
        } catch (QueryException $e) {
            return back()->with('error', 'Zona tidak bisa dihapus karena sudah dipakai di pengiriman.');
        }
        return redirect()->route('zona.index')->with('success', 'Zona ongkir berhasil dihapus.');
    }
}
