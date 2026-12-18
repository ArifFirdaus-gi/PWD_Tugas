<?php
session_start();
require "connection.php";

// Sudah login -> langsung ke daftar buku
if (!empty($_SESSION["id_user"])) {
    header("Location: index.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    $stmt = $conn->prepare("SELECT id_user, password, nama FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if ($user && password_verify($password, $user["password"])) {
        session_regenerate_id(true);
        $_SESSION["id_user"] = $user["id_user"];
        $_SESSION["nama"]    = $user["nama"];
        header("Location: index.php");
        exit;
    }
    $error = "Username atau password salah.";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Perpustakaan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="wadah sempit">
    <h1>📚 Login Perpustakaan</h1>

    <?php if ($error): ?>
        <p class="pesan salah"><?= $error ?></p>
    <?php endif; ?>

    <form class="kartu" method="post">
        <label>Username
            <input name="username" required autofocus value="<?= htmlspecialchars($_POST["username"] ?? "") ?>">
        </label>
        <label>Password
            <input type="password" name="password" required>
        </label>
        <button class="tombol utama">Masuk</button>
    </form>
</div>
</body>
</html>
