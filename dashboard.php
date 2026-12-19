<?php
session_start();
if (!isset($_SESSION["log"])) {
    header("Location: login.php");
    exit();
}
include "koneksi.php";
$halaman = "dashboard";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500&family=Inter:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <title>Dashboard</title>
</head>
<body>
    <?php include "navbar.php"; ?>

    <main class="container">
        <div class="judul">
            <h1>Dashboard</h1>
            <a href="tambah.php" class="btn btn-utama">+ Tambah Data</a>
        </div>

        <?php include "tabel_mahasiswa.php"; ?>
    </main>
</body>
</html>