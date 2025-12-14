<?php
session_start();
include "../koneksi.php";

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("location:../login.php?error=Akses ditolak!");
    exit;
}

$id = $_GET['id'];

if(empty($id)) {
    header("location:kelola_wisata.php?error=ID tidak valid!");
    exit;
}

// Ambil data wisata untuk hapus gambarnya
$ambil = mysqli_query($koneksi, "SELECT url_gambar FROM wisata WHERE id_wisata = '$id'");
$data = mysqli_fetch_assoc($ambil);

// Hapus file gambar dari folder
if(file_exists('../' . $data['url_gambar'])) {
    unlink('../' . $data['url_gambar']);
}

// Hapus dulu data favorit yang terkait
mysqli_query($koneksi, "DELETE FROM favorit WHERE id_wisata = '$id'");

// Hapus data wisata
$query_hapus = mysqli_query($koneksi, "DELETE FROM wisata WHERE id_wisata = '$id'");

if($query_hapus) {
    header("location:kelola_wisata.php?success=Wisata berhasil dihapus!");
} else {
    header("location:kelola_wisata.php?error=Gagal menghapus wisata!");
}
exit;
?>