<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('zona_ongkir', function (Blueprint $t) {
            $t->id();
            $t->string('nama_zona', 100);
            $t->unsignedInteger('tarif');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('zona_ongkir');
    }
};
