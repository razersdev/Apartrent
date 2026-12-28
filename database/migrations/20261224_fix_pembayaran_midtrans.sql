-- Perbaikan kompatibilitas skema pembayaran Midtrans.
-- Jalankan satu kali pada database aktif sebelum menggunakan pembayaran Midtrans.
-- Aman dijalankan ulang: kolom transaction_status hanya ditambahkan jika belum ada.

SET @apart_rent_db := DATABASE();

SET @transaction_status_exists := (
    SELECT COUNT(*)
    FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = @apart_rent_db
      AND TABLE_NAME = 'pembayaran'
      AND COLUMN_NAME = 'transaction_status'
);

SET @add_transaction_status_sql := IF(
    @transaction_status_exists = 0,
    'ALTER TABLE `pembayaran` ADD COLUMN `transaction_status` VARCHAR(30) DEFAULT NULL AFTER `snap_token`',
    'SELECT ''Kolom transaction_status sudah tersedia'' AS migration_info'
);

PREPARE apart_rent_stmt FROM @add_transaction_status_sql;
EXECUTE apart_rent_stmt;
DEALLOCATE PREPARE apart_rent_stmt;

-- Pembayaran Midtrans yang masih pending belum memiliki tanggal bayar.
-- Karena itu tgl_bayar wajib mengizinkan NULL.
ALTER TABLE `pembayaran`
    MODIFY COLUMN `tgl_bayar` DATE DEFAULT NULL;
