<?php
session_start();
if (!isset($_SESSION["log"])) {
    header("Location: login.php");
    exit();
}
include "koneksi.php";
$halaman = "";
$pesan   = "";
$id      = (int)($_GET["id"] ?? 0);

$stmt = mysqli_prepare($koneksi, "SELECT * FROM mahasiswa WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$mhs = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$mhs) {
    header("Location: dashboard.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nim      = trim($_POST["nim"] ?? "");
    $nama     = trim($_POST["nama"] ?? "");
    $angkatan = (int)($_POST["angkatan"] ?? 0);

    if ($nim === "" || $nama === "" || $angkatan < 1990 || $angkatan > 2100) {
        $pesan = "Semua kolom wajib diisi dengan benar.";
    } else {
        $cek = mysqli_prepare($koneksi, "SELECT id FROM mahasiswa WHERE nim = ? AND id <> ?");
        mysqli_stmt_bind_param($cek, "si", $nim, $id);
        mysqli_stmt_execute($cek);
        mysqli_stmt_store_result($cek);

        if (mysqli_stmt_num_rows($cek) > 0) {
            $pesan = "NIM sudah dipakai mahasiswa lain.";
        } else {
            $upd = mysqli_prepare($koneksi, "UPDATE mahasiswa SET nim = ?, nama = ?, angkatan = ? WHERE id = ?");
            mysqli_stmt_bind_param($upd, "ssii", $nim, $nama, $angkatan, $id);
            mysqli_stmt_execute($upd);
            header("Location: dashboard.php?status=edit");
            exit();
        }
    }
    // tampilkan kembali isian terakhir jika ada error
    $mhs = ["nim" => $nim, "nama" => $nama, "angkatan" => $angkatan];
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
    <title>Edit Data</title>
</head>
<body>
    <?php include "navbar.php"; ?>

    <main class="container">
        <div class="judul"><h1>Edit Data</h1></div>

        <section class="panel">
            <div class="panel-head"><h2>Ubah Data Mahasiswa</h2></div>

            <?php if ($pesan !== ""): ?>
                <p class="error"><?= htmlspecialchars($pesan) ?></p>
            <?php endif; ?>

            <form method="post" class="form-grid">
                <div class="field">
                    <label for="nim">NIM</label>
                    <input type="text" id="nim" name="nim" value="<?= htmlspecialchars($mhs['nim']) ?>" required>
                </div>
                <div class="field">
                    <label for="nama">Nama</label>
                    <input type="text" id="nama" name="nama" value="<?= htmlspecialchars($mhs['nama']) ?>" required>
                </div>
                <div class="field">
                    <label for="angkatan">Angkatan</label>
                    <input type="number" id="angkatan" name="angkatan" value="<?= (int)$mhs['angkatan'] ?>" required>
                </div>
                <div class="tombol-baris">
                    <button type="submit" class="btn btn-utama">Simpan Perubahan</button>
                    <a href="dashboard.php" class="btn btn-garis">Batal</a>
                </div>
            </form>
        </section>
    </main>
</body>
</html>