-- Database awal untuk Aplikasi Praktikum Web 2
CREATE DATABASE IF NOT EXISTS db_praktikum_php
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_praktikum_php;

CREATE TABLE IF NOT EXISTS kategori (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nama_kategori VARCHAR(100) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_kategori_nama (nama_kategori)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS barang (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nama_barang VARCHAR(150) NOT NULL,
  harga DECIMAL(12,2) NOT NULL DEFAULT 0,
  stok INT UNSIGNED NOT NULL DEFAULT 0,
  kategori_id INT UNSIGNED NOT NULL,
  PRIMARY KEY (id),
  KEY idx_barang_kategori (kategori_id),
  CONSTRAINT fk_barang_kategori FOREIGN KEY (kategori_id)
    REFERENCES kategori (id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Contoh kategori awal (aman dijalankan ulang).
INSERT IGNORE INTO kategori (nama_kategori) VALUES
('Elektronik'), ('Alat Tulis'), ('Perlengkapan');