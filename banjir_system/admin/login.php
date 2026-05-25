<?php
require_once '../config.php';

// Jika sudah login sebagai admin, redirect ke dashboard
if(isset($_SESSION['admin_id']) && $_SESSION['role'] == 'admin'){
    header("Location: dashboard.php");
    exit;
}

$error = "";

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];
    
    $result = $conn->query("SELECT * FROM users WHERE email = '$email' AND role = 'admin'");
    
    if($result->num_rows > 0){
        $admin = $result->fetch_assoc();
        if(password_verify($password, $admin['password'])){
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_nama'] = $admin['nama'];
            $_SESSION['admin_email'] = $admin['email'];
            $_SESSION['role'] = 'admin';
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Email admin tidak ditemukan!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin BPBD - Banjir.ID</title>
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

        /* Animated Background Elements */
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: 
                radial-gradient(circle at 20% 80%, rgba(59,130,246,0.15) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(239,68,68,0.1) 0%, transparent 50%);
            pointer-events: none;
        }

        /* Floating Particles */
        .particles {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 0;
        }

        .particle {
            position: absolute;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            animation: float linear infinite;
        }

        @keyframes float {
            0% {
                transform: translateY(100vh) rotate(0deg);
                opacity: 0;
            }
            10% {
                opacity: 1;
            }
            90% {
                opacity: 1;
            }
            100% {
                transform: translateY(-100vh) rotate(360deg);
                opacity: 0;
            }
        }

        /* Main Card */
        .login-container {
            max-width: 480px;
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

        .login-card {
            background: rgba(255,255,255,0.98);
            backdrop-filter: blur(10px);
            border-radius: 40px;
            box-shadow: 0 25px 50px -12px rgba(0,0,0,0.4), 0 0 0 1px rgba(255,255,255,0.1);
            overflow: hidden;
            transition: transform 0.4s, box-shadow 0.4s;
        }

        .login-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 35px 60px -15px rgba(0,0,0,0.4), 0 0 0 1px rgba(255,255,255,0.2);
        }

        /* Card Header */
        .card-header {
            background: linear-gradient(135deg, #0f172a, #1e293b);
            padding: 45px 30px 35px;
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
            width: 90px;
            height: 90px;
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            box-shadow: 0 15px 30px -8px rgba(59,130,246,0.5);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(59,130,246,0.5);
            }
            70% {
                box-shadow: 0 0 0 15px rgba(59,130,246,0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(59,130,246,0);
            }
        }

        .icon-wrapper i {
            font-size: 45px;
            color: white;
        }

        .card-header h2 {
            font-size: 30px;
            font-weight: 800;
            color: white;
            position: relative;
            z-index: 1;
            letter-spacing: -0.5px;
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
            padding: 40px 35px;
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
            animation: shake 0.5s ease;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            20% { transform: translateX(-8px); }
            40% { transform: translateX(8px); }
            60% { transform: translateX(-4px); }
            80% { transform: translateX(4px); }
        }

        .alert-danger {
            background: #fef2f2;
            color: #dc2626;
            border-left: 4px solid #ef4444;
        }

        .alert-danger i {
            color: #ef4444;
        }

        /* Form Group */
        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 10px;
            color: #1e293b;
            font-size: 14px;
        }

        .form-group label i {
            color: #3b82f6;
            margin-right: 8px;
            width: 18px;
        }

        .input-group {
            position: relative;
        }

        .input-group input {
            width: 100%;
            padding: 15px 18px;
            border: 2px solid #e2e8f0;
            border-radius: 20px;
            font-size: 15px;
            font-family: 'Inter', sans-serif;
            transition: all 0.3s;
            background: #f8fafc;
        }

        .input-group input:focus {
            outline: none;
            border-color: #3b82f6;
            background: white;
            box-shadow: 0 0 0 4px rgba(59,130,246,0.1);
        }

        .input-group input:hover {
            border-color: #cbd5e1;
        }

        /* Password Toggle */
        .toggle-password {
            position: absolute;
            right: 18px;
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
            color: #3b82f6;
        }

        /* Demo Credentials */
        .demo-credentials {
            background: linear-gradient(135deg, #f1f5f9, #f8fafc);
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 25px;
            border: 1px solid #e2e8f0;
            transition: all 0.3s;
        }

        .demo-credentials:hover {
            border-color: #3b82f6;
            box-shadow: 0 5px 15px rgba(59,130,246,0.1);
        }

        .demo-title {
            font-size: 12px;
            font-weight: 700;
            color: #3b82f6;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .demo-title i {
            font-size: 14px;
        }

        .demo-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px dashed #e2e8f0;
        }

        .demo-row:last-child {
            border-bottom: none;
        }

        .demo-label {
            font-weight: 500;
            color: #475569;
            font-size: 13px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .demo-value {
            font-family: 'Courier New', monospace;
            background: white;
            padding: 5px 12px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 600;
            color: #1e293b;
            border: 1px solid #e2e8f0;
        }

        .copy-btn {
            background: none;
            border: none;
            cursor: pointer;
            color: #3b82f6;
            margin-left: 10px;
            font-size: 13px;
            padding: 4px 8px;
            border-radius: 20px;
            transition: all 0.2s;
        }

        .copy-btn:hover {
            background: #dbeafe;
            color: #2563eb;
        }

        /* Button Login */
        .btn-login {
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
            gap: 12px;
            margin-top: 10px;
            position: relative;
            overflow: hidden;
        }

        .btn-login::before {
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

        .btn-login:hover::before {
            width: 300px;
            height: 300px;
        }

        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px -8px rgba(59,130,246,0.5);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        /* Footer */
        .footer-links {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
        }

        .footer-links a {
            color: #64748b;
            text-decoration: none;
            font-size: 13px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }

        .footer-links a:hover {
            color: #3b82f6;
            transform: translateX(-3px);
        }

        /* Loading State */
        .btn-login.loading {
            pointer-events: none;
            opacity: 0.7;
        }

        .btn-login.loading i {
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        /* Responsive */
        @media (max-width: 480px) {
            .card-body {
                padding: 30px 25px;
            }
            .card-header {
                padding: 35px 25px;
            }
            .icon-wrapper {
                width: 70px;
                height: 70px;
            }
            .icon-wrapper i {
                font-size: 35px;
            }
            .card-header h2 {
                font-size: 24px;
            }
            .demo-row {
                flex-direction: column;
                align-items: flex-start;
                gap: 8px;
            }
        }
    </style>
</head>
<body>

<!-- Floating Particles -->
<div class="particles" id="particles"></div>

<div class="login-container">
    <div class="login-card">
        <div class="card-header">
            <div class="icon-wrapper">
                <i class="fas fa-user-shield"></i>
            </div>
            <h2>Login Admin BPBD</h2>
            <p>Akses khusus petugas Badan Penanggulangan Bencana Daerah</p>
        </div>
        
        <div class="card-body">
            <?php if($error): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle"></i>
                    <?= $error ?>
                </div>
            <?php endif; ?>
            
            <!-- Demo Credentials Card -->
            <div class="demo-credentials">
                <div class="demo-title">
                    <i class="fas fa-key"></i>
                    INFORMASI LOGIN DEMO
                </div>
                <div class="demo-row">
                    <span class="demo-label">
                        <i class="fas fa-envelope"></i> Email:
                    </span>
                    <span>
                        <span class="demo-value" id="demoEmail">admin@gmail.com</span>
                        <button class="copy-btn" onclick="copyToClipboard('demoEmail')">
                            <i class="fas fa-copy"></i> Salin
                        </button>
                    </span>
                </div>
                <div class="demo-row">
                    <span class="demo-label">
                        <i class="fas fa-lock"></i> Password:
                    </span>
                    <span>
                        <span class="demo-value" id="demoPassword">admin123</span>
                        <button class="copy-btn" onclick="copyToClipboard('demoPassword')">
                            <i class="fas fa-copy"></i> Salin
                        </button>
                    </span>
                </div>
            </div>
            
            <form method="POST" id="loginForm">
                <div class="form-group">
                    <label><i class="fas fa-envelope"></i> Email Admin</label>
                    <div class="input-group">
                        <input type="email" name="email" id="email" value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : 'admin@gmail.com' ?>" required placeholder="admin@bpbd.go.id" autocomplete="off">
                    </div>
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-lock"></i> Password</label>
                    <div class="input-group">
                        <input type="password" name="password" id="password" required placeholder="Masukkan password">
                        <button type="button" class="toggle-password" onclick="togglePassword()">
                            <i class="fas fa-eye" id="toggleIcon"></i>
                        </button>
                    </div>
                </div>
                
                <button type="submit" class="btn-login" id="loginBtn">
                    <i class="fas fa-sign-in-alt"></i> Login sebagai Admin
                </button>
            </form>
            
            <div class="footer-links">
                <a href="../index.php">
                    <i class="fas fa-arrow-left"></i> Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
</div>

<script>
    // Create floating particles
    function createParticles() {
        const particlesContainer = document.getElementById('particles');
        const particleCount = 30;
        
        for (let i = 0; i < particleCount; i++) {
            const particle = document.createElement('div');
            particle.classList.add('particle');
            
            // Random size between 2px and 8px
            const size = Math.random() * 6 + 2;
            particle.style.width = size + 'px';
            particle.style.height = size + 'px';
            
            // Random position
            particle.style.left = Math.random() * 100 + '%';
            
            // Random animation duration between 8s and 20s
            const duration = Math.random() * 12 + 8;
            particle.style.animationDuration = duration + 's';
            
            // Random animation delay
            particle.style.animationDelay = Math.random() * 10 + 's';
            
            // Random opacity
            particle.style.opacity = Math.random() * 0.3 + 0.1;
            
            particlesContainer.appendChild(particle);
        }
    }
    
    createParticles();
    
    // Toggle password visibility
    function togglePassword() {
        const passwordInput = document.getElementById('password');
        const toggleIcon = document.getElementById('toggleIcon');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            toggleIcon.classList.remove('fa-eye');
            toggleIcon.classList.add('fa-eye-slash');
        } else {
            passwordInput.type = 'password';
            toggleIcon.classList.remove('fa-eye-slash');
            toggleIcon.classList.add('fa-eye');
        }
    }
    
    // Copy to clipboard function
    function copyToClipboard(elementId) {
        const element = document.getElementById(elementId);
        const text = element.innerText;
        
        navigator.clipboard.writeText(text).then(function() {
            // Show temporary success feedback
            const btn = event.target.closest('.copy-btn');
            const originalHTML = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-check"></i> Tersalin!';
            btn.style.background = '#dcfce7';
            btn.style.color = '#16a34a';
            
            setTimeout(() => {
                btn.innerHTML = originalHTML;
                btn.style.background = '';
                btn.style.color = '';
            }, 1500);
        });
    }
    
    // Add loading state on form submit
    document.getElementById('loginForm').addEventListener('submit', function(e) {
        const btn = document.getElementById('loginBtn');
        btn.classList.add('loading');
        btn.innerHTML = '<i class="fas fa-spinner"></i> Memproses...';
    });
    
    // Auto focus on email input
    document.getElementById('email').focus();
    
    // Enter key to submit
    document.getElementById('password').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            document.getElementById('loginForm').submit();
        }
    });
</script>
</body>
</html>