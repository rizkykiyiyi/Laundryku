<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanan', function (Blueprint $t) {
            $t->id();
            $t->string('kode_pesanan', 20)->unique();
            $t->foreignId('pelanggan_id')->constrained('pelanggan')->restrictOnDelete();
            $t->date('tanggal_masuk');
            $t->date('estimasi_selesai');
            $t->string('status', 20)->default('diterima');
            $t->unsignedInteger('total')->default(0);
            $t->string('catatan')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};
