<header class="navbar">
    <span class="brand">Data Mahasiswa</span>
    <nav>
        <a href="dashboard.php" class="<?= ($halaman ?? '') === 'dashboard' ? 'aktif' : '' ?>">Dashboard</a>
        <a href="tambah.php" class="<?= ($halaman ?? '') === 'tambah' ? 'aktif' : '' ?>">Tambah Data</a>
        <a href="logout.php" class="keluar">Keluar</a>
    </nav>
</header>