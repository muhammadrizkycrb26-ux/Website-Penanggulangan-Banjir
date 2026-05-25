<?php
require_once '../config.php';

// Cek apakah user sudah login
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'masyarakat'){
    // Simpan URL tujuan untuk redirect setelah login
    $_SESSION['redirect_after_login'] = 'laporan.php';
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$user_nama = $_SESSION['user_nama'];
$user_email = $_SESSION['user_email'];

// Proses submit laporan jika ada POST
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
                  VALUES ('$user_id', '$user_nama', '$user_email', '$jalan', '$foto', '$keterangan', " . ($gps_lat ?: 'NULL') . ", " . ($gps_lng ?: 'NULL') . ", 'diterima')";
        
        if($conn->query($query)){
            $success_msg = "Laporan berhasil dikirim! Tim BPBD akan segera menindaklanjuti.";
            // Reset form
            $jalan = $keterangan = "";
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
    <title>Laporkan Banjir - Banjir.ID</title>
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

        /* Header */
        .header {
            background: linear-gradient(135deg, #0f172a, #1e293b);
            color: white;
            padding: 20px 0;
        }

        .header .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 25px;
        }

        .header h1 {
            font-size: 24px;
        }

        .header h1 i {
            color: #3b82f6;
            margin-right: 10px;
        }

        .header a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
        }

        .header a:hover {
            color: #3b82f6;
        }

        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 25px;
        }

        /* Form Container */
        .form-container {
            max-width: 800px;
            margin: 40px auto;
            background: white;
            border-radius: 28px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .form-header {
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .form-header h2 {
            font-size: 28px;
            margin-bottom: 10px;
        }

        .form-header p {
            opacity: 0.9;
        }

        .form-body {
            padding: 35px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #1e293b;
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
            padding: 14px 16px;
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
            padding: 10px;
            border: 2px dashed #e2e8f0;
            background: #f8fafc;
        }

        /* GPS Section */
        .gps-section {
            background: #f8fafc;
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 25px;
        }

        .gps-section h4 {
            margin-bottom: 15px;
            color: #1e293b;
        }

        .gps-buttons {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 20px;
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
            padding: 12px;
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

        /* Submit Button */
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

        /* Alert */
        .alert {
            padding: 15px 20px;
            border-radius: 16px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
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

        .alert-info {
            background: #dbeafe;
            color: #1e40af;
            border-left: 4px solid #3b82f6;
        }

        /* Info User */
        .user-info {
            background: #f1f5f9;
            border-radius: 16px;
            padding: 15px 20px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .user-info i {
            font-size: 24px;
            color: #3b82f6;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .form-body { padding: 25px; }
            .gps-buttons { flex-direction: column; }
            .header .container { flex-direction: column; gap: 10px; }
        }
    </style>
</head>
<body>

<!-- HEADER -->
<div class="header">
    <div class="container">
        <h1><i class="fas fa-water"></i> Banjir.ID - Sistem Pelaporan Banjir</h1>
        <div>
            <span><i class="fas fa-user"></i> <?= htmlspecialchars($user_nama) ?></span>
            <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>
</div>

<div class="container">
    <div class="form-container">
        <div class="form-header">
            <h2><i class="fas fa-flag"></i> Laporkan Banjir</h2>
            <p>Isi formulir di bawah ini untuk melaporkan banjir di daerah Anda</p>
        </div>
        
        <div class="form-body">
            <!-- Alert Messages -->
            <?php if($success_msg): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?= $success_msg ?>
                </div>
            <?php endif; ?>
            
            <?php if($error_msg): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle"></i> <?= $error_msg ?>
                </div>
            <?php endif; ?>
            
            <!-- Info User -->
            <div class="user-info">
                <i class="fas fa-user-circle"></i>
                <div>
                    <strong>Melaporkan sebagai:</strong> <?= htmlspecialchars($user_nama) ?> (<?= htmlspecialchars($user_email) ?>)
                </div>
            </div>
            
            <!-- Form Laporan -->
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label><i class="fas fa-map-marker-alt"></i> Nama Jalan / Daerah <span class="required">*</span></label>
                    <input type="text" name="jalan" required placeholder="Contoh: Jl. Sudirman No. 5, RT 01/RW 02, Kelurahan X" value="<?= htmlspecialchars($_POST['jalan'] ?? '') ?>">
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-image"></i> Foto Banjir <span class="required">*</span></label>
                    <input type="file" name="foto" accept="image/*" required>
                    <small style="color: #64748b;">Format: JPG, PNG, GIF. Maksimal 2MB</small>
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-align-left"></i> Keterangan <span class="required">*</span></label>
                    <textarea name="keterangan" rows="5" required placeholder="Deskripsikan kondisi banjir (tinggi air, jumlah korban, kerusakan, dll)"><?= htmlspecialchars($_POST['keterangan'] ?? '') ?></textarea>
                </div>
                
                <!-- GPS Section -->
                <div class="gps-section">
                    <h4><i class="fas fa-map-pin"></i> Lokasi Banjir (GPS)</h4>
                    <div class="gps-buttons">
                        <button type="button" class="btn-gps" onclick="getCurrentLocation()">
                            <i class="fas fa-location-dot"></i> Deteksi Lokasi Saya Sekarang
                        </button>
                        <button type="button" class="btn-gps btn-map" onclick="toggleMap()">
                            <i class="fas fa-map"></i> Pilih Lokasi di Peta
                        </button>
                    </div>
                    
                    <!-- Peta -->
                    <div id="map"></div>
                    
                    <!-- Koordinat GPS -->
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
</div>

<script>
    // Variabel untuk map
    let map = null;
    let marker = null;
    let mapInitialized = false;
    
    // Fungsi untuk mendapatkan lokasi saat ini
    function getCurrentLocation() {
        if(navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                function(position) {
                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;
                    
                    // Set nilai input hidden
                    document.getElementById('gps_lat').value = lat;
                    document.getElementById('gps_lng').value = lng;
                    
                    // Tampilkan koordinat
                    document.getElementById('gpsCoordDisplay').innerHTML = 
                        '<i class="fas fa-check-circle" style="color:#10b981;"></i> Lokasi terekam: ' + 
                        '<strong>' + lat.toFixed(6) + '</strong>, <strong>' + lng.toFixed(6) + '</strong>';
                    
                    // Update map jika sudah diinisialisasi
                    if(mapInitialized && map) {
                        map.setView([lat, lng], 15);
                        if(marker) {
                            marker.setLatLng([lat, lng]);
                        } else {
                            marker = L.marker([lat, lng]).addTo(map);
                        }
                        marker.bindPopup("<b>Lokasi Banjir</b><br>Koordinat: " + lat.toFixed(6) + ", " + lng.toFixed(6)).openPopup();
                    }
                    
                    // Tampilkan notifikasi sukses
                    alert("✅ Lokasi berhasil direkam!\nLatitude: " + lat.toFixed(6) + "\nLongitude: " + lng.toFixed(6));
                },
                function(error) {
                    let errorMsg = "";
                    switch(error.code) {
                        case error.PERMISSION_DENIED:
                            errorMsg = "Izin akses lokasi ditolak. Silakan izinkan akses lokasi di browser Anda.";
                            break;
                        case error.POSITION_UNAVAILABLE:
                            errorMsg = "Informasi lokasi tidak tersedia.";
                            break;
                        case error.TIMEOUT:
                            errorMsg = "Waktu permintaan lokasi habis.";
                            break;
                        default:
                            errorMsg = "Terjadi kesalahan saat mengambil lokasi.";
                    }
                    alert("❌ " + errorMsg);
                }
            );
        } else {
            alert("❌ Browser Anda tidak mendukung geolocation.");
        }
    }
    
    // Fungsi untuk toggle peta
    let mapVisible = false;
    let mapDiv = document.getElementById('map');
    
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
        
        // Koordinat default (pusat Indonesia)
        const defaultLat = -2.548926;
        const defaultLng = 118.014863;
        
        map = L.map('map').setView([defaultLat, defaultLng], 5);
        
        L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors &copy; <a href="https://carto.com/attributions">CARTO</a>',
            subdomains: 'abcd',
            maxZoom: 19,
            minZoom: 3
        }).addTo(map);
        
        // Event klik pada peta
        map.on('click', function(e) {
            const lat = e.latlng.lat;
            const lng = e.latlng.lng;
            
            // Set nilai input hidden
            document.getElementById('gps_lat').value = lat;
            document.getElementById('gps_lng').value = lng;
            
            // Update atau buat marker
            if(marker) {
                marker.setLatLng([lat, lng]);
            } else {
                marker = L.marker([lat, lng]).addTo(map);
            }
            marker.bindPopup("<b>Lokasi Banjir</b><br>Koordinat: " + lat.toFixed(6) + ", " + lng.toFixed(6)).openPopup();
            
            // Tampilkan koordinat
            document.getElementById('gpsCoordDisplay').innerHTML = 
                '<i class="fas fa-check-circle" style="color:#10b981;"></i> Lokasi dipilih di peta: ' + 
                '<strong>' + lat.toFixed(6) + '</strong>, <strong>' + lng.toFixed(6) + '</strong>';
        });
        
        mapInitialized = true;
    }
    
    // Jika sudah ada nilai GPS dari POST, tampilkan
    <?php if(isset($_POST['gps_lat']) && $_POST['gps_lat']): ?>
    document.getElementById('gps_lat').value = <?= $_POST['gps_lat'] ?>;
    document.getElementById('gps_lng').value = <?= $_POST['gps_lng'] ?>;
    document.getElementById('gpsCoordDisplay').innerHTML = 
        '<i class="fas fa-check-circle" style="color:#10b981;"></i> Lokasi terekam: ' + 
        '<strong><?= $_POST['gps_lat'] ?></strong>, <strong><?= $_POST['gps_lng'] ?></strong>';
    <?php endif; ?>
</script>
</body>
</html>