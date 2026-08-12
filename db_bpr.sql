CREATE DATABASE db_bpr;
USE db_bpr;

CREATE TABLE produk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_produk VARCHAR(100),
    kategori VARCHAR(50),
    deskripsi TEXT
);

CREATE TABLE berita (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(200),
    isi TEXT,
    tanggal DATE
);

CREATE TABLE lokasi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_cabang VARCHAR(100),
    alamat TEXT,
    link_maps VARCHAR(255)
);

CREATE TABLE laporan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_laporan VARCHAR(200),
    tahun INT,
    file_path VARCHAR(255)
);