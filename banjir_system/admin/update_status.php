<?php
require_once '../config.php';

// Cek apakah admin sudah login
if(!isset($_SESSION['admin_id']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit;
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $id = intval($_POST['laporan_id']);
    $status = $conn->real_escape_string($_POST['status']);
    
    // Validasi status yang diperbolehkan
    $allowed_status = ['diterima', 'ditindaklanjuti', 'dikerjakan', 'selesai'];
    if(!in_array($status, $allowed_status)){
        header("Location: dashboard.php?msg=Status tidak valid");
        exit;
    }
    
    $query = "UPDATE laporan SET status = '$status' WHERE id = $id";
    
    if($conn->query($query)){
        header("Location: dashboard.php?msg=Status laporan berhasil diubah menjadi " . ucfirst($status));
    } else {
        header("Location: dashboard.php?msg=Gagal mengubah status");
    }
    exit;
} else {
    // Jika akses langsung tanpa POST
    header("Location: dashboard.php");
    exit;
}
?>