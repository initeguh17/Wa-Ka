<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ulasan_produks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete(); // customer
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete(); // pesanan terkait
            $table->unsignedBigInteger('product_id'); // bisa product admin/supplier
            $table->enum('product_type', ['admin', 'supplier']); // sumber produk
            $table->tinyInteger('rating')->comment('1-5');
            $table->text('komentar')->nullable();
            $table->timestamps();

            // Index untuk pencarian cepat
            $table->index(['product_id', 'product_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ulasan_produks');
    }
};
