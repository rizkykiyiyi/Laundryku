<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengiriman', function (Blueprint $t) {
            $t->id();
            $t->foreignId('pesanan_id')->constrained('pesanan')->cascadeOnDelete();
            $t->foreignId('kurir_id')->nullable()->constrained('kurir')->nullOnDelete();
            $t->foreignId('zona_id')->constrained('zona_ongkir')->restrictOnDelete();
            $t->string('jenis', 10); // jemput | antar
            $t->string('alamat');
            $t->date('jadwal');
            $t->unsignedInteger('ongkir');
            $t->string('status', 20)->default('dijadwalkan');
            $t->timestamps();

            $t->unique(['pesanan_id', 'jenis']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengiriman');
    }
};
