-- Database & Tabel untuk Praktikum 10 PHP OOP dan Framework Modular
CREATE DATABASE IF NOT EXISTS latihan_oop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE latihan_oop;

-- Tabel users (Latihan 3 & Integrasi Form-Database)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tabel kategori (Latihan Pengayaan D)
CREATE TABLE IF NOT EXISTS kategori (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL,
    deskripsi TEXT
) ENGINE=InnoDB;

-- Tabel artikel (Tugas Integrasi Utama & Pengayaan)
CREATE TABLE IF NOT EXISTS artikel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(200) NOT NULL,
    kategori VARCHAR(100) NOT NULL,
    status ENUM('Draft', 'Published') DEFAULT 'Draft',
    tag VARCHAR(150) DEFAULT '',
    isi TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Data awal (Seeder)
INSERT IGNORE INTO users (id, nama, email) VALUES
(1, 'Afrisal Sahputra', 'afrisal@example.com');

INSERT IGNORE INTO kategori (id, nama_kategori, deskripsi) VALUES
(1, 'Pemrograman Web', 'Artikel seputar PHP, HTML, CSS, dan JavaScript'),
(2, 'Basis Data', 'Materi pengelolaan MySQL dan desain skema');

INSERT IGNORE INTO artikel (id, judul, kategori, status, tag, isi) VALUES
(1, 'Pengenalan PHP OOP', 'Pemrograman Web', 'Published', 'PHP, OOP', 'Object-Oriented Programming memudahkan pengelolaan kode dalam bentuk class dan object.'),
(2, 'Membangun Framework Modular', 'Pemrograman Web', 'Published', 'MVC, Routing', 'Struktur modular memisahkan konfigurasi, class library, template, dan modul fitur.');
