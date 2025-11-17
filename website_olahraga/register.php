<?php
include('koneksi.php');

if (isset($_POST['submit'])) {
    $fullname = $_POST['fullname'];
    $username = $_POST['username'];
    $age = $_POST['age'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "INSERT INTO users (fullname, username, age, email, password) VALUES ('$fullname', '$username', '$age', '$email', '$password')";
    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Registrasi berhasil! Silakan login.'); window.location='login.php';</script>";
    } else {
        echo "<script>alert('Terjadi kesalahan, coba lagi.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <link rel="stylesheet" href="auth.css">
</head>
<body>

<div class="container">
    <h2>Register</h2>
    <form method="post" action="">
        <input type="text" name="fullname" placeholder="Nama Lengkap" required>
        <input type="text" name="username" placeholder="Username" required>
        <input type="number" name="age" placeholder="Umur" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="submit" name="submit" value="Daftar">
        <p>Sudah punya akun? <a href="login.php">Login di sini</a></p>
    </form>
</div>

</body>
</html>
