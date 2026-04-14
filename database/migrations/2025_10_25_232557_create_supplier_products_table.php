<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('supplier_products', function (Blueprint $table) {
            $table->id();

            // Relasi ke tabel users (supplier)
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->onDelete('cascade');

            // Data produk
            $table->string('nama', 150);
            $table->text('deskripsi')->nullable();
            $table->decimal('harga_awal', 12, 2);
            $table->decimal('harga_jual', 12, 2)->nullable();
            $table->integer('stok')->default(0);
            $table->string('kategori', 100)->nullable();
            $table->string('gambar')->nullable();

            // Status verifikasi super admin
            $table->enum('status', ['pending', 'disetujui', 'ditolak'])->default('pending');
            $table->text('catatan_admin')->nullable();

            // Informasi verifikasi oleh super admin
            $table->foreignId('approved_by')
                  ->nullable()
                  ->constrained('users')
                  ->onDelete('set null');
            $table->timestamp('approved_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('supplier_products');
    }
};
