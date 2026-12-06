<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    private function rules(): array
    {
        return [
            'nama' => 'required|string|max:100',
            'no_hp' => 'required|string|max:20',
            'alamat' => 'nullable|string|max:255',
        ];
    }

    public function index(Request $r)
    {
        $pelanggan = Pelanggan::withCount('pesanan')
            ->when($r->q, fn ($q, $v) => $q->where(fn ($w) => $w->where('nama', 'like', "%$v%")->orWhere('no_hp', 'like', "%$v%")))
            ->latest('id')->paginate(10)->withQueryString();

        return view('pelanggan.index', compact('pelanggan'));
    }

    public function create()
    {
        return view('pelanggan.form', ['pelanggan' => new Pelanggan]);
    }

    public function store(Request $r)
    {
        Pelanggan::create($r->validate($this->rules()));
        return redirect()->route('pelanggan.index')->with('success', 'Pelanggan berhasil ditambahkan.');
    }

    public function edit(Pelanggan $pelanggan)
    {
        return view('pelanggan.form', compact('pelanggan'));
    }

    public function update(Request $r, Pelanggan $pelanggan)
    {
        $pelanggan->update($r->validate($this->rules()));
        return redirect()->route('pelanggan.index')->with('success', 'Data pelanggan berhasil diubah.');
    }

    public function destroy(Pelanggan $pelanggan)
    {
        try {
            $pelanggan->delete();
        } catch (QueryException $e) {
            return back()->with('error', 'Pelanggan tidak bisa dihapus karena masih memiliki riwayat pesanan.');
        }
        return redirect()->route('pelanggan.index')->with('success', 'Pelanggan berhasil dihapus.');
    }
}
