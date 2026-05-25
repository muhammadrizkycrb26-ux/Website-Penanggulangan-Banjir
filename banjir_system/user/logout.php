<?php
session_start();

// Hapus session user saja
unset($_SESSION['user_id']);
unset($_SESSION['user_nama']);
unset($_SESSION['user_email']);
unset($_SESSION['role']);

// Redirect ke halaman login masyarakat
header("Location: login.php");
exit;
?>