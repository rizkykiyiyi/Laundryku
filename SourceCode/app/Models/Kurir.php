<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kurir extends Model
{
    protected $table = 'kurir';
    protected $fillable = ['nama', 'no_hp', 'plat_kendaraan', 'aktif'];
    protected $casts = ['aktif' => 'boolean'];

    public function pengiriman()
    {
        return $this->hasMany(Pengiriman::class);
    }
}
