<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared("
            CREATE VIEW view_laporan_penjualan AS
            SELECT
                t.id AS transaksi_id,
                t.nomor_unik,
                t.nama_pelanggan,
                t.nama_produk,
                t.qty,
                t.harga_satuan,
                t.total_harga,
                t.uang_bayar,
                t.uang_kembali,
                u.nama AS nama_kasir,
                t.created_at AS tanggal_transaksi
            FROM transactions AS t
            INNER JOIN users AS u
                ON u.id = t.user_id
        ");
    }

    public function down(): void
    {
        DB::unprepared("
            DROP VIEW IF EXISTS view_laporan_penjualan
        ");
    }
};
