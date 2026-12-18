-- Jalankan di database "perpustakaan" (tabel daftar_buku tidak diubah)
CREATE TABLE IF NOT EXISTS users (
    id_user  INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50)  NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama     VARCHAR(100) NOT NULL
);

-- Akun awal: username admin, password admin123 (segera ganti setelah login pertama)
INSERT INTO users (username, password, nama) VALUES
('admin', '$2y$10$MXoG9lLI5yxtS8AIv6KbzuC3H2mwwyhZwQHbZm7OmdtkIZ0eCQ8fS', 'Administrator');
