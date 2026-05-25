<?php
require_once '../config.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'masyarakat'){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$user_nama = $_SESSION['user_nama'];

// Ambil laporan user
$laporan_user = $conn->query("SELECT * FROM laporan WHERE user_id = $user_id ORDER BY tanggal_lapor DESC");

// Hitung statistik status untuk grafik
$stats = ['diterima' => 0, 'ditindaklanjuti' => 0, 'dikerjakan' => 0, 'selesai' => 0];
$res = $conn->query("SELECT status, COUNT(*) as total FROM laporan WHERE user_id = $user_id GROUP BY status");
while($row = $res->fetch_assoc()){
    $stats[$row['status']] = $row['total'];
}
$total_laporan = array_sum($stats);
$max_stat = max($stats);
if($max_stat == 0) $max_stat = 1;

// Proses submit laporan
$success_msg = "";
$error_msg = "";

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_laporan'])){
    $jalan = $conn->real_escape_string($_POST['jalan']);
    $keterangan = $conn->real_escape_string($_POST['keterangan']);
    
    // Proses GPS
    $gps_lat = isset($_POST['gps_lat']) && !empty($_POST['gps_lat']) ? floatval($_POST['gps_lat']) : null;
    $gps_lng = isset($_POST['gps_lng']) && !empty($_POST['gps_lng']) ? floatval($_POST['gps_lng']) : null;
    
    // Proses upload foto
    $foto = '';
    if(isset($_FILES['foto']) && $_FILES['foto']['error'] == 0){
        $target_dir = "../uploads/";
        if(!is_dir($target_dir)){
            mkdir($target_dir, 0777, true);
        }
        
        $file_extension = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        
        if(!in_array($file_extension, $allowed)){
            $error_msg = "Format foto tidak diizinkan. Gunakan JPG, PNG, atau GIF.";
        } else {
            $filename = 'laporan_' . time() . '_' . uniqid() . '.' . $file_extension;
            $target_file = $target_dir . $filename;
            
            if(move_uploaded_file($_FILES['foto']['tmp_name'], $target_file)){
                $foto = 'uploads/' . $filename;
            } else {
                $error_msg = "Gagal mengupload foto.";
            }
        }
    } elseif(!isset($_FILES['foto']) || $_FILES['foto']['error'] == 4){
        $error_msg = "Foto banjir wajib diupload.";
    }
    
    if(empty($error_msg)){
        $query = "INSERT INTO laporan (user_id, nama_pelapor, email, jalan, foto, keterangan, gps_lat, gps_lng, status) 
                  VALUES ('$user_id', '$user_nama', '{$_SESSION['user_email']}', '$jalan', '$foto', '$keterangan', " . ($gps_lat ?: 'NULL') . ", " . ($gps_lng ?: 'NULL') . ", 'diterima')";
        
        if($conn->query($query)){
            $success_msg = "Laporan berhasil dikirim! Tim BPBD akan segera menindaklanjuti.";
            // Refresh halaman untuk menampilkan laporan baru
            echo "<meta http-equiv='refresh' content='0'>";
            exit;
        } else {
            $error_msg = "Gagal menyimpan laporan: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Masyarakat - Banjir.ID</title>
    <link rel="stylesheet" href="../style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Leaflet CSS untuk peta -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f0f4f8;
            color: #1e293b;
        }

        /* ========== HEADER ========== */
        .dashboard-header {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: white;
            padding: 20px 0;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }

        .dashboard-header .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .header-title h1 {
            font-size: 24px;
            font-weight: 700;
        }

        .header-title h1 i {
            color: #3b82f6;
            margin-right: 10px;
        }

        .header-title p {
            font-size: 13px;
            color: #94a3b8;
            margin-top: 5px;
        }

        /* ========== DROPDOWN PROFIL MODERN ========== */
        .user-menu {
            position: relative;
            display: inline-block;
        }

        .user-dropdown-btn {
            background: rgba(255,255,255,0.1);
            border: none;
            padding: 10px 18px;
            border-radius: 40px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            font-weight: 500;
            color: white;
            transition: all 0.3s;
        }

        .user-dropdown-btn:hover {
            background: rgba(255,255,255,0.2);
        }

        .user-dropdown-btn i {
            font-size: 16px;
        }

        .user-avatar {
            width: 32px;
            height: 32px;
            background: #3b82f6;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: 600;
        }

        .dropdown-content {
            position: absolute;
            top: 100%;
            right: 0;
            margin-top: 10px;
            background: white;
            min-width: 220px;
            border-radius: 16px;
            box-shadow: 0 20px 35px -10px rgba(0,0,0,0.2);
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s;
            z-index: 200;
        }

        .user-menu.active .dropdown-content {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .dropdown-header {
            padding: 15px 20px;
            border-bottom: 1px solid #e2e8f0;
        }

        .dropdown-header .user-name {
            font-weight: 700;
            color: #1e293b;
        }

        .dropdown-header .user-email {
            font-size: 12px;
            color: #64748b;
            margin-top: 4px;
        }

        .dropdown-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 20px;
            color: #334155;
            text-decoration: none;
            transition: all 0.2s;
            font-size: 14px;
        }

        .dropdown-item:hover {
            background: #f1f5f9;
            color: #3b82f6;
        }

        .dropdown-item i {
            width: 20px;
            font-size: 16px;
        }

        .dropdown-divider {
            height: 1px;
            background: #e2e8f0;
            margin: 8px 0;
        }

        .dropdown-item.logout {
            color: #ef4444;
        }

        .dropdown-item.logout:hover {
            background: #fef2f2;
            color: #dc2626;
        }

        /* ========== MAIN CONTAINER ========== */
        .main-container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 30px 25px;
        }

        /* ========== ALERT ========== */
        .alert {
            padding: 16px 20px;
            border-radius: 16px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 12px;
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            border-left: 4px solid #22c55e;
        }

        .alert-danger {
            background: #fee2e2;
            color: #991b1b;
            border-left: 4px solid #ef4444;
        }

        /* ========== FORM CARD ========== */
        .form-card {
            background: white;
            border-radius: 28px;
            box-shadow: 0 20px 35px -10px rgba(0,0,0,0.1);
            margin-bottom: 40px;
            overflow: hidden;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .form-card:hover {
            box-shadow: 0 25px 45px -12px rgba(0,0,0,0.15);
        }

        .form-header {
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            color: white;
            padding: 20px 30px;
        }

        .form-header h2 {
            font-size: 22px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-header p {
            font-size: 14px;
            opacity: 0.9;
            margin-top: 5px;
        }

        .form-body {
            padding: 30px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #1e293b;
            font-size: 14px;
        }

        .form-group label i {
            color: #3b82f6;
            margin-right: 8px;
        }

        .form-group label .required {
            color: #ef4444;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid #e2e8f0;
            border-radius: 16px;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            transition: all 0.3s;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59,130,246,0.1);
        }

        .form-group input[type="file"] {
            padding: 12px;
            border: 2px dashed #e2e8f0;
            background: #f8fafc;
            cursor: pointer;
        }

        .form-group input[type="file"]:hover {
            border-color: #3b82f6;
            background: #eff6ff;
        }

        .form-hint {
            font-size: 12px;
            color: #64748b;
            margin-top: 6px;
        }

        /* GPS Section */
        .gps-section {
            background: #f8fafc;
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 25px;
            border: 1px solid #e2e8f0;
        }

        .gps-section h4 {
            margin-bottom: 15px;
            color: #1e293b;
            font-size: 16px;
        }

        .gps-buttons {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .btn-gps {
            background: #10b981;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 40px;
            cursor: pointer;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }

        .btn-gps:hover {
            background: #059669;
            transform: translateY(-2px);
        }

        .btn-map {
            background: #6366f1;
        }

        .btn-map:hover {
            background: #4f46e5;
        }

        #map {
            height: 300px;
            border-radius: 16px;
            margin-top: 15px;
            display: none;
        }

        .gps-coord {
            background: #e2e8f0;
            padding: 12px 16px;
            border-radius: 12px;
            margin-top: 15px;
            font-size: 13px;
            font-family: monospace;
            word-break: break-all;
        }

        .gps-coord i {
            color: #3b82f6;
            margin-right: 8px;
        }

        .btn-submit {
            width: 100%;
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            color: white;
            border: none;
            padding: 16px;
            border-radius: 50px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(59,130,246,0.3);
        }

        /* ========== STATISTICS CARDS ========== */
        .stats-section {
            margin-bottom: 40px;
        }

        .stats-section h3 {
            font-size: 20px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            border-radius: 24px;
            padding: 25px 20px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: all 0.3s;
            cursor: pointer;
            border: 1px solid #e2e8f0;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 28px;
        }

        .stat-card.diterima .stat-icon { background: #fef3c7; color: #d97706; }
        .stat-card.ditindaklanjuti .stat-icon { background: #dbeafe; color: #2563eb; }
        .stat-card.dikerjakan .stat-icon { background: #e0e7ff; color: #4f46e5; }
        .stat-card.selesai .stat-icon { background: #dcfce7; color: #16a34a; }

        .stat-number {
            font-size: 36px;
            font-weight: 800;
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 14px;
            font-weight: 500;
            color: #64748b;
        }

        .stat-card.diterima .stat-number { color: #d97706; }
        .stat-card.ditindaklanjuti .stat-number { color: #2563eb; }
        .stat-card.dikerjakan .stat-number { color: #4f46e5; }
        .stat-card.selesai .stat-number { color: #16a34a; }

        /* Progress Bar */
        .progress-section {
            background: white;
            border-radius: 24px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }

        .progress-title {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 14px;
            font-weight: 500;
        }

        .progress-bar-container {
            background: #e2e8f0;
            border-radius: 10px;
            height: 8px;
            overflow: hidden;
        }

        .progress-bar-fill {
            height: 100%;
            border-radius: 10px;
            transition: width 0.8s ease;
        }

        .progress-diterima { background: #d97706; }
        .progress-ditindaklanjuti { background: #2563eb; }
        .progress-dikerjakan { background: #4f46e5; }
        .progress-selesai { background: #16a34a; }

        /* ========== RIWAYAT LAPORAN ========== */
        .riwayat-section h3 {
            font-size: 20px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .empty-state {
            background: white;
            border-radius: 24px;
            padding: 60px 30px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }

        .empty-state i {
            font-size: 64px;
            color: #cbd5e1;
            margin-bottom: 20px;
        }

        .empty-state h4 {
            font-size: 20px;
            color: #1e293b;
            margin-bottom: 10px;
        }

        .empty-state p {
            color: #64748b;
        }

        .laporan-card {
            background: white;
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: all 0.3s;
            border: 1px solid #e2e8f0;
        }

        .laporan-card:hover {
            transform: translateX(5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            border-color: #3b82f6;
        }

        .laporan-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            flex-wrap: wrap;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #e2e8f0;
        }

        .laporan-location h4 {
            font-size: 18px;
            font-weight: 700;
            color: #1e293b;
        }

        .laporan-location p {
            font-size: 12px;
            color: #64748b;
            margin-top: 5px;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 16px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .status-diterima { background: #fef3c7; color: #d97706; }
        .status-ditindaklanjuti { background: #dbeafe; color: #2563eb; }
        .status-dikerjakan { background: #e0e7ff; color: #4f46e5; }
        .status-selesai { background: #dcfce7; color: #16a34a; }

        .laporan-content {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .laporan-info {
            flex: 2;
        }

        .laporan-info p {
            margin-bottom: 10px;
            line-height: 1.6;
        }

        .laporan-info i {
            width: 24px;
            color: #3b82f6;
        }

        .laporan-foto {
            flex: 1;
            min-width: 150px;
        }

        .laporan-foto img {
            width: 100%;
            height: 120px;
            object-fit: cover;
            border-radius: 12px;
        }

        .laporan-footer {
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid #e2e8f0;
            font-size: 12px;
            color: #64748b;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .dashboard-header .container {
                flex-direction: column;
                text-align: center;
            }
            .form-body {
                padding: 20px;
            }
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .laporan-content {
                flex-direction: column;
            }
            .laporan-foto {
                min-width: 100%;
            }
            .user-menu {
                margin-top: 10px;
            }
        }
    </style>
</head>
<body>

<!-- HEADER -->
<div class="dashboard-header">
    <div class="container">
        <div class="header-title">
            <h1><i class="fas fa-tachometer-alt"></i> Dashboard Masyarakat</h1>
            <p>Sistem Pelaporan Daerah Terdampak Banjir - BPBD</p>
        </div>
        
        <!-- DROPDOWN PROFIL MODERN -->
        <div class="user-menu" id="userMenu">
            <button class="user-dropdown-btn" onclick="toggleDropdown()">
                <div class="user-avatar">
                    <?= strtoupper(substr($user_nama, 0, 1)) ?>
                </div>
                <span>Halo, <?= htmlspecialchars($user_nama) ?></span>
                <i class="fas fa-chevron-down"></i>
            </button>
            <div class="dropdown-content">
                <div class="dropdown-header">
                    <div class="user-name"><?= htmlspecialchars($user_nama) ?></div>
                    <div class="user-email"><?= htmlspecialchars($_SESSION['user_email']) ?></div>
                </div>
                <a href="dashboard.php" class="dropdown-item">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
                <a href="profil.php" class="dropdown-item">
                    <i class="fas fa-user-circle"></i> Profil Saya
                </a>
                <a href="laporan.php" class="dropdown-item">
                    <i class="fas fa-flag"></i> Laporkan Banjir
                </a>
                <div class="dropdown-divider"></div>
                <a href="logout.php" class="dropdown-item logout">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
    </div>
</div>

<div class="main-container">
    <!-- Alert Messages -->
    <?php if($success_msg): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle fa-lg"></i> <?= $success_msg ?>
        </div>
    <?php endif; ?>
    
    <?php if($error_msg): ?>
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-triangle fa-lg"></i> <?= $error_msg ?>
        </div>
    <?php endif; ?>

    <!-- FORM LAPORAN BANJIR -->
    <div class="form-card">
        <div class="form-header">
            <h2><i class="fas fa-flag"></i> Laporkan Banjir Baru</h2>
            <p>Isi formulir di bawah ini untuk melaporkan banjir di daerah Anda</p>
        </div>
        <div class="form-body">
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label><i class="fas fa-map-marker-alt"></i> Nama Jalan / Daerah <span class="required">*</span></label>
                    <input type="text" name="jalan" required placeholder="Contoh: Jl. Sudirman No. 5, RT 01/RW 02, Kelurahan X">
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-align-left"></i> Keterangan <span class="required">*</span></label>
                    <textarea name="keterangan" rows="4" required placeholder="Deskripsikan kondisi banjir (tinggi air, jumlah korban, kerusakan, dll)"></textarea>
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-image"></i> Foto Banjir <span class="required">*</span></label>
                    <input type="file" name="foto" accept="image/*" required>
                    <div class="form-hint"><i class="fas fa-info-circle"></i> Format: JPG, PNG, GIF. Maksimal 2MB</div>
                </div>
                
                <!-- GPS Section -->
                <div class="gps-section">
                    <h4><i class="fas fa-map-pin"></i> Lokasi Banjir (GPS)</h4>
                    <div class="gps-buttons">
                        <button type="button" class="btn-gps" onclick="getCurrentLocation()">
                            <i class="fas fa-location-dot"></i> Deteksi Lokasi Saya
                        </button>
                        <button type="button" class="btn-gps btn-map" onclick="toggleMap()">
                            <i class="fas fa-map"></i> Pilih Lokasi di Peta
                        </button>
                    </div>
                    
                    <div id="map"></div>
                    
                    <div class="gps-coord" id="gpsCoordDisplay">
                        <i class="fas fa-info-circle"></i> Belum ada lokasi dipilih. Klik tombol di atas untuk menentukan lokasi banjir.
                    </div>
                    
                    <input type="hidden" name="gps_lat" id="gps_lat" value="">
                    <input type="hidden" name="gps_lng" id="gps_lng" value="">
                </div>
                
                <button type="submit" name="submit_laporan" class="btn-submit">
                    <i class="fas fa-paper-plane"></i> Kirim Laporan
                </button>
            </form>
        </div>
    </div>

    <!-- STATISTIK & GRAFIK -->
    <div class="stats-section">
        <h3><i class="fas fa-chart-bar"></i> Grafik Status Laporan</h3>
        
        <div class="stats-grid">
            <div class="stat-card diterima">
                <div class="stat-icon"><i class="fas fa-clock"></i></div>
                <div class="stat-number"><?= $stats['diterima'] ?></div>
                <div class="stat-label">Diterima</div>
            </div>
            <div class="stat-card ditindaklanjuti">
                <div class="stat-icon"><i class="fas fa-search"></i></div>
                <div class="stat-number"><?= $stats['ditindaklanjuti'] ?></div>
                <div class="stat-label">Ditindaklanjuti</div>
            </div>
            <div class="stat-card dikerjakan">
                <div class="stat-icon"><i class="fas fa-hard-hat"></i></div>
                <div class="stat-number"><?= $stats['dikerjakan'] ?></div>
                <div class="stat-label">Dikerjakan</div>
            </div>
            <div class="stat-card selesai">
                <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
                <div class="stat-number"><?= $stats['selesai'] ?></div>
                <div class="stat-label">Selesai</div>
            </div>
        </div>

        <?php if($total_laporan > 0): ?>
        <div class="progress-section">
            <div class="progress-title">
                <span><i class="fas fa-chart-line"></i> Progres Penanganan Laporan</span>
                <span><?= round(($stats['selesai'] / $total_laporan) * 100) ?>% Selesai</span>
            </div>
            <div class="progress-bar-container">
                <div class="progress-bar-fill progress-selesai" style="width: <?= ($stats['selesai'] / $total_laporan) * 100 ?>%"></div>
            </div>
            
            <div style="display: flex; gap: 20px; margin-top: 20px; flex-wrap: wrap;">
                <div style="flex: 1;">
                    <div class="progress-title"><span>📋 Diterima</span><span><?= round(($stats['diterima'] / $total_laporan) * 100) ?>%</span></div>
                    <div class="progress-bar-container"><div class="progress-bar-fill progress-diterima" style="width: <?= ($stats['diterima'] / $total_laporan) * 100 ?>%"></div></div>
                </div>
                <div style="flex: 1;">
                    <div class="progress-title"><span>🔍 Ditindaklanjuti</span><span><?= round(($stats['ditindaklanjuti'] / $total_laporan) * 100) ?>%</span></div>
                    <div class="progress-bar-container"><div class="progress-bar-fill progress-ditindaklanjuti" style="width: <?= ($stats['ditindaklanjuti'] / $total_laporan) * 100 ?>%"></div></div>
                </div>
                <div style="flex: 1;">
                    <div class="progress-title"><span>⚙️ Dikerjakan</span><span><?= round(($stats['dikerjakan'] / $total_laporan) * 100) ?>%</span></div>
                    <div class="progress-bar-container"><div class="progress-bar-fill progress-dikerjakan" style="width: <?= ($stats['dikerjakan'] / $total_laporan) * 100 ?>%"></div></div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- RIWAYAT LAPORAN -->
    <div class="riwayat-section">
        <h3><i class="fas fa-history"></i> Riwayat Laporan Saya</h3>
        
        <?php if($laporan_user->num_rows == 0): ?>
            <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <h4>Belum Ada Laporan</h4>
                <p>Silakan buat laporan banjir menggunakan form di atas.<br>Setelah melapor, riwayat laporan Anda akan muncul di sini.</p>
            </div>
        <?php else: ?>
            <?php while($l = $laporan_user->fetch_assoc()): ?>
            <div class="laporan-card">
                <div class="laporan-header">
                    <div class="laporan-location">
                        <h4><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($l['jalan']) ?></h4>
                        <p><i class="far fa-calendar-alt"></i> Dilaporkan: <?= date('d F Y H:i', strtotime($l['tanggal_lapor'])) ?></p>
                    </div>
                    <div>
                        <span class="status-badge status-<?= $l['status'] ?>">
                            <i class="fas <?= $l['status'] == 'diterima' ? 'fa-clock' : ($l['status'] == 'ditindaklanjuti' ? 'fa-search' : ($l['status'] == 'dikerjakan' ? 'fa-hard-hat' : 'fa-check')) ?>"></i>
                            <?= strtoupper($l['status']) ?>
                        </span>
                    </div>
                </div>
                
                <div class="laporan-content">
                    <div class="laporan-info">
                        <p><i class="fas fa-align-left"></i> <?= nl2br(htmlspecialchars($l['keterangan'])) ?></p>
                        <?php if($l['gps_lat'] && $l['gps_lng']): ?>
                            <p><i class="fas fa-map-pin"></i> Koordinat: <?= $l['gps_lat'] . ', ' . $l['gps_lng'] ?></p>
                        <?php endif; ?>
                    </div>
                    <?php if($l['foto'] && file_exists('../' . $l['foto'])): ?>
                        <div class="laporan-foto">
                            <img src="../<?= $l['foto'] ?>" alt="Foto Banjir">
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="laporan-footer">
                    <i class="fas fa-info-circle"></i> Status terakhir diperbarui: <?= date('d F Y H:i', strtotime($l['tanggal_lapor'])) ?>
                </div>
            </div>
            <?php endwhile; ?>
        <?php endif; ?>
    </div>
</div>

<script>
    // Toggle Dropdown
    function toggleDropdown() {
        document.getElementById('userMenu').classList.toggle('active');
    }
    
    // Close dropdown when clicking outside
    document.addEventListener('click', function(event) {
        const userMenu = document.getElementById('userMenu');
        const isClickInside = userMenu.contains(event.target);
        if (!isClickInside) {
            userMenu.classList.remove('active');
        }
    });
    
    // Variabel untuk map
    let map = null;
    let marker = null;
    let mapInitialized = false;
    let mapVisible = false;
    let mapDiv = document.getElementById('map');
    
    // Fungsi untuk mendapatkan lokasi saat ini
    function getCurrentLocation() {
        if(navigator.geolocation) {
            const btn = event.target.closest('.btn-gps');
            const originalText = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-spinner fa-pulse"></i> Mendeteksi...';
            btn.disabled = true;
            
            navigator.geolocation.getCurrentPosition(
                function(position) {
                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;
                    
                    document.getElementById('gps_lat').value = lat;
                    document.getElementById('gps_lng').value = lng;
                    
                    document.getElementById('gpsCoordDisplay').innerHTML = 
                        '<i class="fas fa-check-circle" style="color:#10b981;"></i> ✅ Lokasi terekam: ' + 
                        '<strong>' + lat.toFixed(6) + '</strong>, <strong>' + lng.toFixed(6) + '</strong>';
                    
                    if(mapInitialized && map) {
                        map.setView([lat, lng], 15);
                        if(marker) {
                            marker.setLatLng([lat, lng]);
                        } else {
                            marker = L.marker([lat, lng]).addTo(map);
                        }
                        marker.bindPopup("<b>📍 Lokasi Banjir</b><br>Koordinat: " + lat.toFixed(6) + ", " + lng.toFixed(6)).openPopup();
                        
                        if(!mapVisible) {
                            mapDiv.style.display = 'block';
                            mapVisible = true;
                            document.querySelector('.btn-map').innerHTML = '<i class="fas fa-times"></i> Tutup Peta';
                        }
                    }
                    
                    btn.innerHTML = originalText;
                    btn.disabled = false;
                },
                function(error) {
                    let errorMsg = "";
                    switch(error.code) {
                        case error.PERMISSION_DENIED:
                            errorMsg = "Izin akses lokasi ditolak. Silakan izinkan akses lokasi.";
                            break;
                        case error.POSITION_UNAVAILABLE:
                            errorMsg = "Informasi lokasi tidak tersedia.";
                            break;
                        case error.TIMEOUT:
                            errorMsg = "Waktu permintaan lokasi habis.";
                            break;
                        default:
                            errorMsg = "Terjadi kesalahan.";
                    }
                    alert("❌ " + errorMsg);
                    btn.innerHTML = originalText;
                    btn.disabled = false;
                }
            );
        } else {
            alert("❌ Browser Anda tidak mendukung geolocation.");
        }
    }
    
    function toggleMap() {
        if(!mapVisible) {
            mapDiv.style.display = 'block';
            initMap();
            mapVisible = true;
            document.querySelector('.btn-map').innerHTML = '<i class="fas fa-times"></i> Tutup Peta';
        } else {
            mapDiv.style.display = 'none';
            mapVisible = false;
            document.querySelector('.btn-map').innerHTML = '<i class="fas fa-map"></i> Pilih Lokasi di Peta';
        }
    }
    
    function initMap() {
        if(mapInitialized) return;
        
        const defaultLat = -6.2088;
        const defaultLng = 106.8456;
        
        map = L.map('map').setView([defaultLat, defaultLng], 12);
        
        L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
            subdomains: 'abcd',
            maxZoom: 19
        }).addTo(map);
        
        map.on('click', function(e) {
            const lat = e.latlng.lat;
            const lng = e.latlng.lng;
            
            document.getElementById('gps_lat').value = lat;
            document.getElementById('gps_lng').value = lng;
            
            if(marker) {
                marker.setLatLng([lat, lng]);
            } else {
                marker = L.marker([lat, lng]).addTo(map);
            }
            marker.bindPopup("<b>📍 Lokasi Banjir</b><br>Koordinat: " + lat.toFixed(6) + ", " + lng.toFixed(6)).openPopup();
            
            document.getElementById('gpsCoordDisplay').innerHTML = 
                '<i class="fas fa-check-circle" style="color:#10b981;"></i> 📍 Lokasi dipilih di peta: ' + 
                '<strong>' + lat.toFixed(6) + '</strong>, <strong>' + lng.toFixed(6) + '</strong>';
        });
        
        mapInitialized = true;
    }
</script>
</body>
</html>