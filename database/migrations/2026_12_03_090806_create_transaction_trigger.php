<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared("
            CREATE TRIGGER after_transaction_insert
            AFTER INSERT ON transactions
            FOR EACH ROW
            BEGIN
                UPDATE products
                SET stok = stok - NEW.qty
                WHERE id = NEW.product_id
                  AND status = 'aktif'
                  AND stok >= NEW.qty;

                IF ROW_COUNT() = 0 THEN
                    SIGNAL SQLSTATE '45000'
                    SET MESSAGE_TEXT = 'Stok tidak mencukupi atau produk tidak aktif';
                END IF;

                INSERT INTO logs (user_id, activity, created_at)
                VALUES (
                    NEW.user_id,
                    CONCAT(
                        'Transaksi ',
                        NEW.nomor_unik,
                        ' berhasil dicatat. Produk: ',
                        NEW.nama_produk,
                        ', Qty: ',
                        NEW.qty
                    ),
                    CURRENT_TIMESTAMP
                );
            END
        ");
    }

    public function down(): void
    {
        DB::unprepared("
            DROP TRIGGER IF EXISTS after_transaction_insert
        ");
    }
};
