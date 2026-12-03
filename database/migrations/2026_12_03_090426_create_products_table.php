<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            $table->string('kode_produk', 50)->unique();
            $table->string('nama_produk', 150);
            $table->string('jenis_produk', 100);
            $table->string('satuan', 30);

            $table->unsignedInteger('stok')->default(0);
            $table->decimal('harga_produk', 12, 2);

            $table->enum('status', [
                'aktif',
                'nonaktif',
            ])->default('aktif');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
