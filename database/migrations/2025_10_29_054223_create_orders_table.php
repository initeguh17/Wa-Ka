<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            // Relasi user (customer)
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');

            // Total harga semua item
            $table->decimal('total', 12, 2);

            // Status pesanan
            $table->enum('status', [
                'menunggu',    // customer sudah checkout, belum dikonfirmasi admin
                'diproses',    // admin memproses pesanan
                'dikirim',     // kurir/delivery sedang antar
                'selesai',     // pesanan diterima customer
                'dibatalkan'   // dibatalkan customer/admin
            ])->default('menunggu');

            // Metode pembayaran
            $table->string('metode_bayar')->default('COD');

            // Upload bukti bayar (nullable jika COD)
            $table->string('bukti_bayar')->nullable();

            // Alamat pengiriman
            $table->text('alamat')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
