<?php
require_once '../config.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'masyarakat'){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$error = "";
$success = "";

// Ambil data user saat ini
$user_data = $conn->query("SELECT * FROM users WHERE id = $user_id")->fetch_assoc();

// Proses update profil
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $nama = $conn->real_escape_string($_POST['nama']);
    $email = $conn->real_escape_string($_POST['email']);
    
    // Validasi email tidak bentrok
    $check = $conn->query("SELECT id FROM users WHERE email = '$email' AND id != $user_id");
    if($check->num_rows > 0){
        $error = "Email sudah digunakan oleh pengguna lain!";
    } else {
        $update = "UPDATE users SET nama = '$nama', email = '$email' WHERE id = $user_id";
        
        // Jika ganti password
        if(!empty($_POST['new_password'])){
            if(strlen($_POST['new_password']) < 6){
                $error = "Password baru minimal 6 karakter!";
            } else {
                $new_password = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
                $update = "UPDATE users SET nama = '$nama', email = '$email', password = '$new_password' WHERE id = $user_id";
            }
        }
        
        if(empty($error) && $conn->query($update)){
            // Update session
            $_SESSION['user_nama'] = $nama;
            $_SESSION['user_email'] = $email;
            $success = "Profil berhasil diperbarui!";
            // Refresh data
            $user_data = $conn->query("SELECT * FROM users WHERE id = $user_id")->fetch_assoc();
        } else if(empty($error)){
            $error = "Gagal memperbarui profil: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - Banjir.ID</title>
    <link rel="stylesheet" href="../style.css">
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
            background: linear-gradient(135deg, #f0f4f8 0%, #e2e8f0 100%);
            color: #1e293b;
            min-height: 100vh;
        }

        /* ========== HEADER ========== */
        .profile-header {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: white;
            padding: 25px 0;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }

        .profile-header .container {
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

        .header-actions {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .btn-back {
            background: rgba(255,255,255,0.1);
            color: white;
            padding: 8px 20px;
            border-radius: 40px;
            text-decoration: none;
            font-weight: 500;
            font-size: 14px;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-back:hover {
            background: rgba(255,255,255,0.2);
        }

        .btn-logout {
            background: rgba(239,68,68,0.2);
            color: #ef4444;
            padding: 8px 20px;
            border-radius: 40px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-logout:hover {
            background: #ef4444;
            color: white;
        }

        /* ========== MAIN CONTAINER ========== */
        .main-container {
            max-width: 900px;
            margin: 0 auto;
            padding: 40px 25px;
        }

        /* ========== PROFILE CARD ========== */
        .profile-card {
            background: white;
            border-radius: 32px;
            box-shadow: 0 25px 50px -12px rgba(0,0,0,0.15);
            overflow: hidden;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .profile-card:hover {
            box-shadow: 0 30px 60px -12px rgba(0,0,0,0.2);
        }

        /* Profile Cover */
        .profile-cover {
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            height: 120px;
            position: relative;
        }

        .profile-avatar {
            position: absolute;
            bottom: -50px;
            left: 40px;
        }

        .avatar-circle {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, #0f172a, #1e293b);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 4px solid white;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        .avatar-circle i {
            font-size: 48px;
            color: #3b82f6;
        }

        /* Profile Body */
        .profile-body {
            padding: 70px 40px 40px 40px;
        }

        .profile-body h2 {
            font-size: 28px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 8px;
        }

        .profile-subtitle {
            color: #64748b;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #e2e8f0;
        }

        /* Alert */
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

        /* Form */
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
            width: 20px;
        }

        .form-group input {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid #e2e8f0;
            border-radius: 16px;
            font-size: 15px;
            font-family: 'Inter', sans-serif;
            transition: all 0.3s;
            background: #f8fafc;
        }

        .form-group input:focus {
            outline: none;
            border-color: #3b82f6;
            background: white;
            box-shadow: 0 0 0 3px rgba(59,130,246,0.1);
        }

        .form-group input:disabled {
            background: #f1f5f9;
            color: #64748b;
            cursor: not-allowed;
        }

        .form-hint {
            font-size: 12px;
            color: #64748b;
            margin-top: 6px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .form-hint i {
            color: #3b82f6;
        }

        /* Password Section */
        .password-section {
            background: #f8fafc;
            border-radius: 20px;
            padding: 20px;
            margin: 25px 0;
            border: 1px solid #e2e8f0;
        }

        .password-section h4 {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .password-section h4 i {
            color: #3b82f6;
        }

        /* Buttons */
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
            margin-top: 10px;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(59,130,246,0.3);
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        /* Info Cards */
        .info-section {
            margin-top: 30px;
            padding-top: 30px;
            border-top: 2px solid #e2e8f0;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .info-card {
            background: #f8fafc;
            border-radius: 20px;
            padding: 20px;
            border: 1px solid #e2e8f0;
            transition: all 0.3s;
        }

        .info-card:hover {
            transform: translateY(-3px);
            border-color: #3b82f6;
            box-shadow: 0 10px 20px rgba(0,0,0,0.05);
        }

        .info-card i {
            font-size: 28px;
            color: #3b82f6;
            margin-bottom: 12px;
        }

        .info-card .info-label {
            font-size: 12px;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 5px;
        }

        .info-card .info-value {
            font-size: 16px;
            font-weight: 600;
            color: #1e293b;
        }

        .role-badge {
            display: inline-block;
            background: #dcfce7;
            color: #16a34a;
            padding: 4px 12px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 600;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .profile-header .container {
                flex-direction: column;
                text-align: center;
            }
            .profile-body {
                padding: 70px 25px 30px 25px;
            }
            .profile-avatar {
                left: 50%;
                transform: translateX(-50%);
            }
            .profile-body h2 {
                text-align: center;
            }
            .profile-subtitle {
                text-align: center;
            }
            .info-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<!-- HEADER -->
<div class="profile-header">
    <div class="container">
        <div class="header-title">
            <h1><i class="fas fa-user-circle"></i> Profil Saya</h1>
            <p>Kelola informasi akun Anda</p>
        </div>
        <div class="header-actions">
            <a href="dashboard.php" class="btn-back">
                <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
            </a>
            <a href="logout.php" class="btn-logout">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </div>
</div>

<div class="main-container">
    <div class="profile-card">
        <!-- Cover & Avatar -->
        <div class="profile-cover">
            <div class="profile-avatar">
                <div class="avatar-circle">
                    <i class="fas fa-user"></i>
                </div>
            </div>
        </div>

        <!-- Body -->
        <div class="profile-body">
            <h2><?= htmlspecialchars($user_data['nama']) ?></h2>
            <div class="profile-subtitle">
                <i class="fas fa-envelope"></i> <?= htmlspecialchars($user_data['email']) ?>
            </div>

            <!-- Alert Messages -->
            <?php if($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle fa-lg"></i> <?= $success ?>
                </div>
            <?php endif; ?>
            
            <?php if($error): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle fa-lg"></i> <?= $error ?>
                </div>
            <?php endif; ?>

            <!-- Form Edit Profil -->
            <form method="POST">
                <div class="form-group">
                    <label><i class="fas fa-user"></i> Nama Lengkap</label>
                    <input type="text" name="nama" value="<?= htmlspecialchars($user_data['nama']) ?>" required>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-envelope"></i> Email</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($user_data['email']) ?>" required>
                </div>

                <!-- Password Change Section -->
                <div class="password-section">
                    <h4><i class="fas fa-lock"></i> Ubah Password</h4>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label><i class="fas fa-key"></i> Password Baru</label>
                        <input type="password" name="new_password" placeholder="Kosongkan jika tidak ingin mengubah password">
                        <div class="form-hint">
                            <i class="fas fa-info-circle"></i> Password minimal 6 karakter
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn-submit">
                    <i class="fas fa-save"></i> Simpan Perubahan
                </button>
            </form>

            <!-- Informasi Tambahan -->
            <div class="info-section">
                <div class="info-grid">
                    <div class="info-card">
                        <i class="fas fa-calendar-alt"></i>
                        <div class="info-label">Bergabung Sejak</div>
                        <div class="info-value"><?= date('d F Y', strtotime($user_data['created_at'])) ?></div>
                    </div>
                    <div class="info-card">
                        <i class="fas fa-id-card"></i>
                        <div class="info-label">Role / Hak Akses</div>
                        <div class="info-value">
                            <span class="role-badge">
                                <i class="fas fa-users"></i> <?= ucfirst($user_data['role']) ?>
                            </span>
                        </div>
                    </div>
                    <div class="info-card">
                        <i class="fas fa-shield-alt"></i>
                        <div class="info-label">Status Akun</div>
                        <div class="info-value">
                            <span style="color: #16a34a;">
                                <i class="fas fa-check-circle"></i> Aktif
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>