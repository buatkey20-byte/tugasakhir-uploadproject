<?php include('koneksi.php'); ?>
<?php
$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM pemain WHERE id_pemain='$id'");
$d = mysqli_fetch_array($data);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Pemain</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Edit Pemain</h2>
    <form method="post">
        <label>Nama Pemain:</label><br>
        <input type="text" name="nama_pemain" value="<?= $d['nama_pemain'] ?>" required><br><br>

        <label>Olahraga:</label><br>
        <input type="text" name="olahraga" value="<?= $d['olahraga'] ?>" required><br><br>

        <label>Negara:</label><br>
        <input type="text" name="negara" value="<?= $d['negara'] ?>" required><br><br>

        <label>Umur:</label><br>
        <input type="number" name="umur" value="<?= $d['umur'] ?>" required><br><br>

        <input type="submit" name="update" value="Update">
    </form>

    <br>
    <a href="index.php">Kembali</a>

    <?php
    if(isset($_POST['update'])){
        $nama = $_POST['nama_pemain'];
        $olahraga = $_POST['olahraga'];
        $negara = $_POST['negara'];
        $umur = $_POST['umur'];

        mysqli_query($koneksi, "UPDATE pemain SET 
            nama_pemain='$nama',
            olahraga='$olahraga',
            negara='$negara',
            umur='$umur' 
            WHERE id_pemain='$id'
        ");

        echo "<script>alert('Data berhasil diupdate!');window.location='index.php';</script>";
    }
    ?>
</body>
</html>
