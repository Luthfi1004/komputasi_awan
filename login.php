<?php
session_start();
include "koneksi.php";

// kalau sudah login, tidak perlu lihat halaman login
if (isset($_SESSION["log"])) {
    header("Location: dashboard.php");
    exit();
}

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nim      = trim($_POST["nim"] ?? "");
    $password = $_POST["password"] ?? "";

    $stmt = mysqli_prepare($koneksi, "SELECT * FROM akun WHERE nim = ?");
    mysqli_stmt_bind_param($stmt, "s", $nim);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
    $user  = mysqli_fetch_assoc($hasil);

    if ($user && password_verify($password, $user["password"])) {
        session_regenerate_id(true);
        $_SESSION["log"] = $user["nim"];
        header("Location: dashboard.php");
        exit();
    } else {
        $pesan = "NIM atau password salah.";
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
    <link rel="stylesheet" href="assets/css/login.css">
    <title>Halaman Login</title>
</head>
<body>
    <div>
        <div class="card">
            <h2>LOGIN</h2>

            <?php if ($pesan !== ""): ?>
                <p class="error"><?= htmlspecialchars($pesan) ?></p>
            <?php endif; ?>

            <form action="login.php" method="post">
                <label for="nim">NIM</label>
                <input type="text" id="nim" name="nim" placeholder="Masukkan NIM Anda"
                       value="<?= htmlspecialchars($_POST['nim'] ?? '') ?>" autocomplete="username" required>

                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Masukkan password"
                       autocomplete="current-password" required>

                <button type="submit">Masuk</button>
                <a href="register.php">Belum punya akun? Daftar</a>
            </form>
        </div>
    </div>
</body>
</html>