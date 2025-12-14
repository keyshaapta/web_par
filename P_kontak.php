<?php
include "koneksi.php";

if($_SERVER['REQUEST_METHOD'] == 'GET') {
    $nama = $_GET['nama'];
    $email = $_GET['email'];
    $pesan = $_GET['pesan'];
    
    // Cek apakah ada yang kosong
    if(empty($nama) || empty($email) || empty($pesan)) {
        header("location:kontak.php?error=Semua field harus diisi!");
        exit;
    }
    
    // Simpan ke database
    $sql = "INSERT INTO kontak (nama, email, pesan) VALUES ('$nama', '$email', '$pesan')";
    $query = mysqli_query($koneksi, $sql);
    
    if($query) {
        header("location:kontak.php?success=Terima kasih atas saran Anda!");
        exit;
    } else {
        header("location:kontak.php?error=Gagal mengirim pesan. Coba lagi!");
        exit;
    }
}
?>