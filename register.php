<?php
include "koneksi.php";

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nim      = trim($_POST["nim"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($nim === "" || $password === "") {
        $pesan = "NIM dan password wajib diisi.";
    } elseif (strlen($password) < 6) {
        $pesan = "Password minimal 6 karakter.";
    } else {
        // cek apakah NIM sudah terdaftar
        $cek = mysqli_prepare($koneksi, "SELECT nim FROM akun WHERE nim = ?");
        mysqli_stmt_bind_param($cek, "s", $nim);
        mysqli_stmt_execute($cek);
        mysqli_stmt_store_result($cek);

        if (mysqli_stmt_num_rows($cek) > 0) {
            $pesan = "NIM sudah terdaftar.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = mysqli_prepare($koneksi, "INSERT INTO akun (nim, password) VALUES (?, ?)");
            mysqli_stmt_bind_param($stmt, "ss", $nim, $hash);

            if (mysqli_stmt_execute($stmt)) {
                header("Location: login.php");
                exit();
            } else {
                $pesan = "Pendaftaran gagal, coba lagi.";
            }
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
    <link rel="stylesheet" href="assets/css/register.css">
    <title>Register</title>
</head>
<body>
    <div class="container">
        <div class="card">
            <h2>Register</h2>

            <?php if ($pesan !== ""): ?>
                <p class="error"><?= htmlspecialchars($pesan) ?></p>
            <?php endif; ?>

            <form action="register.php" method="post">
                <label for="nim">NIM</label>
                <input type="text" id="nim" name="nim" placeholder="Masukkan NIM Anda"
                       value="<?= htmlspecialchars($_POST['nim'] ?? '') ?>" autocomplete="username" required>

                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Minimal 6 karakter"
                       autocomplete="new-password" required>

                <button type="submit">Daftar</button>
                <a href="login.php">Sudah punya akun? Masuk</a>
            </form>
        </div>
    </div>
</body>
</html>