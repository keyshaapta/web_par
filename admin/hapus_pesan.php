<?php
session_start();
include "../koneksi.php";

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("location:../login.php?error=Akses ditolak!");
    exit;
}

$id = $_GET['id'];

if(empty($id)) {
    header("location:pesan_kontak.php?error=ID tidak valid!");
    exit;
}

$query_hapus = mysqli_query($koneksi, "DELETE FROM kontak WHERE id_kontak = '$id'");

if($query_hapus) {
    header("location:pesan_kontak.php?success=Pesan berhasil dihapus!");
} else {
    header("location:pesan_kontak.php?error=Gagal menghapus pesan!");
}
exit;
?>