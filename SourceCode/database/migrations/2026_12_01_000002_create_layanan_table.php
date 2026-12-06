<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('layanan', function (Blueprint $t) {
            $t->id();
            $t->string('nama_layanan', 100);
            $t->unsignedInteger('harga_per_kg');
            $t->unsignedTinyInteger('durasi_hari')->default(2);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('layanan');
    }
};
