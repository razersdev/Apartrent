
-- ============================================================
-- APARTRENT
-- Database: Sistem Manajemen Sewa Apartemen
-- Version: 1.0
-- DB Requirements: DB-001 sampai DB-011
-- MySQL 8.0+
-- Engine: InnoDB
-- Charset: utf8mb4
-- ============================================================

CREATE DATABASE IF NOT EXISTS db_apartemen
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_0900_ai_ci;

USE db_apartemen;


-- ============================================================
-- 1. PENGGUNA
-- ============================================================

CREATE TABLE IF NOT EXISTS pengguna (
    id_pengguna INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    kata_sandi_hash VARCHAR(255) NOT NULL,
    peran ENUM('Administrator', 'Pengelola', 'Penyewa') NOT NULL,
    aktif TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- ============================================================
-- 2. PENYEWA
-- ============================================================

CREATE TABLE IF NOT EXISTS penyewa (
    id_penyewa INT AUTO_INCREMENT PRIMARY KEY,
    id_pengguna INT NULL UNIQUE,
    no_ktp VARCHAR(30) NOT NULL UNIQUE,
    no_telepon VARCHAR(20) NOT NULL,
    alamat TEXT NOT NULL,

    CONSTRAINT fk_penyewa_pengguna
        FOREIGN KEY (id_pengguna)
        REFERENCES pengguna(id_pengguna)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- ============================================================
-- 3. APARTEMEN
-- ============================================================

CREATE TABLE IF NOT EXISTS apartemen (
    id_apartemen INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(150) NOT NULL,
    alamat TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- ============================================================
-- 4. UNIT
-- ============================================================

CREATE TABLE IF NOT EXISTS unit (
    id_unit INT AUTO_INCREMENT PRIMARY KEY,
    id_apartemen INT NOT NULL,
    no_unit VARCHAR(10) NOT NULL,
    lantai TINYINT NOT NULL,
    tipe VARCHAR(30) NOT NULL,
    luas DECIMAL(6,2) NOT NULL,
    harga_sewa DECIMAL(12,2) NOT NULL,
    status ENUM('Tersedia', 'Terisi', 'Perawatan')
        NOT NULL DEFAULT 'Tersedia',

    CONSTRAINT uq_unit_apartemen_nomor
        UNIQUE (id_apartemen, no_unit),

    CONSTRAINT chk_unit_harga
        CHECK (harga_sewa >= 0),

    CONSTRAINT fk_unit_apartemen
        FOREIGN KEY (id_apartemen)
        REFERENCES apartemen(id_apartemen)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,

    INDEX idx_unit_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- ============================================================
-- 5. KONTRAK
-- ============================================================

CREATE TABLE IF NOT EXISTS kontrak (
    id_kontrak INT AUTO_INCREMENT PRIMARY KEY,
    no_kontrak VARCHAR(20) NOT NULL UNIQUE,
    id_penyewa INT NOT NULL,
    id_unit INT NOT NULL,
    id_pengguna INT NOT NULL,
    tgl_mulai DATE NOT NULL,
    tgl_selesai DATE NOT NULL,
    harga_sewa DECIMAL(12,2) NOT NULL,
    deposit DECIMAL(12,2) NOT NULL,
    status ENUM('Draf', 'Aktif', 'Selesai', 'Dibatalkan')
        NOT NULL DEFAULT 'Draf',

    CONSTRAINT chk_kontrak_harga
        CHECK (harga_sewa >= 0),

    CONSTRAINT chk_kontrak_deposit
        CHECK (deposit >= 0),

    CONSTRAINT fk_kontrak_penyewa
        FOREIGN KEY (id_penyewa)
        REFERENCES penyewa(id_penyewa)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,

    CONSTRAINT fk_kontrak_unit
        FOREIGN KEY (id_unit)
        REFERENCES unit(id_unit)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,

    CONSTRAINT fk_kontrak_pengguna
        FOREIGN KEY (id_pengguna)
        REFERENCES pengguna(id_pengguna)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,

    INDEX idx_kontrak_penyewa (id_penyewa),
    INDEX idx_kontrak_unit (id_unit),
    INDEX idx_kontrak_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- ============================================================
-- 6. TAGIHAN
-- ============================================================

CREATE TABLE IF NOT EXISTS tagihan (
    id_tagihan INT AUTO_INCREMENT PRIMARY KEY,
    id_kontrak INT NOT NULL,
    periode DATE NOT NULL,
    jumlah DECIMAL(12,2) NOT NULL,
    jatuh_tempo DATE NOT NULL,
    status ENUM('Belum Dibayar', 'Lunas', 'Terlambat')
        NOT NULL DEFAULT 'Belum Dibayar',

    CONSTRAINT uq_tagihan_kontrak_periode
        UNIQUE (id_kontrak, periode),

    CONSTRAINT chk_tagihan_jumlah
        CHECK (jumlah >= 0),

    CONSTRAINT fk_tagihan_kontrak
        FOREIGN KEY (id_kontrak)
        REFERENCES kontrak(id_kontrak)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,

    INDEX idx_tagihan_status (status),
    INDEX idx_tagihan_jatuh_tempo (jatuh_tempo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- ============================================================
-- 7. PEMBAYARAN
-- ============================================================

CREATE TABLE IF NOT EXISTS pembayaran (
    id_pembayaran INT AUTO_INCREMENT PRIMARY KEY,
    id_tagihan INT NOT NULL,
    id_pengguna INT NOT NULL,
    tgl_bayar DATE NULL,
    jumlah_bayar DECIMAL(12,2) NOT NULL,
    metode ENUM('Tunai', 'Transfer') NOT NULL,
    no_referensi VARCHAR(100) NOT NULL,
    order_id VARCHAR(100) NULL,
    snap_token VARCHAR(255) NULL,
    transaction_status VARCHAR(30) NULL,
    payment_type VARCHAR(50) NULL,
    expiry_time DATETIME NULL,

    CONSTRAINT uq_pembayaran_order_id
        UNIQUE (order_id),

    CONSTRAINT chk_pembayaran_jumlah
        CHECK (jumlah_bayar >= 0),

    CONSTRAINT fk_pembayaran_tagihan
        FOREIGN KEY (id_tagihan)
        REFERENCES tagihan(id_tagihan)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,

    CONSTRAINT fk_pembayaran_pengguna
        FOREIGN KEY (id_pengguna)
        REFERENCES pengguna(id_pengguna)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,

    INDEX idx_pembayaran_tagihan (id_tagihan),
    INDEX idx_pembayaran_pengguna (id_pengguna)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- ============================================================
-- 8. PERAWATAN
-- ============================================================

CREATE TABLE IF NOT EXISTS perawatan (
    id_perawatan INT AUTO_INCREMENT PRIMARY KEY,
    id_unit INT NOT NULL,
    id_penyewa INT NOT NULL,
    judul VARCHAR(150) NOT NULL,
    deskripsi TEXT NOT NULL,
    status ENUM('Baru', 'Diproses', 'Selesai')
        NOT NULL DEFAULT 'Baru',
    tgl_lapor DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    tgl_selesai DATETIME NULL,

    CONSTRAINT fk_perawatan_unit
        FOREIGN KEY (id_unit)
        REFERENCES unit(id_unit)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,

    CONSTRAINT fk_perawatan_penyewa
        FOREIGN KEY (id_penyewa)
        REFERENCES penyewa(id_penyewa)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- ============================================================
-- 9. LOG_AKTIVITAS
-- ============================================================

CREATE TABLE IF NOT EXISTS log_aktivitas (
    id_log INT AUTO_INCREMENT PRIMARY KEY,
    id_pengguna INT NOT NULL,
    aksi VARCHAR(255) NOT NULL,
    nama_tabel VARCHAR(100) NOT NULL,
    id_data INT NOT NULL,
    waktu DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_log_aktivitas_pengguna
        FOREIGN KEY (id_pengguna)
        REFERENCES pengguna(id_pengguna)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,

    INDEX idx_log_pengguna (id_pengguna),
    INDEX idx_log_waktu (waktu)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- ============================================================
-- END OF APARTRENT DATABASE SCHEMA
-- ============================================================
