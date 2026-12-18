<?php
require "auth.php";
require "connection.php";

$id    = (int) ($_GET["id"] ?? 0);
$buku  = ["judul_buku" => "", "penerbit" => "", "tahun" => date("Y"), "edisi" => 1, "stok" => 0];
$error = "";

// Jika ada id, ambil data lama untuk diubah
if ($id > 0) {
    $stmt = $conn->prepare("SELECT * FROM daftar_buku WHERE id_buku = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $buku = $stmt->get_result()->fetch_assoc();
    if (!$buku) {
        header("Location: index.php");
        exit;
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul    = trim($_POST["judul"] ?? "");
    $penerbit = trim($_POST["penerbit"] ?? "");
    $tahun    = (int) ($_POST["tahun"] ?? 0);
    $edisi    = (int) ($_POST["edisi"] ?? 0);
    $stok     = (int) ($_POST["stok"] ?? -1);

    if ($judul === "" || $penerbit === "" || $tahun < 1000 || $tahun > 2100 || $edisi < 1 || $stok < 0) {
        $error = "Mohon isi semua data dengan benar.";
        $buku  = compact("penerbit", "tahun", "edisi", "stok") + ["judul_buku" => $judul];
    } else {
        if ($id > 0) {
            // UPDATE
            $stmt = $conn->prepare("UPDATE daftar_buku SET judul_buku=?, penerbit=?, tahun=?, edisi=?, stok=? WHERE id_buku=?");
            $stmt->bind_param("ssiiii", $judul, $penerbit, $tahun, $edisi, $stok, $id);
            $pesan = "ubah";
        } else {
            // CREATE
            $stmt = $conn->prepare("INSERT INTO daftar_buku (judul_buku, penerbit, tahun, edisi, stok) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("ssiii", $judul, $penerbit, $tahun, $edisi, $stok);
            $pesan = "tambah";
        }
        $stmt->execute();
        header("Location: index.php?pesan=$pesan");
        exit;
    }
}

$judulHalaman = $id > 0 ? "Ubah Buku" : "Tambah Buku";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $judulHalaman ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="wadah sempit">
    <h1><?= $judulHalaman ?></h1>

    <?php if ($error): ?>
        <p class="pesan salah"><?= $error ?></p>
    <?php endif; ?>

    <form class="kartu" method="post">
        <label>Judul Buku
            <input name="judul" maxlength="255" required value="<?= htmlspecialchars($buku["judul_buku"]) ?>">
        </label>
        <label>Penerbit
            <input name="penerbit" maxlength="255" required value="<?= htmlspecialchars($buku["penerbit"]) ?>">
        </label>
        <label>Tahun Terbit
            <input type="number" name="tahun" min="1000" max="2100" required value="<?= $buku["tahun"] ?>">
        </label>
        <label>Edisi
            <input type="number" name="edisi" min="1" required value="<?= $buku["edisi"] ?>">
        </label>
        <label>Stok
            <input type="number" name="stok" min="0" required value="<?= $buku["stok"] ?>">
        </label>
        <button class="tombol utama">Simpan</button>
        <a class="tombol" href="index.php">Batal</a>
    </form>
</div>
</body>
</html>
