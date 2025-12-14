<?php
session_start();
include "koneksi.php";

$username = $_POST['username'];
$email = $_POST['email'];
$password = $_POST['password'];

// Cek apakah email sudah ada
$cek_email = mysqli_query($koneksi, "SELECT * FROM user WHERE email = '$email'");
if(mysqli_num_rows($cek_email) > 0) {
    header("location:register.php?error=Email sudah terdaftar! Gunakan email lain.");
    exit;
}

// Cek apakah username sudah ada
$cek_username = mysqli_query($koneksi, "SELECT * FROM user WHERE username = '$username'");
if(mysqli_num_rows($cek_username) > 0) {
    header("location:register.php?error=Username sudah digunakan! Pilih username lain.");
    exit;
}

// Insert user baru
$sql = "INSERT INTO user(username, email, password) VALUES ('$username', '$email', md5('$password'))";
$query = mysqli_query($koneksi, $sql);

if($query){
    header("location:login.php?success=Registrasi berhasil! Silakan login.");
    exit;
} else {
    header("location:register.php?error=Registrasi gagal! Coba lagi.");
    exit;
}
?>