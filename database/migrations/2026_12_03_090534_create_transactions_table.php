<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();

            // Relasi pengguna dan produk
            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->foreignId('product_id')
                ->constrained('products')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            // Informasi pelanggan dan transaksi
            $table->string('nama_pelanggan', 100);
            $table->string('nomor_unik', 50)->unique();

            // Snapshot produk saat transaksi
            $table->string('nama_produk', 150);
            $table->unsignedInteger('qty');
            $table->decimal('harga_satuan', 12, 2);

            // Perhitungan pembayaran
            $table->decimal('total_harga', 12, 2);
            $table->decimal('uang_bayar', 12, 2);
            $table->decimal('uang_kembali', 12, 2);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
