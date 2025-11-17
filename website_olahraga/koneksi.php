<?php
$koneksi = mysqli_connect("localhost", "root", "mysql", "project_akhir");

if(!$koneksi){
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
