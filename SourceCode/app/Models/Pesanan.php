<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    public const STATUS = ['diterima', 'diproses', 'selesai', 'diambil'];

    public const BADGE = [
        'diterima' => 'bg-slate-200 text-slate-700',
        'diproses' => 'bg-amber-100 text-amber-800',
        'selesai'  => 'bg-teal-100 text-teal-800',
        'diambil'  => 'bg-slate-700 text-white',
    ];

    protected $table = 'pesanan';
    protected $fillable = ['kode_pesanan', 'pelanggan_id', 'tanggal_masuk', 'estimasi_selesai', 'status', 'total', 'catatan'];
    protected $casts = ['tanggal_masuk' => 'date', 'estimasi_selesai' => 'date'];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class);
    }

    public function detail()
    {
        return $this->hasMany(DetailPesanan::class);
    }

    public function pengiriman()
    {
        return $this->hasMany(Pengiriman::class);
    }

    /** Total = biaya cucian + ongkir semua pengiriman. */
    public function hitungTotal(): void
    {
        $this->update(['total' => $this->detail()->sum('subtotal') + $this->pengiriman()->sum('ongkir')]);
    }
}
