<?php
// Pengaturan bawaan XAMPP: user "root" tanpa password
$host     = "localhost";
$user     = "root";
$password = "";
$database = "perpustakaan";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli($host, $user, $password, $database);
    $conn->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
    die("Koneksi database gagal. Pastikan MySQL aktif dan database.sql sudah diimpor.");
}
