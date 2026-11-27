<?php
require_once 'Kucing.php';
require_once 'Anjing.php';

// Membuat objek Kucing
$kucing = new Kucing();
$kucing->setNama("Mochi");
$kucing->setUmur(2);

// Membuat objek Anjing
$anjing = new Anjing();
$anjing->setNama("Bruno");
$anjing->setUmur(4);

$daftarHewan = [$kucing, $anjing];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Hewan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background-color: #f8f9fa;
            color: #212529;
        }
        h1 {
            margin-bottom: 20px;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            max-width: 650px;
            background-color: #ffffff;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
        }
        th, td {
            border: 1px solid #dee2e6;
            padding: 12px 14px;
            text-align: left;
        }
        th {
            background-color: #e9ecef;
        }
    </style>
</head>
<body>
    <h1>Data Hewan</h1>
    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>Umur</th>
                <th>Jenis</th>
                <th>Suara</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($daftarHewan as $hewan): ?>
                <tr>
                    <td><?= htmlspecialchars($hewan->getNama()) ?></td>
                    <td><?= htmlspecialchars((string)$hewan->getUmur()) ?> tahun</td>
                    <td><?= htmlspecialchars($hewan->getJenis()) ?></td>
                    <td><?= htmlspecialchars($hewan->getSuara()) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>