<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel layanan laundry (contoh: Cuci Kering, Cuci Setrika, Express).
     */
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            // Harga dalam Rupiah (tanpa desimal) per 1 kg
            $table->unsignedInteger('price_per_kg');
            // Lama pengerjaan dalam hari
            $table->unsignedTinyInteger('duration_days')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
