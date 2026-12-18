
-- ==========================================
-- DATABASE SISTEM INFORMASI CAMPRENT
-- ==========================================

-- DDL: Membuat database
CREATE DATABASE IF NOT EXISTS camprent;

USE camprent;


-- ==========================================
-- DDL: Membuat tabel alat_camping
-- ==========================================

CREATE TABLE IF NOT EXISTS alat_camping (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_alat VARCHAR(100) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    harga_sewa INT NOT NULL,
    stok INT NOT NULL,
    kondisi VARCHAR(30) NOT NULL
);


-- ==========================================
-- DML: Memasukkan data awal
-- ==========================================

INSERT INTO alat_camping
(nama_alat, kategori, harga_sewa, stok, kondisi)
SELECT 'Tenda Dome 4P', 'Tenda', 50000, 5, 'Baik'
WHERE NOT EXISTS (
    SELECT 1 FROM alat_camping
    WHERE nama_alat = 'Tenda Dome 4P'
);


INSERT INTO alat_camping
(nama_alat, kategori, harga_sewa, stok, kondisi)
SELECT 'Sleeping Bag', 'Perlengkapan Tidur', 15000, 10, 'Baik'
WHERE NOT EXISTS (
    SELECT 1 FROM alat_camping
    WHERE nama_alat = 'Sleeping Bag'
);


INSERT INTO alat_camping
(nama_alat, kategori, harga_sewa, stok, kondisi)
SELECT 'Carrier 60L', 'Tas', 25000, 7, 'Baik'
WHERE NOT EXISTS (
    SELECT 1 FROM alat_camping
    WHERE nama_alat = 'Carrier 60L'
);


-- ==========================================
-- VERIFIKASI DATA
-- ==========================================

SELECT * FROM alat_camping;
