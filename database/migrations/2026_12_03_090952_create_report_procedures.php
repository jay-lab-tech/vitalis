<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared("
            CREATE PROCEDURE sp_laporan_penjualan(
                IN p_tanggal_mulai DATE,
                IN p_tanggal_selesai DATE
            )
            BEGIN
                IF p_tanggal_mulai > p_tanggal_selesai THEN
                    SIGNAL SQLSTATE '45000'
                    SET MESSAGE_TEXT = 'Tanggal mulai tidak boleh melebihi tanggal selesai';
                END IF;

                SELECT
                    transaksi_id,
                    nomor_unik,
                    nama_pelanggan,
                    nama_produk,
                    qty,
                    harga_satuan,
                    total_harga,
                    uang_bayar,
                    uang_kembali,
                    nama_kasir,
                    tanggal_transaksi
                FROM view_laporan_penjualan
                WHERE tanggal_transaksi >= p_tanggal_mulai
                  AND tanggal_transaksi < DATE_ADD(
                      p_tanggal_selesai,
                      INTERVAL 1 DAY
                  )
                ORDER BY tanggal_transaksi DESC;
            END
        ");
    }

    public function down(): void
    {
        DB::unprepared("
            DROP PROCEDURE IF EXISTS sp_laporan_penjualan
        ");
    }
};
