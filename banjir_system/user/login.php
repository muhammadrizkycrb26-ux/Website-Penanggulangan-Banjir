<?php
require_once '../config.php';

// Jika sudah login sebagai masyarakat, redirect ke dashboard atau halaman tujuan
if(isset($_SESSION['user_id']) && $_SESSION['role'] == 'masyarakat'){
    if(isset($_SESSION['redirect_after_login'])){
        $redirect = $_SESSION['redirect_after_login'];
        unset($_SESSION['redirect_after_login']);
        header("Location: " . $redirect);
    } else {
        header("Location: dashboard.php");
    }
    exit;
}

$error = "";

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];
    $captcha_input = $_POST['captcha'];
    
    if($captcha_input != $_SESSION['captcha_text']){
        $error = "Captcha salah!";
    } else {
        $result = $conn->query("SELECT * FROM users WHERE email = '$email' AND role = 'masyarakat'");
        
        if($result->num_rows > 0){
            $user = $result->fetch_assoc();
            if(password_verify($password, $user['password'])){
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_nama'] = $user['nama'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['role'] = 'masyarakat';
                
                // 🔁 CEK APAKAH ADA REDIRECT TUJUAN
                if(isset($_SESSION['redirect_after_login'])){
                    $redirect = $_SESSION['redirect_after_login'];
                    unset($_SESSION['redirect_after_login']);
                    header("Location: " . $redirect);
                } else {
                    header("Location: dashboard.php");
                }
                exit;
            } else {
                $error = "Password salah!";
            }
        } else {
            $error = "Email tidak terdaftar sebagai masyarakat!";
        }
    }
}

// Generate CAPTCHA
$angka1 = rand(1, 9);
$angka2 = rand(1, 9);
$_SESSION['captcha_text'] = $angka1 + $angka2;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Masyarakat - Banjir.ID</title>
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
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-card {
            max-width: 450px;
            width: 100%;
            background: white;
            border-radius: 32px;
            padding: 45px 40px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.25);
            text-align: center;
        }

        .login-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            font-size: 40px;
            color: white;
        }

        .login-card h2 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 10px;
            color: #1e293b;
        }

        .login-subtitle {
            color: #64748b;
            margin-bottom: 30px;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 20px;
            text-align: left;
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

        .form-group input {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 16px;
            font-size: 14px;
            transition: all 0.3s;
        }

        .form-group input:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59,130,246,0.1);
        }

        .btn {
            width: 100%;
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            color: white;
            padding: 14px;
            border: none;
            border-radius: 50px;
            font-weight: 700;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 10px;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(59,130,246,0.3);
        }

        .alert {
            padding: 12px 16px;
            border-radius: 16px;
            margin-bottom: 20px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-danger {
            background: #fee2e2;
            color: #991b1b;
            border-left: 4px solid #ef4444;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            border-left: 4px solid #22c55e;
        }

        .register-link {
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
        }

        .register-link a {
            color: #3b82f6;
            text-decoration: none;
            font-weight: 600;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        .back-link {
            display: inline-block;
            margin-top: 15px;
            color: #64748b;
            text-decoration: none;
            font-size: 13px;
        }

        .back-link:hover {
            color: #3b82f6;
        }
    </style>
</head>
<body>
<div class="login-card">
    <div class="login-icon">
        <i class="fas fa-users"></i>
    </div>
    <h2>Login Masyarakat</h2>
    <p class="login-subtitle">Laporkan banjir di sekitar Anda</p>
    
    <?php if($error): ?>
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-triangle"></i> <?= $error ?>
        </div>
    <?php endif; ?>
    
    <?php if(isset($_GET['msg'])): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i> <?= htmlspecialchars($_GET['msg']) ?>
        </div>
    <?php endif; ?>
    
    <form method="POST">
        <div class="form-group">
            <label><i class="fas fa-envelope"></i> Email</label>
            <input type="email" name="email" required placeholder="contoh@email.com">
        </div>
        <div class="form-group">
            <label><i class="fas fa-lock"></i> Password</label>
            <input type="password" name="password" required placeholder="Masukkan password">
        </div>
        <div class="form-group">
            <label><i class="fas fa-calculator"></i> Captcha: <?= $angka1 ?> + <?= $angka2 ?> = ?</label>
            <input type="number" name="captcha" required placeholder="Masukkan hasil penjumlahan">
        </div>
        <button type="submit" class="btn">
            <i class="fas fa-sign-in-alt"></i> Login
        </button>
    </form>
    
    <div class="register-link">
        <p>Belum punya akun? <a href="register.php">Daftar Sekarang</a></p>
    </div>
    
    <a href="../index.php" class="back-link">
        <i class="fas fa-arrow-left"></i> Kembali ke Beranda
    </a>
</div>
</body>
</html>