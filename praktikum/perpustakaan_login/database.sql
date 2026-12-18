CREATE DATABASE IF NOT EXISTS perpustakaan;
USE perpustakaan;

CREATE TABLE IF NOT EXISTS daftar_buku (
    id_buku    INT AUTO_INCREMENT PRIMARY KEY,
    judul_buku VARCHAR(255) NOT NULL,
    penerbit   VARCHAR(255) NOT NULL,
    tahun      INT NOT NULL,
    edisi      INT NOT NULL,
    stok       INT NOT NULL
);

INSERT INTO daftar_buku (judul_buku, penerbit, tahun, edisi, stok) VALUES
('Dasar-Dasar Pemrograman (contoh)', 'Penerbit Nusantara', 2022, 2, 8),
('Pengantar Basis Data (contoh)', 'Pustaka Cendekia', 2021, 1, 5),
('Desain Web untuk Pemula (contoh)', 'Media Ilmu', 2023, 3, 12),
('Matematika Diskrit (contoh)', 'Penerbit Nusantara', 2020, 1, 3);

CREATE TABLE IF NOT EXISTS users (
    id_user  INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50)  NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama     VARCHAR(100) NOT NULL
);

-- Akun awal: username admin, password admin123 (segera ganti setelah login pertama)
INSERT INTO users (username, password, nama) VALUES
('admin', '$2y$10$MXoG9lLI5yxtS8AIv6KbzuC3H2mwwyhZwQHbZm7OmdtkIZ0eCQ8fS', 'Administrator');
