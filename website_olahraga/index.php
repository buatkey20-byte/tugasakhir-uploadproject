<?php
session_start();
include 'koneksi.php';

// Jika belum login, kembalikan ke halaman login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Ambil data pemain
$result = mysqli_query($koneksi, "SELECT * FROM pemain");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Data Pemain Olahraga</title>
    <link rel="stylesheet" href="auth.css">
</head>
<body>
    <h2>Daftar Pemain Olahraga</h2>
    <p>Halo, <b><?= $_SESSION['username']; ?></b> | <a href="logout.php">Logout</a></p>

    <a href="tambah_pemain.php">Tambah Data</a>
    <br><br>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Olahraga</th>
            <th>Negara</th>
            <th>Umur</th>
            <th>Aksi</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?= $row['id_pemain']; ?></td>
            <td><?= $row['nama_pemain']; ?></td>
            <td><?= $row['olahraga']; ?></td>
            <td><?= $row['negara']; ?></td>
            <td><?= $row['umur']; ?></td>
            <td>
                <a href="edit_pemain.php?id=<?= $row['id_pemain']; ?>">Edit</a> |
                <a href="hapus_pemain.php?id=<?= $row['id_pemain']; ?>" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
