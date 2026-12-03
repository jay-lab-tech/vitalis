<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'product_id',
    'nama_pelanggan',
    'nomor_unik',
    'nama_produk',
    'qty',
    'harga_satuan',
    'total_harga',
    'uang_bayar',
    'uang_kembali',
])]
class Transaction extends Model
{
    /**
     * Relasi ke kasir yang membuat transaksi.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke produk yang dijual.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Hitung apakah pembayaran mencukupi.
     */
    public function isPaid(): bool
    {
        return $this->uang_bayar >= $this->total_harga;
    }
}
