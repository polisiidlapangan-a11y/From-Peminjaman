-- ============================================================================
-- Script Setup Database MySQL untuk Sistem Peminjaman Barang Mahasiswa
-- ============================================================================
-- Jalankan di MySQL/MariaDB

-- 1. Buat Database
CREATE DATABASE IF NOT EXISTS form_mahasiswa CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE form_mahasiswa;

-- ============================================================================
-- Tabel 1: mahasiswa
-- ============================================================================
CREATE TABLE IF NOT EXISTS mahasiswa (
  id bigint unsigned NOT NULL AUTO_INCREMENT,
  npm varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL UNIQUE,
  nama varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  email varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL UNIQUE,
  no_hp varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  prodi varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  angkatan varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  created_at timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY mahasiswa_npm_unique (npm),
  UNIQUE KEY mahasiswa_email_unique (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- Tabel 2: barang
-- ============================================================================
CREATE TABLE IF NOT EXISTS barang (
  id bigint unsigned NOT NULL AUTO_INCREMENT,
  nama_barang varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  stok int NOT NULL,
  deskripsi longtext COLLATE utf8mb4_unicode_ci,
  created_at timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- Tabel 3: peminjaman
-- ============================================================================
CREATE TABLE IF NOT EXISTS peminjaman (
  id bigint unsigned NOT NULL AUTO_INCREMENT,
  mahasiswa_id bigint unsigned NOT NULL,
  barang_id bigint unsigned NOT NULL,
  jumlah int NOT NULL,
  tanggal_pinjam date NOT NULL,
  tanggal_kembali_estimasi date NOT NULL,
  tanggal_kembali_aktual date DEFAULT NULL,
  status enum('pending','approved','rejected','returned') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  alasan_penolakan longtext COLLATE utf8mb4_unicode_ci,
  catatan longtext COLLATE utf8mb4_unicode_ci,
  created_at timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY peminjaman_mahasiswa_id_foreign (mahasiswa_id),
  KEY peminjaman_barang_id_foreign (barang_id),
  CONSTRAINT peminjaman_barang_id_foreign FOREIGN KEY (barang_id) REFERENCES barang (id) ON DELETE CASCADE,
  CONSTRAINT peminjaman_mahasiswa_id_foreign FOREIGN KEY (mahasiswa_id) REFERENCES mahasiswa (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- Tabel 4: migrations (untuk Laravel track)
-- ============================================================================
CREATE TABLE IF NOT EXISTS migrations (
  id int unsigned NOT NULL AUTO_INCREMENT,
  migration varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  batch int NOT NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- Verifikasi
-- ============================================================================
SELECT DATABASE() as 'Database Aktif';
SHOW TABLES;

-- ============================================================================
-- Selesai! Database sudah siap dengan struktur lengkap.
-- ============================================================================
-- Selanjutnya di terminal Laravel, jalankan:
-- 1. php artisan migrate
-- 2. php artisan db:seed
-- ============================================================================
