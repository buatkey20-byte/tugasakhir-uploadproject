<?php include('koneksi.php'); ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Pemain</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Tambah Pemain</h2>
    <form method="post">
        <label>Nama Pemain:</label><br>
        <input type="text" name="nama_pemain" required><br><br>

        <label>Olahraga:</label><br>
        <input type="text" name="olahraga" required><br><br>

        <label>Negara:</label><br>
        <input type="text" name="negara" required><br><br>

        <label>Umur:</label><br>
        <input type="number" name="umur" required><br><br>

        <input type="submit" name="submit" value="Simpan">
    </form>

    <br>
    <a href="index.php">Kembali</a>

    <?php
    if(isset($_POST['submit'])){
        $nama = $_POST['nama_pemain'];
        $olahraga = $_POST['olahraga'];
        $negara = $_POST['negara'];
        $umur = $_POST['umur'];

        // Pastikan kolom id_pemain sudah AUTO_INCREMENT
        $query = "INSERT INTO pemain (nama_pemain, olahraga, negara, umur)
                  VALUES ('$nama', '$olahraga', '$negara', '$umur')";
        
        if (mysqli_query($koneksi, $query)) {
            echo "<script>alert('Data berhasil disimpan!');window.location='index.php';</script>";
        } else {
            echo "Terjadi kesalahan: " . mysqli_error($koneksi);
        }
    }
    ?>
</body>
</html>
