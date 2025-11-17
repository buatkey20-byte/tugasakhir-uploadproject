<?php
include('koneksi.php');
$id = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM pemain WHERE id_pemain='$id'");
header("location:index.php");
?>