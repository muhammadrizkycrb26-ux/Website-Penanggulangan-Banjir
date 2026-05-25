<?php
require_once '../config.php';

// Cek apakah admin sudah login
if(!isset($_SESSION['admin_id']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit;
}

// Ambil semua laporan
$laporan_all = $conn->query("SELECT * FROM laporan ORDER BY tanggal_lapor DESC");

// Ambil semua berita
$berita_all = $conn->query("SELECT * FROM berita ORDER BY tanggal DESC, id DESC");

// Hitung statistik
$total_laporan = $conn->query("SELECT COUNT(*) as total FROM laporan")->fetch_assoc()['total'];
$laporan_diterima = $conn->query("SELECT COUNT(*) as total FROM laporan WHERE status = 'diterima'")->fetch_assoc()['total'];
$laporan_ditindaklanjuti = $conn->query("SELECT COUNT(*) as total FROM laporan WHERE status = 'ditindaklanjuti'")->fetch_assoc()['total'];
$laporan_dikerjakan = $conn->query("SELECT COUNT(*) as total FROM laporan WHERE status = 'dikerjakan'")->fetch_assoc()['total'];
$laporan_selesai = $conn->query("SELECT COUNT(*) as total FROM laporan WHERE status = 'selesai'")->fetch_assoc()['total'];
$total_berita = $conn->query("SELECT COUNT(*) as total FROM berita")->fetch_assoc()['total'];

// Hitung persentase penyelesaian
$percent_selesai = $total_laporan > 0 ? round(($laporan_selesai / $total_laporan) * 100) : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin BPBD - Banjir.ID</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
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
        .admin-header {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: white;
            padding: 20px 0;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }

        .admin-header .container {
            max-width: 1400px;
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

        /* User Menu Dropdown */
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

        .user-avatar {
            width: 32px;
            height: 32px;
            background: linear-gradient(135deg, #3b82f6, #2563eb);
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
            max-width: 1400px;
            margin: 0 auto;
            padding: 30px 25px;
        }

        /* ========== STATS GRID ========== */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 20px;
            margin-bottom: 35px;
        }

        .stat-card {
            background: white;
            border-radius: 24px;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: all 0.3s;
            border: 1px solid #e2e8f0;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }

        .stat-icon {
            width: 55px;
            height: 55px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
        }

        .stat-icon.total { background: #dbeafe; color: #2563eb; }
        .stat-icon.diterima { background: #fef3c7; color: #d97706; }
        .stat-icon.ditindaklanjuti { background: #e0e7ff; color: #4f46e5; }
        .stat-icon.dikerjakan { background: #fce7f3; color: #db2777; }
        .stat-icon.selesai { background: #dcfce7; color: #16a34a; }
        .stat-icon.berita { background: #e0f2fe; color: #0284c7; }

        .stat-info h3 {
            font-size: 28px;
            font-weight: 800;
        }

        .stat-info p {
            font-size: 13px;
            color: #64748b;
            margin-top: 4px;
        }

        /* ========== PROGRESS SECTION ========== */
        .progress-card {
            background: white;
            border-radius: 24px;
            padding: 25px;
            margin-bottom: 35px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            border: 1px solid #e2e8f0;
        }

        .progress-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .progress-header h3 {
            font-size: 18px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .progress-percent {
            font-size: 24px;
            font-weight: 800;
            color: #16a34a;
        }

        .progress-bar-container {
            background: #e2e8f0;
            border-radius: 12px;
            height: 12px;
            overflow: hidden;
        }

        .progress-bar-fill {
            height: 100%;
            background: linear-gradient(90deg, #16a34a, #22c55e);
            border-radius: 12px;
            width: <?= $percent_selesai ?>%;
            transition: width 0.8s ease;
        }

        .progress-stats {
            display: flex;
            gap: 20px;
            margin-top: 20px;
            flex-wrap: wrap;
        }

        .progress-stat-item {
            flex: 1;
            text-align: center;
            padding: 10px;
            background: #f8fafc;
            border-radius: 16px;
        }

        .progress-stat-label {
            font-size: 12px;
            color: #64748b;
        }

        .progress-stat-value {
            font-size: 20px;
            font-weight: 700;
            margin-top: 5px;
        }

        /* ========== SECTION HEADER ========== */
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .section-header h2 {
            font-size: 20px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            color: white;
            padding: 10px 24px;
            border-radius: 40px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(59,130,246,0.3);
        }

        /* ========== TABLES ========== */
        .table-container {
            background: white;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            margin-bottom: 40px;
            border: 1px solid #e2e8f0;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #f8fafc;
            padding: 16px 20px;
            text-align: left;
            font-weight: 600;
            font-size: 13px;
            color: #475569;
            border-bottom: 1px solid #e2e8f0;
        }

        td {
            padding: 16px 20px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 14px;
            vertical-align: middle;
        }

        tr:hover {
            background: #f8fafc;
        }

        tr:last-child td {
            border-bottom: none;
        }

        /* Status Badges */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 12px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-diterima { background: #fef3c7; color: #d97706; }
        .status-ditindaklanjuti { background: #dbeafe; color: #2563eb; }
        .status-dikerjakan { background: #fce7f3; color: #db2777; }
        .status-selesai { background: #dcfce7; color: #16a34a; }

        /* Form Update Status */
        .status-form {
            display: flex;
            gap: 8px;
            align-items: center;
            flex-wrap: wrap;
        }

        .status-select {
            padding: 8px 12px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            font-size: 13px;
            background: white;
            cursor: pointer;
        }

        .btn-sm {
            padding: 6px 14px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-update {
            background: #3b82f6;
            color: white;
        }

        .btn-update:hover {
            background: #2563eb;
        }

        .btn-post {
            background: #10b981;
            color: white;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .btn-post:hover {
            background: #059669;
        }

        .btn-delete {
            background: #ef4444;
            color: white;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .btn-delete:hover {
            background: #dc2626;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px;
            color: #64748b;
        }

        .empty-state i {
            font-size: 64px;
            color: #cbd5e1;
            margin-bottom: 15px;
        }

        /* Alert */
        .alert {
            padding: 15px 20px;
            border-radius: 16px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 12px;
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            border-left: 4px solid #22c55e;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .admin-header .container {
                flex-direction: column;
                text-align: center;
            }
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .progress-header {
                flex-direction: column;
                text-align: center;
                gap: 10px;
            }
            th, td {
                padding: 12px 15px;
            }
            .status-form {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>

<!-- HEADER -->
<div class="admin-header">
    <div class="container">
        <div class="header-title">
            <h1><i class="fas fa-shield-alt"></i> Dashboard Admin BPBD</h1>
            <p>Sistem Pelaporan & Penanganan Bencana Banjir</p>
        </div>
        
        <!-- User Dropdown -->
        <div class="user-menu" id="userMenu">
            <button class="user-dropdown-btn" onclick="toggleDropdown()">
                <div class="user-avatar">
                    <?= strtoupper(substr($_SESSION['admin_nama'], 0, 1)) ?>
                </div>
                <span>Halo, <?= htmlspecialchars($_SESSION['admin_nama']) ?></span>
                <i class="fas fa-chevron-down"></i>
            </button>
            <div class="dropdown-content">
                <div class="dropdown-header">
                    <div class="user-name"><?= htmlspecialchars($_SESSION['admin_nama']) ?></div>
                    <div class="user-email"><?= htmlspecialchars($_SESSION['admin_email']) ?></div>
                </div>
                <a href="dashboard.php" class="dropdown-item">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
                <a href="tambah_berita.php" class="dropdown-item">
                    <i class="fas fa-newspaper"></i> Buat Berita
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
    <!-- Alert Message -->
    <?php if(isset($_GET['msg'])): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i> <?= htmlspecialchars($_GET['msg']) ?>
        </div>
    <?php endif; ?>

    <!-- STATISTICS CARDS -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon total"><i class="fas fa-chart-line"></i></div>
            <div class="stat-info">
                <h3><?= $total_laporan ?></h3>
                <p>Total Laporan</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon diterima"><i class="fas fa-clock"></i></div>
            <div class="stat-info">
                <h3><?= $laporan_diterima ?></h3>
                <p>Diterima</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon ditindaklanjuti"><i class="fas fa-search"></i></div>
            <div class="stat-info">
                <h3><?= $laporan_ditindaklanjuti ?></h3>
                <p>Ditindaklanjuti</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon dikerjakan"><i class="fas fa-hard-hat"></i></div>
            <div class="stat-info">
                <h3><?= $laporan_dikerjakan ?></h3>
                <p>Dikerjakan</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon selesai"><i class="fas fa-check-circle"></i></div>
            <div class="stat-info">
                <h3><?= $laporan_selesai ?></h3>
                <p>Selesai</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon berita"><i class="fas fa-newspaper"></i></div>
            <div class="stat-info">
                <h3><?= $total_berita ?></h3>
                <p>Total Berita</p>
            </div>
        </div>
    </div>

    <!-- PROGRESS SECTION -->
    <div class="progress-card">
        <div class="progress-header">
            <h3><i class="fas fa-chart-simple"></i> Progres Penanganan Laporan</h3>
            <div class="progress-percent"><?= $percent_selesai ?>% Selesai</div>
        </div>
        <div class="progress-bar-container">
            <div class="progress-bar-fill"></div>
        </div>
        <div class="progress-stats">
            <div class="progress-stat-item">
                <div class="progress-stat-label">📋 Diterima</div>
                <div class="progress-stat-value"><?= $laporan_diterima ?></div>
            </div>
            <div class="progress-stat-item">
                <div class="progress-stat-label">🔍 Ditindaklanjuti</div>
                <div class="progress-stat-value"><?= $laporan_ditindaklanjuti ?></div>
            </div>
            <div class="progress-stat-item">
                <div class="progress-stat-label">⚙️ Dikerjakan</div>
                <div class="progress-stat-value"><?= $laporan_dikerjakan ?></div>
            </div>
            <div class="progress-stat-item">
                <div class="progress-stat-label">✅ Selesai</div>
                <div class="progress-stat-value"><?= $laporan_selesai ?></div>
            </div>
        </div>
    </div>

    <!-- SEMUA LAPORAN SECTION -->
    <div class="section-header">
        <h2><i class="fas fa-list-alt"></i> Semua Laporan Masyarakat</h2>
        <a href="tambah_berita.php" class="btn-primary">
            <i class="fas fa-plus"></i> Buat Berita Baru
        </a>
    </div>

    <div class="table-container">
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Pelapor</th>
                        <th>Lokasi</th>
                        <th>Keterangan</th>
                        <th>Status</th>
                        <th>Aksi Update</th>
                        <th>Promosi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($laporan_all->num_rows > 0): ?>
                        <?php while($l = $laporan_all->fetch_assoc()): ?>
                        <tr>
                            <td><strong>#<?= $l['id'] ?></strong></td>
                            <td>
                                <strong><?= htmlspecialchars($l['nama_pelapor']) ?></strong><br>
                                <small style="color:#64748b;"><?= $l['email'] ?></small>
                            </td>
                            <td><?= htmlspecialchars($l['jalan']) ?></td>
                            <td style="max-width: 250px;"><?= substr(htmlspecialchars($l['keterangan']), 0, 60) ?>...</td>
                            <td>
                                <span class="status-badge status-<?= $l['status'] ?>">
                                    <i class="fas <?= $l['status'] == 'diterima' ? 'fa-clock' : ($l['status'] == 'ditindaklanjuti' ? 'fa-search' : ($l['status'] == 'dikerjakan' ? 'fa-hard-hat' : 'fa-check')) ?>"></i>
                                    <?= strtoupper($l['status']) ?>
                                </span>
                            </td>
                            <td>
                                <form method="POST" action="update_status.php" class="status-form">
                                    <input type="hidden" name="laporan_id" value="<?= $l['id'] ?>">
                                    <select name="status" class="status-select">
                                        <option value="diterima" <?= $l['status'] == 'diterima' ? 'selected' : '' ?>>Diterima</option>
                                        <option value="ditindaklanjuti" <?= $l['status'] == 'ditindaklanjuti' ? 'selected' : '' ?>>Ditindaklanjuti</option>
                                        <option value="dikerjakan" <?= $l['status'] == 'dikerjakan' ? 'selected' : '' ?>>Dikerjakan</option>
                                        <option value="selesai" <?= $l['status'] == 'selesai' ? 'selected' : '' ?>>Selesai</option>
                                    </select>
                                    <button type="submit" class="btn-sm btn-update">
                                        <i class="fas fa-sync-alt"></i> Update
                                    </button>
                                </form>
                            </td>
                            <td>
                                <a href="post_berita.php?id=<?= $l['id'] ?>" class="btn-sm btn-post" onclick="return confirm('Promosikan laporan ini menjadi berita?')">
                                    <i class="fas fa-arrow-up"></i> Post
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="empty-state">
                                <i class="fas fa-inbox"></i>
                                <p>Belum ada laporan dari masyarakat</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- DAFTAR BERITA SECTION -->
    <div class="section-header">
        <h2><i class="fas fa-newspaper"></i> Daftar Berita Terkini</h2>
    </div>

    <div class="table-container">
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Judul</th>
                        <th>Sumber</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($berita_all->num_rows > 0): ?>
                        <?php while($b = $berita_all->fetch_assoc()): ?>
                        <tr>
                            <td><strong>#<?= $b['id'] ?></strong></td>
                            <td><strong><?= htmlspecialchars($b['judul']) ?></strong></td>
                            <td><?= htmlspecialchars($b['sumber']) ?></td>
                            <td><?= date('d/m/Y', strtotime($b['tanggal'])) ?></td>
                            <td>
                                <a href="tambah_berita.php?hapus=<?= $b['id'] ?>" class="btn-sm btn-delete" onclick="return confirm('Yakin ingin menghapus berita ini?')">
                                    <i class="fas fa-trash-alt"></i> Hapus
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="empty-state">
                                <i class="fas fa-newspaper"></i>
                                <p>Belum ada berita. Buat berita pertama sekarang!</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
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
        if (userMenu && !userMenu.contains(event.target)) {
            userMenu.classList.remove('active');
        }
    });
</script>
</body>
</html>