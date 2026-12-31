<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel transaksi / antrean order laundry.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            // Layanan tidak boleh dihapus jika sudah dipakai di order (restrict)
            $table->foreignId('service_id')->constrained()->restrictOnDelete();
            // Kasir yang mencatat order
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->string('invoice_code')->unique();
            $table->string('customer_name');
            $table->string('customer_phone', 20);
            $table->decimal('weight_kg', 8, 2);
            // Total harga dalam Rupiah, dihitung otomatis di Controller
            $table->unsignedBigInteger('total_price');
            $table->enum('status', ['Diterima', 'Proses', 'Selesai', 'Diambil'])->default('Diterima');
            $table->date('order_date');
            // Diisi otomatis saat status berubah menjadi "Diambil"
            $table->date('pickup_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
