<?php
session_start();

// Hapus session admin saja (biarkan session user jika ada)
unset($_SESSION['admin_id']);
unset($_SESSION['admin_nama']);
unset($_SESSION['admin_email']);
unset($_SESSION['role']);

// Redirect ke halaman login admin
header("Location: login.php");
exit;
?>