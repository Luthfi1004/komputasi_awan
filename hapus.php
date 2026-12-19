<?php
session_start();
if (!isset($_SESSION["log"])) {
    header("Location: login.php");
    exit();
}
include "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id   = (int)($_POST["id"] ?? 0);
    $stmt = mysqli_prepare($koneksi, "DELETE FROM mahasiswa WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
}

header("Location: dashboard.php?status=hapus");
exit();