<?php
require_once '../config.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'masyarakat'){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$laporan_user = $conn->query("SELECT * FROM laporan WHERE user_id = $user_id ORDER BY tanggal_lapor DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Laporan - Banjir.ID</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        .status-container {
            max-width: 900px;
            margin: 40px auto;
        }
        .status-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            border-left: 5px solid #0288d1;
        }
        .timeline {
            display: flex;
            justify-content: space-between;
            margin: 20px 0;
            flex-wrap: wrap;
        }
        .timeline-step {
            text-align: center;
            flex: 1;
            position: relative;
        }
        .timeline-step .circle {
            width: 40px;
            height: 40px;
            background: #e0e6ed;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px;
            font-weight: bold;
        }
        .timeline-step.active .circle {
            background: #28a745;
            color: white;
        }
        .timeline-step.completed .circle {
            background: #0288d1;
            color: white;
        }
    </style>
</head>
<body>
<div style="background: #0a2540; color: white; padding: 15px 0;">
    <div class="container" style="display: flex; justify-content: space-between;">
        <h2>📋 Status Laporan Banjir</h2>
        <div>
            <a href="dashboard.php" style="color: white;">← Dashboard</a>
            <a href="logout.php" style="color: white; margin-left: 20px;">🚪 Logout</a>
        </div>
    </div>
</div>

<div class="container status-container">
    <h3 style="margin-bottom: 20px;">Riwayat & Status Laporan Anda</h3>
    
    <?php if($laporan_user->num_rows == 0): ?>
        <div class="status-card" style="text-align: center;">
            <p>Belum ada laporan yang dikirim.</p>
            <a href="dashboard.php" class="btn" style="background: #0288d1;">📝 Buat Laporan Sekarang</a>
        </div>
    <?php else: ?>
        <?php while($l = $laporan_user->fetch_assoc()): ?>
        <div class="status-card">
            <h4>📍 <?= htmlspecialchars($l['jalan']) ?></h4>
            <p><small>📅 Dilaporkan: <?= date('d/m/Y H:i', strtotime($l['tanggal_lapor'])) ?></small></p>
            
            <!-- Timeline Status -->
            <div class="timeline">
                <?php 
                $statuses = ['diterima', 'ditindaklanjuti', 'dikerjakan', 'selesai'];
                $labels = ['Diterima', 'Ditindaklanjuti', 'Dikerjakan', 'Selesai'];
                $current_status = $l['status'];
                $current_index = array_search($current_status, $statuses);
                
                foreach($statuses as $index => $status):
                    $is_active = ($index == $current_index);
                    $is_completed = ($index < $current_index);
                ?>
                <div class="timeline-step <?= $is_active ? 'active' : ($is_completed ? 'completed' : '') ?>">
                    <div class="circle"><?= $index + 1 ?></div>
                    <div><?= $labels[$index] ?></div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <p style="margin-top: 15px;">
                <strong>Status Saat Ini:</strong> 
                <span class="status-badge status-<?= $l['status'] ?>" style="display: inline-block; padding: 4px 12px; border-radius: 20px;">
                    <?= strtoupper($l['status']) ?>
                </span>
            </p>
            
            <?php if($l['status'] == 'selesai'): ?>
                <p style="color: #28a745; margin-top: 10px;">✅ Laporan telah selesai ditangani. Terima kasih atas partisipasinya!</p>
            <?php endif; ?>
        </div>
        <?php endwhile; ?>
    <?php endif; ?>
</div>
</body>
</html>