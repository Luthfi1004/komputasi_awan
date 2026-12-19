<?php

include "koneksi.php";
$hasil  = mysqli_query($koneksi, "SELECT * FROM mahasiswa ORDER BY id DESC");
$total  = mysqli_num_rows($hasil);
$status = $_GET["status"] ?? "";
$notif  = [
    "tambah" => "Data berhasil ditambahkan.",
    "edit"   => "Data berhasil diperbarui.",
    "hapus"  => "Data berhasil dihapus.",
];
?>

<?php if (isset($notif[$status])): ?>
    <p class="notif"><?= $notif[$status] ?></p>
<?php endif; ?>

<section class="panel">
    <div class="panel-head">
        <h2>Daftar Mahasiswa</h2>
        <span class="jumlah"><?= $total ?> data</span>
    </div>

    <div class="tabel-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Angkatan</th>
                    <th class="aksi">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($total === 0): ?>
                <tr><td colspan="5" class="kosong">Belum ada data mahasiswa.</td></tr>
            <?php else: $no = 1; while ($row = mysqli_fetch_assoc($hasil)): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($row["nim"]) ?></td>
                    <td><?= htmlspecialchars($row["nama"]) ?></td>
                    <td><?= (int)$row["angkatan"] ?></td>
                    <td class="aksi">
                        <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-garis">Edit</a>
                        <form action="hapus.php" method="post" onsubmit="return confirm('Hapus data ini?')">
                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                            <button type="submit" class="btn btn-hapus">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; endif; ?>
            </tbody>
        </table>
    </div>
</section>