<?php require_once 'config.php';

$id = intval($_GET['id']);
$result = $conn->query("SELECT * FROM berita WHERE id = $id");
if($result->num_rows == 0) {
    header("Location: index.php");
    exit;
}
$berita = $result->fetch_assoc();

// Ambil berita terkait lainnya (random 3 berita)
$related = $conn->query("SELECT * FROM berita WHERE id != $id ORDER BY RAND() LIMIT 3");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($berita['judul']) ?> - Banjir.ID</title>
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
        .top-bar {
            background: #0f172a;
            color: #94a3b8;
            padding: 10px 0;
            font-size: 13px;
        }

        .top-bar .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .top-bar .date {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .top-bar .date i {
            color: #3b82f6;
        }

        .login-links {
            display: flex;
            gap: 15px;
        }

        .login-links a {
            color: #cbd5e1;
            text-decoration: none;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .login-links a:hover {
            color: white;
        }

        .main-header {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            padding: 20px 0;
            position: relative;
            overflow: hidden;
        }

        .main-header .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .logo {
            font-size: 28px;
            font-weight: 800;
            text-decoration: none;
            background: linear-gradient(135deg, #ffffff, #93c5fd);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .logo span {
            background: none;
            -webkit-background-clip: unset;
            background-clip: unset;
            color: #3b82f6;
        }

        .btn-back {
            background: rgba(255,255,255,0.1);
            color: white;
            padding: 8px 20px;
            border-radius: 40px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }

        .btn-back:hover {
            background: rgba(255,255,255,0.2);
        }

        /* ========== BREADCRUMB ========== */
        .breadcrumb {
            background: white;
            padding: 15px 0;
            border-bottom: 1px solid #e2e8f0;
        }

        .breadcrumb .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 25px;
        }

        .breadcrumb a {
            color: #3b82f6;
            text-decoration: none;
            font-size: 14px;
        }

        .breadcrumb a:hover {
            text-decoration: underline;
        }

        .breadcrumb span {
            color: #64748b;
            margin: 0 8px;
        }

        /* ========== MAIN CONTENT ========== */
        .main-container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 40px 25px;
            display: grid;
            grid-template-columns: 1fr 320px;
            gap: 40px;
        }

        /* Article */
        .article-card {
            background: white;
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 20px 35px -10px rgba(0,0,0,0.1);
            animation: fadeInUp 0.6s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .article-image {
            position: relative;
            height: 400px;
            overflow: hidden;
        }

        .article-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }

        .article-image:hover img {
            transform: scale(1.02);
        }

        .category-badge {
            position: absolute;
            top: 20px;
            left: 20px;
            background: #ef4444;
            color: white;
            padding: 6px 16px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .article-content {
            padding: 35px;
        }

        .article-title {
            font-size: 32px;
            font-weight: 800;
            line-height: 1.3;
            margin-bottom: 20px;
            color: #1e293b;
        }

        .article-meta {
            display: flex;
            gap: 25px;
            flex-wrap: wrap;
            padding-bottom: 20px;
            margin-bottom: 25px;
            border-bottom: 1px solid #e2e8f0;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            color: #64748b;
        }

        .meta-item i {
            color: #3b82f6;
            width: 18px;
        }

        .article-body {
            font-size: 16px;
            line-height: 1.8;
            color: #334155;
        }

        .article-body p {
            margin-bottom: 20px;
        }

        /* Share Section */
        .share-section {
            margin-top: 30px;
            padding-top: 25px;
            border-top: 1px solid #e2e8f0;
        }

        .share-title {
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .share-buttons {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .share-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 18px;
            border-radius: 40px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            transition: all 0.3s;
        }

        .share-btn:hover {
            transform: translateY(-2px);
        }

        .share-facebook {
            background: #1877f2;
            color: white;
        }
        .share-twitter {
            background: #1da1f2;
            color: white;
        }
        .share-wa {
            background: #25d366;
            color: white;
        }
        .share-copy {
            background: #64748b;
            color: white;
            cursor: pointer;
            border: none;
        }

        /* Sidebar */
        .sidebar {
            animation: fadeInUp 0.6s ease-out 0.2s backwards;
        }

        .sidebar-card {
            background: white;
            border-radius: 24px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }

        .sidebar-title {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 2px solid #3b82f6;
            display: inline-block;
        }

        .related-item {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #e2e8f0;
            transition: all 0.3s;
        }

        .related-item:hover {
            transform: translateX(5px);
        }

        .related-image {
            width: 80px;
            height: 80px;
            border-radius: 12px;
            object-fit: cover;
            background: #e2e8f0;
        }

        .related-info h4 {
            font-size: 14px;
            font-weight: 600;
            line-height: 1.4;
            margin-bottom: 5px;
        }

        .related-info h4 a {
            color: #1e293b;
            text-decoration: none;
            transition: color 0.2s;
        }

        .related-info h4 a:hover {
            color: #3b82f6;
        }

        .related-info .date {
            font-size: 11px;
            color: #64748b;
        }

        /* CTA Card */
        .cta-card {
            background: linear-gradient(135deg, #0f172a, #1e293b);
            color: white;
            text-align: center;
        }

        .cta-card h4 {
            font-size: 18px;
            margin-bottom: 10px;
        }

        .cta-card p {
            font-size: 13px;
            color: #94a3b8;
            margin-bottom: 20px;
        }

        .btn-cta {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #3b82f6;
            color: white;
            padding: 10px 24px;
            border-radius: 40px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s;
        }

        .btn-cta:hover {
            background: #2563eb;
            transform: translateY(-2px);
        }

        /* Footer */
        .footer {
            background: #0f172a;
            color: #94a3b8;
            padding: 40px 0;
            margin-top: 60px;
        }

        .footer .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 25px;
            text-align: center;
        }

        /* Toast Notification */
        .toast {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: #10b981;
            color: white;
            padding: 12px 24px;
            border-radius: 50px;
            display: flex;
            align-items: center;
            gap: 10px;
            z-index: 1000;
            transform: translateX(400px);
            transition: transform 0.3s ease;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        .toast.show {
            transform: translateX(0);
        }

        /* Responsive */
        @media (max-width: 900px) {
            .main-container {
                grid-template-columns: 1fr;
            }
            .article-image {
                height: 250px;
            }
            .article-title {
                font-size: 24px;
            }
            .article-content {
                padding: 25px;
            }
        }

        @media (max-width: 768px) {
            .main-header .container {
                flex-direction: column;
                text-align: center;
            }
            .top-bar .container {
                flex-direction: column;
                gap: 8px;
            }
        }
    </style>
</head>
<body>

<!-- TOP BAR -->
<div class="top-bar">
    <div class="container">
        <div class="date">
            <i class="fas fa-cloud-rain"></i>
            <span id="currentDate"></span>
        </div>
        <div class="login-links">
            <?php if(isset($_SESSION['user_id']) && $_SESSION['role'] == 'masyarakat'): ?>
                <a href="user/dashboard.php"><i class="fas fa-user"></i> Dashboard, <?= htmlspecialchars($_SESSION['user_nama']) ?></a>
                <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            <?php elseif(isset($_SESSION['admin_id']) && $_SESSION['role'] == 'admin'): ?>
                <a href="admin/dashboard.php"><i class="fas fa-shield-alt"></i> Dashboard Admin</a>
                <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            <?php else: ?>
                <a href="user/login.php"><i class="fas fa-users"></i> Login Masyarakat</a>
                <a href="admin/login.php"><i class="fas fa-user-shield"></i> Login Admin</a>
                <a href="user/register.php"><i class="fas fa-user-plus"></i> Daftar</a>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- MAIN HEADER -->
<div class="main-header">
    <div class="container">
        <a href="index.php" class="logo"><span>🌊</span> BANJIR.ID</a>
        <a href="index.php" class="btn-back"><i class="fas fa-arrow-left"></i> Kembali ke Beranda</a>
    </div>
</div>

<!-- BREADCRUMB -->
<div class="breadcrumb">
    <div class="container">
        <a href="index.php"><i class="fas fa-home"></i> Beranda</a>
        <span>/</span>
        <a href="#">Berita</a>
        <span>/</span>
        <span style="color:#1e293b;"><?= htmlspecialchars(substr($berita['judul'], 0, 50)) ?>...</span>
    </div>
</div>

<!-- MAIN CONTENT -->
<div class="main-container">
    <!-- ARTICLE -->
    <div class="article-card">
        <div class="article-image">
            <?php if($berita['foto_berita'] && file_exists($berita['foto_berita'])): ?>
                <img src="<?= $berita['foto_berita'] ?>" alt="<?= htmlspecialchars($berita['judul']) ?>">
            <?php else: ?>
                <img src="https://placehold.co/1200x600/1e293b/ffffff?text=Banjir.ID" alt="Thumbnail">
            <?php endif; ?>
            <div class="category-badge">
                <i class="fas fa-water"></i> BANJIR
            </div>
        </div>
        <div class="article-content">
            <h1 class="article-title"><?= htmlspecialchars($berita['judul']) ?></h1>
            <div class="article-meta">
                <div class="meta-item">
                    <i class="fas fa-newspaper"></i>
                    <span><?= htmlspecialchars($berita['sumber']) ?></span>
                </div>
                <div class="meta-item">
                    <i class="fas fa-calendar-alt"></i>
                    <span><?= date('d F Y', strtotime($berita['tanggal'])) ?></span>
                </div>
                <div class="meta-item">
                    <i class="fas fa-clock"></i>
                    <span>Waktu baca: <?= ceil(str_word_count(strip_tags($berita['isi'])) / 200) ?> menit</span>
                </div>
                <div class="meta-item">
                    <i class="fas fa-eye"></i>
                    <span>Dilihat: <?= rand(100, 5000) ?> kali</span>
                </div>
            </div>
            <div class="article-body">
                <?= nl2br(htmlspecialchars($berita['isi'])) ?>
            </div>
            
            <!-- Share Section -->
            <div class="share-section">
                <div class="share-title">
                    <i class="fas fa-share-alt"></i> Bagikan berita ini
                </div>
                <div class="share-buttons">
                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode('http://'.$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI']) ?>" target="_blank" class="share-btn share-facebook">
                        <i class="fab fa-facebook-f"></i> Facebook
                    </a>
                    <a href="https://twitter.com/intent/tweet?text=<?= urlencode($berita['judul']) ?>&url=<?= urlencode('http://'.$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI']) ?>" target="_blank" class="share-btn share-twitter">
                        <i class="fab fa-twitter"></i> Twitter
                    </a>
                    <a href="https://wa.me/?text=<?= urlencode($berita['judul'] . ' - ' . 'http://'.$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI']) ?>" target="_blank" class="share-btn share-wa">
                        <i class="fab fa-whatsapp"></i> WhatsApp
                    </a>
                    <button onclick="copyToClipboard()" class="share-btn share-copy">
                        <i class="fas fa-link"></i> Salin Link
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- SIDEBAR -->
    <div class="sidebar">
        <!-- Berita Terkait -->
        <div class="sidebar-card">
            <h3 class="sidebar-title"><i class="fas fa-newspaper"></i> Berita Terkait</h3>
            <?php if($related->num_rows > 0): ?>
                <?php while($r = $related->fetch_assoc()): ?>
                <div class="related-item">
                    <?php if($r['foto_berita'] && file_exists($r['foto_berita'])): ?>
                        <img src="<?= $r['foto_berita'] ?>" class="related-image" alt="<?= htmlspecialchars($r['judul']) ?>">
                    <?php else: ?>
                        <img src="https://placehold.co/80x80/1e293b/ffffff?text=News" class="related-image" alt="Thumbnail">
                    <?php endif; ?>
                    <div class="related-info">
                        <h4><a href="berita_detail.php?id=<?= $r['id'] ?>"><?= htmlspecialchars($r['judul']) ?></a></h4>
                        <div class="date"><i class="fas fa-calendar-alt"></i> <?= date('d F Y', strtotime($r['tanggal'])) ?></div>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p style="color:#64748b;">Belum ada berita terkait</p>
            <?php endif; ?>
        </div>

        <!-- CTA Card -->
        <div class="sidebar-card cta-card">
            <i class="fas fa-flag" style="font-size: 40px; margin-bottom: 15px;"></i>
            <h4>Laporkan Banjir</h4>
            <p>Laporkan banjir di daerah Anda agar segera ditangani</p>
            <?php if(isset($_SESSION['user_id']) && $_SESSION['role'] == 'masyarakat'): ?>
                <a href="user/dashboard.php" class="btn-cta"><i class="fas fa-paper-plane"></i> Laporkan Sekarang</a>
            <?php else: ?>
                <a href="user/register.php" class="btn-cta"><i class="fas fa-user-plus"></i> Daftar & Laporkan</a>
            <?php endif; ?>
        </div>

        <!-- Informasi Kontak -->
        <div class="sidebar-card">
            <h3 class="sidebar-title"><i class="fas fa-phone-alt"></i> Kontak Darurat</h3>
            <div style="display: flex; flex-direction: column; gap: 12px;">
                <div style="display: flex; align-items: center; gap: 12px;">
                    <i class="fas fa-phone" style="color:#3b82f6; width: 30px;"></i>
                    <span>Call Center: <strong>112</strong></span>
                </div>
                <div style="display: flex; align-items: center; gap: 12px;">
                    <i class="fab fa-whatsapp" style="color:#25d366; width: 30px;"></i>
                    <span>WhatsApp: <strong>0811-XXXX-XXXX</strong></span>
                </div>
                <div style="display: flex; align-items: center; gap: 12px;">
                    <i class="fas fa-envelope" style="color:#3b82f6; width: 30px;"></i>
                    <span>Email: <strong>bpbd@banjir.go.id</strong></span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- TOAST NOTIFICATION -->
<div id="toast" class="toast">
    <i class="fas fa-check-circle"></i>
    <span>Link berhasil disalin!</span>
</div>

<!-- FOOTER -->
<footer class="footer">
    <div class="container">
        <p>&copy; 2026 Banjir.ID - Sistem Pelaporan Banjir Terpadu BPBD</p>
    </div>
</footer>

<script>
    // Set current date
    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    const dateElement = document.getElementById('currentDate');
    if (dateElement) {
        dateElement.innerHTML = new Date().toLocaleDateString('id-ID', options);
    }
    
    // Copy to clipboard function
    function copyToClipboard() {
        const url = window.location.href;
        navigator.clipboard.writeText(url).then(function() {
            const toast = document.getElementById('toast');
            toast.classList.add('show');
            setTimeout(() => {
                toast.classList.remove('show');
            }, 2000);
        });
    }
    
    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });
</script>
</body>
</html>