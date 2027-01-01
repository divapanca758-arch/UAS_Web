CREATE DATABASE IF NOT EXISTS lab10_uas;
USE lab10_uas;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','user') NOT NULL DEFAULT 'user'
);
INSERT INTO users (username, password, role) VALUES
('admin', '$2y$12$9llwlKJvFrCGn1Kx5tlB9eTONu4nTg76MM2sUXXMkLfplWNJkhfKW', 'admin'),
('user', '$2y$12$RPc2nRyoQfn.vKApfmNgWuuBvFCc7arqs2vTObk6ZRLIXwGrXaGnO', 'user');

CREATE TABLE artikel (
  id INT AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(150) NOT NULL,
  kategori VARCHAR(30) NOT NULL,
  isi TEXT NOT NULL
);
INSERT INTO artikel (judul, kategori, isi) VALUES
('Mengenal PHP OOP', 'Teknologi', 'Class dan object membuat kode lebih rapi.'),
('Dasar Routing', 'Teknologi', 'Routing memetakan URL ke modul aplikasi.'),
('Belajar Efektif', 'Pendidikan', 'Belajar sedikit tetapi rutin lebih mudah dijaga.'),
('Lari untuk Pemula', 'Olahraga', 'Mulai dari jarak pendek lalu naik bertahap.'),
('Desain Mobile First', 'Teknologi', 'Rancang dari layar kecil terlebih dahulu.'),
('Manajemen Waktu', 'Pendidikan', 'Susun prioritas sebelum mengerjakan tugas.');
