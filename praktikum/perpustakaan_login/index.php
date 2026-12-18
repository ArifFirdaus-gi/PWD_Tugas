<?php
require "auth.php";
require "connection.php";

// DELETE
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["hapus"])) {
    $id = (int) $_POST["hapus"];
    $stmt = $conn->prepare("DELETE FROM daftar_buku WHERE id_buku = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: index.php?pesan=hapus");
    exit;
}

// READ (sekaligus pencarian)
$cari = trim($_GET["cari"] ?? "");
$kata = "%" . $cari . "%";
$stmt = $conn->prepare("SELECT * FROM daftar_buku WHERE judul_buku LIKE ? OR penerbit LIKE ? ORDER BY judul_buku");
$stmt->bind_param("ss", $kata, $kata);
$stmt->execute();
$hasil = $stmt->get_result();

$daftarPesan = [
    "tambah" => "Buku berhasil ditambahkan.",
    "ubah"   => "Data buku berhasil diperbarui.",
    "hapus"  => "Buku berhasil dihapus.",
];
$pesan = $daftarPesan[$_GET["pesan"] ?? ""] ?? "";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Perpustakaan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="wadah">
    <div class="kepala">
        <h1>📚 Perpustakaan</h1>
        <div class="akun">
            <span>Halo, <?= htmlspecialchars($_SESSION["nama"]) ?></span>
            <a class="tombol utama" href="form.php">+ Tambah Buku</a>
            <a class="tombol" href="logout.php">Logout</a>
        </div>
    </div>

    <?php if ($pesan): ?>
        <p class="pesan"><?= $pesan ?></p>
    <?php endif; ?>

    <form class="cari" method="get">
        <input type="search" name="cari" placeholder="Cari judul atau penerbit..."
               value="<?= htmlspecialchars($cari) ?>">
        <button class="tombol">Cari</button>
    </form>

    <div class="tabel">
        <table>
            <tr>
                <th>No</th><th>Judul Buku</th><th>Penerbit</th><th>Tahun</th>
                <th>Edisi</th><th>Stok</th><th>Aksi</th>
            </tr>
            <?php $no = 1; while ($b = $hasil->fetch_assoc()): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($b["judul_buku"]) ?></td>
                <td><?= htmlspecialchars($b["penerbit"]) ?></td>
                <td><?= $b["tahun"] ?></td>
                <td><?= $b["edisi"] ?></td>
                <td><?= $b["stok"] ?></td>
                <td class="aksi">
                    <a class="tombol" href="form.php?id=<?= $b["id_buku"] ?>">Ubah</a>
                    <form method="post" onsubmit="return confirm('Hapus buku ini?')">
                        <button class="tombol bahaya" name="hapus" value="<?= $b["id_buku"] ?>">Hapus</button>
                    </form>
                </td>
            </tr>
            <?php endwhile; ?>
            <?php if ($hasil->num_rows === 0): ?>
            <tr><td colspan="7">Tidak ada buku.</td></tr>
            <?php endif; ?>
        </table>
    </div>
</div>
</body>
</html>
