-- ============================================================
-- Migrasi: kolom pembayaran Midtrans
-- Database: db_apartemen
-- MySQL 8.0+
--
-- Gunakan untuk database yang sudah berjalan dan dibuat dari
-- schema.sql versi lama. Aman dijalankan berulang kali.
--
-- Contoh:
--   mysql -u USER -p db_apartemen < database/migrations/2026_12_24_add_midtrans_columns_to_pembayaran.sql
-- atau import lewat phpMyAdmin pada database yang aktif.
-- ============================================================

SET @schema_name = DATABASE();

-- Pembayaran pending Midtrans belum memiliki tanggal bayar.
ALTER TABLE pembayaran
    MODIFY COLUMN tgl_bayar DATE NULL;

-- order_id
SET @column_exists = (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = @schema_name
      AND TABLE_NAME = 'pembayaran'
      AND COLUMN_NAME = 'order_id'
);
SET @sql = IF(
    @column_exists = 0,
    'ALTER TABLE pembayaran ADD COLUMN order_id VARCHAR(100) NULL AFTER no_referensi',
    'SELECT 1'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- snap_token
SET @column_exists = (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = @schema_name
      AND TABLE_NAME = 'pembayaran'
      AND COLUMN_NAME = 'snap_token'
);
SET @sql = IF(
    @column_exists = 0,
    'ALTER TABLE pembayaran ADD COLUMN snap_token VARCHAR(255) NULL AFTER order_id',
    'SELECT 1'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- transaction_status
SET @column_exists = (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = @schema_name
      AND TABLE_NAME = 'pembayaran'
      AND COLUMN_NAME = 'transaction_status'
);
SET @sql = IF(
    @column_exists = 0,
    'ALTER TABLE pembayaran ADD COLUMN transaction_status VARCHAR(30) NULL AFTER snap_token',
    'SELECT 1'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- payment_type
SET @column_exists = (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = @schema_name
      AND TABLE_NAME = 'pembayaran'
      AND COLUMN_NAME = 'payment_type'
);
SET @sql = IF(
    @column_exists = 0,
    'ALTER TABLE pembayaran ADD COLUMN payment_type VARCHAR(50) NULL AFTER transaction_status',
    'SELECT 1'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- expiry_time
SET @column_exists = (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = @schema_name
      AND TABLE_NAME = 'pembayaran'
      AND COLUMN_NAME = 'expiry_time'
);
SET @sql = IF(
    @column_exists = 0,
    'ALTER TABLE pembayaran ADD COLUMN expiry_time DATETIME NULL AFTER payment_type',
    'SELECT 1'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- order_id unik (nilai NULL tetap boleh banyak)
SET @index_exists = (
    SELECT COUNT(*)
    FROM information_schema.STATISTICS
    WHERE TABLE_SCHEMA = @schema_name
      AND TABLE_NAME = 'pembayaran'
      AND INDEX_NAME = 'uq_pembayaran_order_id'
);
SET @sql = IF(
    @index_exists = 0,
    'ALTER TABLE pembayaran ADD UNIQUE KEY uq_pembayaran_order_id (order_id)',
    'SELECT 1'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @sql = NULL;
SET @column_exists = NULL;
SET @index_exists = NULL;
