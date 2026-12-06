<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ZonaOngkir extends Model
{
    protected $table = 'zona_ongkir';
    protected $fillable = ['nama_zona', 'tarif'];

    public function pengiriman()
    {
        return $this->hasMany(Pengiriman::class, 'zona_id');
    }
}
