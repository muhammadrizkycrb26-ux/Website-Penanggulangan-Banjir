<?php
require_once '../config.php';

// Cek apakah admin sudah login
if(!isset($_SESSION['admin_id']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit;
}

$id = intval($_GET['id']);
$laporan = $conn->query("SELECT * FROM laporan WHERE id = $id")->fetch_assoc();

if($laporan){
    // Buat judul dan isi berita dari laporan
    $judul = "Laporan Banjir: " . htmlspecialchars($laporan['jalan']);
    $isi = "📍 Lokasi: " . $laporan['jalan'] . "\n\n";
    $isi .= "👤 Pelapor: " . $laporan['nama_pelapor'] . "\n\n";
    $isi .= "📝 Keterangan: " . $laporan['keterangan'] . "\n\n";
    $isi .= "📅 Dilaporkan pada: " . date('d/m/Y H:i', strtotime($laporan['tanggal_lapor'])) . "\n\n";
    $isi .= "✅ Status terkini: " . strtoupper($laporan['status']) . "\n\n";
    $isi .= "Sumber: Laporan Masyarakat via Banjir.ID";
    
    $foto = $laporan['foto'];
    $sumber = "Laporan Masyarakat";
    $tanggal = date('Y-m-d');
    
    $insert = "INSERT INTO berita (judul, isi, foto_berita, sumber, tanggal) 
               VALUES ('$judul', '$isi', '$foto', '$sumber', '$tanggal')";
    
    if($conn->query($insert)){
        header("Location: dashboard.php?msg=Berhasil dipromosikan menjadi berita");
    } else {
        header("Location: dashboard.php?msg=Gagal mempromosikan: " . $conn->error);
    }
} else {
    header("Location: dashboard.php?msg=Laporan tidak ditemukan");
}
exit;
?>