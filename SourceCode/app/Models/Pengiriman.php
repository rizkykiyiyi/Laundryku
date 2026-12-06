<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengiriman extends Model
{
    public const STATUS = ['dijadwalkan', 'dalam_perjalanan', 'selesai'];

    public const BADGE = [
        'dijadwalkan'      => 'bg-slate-200 text-slate-700',
        'dalam_perjalanan' => 'bg-amber-100 text-amber-800',
        'selesai'          => 'bg-teal-100 text-teal-800',
    ];

    protected $table = 'pengiriman';
    protected $fillable = ['pesanan_id', 'kurir_id', 'zona_id', 'jenis', 'alamat', 'jadwal', 'ongkir', 'status'];
    protected $casts = ['jadwal' => 'date'];

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class);
    }

    public function kurir()
    {
        return $this->belongsTo(Kurir::class);
    }

    public function zona()
    {
        return $this->belongsTo(ZonaOngkir::class, 'zona_id');
    }
}
