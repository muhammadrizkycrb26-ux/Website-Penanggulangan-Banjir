<?php
require_once '../config.php';

// Jika sudah login, redirect ke dashboard
if(isset($_SESSION['user_id'])){
    header("Location: dashboard.php");
    exit;
}

$error = "";
$success = "";

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $nama = $conn->real_escape_string($_POST['nama']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validasi
    if($password !== $confirm_password){
        $error = "Konfirmasi password tidak cocok!";
    } elseif(strlen($password) < 6){
        $error = "Password minimal 6 karakter!";
    } else {
        $check = $conn->query("SELECT id FROM users WHERE email = '$email'");
        if($check->num_rows > 0){
            $error = "Email sudah terdaftar!";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $query = "INSERT INTO users (nama, email, password, role) VALUES ('$nama', '$email', '$hashed_password', 'masyarakat')";
            
            if($conn->query($query)){
                $success = "Registrasi berhasil! Silakan login.";
                // Reset form dengan JavaScript
                echo "<script>document.getElementById('registerForm').reset();</script>";
            } else {
                $error = "Registrasi gagal: " . $conn->error;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Banjir.ID</title>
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
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
        }

        /* Animated Background Waves */
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: 
                radial-gradient(circle at 10% 20%, rgba(59,130,246,0.15) 0%, transparent 50%),
                radial-gradient(circle at 90% 80%, rgba(16,185,129,0.1) 0%, transparent 50%);
            pointer-events: none;
        }

        /* Floating Water Drops */
        .water-drop {
            position: absolute;
            background: rgba(59,130,246,0.15);
            border-radius: 50%;
            pointer-events: none;
            animation: float 8s infinite ease-in-out;
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0) rotate(0deg);
            }
            50% {
                transform: translateY(-20px) rotate(180deg);
            }
        }

        /* Main Container */
        .register-container {
            max-width: 520px;
            width: 100%;
            z-index: 1;
            animation: fadeInUp 0.8s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .register-card {
            background: rgba(255,255,255,0.98);
            backdrop-filter: blur(10px);
            border-radius: 40px;
            box-shadow: 0 25px 50px -12px rgba(0,0,0,0.4), 0 0 0 1px rgba(255,255,255,0.1);
            overflow: hidden;
            transition: transform 0.4s, box-shadow 0.4s;
        }

        .register-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 35px 60px -15px rgba(0,0,0,0.4), 0 0 0 1px rgba(255,255,255,0.2);
        }

        /* Card Header */
        .card-header {
            background: linear-gradient(135deg, #0f172a, #1e293b);
            padding: 40px 30px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .card-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(59,130,246,0.15) 0%, transparent 70%);
            animation: rotate 20s linear infinite;
        }

        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .icon-wrapper {
            position: relative;
            z-index: 1;
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #10b981, #059669);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            box-shadow: 0 15px 30px -8px rgba(16,185,129,0.4);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(16,185,129,0.4);
            }
            70% {
                box-shadow: 0 0 0 15px rgba(16,185,129,0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(16,185,129,0);
            }
        }

        .icon-wrapper i {
            font-size: 38px;
            color: white;
        }

        .card-header h2 {
            font-size: 28px;
            font-weight: 800;
            color: white;
            position: relative;
            z-index: 1;
        }

        .card-header p {
            font-size: 14px;
            color: #94a3b8;
            margin-top: 8px;
            position: relative;
            z-index: 1;
        }

        /* Card Body */
        .card-body {
            padding: 35px;
        }

        /* Alert */
        .alert {
            padding: 14px 18px;
            border-radius: 16px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 14px;
            animation: slideDown 0.4s ease;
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

        .alert-danger {
            background: #fef2f2;
            color: #dc2626;
            border-left: 4px solid #ef4444;
        }

        .alert-success {
            background: #dcfce7;
            color: #16a34a;
            border-left: 4px solid #22c55e;
        }

        /* Form Group */
        .form-group {
            margin-bottom: 22px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #1e293b;
            font-size: 14px;
        }

        .form-group label i {
            color: #10b981;
            margin-right: 8px;
            width: 18px;
        }

        .form-group label .required {
            color: #ef4444;
        }

        .input-group {
            position: relative;
        }

        .input-group input {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 18px;
            font-size: 15px;
            font-family: 'Inter', sans-serif;
            transition: all 0.3s;
            background: #f8fafc;
        }

        .input-group input:focus {
            outline: none;
            border-color: #10b981;
            background: white;
            box-shadow: 0 0 0 4px rgba(16,185,129,0.1);
        }

        .input-group input:hover {
            border-color: #cbd5e1;
        }

        .input-group input.error {
            border-color: #ef4444;
        }

        /* Password Toggle */
        .toggle-password {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #94a3b8;
            transition: all 0.3s;
            background: transparent;
            border: none;
            font-size: 16px;
        }

        .toggle-password:hover {
            color: #10b981;
        }

        /* Password Strength Meter */
        .password-strength {
            margin-top: 8px;
        }

        .strength-bar {
            display: flex;
            gap: 6px;
            margin-bottom: 5px;
        }

        .strength-segment {
            flex: 1;
            height: 4px;
            background: #e2e8f0;
            border-radius: 4px;
            transition: all 0.3s;
        }

        .strength-segment.active-weak { background: #ef4444; }
        .strength-segment.active-medium { background: #f59e0b; }
        .strength-segment.active-strong { background: #10b981; }

        .strength-text {
            font-size: 11px;
            color: #64748b;
        }

        /* Input Hint */
        .input-hint {
            font-size: 11px;
            color: #64748b;
            margin-top: 6px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        /* Button Register */
        .btn-register {
            width: 100%;
            background: linear-gradient(135deg, #10b981, #059669);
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
            gap: 12px;
            margin-top: 15px;
            position: relative;
            overflow: hidden;
        }

        .btn-register::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255,255,255,0.3);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        .btn-register:hover::before {
            width: 300px;
            height: 300px;
        }

        .btn-register:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px -8px rgba(16,185,129,0.5);
        }

        .btn-register:active {
            transform: translateY(0);
        }

        .btn-register.loading {
            pointer-events: none;
            opacity: 0.7;
        }

        .btn-register.loading i {
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        /* Footer Links */
        .footer-links {
            text-align: center;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
        }

        .footer-links p {
            font-size: 14px;
            color: #64748b;
        }

        .footer-links a {
            color: #10b981;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .footer-links a:hover {
            color: #059669;
            gap: 10px;
        }

        .back-link {
            display: inline-block;
            margin-top: 12px;
            font-size: 13px;
            color: #64748b;
            text-decoration: none;
            transition: all 0.3s;
        }

        .back-link:hover {
            color: #10b981;
        }

        /* Responsive */
        @media (max-width: 480px) {
            .card-body {
                padding: 25px;
            }
            .card-header {
                padding: 30px 25px;
            }
            .icon-wrapper {
                width: 65px;
                height: 65px;
            }
            .icon-wrapper i {
                font-size: 30px;
            }
            .card-header h2 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>

<!-- Floating Water Drops -->
<div id="waterDrops"></div>

<div class="register-container">
    <div class="register-card">
        <div class="card-header">
            <div class="icon-wrapper">
                <i class="fas fa-user-plus"></i>
            </div>
            <h2>Daftar Akun Baru</h2>
            <p>Laporkan banjir dan pantau statusnya</p>
        </div>
        
        <div class="card-body">
            <?php if($error): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle"></i>
                    <?= $error ?>
                </div>
            <?php endif; ?>
            
            <?php if($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <?= $success ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" id="registerForm">
                <!-- Nama Lengkap -->
                <div class="form-group">
                    <label><i class="fas fa-user"></i> Nama Lengkap <span class="required">*</span></label>
                    <div class="input-group">
                        <input type="text" name="nama" id="nama" required placeholder="Contoh: Ahmad Santoso" value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>">
                    </div>
                </div>
                
                <!-- Email -->
                <div class="form-group">
                    <label><i class="fas fa-envelope"></i> Email <span class="required">*</span></label>
                    <div class="input-group">
                        <input type="email" name="email" id="email" required placeholder="contoh@email.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                    </div>
                </div>
                
                <!-- Password -->
                <div class="form-group">
                    <label><i class="fas fa-lock"></i> Password <span class="required">*</span></label>
                    <div class="input-group">
                        <input type="password" name="password" id="password" required placeholder="Minimal 6 karakter" onkeyup="checkPasswordStrength()">
                        <button type="button" class="toggle-password" onclick="togglePassword('password')">
                            <i class="fas fa-eye" id="toggleIconPassword"></i>
                        </button>
                    </div>
                    <div class="password-strength" id="passwordStrength">
                        <div class="strength-bar">
                            <div class="strength-segment" id="strength1"></div>
                            <div class="strength-segment" id="strength2"></div>
                            <div class="strength-segment" id="strength3"></div>
                            <div class="strength-segment" id="strength4"></div>
                        </div>
                        <div class="strength-text" id="strengthText">Masukkan password</div>
                    </div>
                </div>
                
                <!-- Konfirmasi Password -->
                <div class="form-group">
                    <label><i class="fas fa-check-circle"></i> Konfirmasi Password <span class="required">*</span></label>
                    <div class="input-group">
                        <input type="password" name="confirm_password" id="confirm_password" required placeholder="Ulangi password" onkeyup="checkPasswordMatch()">
                        <button type="button" class="toggle-password" onclick="togglePassword('confirm_password')">
                            <i class="fas fa-eye" id="toggleIconConfirm"></i>
                        </button>
                    </div>
                    <div class="input-hint" id="matchHint">
                        <i class="fas fa-info-circle"></i> Masukkan password yang sama
                    </div>
                </div>
                
                <button type="submit" class="btn-register" id="registerBtn">
                    <i class="fas fa-user-plus"></i> Daftar Sekarang
                </button>
            </form>
            
            <div class="footer-links">
                <p>Sudah punya akun? <a href="login.php"><i class="fas fa-arrow-right"></i> Login di sini</a></p>
                <a href="../index.php" class="back-link">
                    <i class="fas fa-arrow-left"></i> Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
</div>

<script>
    // Create floating water drops
    function createWaterDrops() {
        const container = document.getElementById('waterDrops');
        const dropCount = 25;
        
        for (let i = 0; i < dropCount; i++) {
            const drop = document.createElement('div');
            drop.classList.add('water-drop');
            
            const size = Math.random() * 30 + 10;
            drop.style.width = size + 'px';
            drop.style.height = size + 'px';
            drop.style.left = Math.random() * 100 + '%';
            drop.style.top = Math.random() * 100 + '%';
            drop.style.animationDelay = Math.random() * 8 + 's';
            drop.style.animationDuration = Math.random() * 6 + 4 + 's';
            
            container.appendChild(drop);
        }
    }
    
    createWaterDrops();
    
    // Toggle password visibility
    function togglePassword(fieldId) {
        const input = document.getElementById(fieldId);
        const icon = document.getElementById(fieldId === 'password' ? 'toggleIconPassword' : 'toggleIconConfirm');
        
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
    
    // Check password strength
    function checkPasswordStrength() {
        const password = document.getElementById('password').value;
        const strength1 = document.getElementById('strength1');
        const strength2 = document.getElementById('strength2');
        const strength3 = document.getElementById('strength3');
        const strength4 = document.getElementById('strength4');
        const strengthText = document.getElementById('strengthText');
        
        // Reset all segments
        [strength1, strength2, strength3, strength4].forEach(s => {
            s.className = 'strength-segment';
        });
        
        if (password.length === 0) {
            strengthText.innerHTML = 'Masukkan password';
            return;
        }
        
        let score = 0;
        
        // Length check
        if (password.length >= 6) score++;
        if (password.length >= 8) score++;
        
        // Contains number
        if (/\d/.test(password)) score++;
        
        // Contains uppercase and lowercase
        if (/[a-z]/.test(password) && /[A-Z]/.test(password)) score++;
        
        // Contains special character
        if (/[!@#$%^&*(),.?":{}|<>]/.test(password)) score++;
        
        // Set strength segments
        if (score >= 1) strength1.classList.add('active-weak');
        if (score >= 2) strength2.classList.add('active-weak');
        if (score >= 3) strength3.classList.add('active-medium');
        if (score >= 4) strength4.classList.add('active-strong');
        
        // Set strength text
        if (score <= 1) {
            strengthText.innerHTML = '⚠️ Password lemah';
            strengthText.style.color = '#ef4444';
        } else if (score <= 2) {
            strengthText.innerHTML = '⚠️ Password sedang';
            strengthText.style.color = '#f59e0b';
        } else if (score <= 3) {
            strengthText.innerHTML = '✅ Password kuat';
            strengthText.style.color = '#10b981';
        } else {
            strengthText.innerHTML = '✅ Password sangat kuat';
            strengthText.style.color = '#059669';
        }
        
        checkPasswordMatch();
    }
    
    // Check password match
    function checkPasswordMatch() {
        const password = document.getElementById('password').value;
        const confirm = document.getElementById('confirm_password').value;
        const matchHint = document.getElementById('matchHint');
        const confirmInput = document.getElementById('confirm_password');
        
        if (confirm.length === 0) {
            matchHint.innerHTML = '<i class="fas fa-info-circle"></i> Masukkan password yang sama';
            matchHint.style.color = '#64748b';
            confirmInput.classList.remove('error');
        } else if (password === confirm) {
            matchHint.innerHTML = '<i class="fas fa-check-circle"></i> Password cocok';
            matchHint.style.color = '#10b981';
            confirmInput.classList.remove('error');
        } else {
            matchHint.innerHTML = '<i class="fas fa-exclamation-triangle"></i> Password tidak cocok';
            matchHint.style.color = '#ef4444';
            confirmInput.classList.add('error');
        }
    }
    
    // Form validation before submit
    document.getElementById('registerForm').addEventListener('submit', function(e) {
        const password = document.getElementById('password').value;
        const confirm = document.getElementById('confirm_password').value;
        
        if (password !== confirm) {
            e.preventDefault();
            alert('Password dan konfirmasi password tidak cocok!');
            return false;
        }
        
        if (password.length < 6) {
            e.preventDefault();
            alert('Password minimal 6 karakter!');
            return false;
        }
        
        const btn = document.getElementById('registerBtn');
        btn.classList.add('loading');
        btn.innerHTML = '<i class="fas fa-spinner"></i> Memproses...';
    });
    
    // Auto focus on first input
    document.getElementById('nama').focus();
    
    // Real-time email validation
    document.getElementById('email').addEventListener('input', function(e) {
        const email = e.target.value;
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        const emailInput = this;
        
        if (email.length > 0 && !emailPattern.test(email)) {
            emailInput.style.borderColor = '#ef4444';
        } else {
            emailInput.style.borderColor = '#e2e8f0';
        }
    });
</script>
</body>
</html>