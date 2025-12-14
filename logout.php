<?php 
session_start();

// Hapus semua session
session_unset();
session_destroy();

// Redirect ke login
header("location:login.php?success=Kamu sudah logout");
exit;
?>