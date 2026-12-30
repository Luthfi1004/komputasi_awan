<?php
session_start();
if (!isset($_SESSION["log"])) {
    header("Location: login.php");
    exit();
}
include "koneksi.php";
$halaman = "tambah";
$pesan   = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nim      = trim($_POST["nim"] ?? "");
    $nama     = trim($_POST["nama"] ?? "");
    $jurusan     = trim($_POST["jurusan"] ?? "");
    $angkatan = (int)($_POST["angkatan"] ?? 0);

    if ($nim === "" || $nama === "" ||$jurusan === "" || $angkatan < 1990 || $angkatan > 2100) {
        $pesan = "Semua kolom wajib diisi dengan benar.";
    } else {
        $cek = mysqli_prepare($koneksi, "SELECT id FROM mahasiswa WHERE nim = ?");
        mysqli_stmt_bind_param($cek, "s", $nim);
        mysqli_stmt_execute($cek);
        mysqli_stmt_store_result($cek);

        if (mysqli_stmt_num_rows($cek) > 0) {
            $pesan = "NIM sudah terdaftar.";
        } else {
            $stmt = mysqli_prepare($koneksi, "INSERT INTO mahasiswa (nim, nama,jurusan, angkatan) VALUES (?, ?,?, ?)");
            mysqli_stmt_bind_param($stmt, "sssi", $nim, $nama,$jurusan, $angkatan);
            mysqli_stmt_execute($stmt);
            header("Location: tambah.php?status=tambah");
            exit();
            // wdhwudhuwdhuwd
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500&family=Inter:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <title>Tambah Data</title>
</head>
<body>
    <?php include "navbar.php"; ?>

    <main class="container">
        <div class="judul"><h1>Tambah Data</h1></div>

        <section class="panel">
            <div class="panel-head"><h2>Data Mahasiswa Baru</h2></div>

            <?php if ($pesan !== ""): ?>
                <p class="error"><?= htmlspecialchars($pesan) ?></p>
            <?php endif; ?>

            <form method="post" class="form-grid">
                <div class="field">
                    <label for="nim">NIM</label>
                    <input type="text" id="nim" name="nim" placeholder="Masukkan NIM"
                           value="<?= htmlspecialchars($_POST['nim'] ?? '') ?>" required>
                </div>
                <div class="field">
                    <label for="nama">Nama</label>
                    <input type="text" id="nama" name="nama" placeholder="Nama lengkap"
                           value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>" required>
                </div>
                <div class="field">
                    <label for="jurusan">Jurusan</label>
                    <input type="text" id="jurusan" name="jurusan" placeholder="TI,SI,MI dll"
                           value="<?= htmlspecialchars($_POST['jurusan'] ?? '') ?>" required>
                </div>
                <div class="field">
                    <label for="angkatan">Angkatan</label>
                    <input type="number" id="angkatan" name="angkatan" placeholder="2024"
                           value="<?= htmlspecialchars($_POST['angkatan'] ?? '') ?>" required>
                </div>
                <button type="submit" class="btn btn-utama">Simpan</button>
            </form>
        </section>

        <?php include "tabel_mahasiswa.php"; ?>
    </main>
</body>
</html>