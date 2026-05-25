<?php
require_once '../config.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'masyarakat'){
    header("Location: login.php");
    exit;
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $user_id = $_SESSION['user_id'];
    $nama_pelapor = $_SESSION['user_nama'];
    $email = $_SESSION['user_email'];
    $jalan = $conn->real_escape_string($_POST['jalan']);
    $keterangan = $conn->real_escape_string($_POST['keterangan']);
    
    // Proses GPS
    $gps = isset($_POST['gps']) ? $_POST['gps'] : '';
    $gps_lat = null;
    $gps_lng = null;
    if(!empty($gps)){
        $gps_parts = explode(',', $gps);
        if(count($gps_parts) == 2){
            $gps_lat = floatval($gps_parts[0]);
            $gps_lng = floatval($gps_parts[1]);
        }
    }
    
    // Proses upload foto
    $foto = '';
    if(isset($_FILES['foto']) && $_FILES['foto']['error'] == 0){
        $target_dir = "../uploads/";
        if(!is_dir($target_dir)){
            mkdir($target_dir, 0777, true);
        }
        
        $file_extension = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        
        if(!in_array($file_extension, $allowed)){
            header("Location: dashboard.php?error=Format foto tidak diizinkan (JPG, PNG, GIF saja)");
            exit;
        }
        
        $filename = 'laporan_' . time() . '_' . uniqid() . '.' . $file_extension;
        $target_file = $target_dir . $filename;
        
        if(move_uploaded_file($_FILES['foto']['tmp_name'], $target_file)){
            $foto = 'uploads/' . $filename;
        } else {
            header("Location: dashboard.php?error=Gagal mengupload foto");
            exit;
        }
    } else {
        header("Location: dashboard.php?error=Foto wajib diupload");
        exit;
    }
    
    // Simpan ke database
    $query = "INSERT INTO laporan (user_id, nama_pelapor, email, jalan, foto, keterangan, gps_lat, gps_lng, status) 
              VALUES ('$user_id', '$nama_pelapor', '$email', '$jalan', '$foto', '$keterangan', '$gps_lat', '$gps_lng', 'diterima')";
    
    if($conn->query($query)){
        header("Location: dashboard.php?msg=Laporan berhasil dikirim! Tim BPBD akan segera menindaklanjuti.");
    } else {
        header("Location: dashboard.php?error=Gagal menyimpan laporan: " . $conn->error);
    }
    exit;
} else {
    header("Location: dashboard.php");
    exit;
}
?>