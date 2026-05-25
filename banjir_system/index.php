<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Banjir.ID - Sistem Informasi & Pelaporan Banjir Terpadu</title>
    <link rel="stylesheet" href="style.css">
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
            background: #f8fafc;
            color: #1e293b;
        }

        /* ========== TOP BAR ========== */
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

        /* ========== DROPDOWN HAMBURGER MENU ========== */
        .menu-dropdown {
            position: relative;
            display: inline-block;
        }

        .hamburger-btn {
            background: rgba(255,255,255,0.1);
            border: none;
            padding: 8px 15px;
            border-radius: 40px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 16px;
            color: white;
            transition: all 0.3s;
        }

        .hamburger-btn:hover {
            background: rgba(255,255,255,0.2);
        }

        .hamburger-btn i {
            font-size: 18px;
        }

        .hamburger-btn span {
            font-size: 13px;
            font-weight: 500;
        }

        .dropdown-menu {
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

        .menu-dropdown.active .dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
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
            color: #3b82f6;
        }

        .dropdown-divider {
            height: 1px;
            background: #e2e8f0;
            margin: 8px 0;
        }

        .dropdown-header {
            padding: 12px 20px;
            border-bottom: 1px solid #e2e8f0;
        }

        .dropdown-header .menu-title {
            font-weight: 600;
            color: #1e293b;
            font-size: 13px;
        }

        .dropdown-header .menu-desc {
            font-size: 11px;
            color: #64748b;
            margin-top: 4px;
        }

        /* ========== MAIN HEADER ========== */
        .main-header {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            padding: 25px 0;
            position: relative;
            overflow: hidden;
        }

        .main-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(59,130,246,0.1) 0%, transparent 70%);
            animation: rotateSlow 20s linear infinite;
        }

        @keyframes rotateSlow {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .header-content {
            position: relative;
            z-index: 2;
            text-align: center;
        }

        .header-content h1 {
            font-size: 48px;
            font-weight: 800;
            background: linear-gradient(135deg, #ffffff, #93c5fd);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            letter-spacing: -1px;
        }

        .header-content h1 i {
            background: none;
            -webkit-background-clip: unset;
            background-clip: unset;
            color: #3b82f6;
        }

        .header-content p {
            color: #94a3b8;
            margin-top: 10px;
            font-size: 16px;
        }

        /* ========== NAVBAR ========== */
        .navbar {
            background: white;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .navbar .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 12px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 22px;
            font-weight: 800;
            color: #0f172a;
            text-decoration: none;
        }

        .logo span {
            color: #3b82f6;
        }

        .nav-links {
            display: flex;
            gap: 25px;
            list-style: none;
        }

        .nav-links a {
            text-decoration: none;
            color: #334155;
            font-weight: 500;
            transition: all 0.3s;
            position: relative;
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: #3b82f6;
            transition: width 0.3s;
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        .nav-links a:hover {
            color: #3b82f6;
        }

        .mobile-menu-btn {
            display: none;
            font-size: 24px;
            cursor: pointer;
        }

        /* ========== HERO CAROUSEL ========== */
        .hero-carousel {
            position: relative;
            height: 500px;
            overflow: hidden;
            margin-top: 0;
        }

        .carousel-slides {
            position: relative;
            height: 100%;
        }

        .carousel-slide {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            transition: opacity 0.8s ease-in-out;
            background-size: cover;
            background-position: center;
        }

        .carousel-slide.active {
            opacity: 1;
        }

        .carousel-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
            padding: 60px 30px 30px;
            color: white;
        }

        .carousel-overlay h2 {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .carousel-overlay p {
            font-size: 16px;
            opacity: 0.9;
        }

        .carousel-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(255,255,255,0.2);
            backdrop-filter: blur(10px);
            border: none;
            width: 45px;
            height: 45px;
            border-radius: 50%;
            cursor: pointer;
            color: white;
            font-size: 20px;
            transition: all 0.3s;
            z-index: 10;
        }

        .carousel-btn:hover {
            background: #3b82f6;
        }

        .carousel-btn.prev { left: 20px; }
        .carousel-btn.next { right: 20px; }

        .carousel-dots {
            position: absolute;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 10px;
            z-index: 10;
        }

        .carousel-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: rgba(255,255,255,0.5);
            cursor: pointer;
            transition: all 0.3s;
        }

        .carousel-dot.active {
            background: #3b82f6;
            width: 25px;
            border-radius: 5px;
        }

        /* ========== SECTION STYLES ========== */
        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 25px;
        }

        .section {
            padding: 60px 0;
        }

        .section-title {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 40px;
            position: relative;
            display: inline-block;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 60px;
            height: 3px;
            background: #3b82f6;
            border-radius: 3px;
        }

        /* Berita Grid */
        .berita-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(360px, 1fr));
            gap: 30px;
        }

        .berita-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .berita-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 25px 40px rgba(0,0,0,0.12);
        }

        .card-image {
            height: 220px;
            overflow: hidden;
            position: relative;
        }

        .card-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }

        .berita-card:hover .card-image img {
            transform: scale(1.05);
        }

        .card-category {
            position: absolute;
            top: 15px;
            left: 15px;
            background: #ef4444;
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .card-content {
            padding: 22px;
        }

        .card-content h3 {
            font-size: 18px;
            font-weight: 700;
            line-height: 1.4;
            margin-bottom: 12px;
        }

        .card-content h3 a {
            color: #1e293b;
            text-decoration: none;
            transition: color 0.2s;
        }

        .card-content h3 a:hover {
            color: #3b82f6;
        }

        .card-excerpt {
            color: #64748b;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 15px;
        }

        .card-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 12px;
            color: #94a3b8;
        }

        .read-more {
            color: #3b82f6;
            text-decoration: none;
            font-weight: 600;
            font-size: 13px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        /* CTA Section */
        .cta-section {
            background: linear-gradient(135deg, #0f172a, #1e293b);
            color: white;
            text-align: center;
            padding: 60px 0;
            border-radius: 30px;
            margin: 40px 25px;
        }

        .cta-section h2 {
            font-size: 32px;
            margin-bottom: 15px;
        }

        .cta-section .btn-cta {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: #3b82f6;
            color: white;
            padding: 14px 32px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            margin-top: 20px;
            transition: all 0.3s;
        }

        .cta-section .btn-cta:hover {
            background: #2563eb;
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(59,130,246,0.3);
        }

        /* Footer */
        .footer {
            background: #0f172a;
            color: #94a3b8;
            padding: 40px 0;
            margin-top: 60px;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
        }

        .footer h4 {
            color: white;
            margin-bottom: 15px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .mobile-menu-btn { display: block; }
            .nav-links {
                display: none;
                position: absolute;
                top: 60px;
                left: 0;
                right: 0;
                background: white;
                flex-direction: column;
                padding: 20px;
                text-align: center;
                box-shadow: 0 10px 20px rgba(0,0,0,0.1);
            }
            .nav-links.active { display: flex; }
            .hero-carousel { height: 350px; }
            .carousel-overlay h2 { font-size: 22px; }
            .berita-grid { grid-template-columns: 1fr; }
            .header-content h1 { font-size: 32px; }
            .top-bar .container {
                flex-direction: column;
                gap: 10px;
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
        
        <!-- DROPDOWN HAMBURGER MENU -->
        <div class="menu-dropdown" id="menuDropdown">
            <button class="hamburger-btn" onclick="toggleMenuDropdown()">
                <i class="fas fa-bars"></i>
                <span>Menu</span>
                <i class="fas fa-chevron-down"></i>
            </button>
            <div class="dropdown-menu">
                <div class="dropdown-header">
                    <div class="menu-title">
                        <i class="fas fa-water" style="color:#3b82f6;"></i> Banjir.ID
                    </div>
                    <div class="menu-desc">Sistem Pelaporan Banjir</div>
                </div>
                
                <?php if(isset($_SESSION['user_id']) && $_SESSION['role'] == 'masyarakat'): ?>
                    <!-- Menu untuk User yang sudah Login -->
                    <a href="user/dashboard.php" class="dropdown-item">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                    <a href="user/profil.php" class="dropdown-item">
                        <i class="fas fa-user-circle"></i> Profil Saya
                    </a>
                    <a href="user/laporan.php" class="dropdown-item">
                        <i class="fas fa-flag"></i> Laporkan Banjir
                    </a>
                    <div class="dropdown-divider"></div>
                    <a href="logout.php" class="dropdown-item">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                    
                <?php elseif(isset($_SESSION['admin_id']) && $_SESSION['role'] == 'admin'): ?>
                    <!-- Menu untuk Admin yang sudah Login -->
                    <a href="admin/dashboard.php" class="dropdown-item">
                        <i class="fas fa-shield-alt"></i> Dashboard Admin
                    </a>
                    <a href="admin/tambah_berita.php" class="dropdown-item">
                        <i class="fas fa-newspaper"></i> Kelola Berita
                    </a>
                    <div class="dropdown-divider"></div>
                    <a href="logout.php" class="dropdown-item">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                    
                <?php else: ?>
                    <!-- Menu untuk Pengunjung / Belum Login -->
                    <a href="user/login.php" class="dropdown-item">
                        <i class="fas fa-users"></i> Login Masyarakat
                    </a>
                    <a href="admin/login.php" class="dropdown-item">
                        <i class="fas fa-user-shield"></i> Login Admin
                    </a>
                    <a href="user/register.php" class="dropdown-item">
                        <i class="fas fa-user-plus"></i> Daftar Akun
                    </a>
                    <div class="dropdown-divider"></div>
                    <a href="user/laporan.php" class="dropdown-item">
                        <i class="fas fa-flag" style="color:#ef4444;"></i> Laporkan Banjir
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- MAIN HEADER -->
<div class="main-header">
    <div class="container header-content">
        <h1><i class="fas fa-water"></i> BANJIR.ID</h1>
        <p>Sistem Informasi & Pelaporan Daerah Terdampak Banjir - BPBD</p>
    </div>
</div>

<!-- NAVBAR -->
<nav class="navbar">
    <div class="container">
        <a href="index.php" class="logo"><span>🌊</span> Banjir<span>.ID</span></a>
        <div class="mobile-menu-btn" onclick="toggleMobileMenu()">
            <i class="fas fa-bars"></i>
        </div>
        <ul class="nav-links" id="navLinks">
            <li><a href="index.php"><i class="fas fa-home"></i> Beranda</a></li>
            <li><a href="#berita-terkini"><i class="fas fa-newspaper"></i> Berita</a></li>
            <li><a href="#tentang"><i class="fas fa-info-circle"></i> Tentang</a></li>
            <li><a href="#kontak"><i class="fas fa-envelope"></i> Kontak</a></li>
            <?php if(!isset($_SESSION['user_id']) && !isset($_SESSION['admin_id'])): ?>
                <li><a href="user/laporan.php"><i class="fas fa-flag"></i> Laporkan Banjir</a></li>
            <?php endif; ?>
        </ul>
    </div>
</nav>

<!-- HERO CAROUSEL -->
<div class="hero-carousel" id="heroCarousel">
    <div class="carousel-slides" id="carouselSlides">
        <?php
        $carousel_items = [
            ['image' => 'https://images.unsplash.com/photo-1547683905-f686c993aae5?w=1200&h=500&fit=crop', 'title' => 'Siaga Banjir 2026', 'desc' => 'BPBD siaga 24 jam untuk penanganan banjir di seluruh wilayah'],
            ['image' => 'https://images.unsplash.com/photo-1519699047748-de8e457a634e?w=1200&h=500&fit=crop', 'title' => 'Laporkan Banjir di Sekitar Anda', 'desc' => 'Gunakan sistem pelaporan online kami untuk melaporkan banjir dengan cepat'],
            ['image' => 'https://images.unsplash.com/photo-1517649763962-0c623066013b?w=1200&h=500&fit=crop', 'title' => 'Bantuan Logistik', 'desc' => 'Bantuan logistik telah disalurkan ke daerah terdampak banjir']
        ];
        
        foreach($carousel_items as $index => $item):
        ?>
        <div class="carousel-slide <?= $index === 0 ? 'active' : '' ?>" style="background-image: url('<?= $item['image'] ?>')">
            <div class="carousel-overlay">
                <h2><?= $item['title'] ?></h2>
                <p><?= $item['desc'] ?></p>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <button class="carousel-btn prev" onclick="changeSlide(-1)">❮</button>
    <button class="carousel-btn next" onclick="changeSlide(1)">❯</button>
    <div class="carousel-dots" id="carouselDots"></div>
</div>

<!-- BERITA TERKINI SECTION -->
<section id="berita-terkini" class="section">
    <div class="container">
        <h2 class="section-title">📰 Berita & Informasi Terkini</h2>
        <div class="berita-grid">
            <?php
            $result = $conn->query("SELECT * FROM berita ORDER BY tanggal DESC, id DESC LIMIT 6");
            if($result->num_rows > 0):
                while($berita = $result->fetch_assoc()):
            ?>
            <div class="berita-card">
                <div class="card-image">
                    <?php if($berita['foto_berita'] && file_exists($berita['foto_berita'])): ?>
                        <img src="<?= $berita['foto_berita'] ?>" alt="<?= htmlspecialchars($berita['judul']) ?>">
                    <?php else: ?>
                        <img src="https://placehold.co/600x400/1e293b/ffffff?text=Banjir.ID" alt="Thumbnail">
                    <?php endif; ?>
                    <div class="card-category"><?= htmlspecialchars($berita['sumber']) ?></div>
                </div>
                <div class="card-content">
                    <h3><a href="berita_detail.php?id=<?= $berita['id'] ?>"><?= htmlspecialchars($berita['judul']) ?></a></h3>
                    <div class="card-excerpt"><?= substr(strip_tags($berita['isi']), 0, 100) ?>...</div>
                    <div class="card-meta">
                        <span><i class="far fa-calendar-alt"></i> <?= date('d F Y', strtotime($berita['tanggal'])) ?></span>
                        <a href="berita_detail.php?id=<?= $berita['id'] ?>" class="read-more">Baca selengkapnya <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
            <?php 
                endwhile;
            else:
                echo "<p>Belum ada berita.</p>";
            endif;
            ?>
        </div>
    </div>
</section>

<!-- CTA SECTION -->
<section id="tentang" class="cta-section">
    <div class="container">
        <h2>🚨 Darurat Banjir? Laporkan Sekarang!</h2>
        <p>Laporkan banjir di daerah Anda agar segera mendapatkan penanganan dari tim BPBD</p>
        <?php if(isset($_SESSION['user_id']) && $_SESSION['role'] == 'masyarakat'): ?>
            <a href="user/dashboard.php" class="btn-cta"><i class="fas fa-paper-plane"></i> Laporkan Banjir</a>
        <?php else: ?>
            <a href="user/register.php" class="btn-cta"><i class="fas fa-user-plus"></i> Daftar & Laporkan Banjir</a>
        <?php endif; ?>
    </div>
</section>

<!-- FOOTER -->
<footer id="kontak" class="footer">
    <div class="container">
        <div class="footer-content">
            <div>
                <h4><i class="fas fa-water"></i> Banjir.ID</h4>
                <p>Sistem Informasi & Pelaporan Daerah Terdampak Banjir terintegrasi dengan BPBD.</p>
            </div>
            <div>
                <h4>Kontak Darurat</h4>
                <p><i class="fas fa-phone"></i> Call Center: 112</p>
                <p><i class="fab fa-whatsapp"></i> WhatsApp: 0811-XXXX-XXXX</p>
                <p><i class="fas fa-envelope"></i> Email: bpbd@banjir.go.id</p>
            </div>
            <div>
                <h4>Ikuti Kami</h4>
                <p><i class="fab fa-facebook"></i> Facebook: @bpbd.banjir</p>
                <p><i class="fab fa-instagram"></i> Instagram: @bpbd.banjir</p>
                <p><i class="fab fa-twitter"></i> Twitter: @bpbd_banjir</p>
            </div>
        </div>
        <hr style="margin: 30px 0 20px; border-color: #334155;">
        <p style="text-align: center;">&copy; 2026 Banjir.ID - Sistem Pelaporan Banjir Terpadu BPBD</p>
    </div>
</footer>

<script>
    // Set current date
    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    document.getElementById('currentDate').innerHTML = new Date().toLocaleDateString('id-ID', options);

    // Toggle Dropdown Menu
    function toggleMenuDropdown() {
        document.getElementById('menuDropdown').classList.toggle('active');
    }
    
    // Close dropdown when clicking outside
    document.addEventListener('click', function(event) {
        const menuDropdown = document.getElementById('menuDropdown');
        if (menuDropdown && !menuDropdown.contains(event.target)) {
            menuDropdown.classList.remove('active');
        }
    });
    
    // Mobile menu toggle
    function toggleMobileMenu() {
        document.getElementById('navLinks').classList.toggle('active');
    }

    // Carousel functionality
    let currentSlide = 0;
    const slides = document.querySelectorAll('.carousel-slide');
    const dotsContainer = document.getElementById('carouselDots');
    
    // Create dots
    if (slides.length > 0 && dotsContainer) {
        slides.forEach((_, index) => {
            const dot = document.createElement('div');
            dot.classList.add('carousel-dot');
            if(index === 0) dot.classList.add('active');
            dot.onclick = () => goToSlide(index);
            dotsContainer.appendChild(dot);
        });
    }
    
    function updateSlides() {
        slides.forEach((slide, index) => {
            slide.classList.toggle('active', index === currentSlide);
        });
        const dots = document.querySelectorAll('.carousel-dot');
        dots.forEach((dot, index) => {
            dot.classList.toggle('active', index === currentSlide);
        });
    }
    
    function changeSlide(direction) {
        currentSlide = (currentSlide + direction + slides.length) % slides.length;
        updateSlides();
    }
    
    function goToSlide(index) {
        currentSlide = index;
        updateSlides();
    }
    
    // Auto slide every 5 seconds
    if (slides.length > 0) {
        setInterval(() => {
            changeSlide(1);
        }, 5000);
    }
</script>
</body>
</html>