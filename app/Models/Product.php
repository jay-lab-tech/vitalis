<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'kode_produk',
    'nama_produk',
    'jenis_produk',
    'satuan',
    'stok',
    'harga_produk',
    'status',
])]
class Product extends Model
{
    /**
     * Relasi ke transaksi yang menggunakan produk ini.
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    /**
     * Periksa apakah produk aktif.
     */
    public function isActive(): bool
    {
        return $this->status === 'aktif';
    }

    /**
     * Periksa ketersediaan stok.
     */
    public function hasStock(int $quantity = 1): bool
    {
        return $this->isActive()
            && $quantity > 0
            && $this->stok >= $quantity;
    }
}
