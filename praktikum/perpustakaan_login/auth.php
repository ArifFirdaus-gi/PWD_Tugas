<?php
// Penjaga halaman: require file ini di halaman yang wajib login
session_start();

if (empty($_SESSION["id_user"])) {
    header("Location: login.php");
    exit;
}
