<?php

namespace App\Http\Controllers;

use App\Models\Kurir;
use App\Models\Layanan;
use App\Models\Pelanggan;
use App\Models\Pesanan;
use App\Models\ZonaOngkir;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PesananController extends Controller
{
    private function rules(): array
    {
        return [
            'pelanggan_id' => 'required|exists:pelanggan,id',
            'tanggal_masuk' => 'required|date',
            'estimasi_selesai' => 'required|date|after_or_equal:tanggal_masuk',
            'catatan' => 'nullable|string|max:255',
            'items' => 'required|array|min:1',
            'items.*.layanan_id' => 'required|exists:layanan,id',
            'items.*.berat_kg' => 'required|numeric|min:0.1|max:999',
            'mode' => ['required', Rule::in(['sendiri', 'antar', 'antar_jemput'])],
            'zona_id' => 'required_unless:mode,sendiri|nullable|exists:zona_ongkir,id',
            'kurir_id' => 'nullable|exists:kurir,id',
            'alamat_kirim' => 'required_unless:mode,sendiri|nullable|string|max:255',
        ];
    }

    private function formData(Pesanan $pesanan): array
    {
        $kurirIds = collect();
        if ($pesanan->exists) {
            $pesanan->load('detail', 'pengiriman');
            $kurirIds = $pesanan->pengiriman->pluck('kurir_id')->filter();
        }

        return [
            'pesanan' => $pesanan,
            'pelanggan' => Pelanggan::orderBy('nama')->get(),
            'layanan' => Layanan::orderBy('nama_layanan')->get(),
            'zona' => ZonaOngkir::orderBy('tarif')->get(),
            'kurir' => Kurir::where('aktif', true)->orWhereIn('id', $kurirIds)->orderBy('nama')->get(),
        ];
    }

    private function simpanDetail(Pesanan $pesanan, array $items): void
    {
        $pesanan->detail()->delete();
        $layanan = Layanan::whereIn('id', collect($items)->pluck('layanan_id'))->get()->keyBy('id');

        foreach ($items as $it) {
            $harga = $layanan[$it['layanan_id']]->harga_per_kg;
            $pesanan->detail()->create([
                'layanan_id' => $it['layanan_id'],
                'berat_kg' => $it['berat_kg'],
                'harga_satuan' => $harga,
                'subtotal' => (int) round($harga * $it['berat_kg']),
            ]);
        }
    }

    private function simpanPengiriman(Pesanan $pesanan, array $data): void
    {
        $jenisList = match ($data['mode']) {
            'antar' => ['antar'],
            'antar_jemput' => ['jemput', 'antar'],
            default => [],
        };

        // hapus pengiriman yang tidak lagi diinginkan (mode berubah)
        $pesanan->pengiriman()->whereNotIn('jenis', $jenisList)->delete();

        if (! $jenisList) {
            return;
        }

        $zona = ZonaOngkir::findOrFail($data['zona_id']);
        foreach ($jenisList as $jenis) {
            // status pengiriman yang sudah berjalan tidak ikut tertimpa
            $pesanan->pengiriman()->updateOrCreate(['jenis' => $jenis], [
                'zona_id' => $zona->id,
                'kurir_id' => $data['kurir_id'] ?? null,
                'alamat' => $data['alamat_kirim'],
                'jadwal' => $jenis === 'jemput' ? $data['tanggal_masuk'] : $data['estimasi_selesai'],
                'ongkir' => $zona->tarif,
            ]);
        }
    }

    public function index(Request $r)
    {
        $pesanan = Pesanan::with('pelanggan', 'pengiriman')
            ->when($r->q, fn ($q, $v) => $q->where(fn ($w) => $w
                ->where('kode_pesanan', 'like', "%$v%")
                ->orWhereHas('pelanggan', fn ($p) => $p->where('nama', 'like', "%$v%"))))
            ->when($r->status, fn ($q, $v) => $q->where('status', $v))
            ->latest('id')->paginate(10)->withQueryString();

        return view('pesanan.index', compact('pesanan'));
    }

    public function create()
    {
        return view('pesanan.form', $this->formData(new Pesanan));
    }

    public function store(Request $r)
    {
        $data = $r->validate($this->rules());

        DB::transaction(function () use ($data) {
            $pesanan = Pesanan::create([
                'kode_pesanan' => 'LD-'.now()->format('ymd').'-'.strtoupper(Str::random(4)),
                'pelanggan_id' => $data['pelanggan_id'],
                'tanggal_masuk' => $data['tanggal_masuk'],
                'estimasi_selesai' => $data['estimasi_selesai'],
                'catatan' => $data['catatan'] ?? null,
                'status' => 'diterima',
            ]);
            $this->simpanDetail($pesanan, $data['items']);
            $this->simpanPengiriman($pesanan, $data);
            $pesanan->hitungTotal();
        });

        return redirect()->route('pesanan.index')->with('success', 'Pesanan berhasil ditambahkan.');
    }

    public function show(Pesanan $pesanan)
    {
        $pesanan->load('pelanggan', 'detail.layanan', 'pengiriman.kurir', 'pengiriman.zona');
        return view('pesanan.show', compact('pesanan'));
    }

    public function edit(Pesanan $pesanan)
    {
        return view('pesanan.form', $this->formData($pesanan));
    }

    public function update(Request $r, Pesanan $pesanan)
    {
        $data = $r->validate($this->rules() + ['status' => ['required', Rule::in(Pesanan::STATUS)]]);

        DB::transaction(function () use ($data, $pesanan) {
            $pesanan->update([
                'pelanggan_id' => $data['pelanggan_id'],
                'tanggal_masuk' => $data['tanggal_masuk'],
                'estimasi_selesai' => $data['estimasi_selesai'],
                'catatan' => $data['catatan'] ?? null,
                'status' => $data['status'],
            ]);
            $this->simpanDetail($pesanan, $data['items']);
            $this->simpanPengiriman($pesanan, $data);
            $pesanan->hitungTotal();
        });

        return redirect()->route('pesanan.show', $pesanan)->with('success', 'Pesanan berhasil diubah.');
    }

    public function updateStatus(Request $r, Pesanan $pesanan)
    {
        $pesanan->update($r->validate(['status' => ['required', Rule::in(Pesanan::STATUS)]]));
        return back()->with('success', 'Status pesanan diubah menjadi '.$pesanan->status.'.');
    }

    public function destroy(Pesanan $pesanan)
    {
        $pesanan->delete();
        return redirect()->route('pesanan.index')->with('success', 'Pesanan berhasil dihapus.');
    }
}
