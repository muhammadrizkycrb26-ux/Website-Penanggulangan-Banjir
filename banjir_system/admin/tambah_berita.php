<?php
require_once '../config.php';

// Cek apakah admin sudah login
if(!isset($_SESSION['admin_id']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit;
}

// Proses hapus berita
if(isset($_GET['hapus'])){
    $id = intval($_GET['hapus']);
    // Ambil foto berita untuk dihapus
    $foto = $conn->query("SELECT foto_berita FROM berita WHERE id = $id")->fetch_assoc();
    if($foto && $foto['foto_berita'] && file_exists('../' . $foto['foto_berita'])){
        unlink('../' . $foto['foto_berita']);
    }
    $conn->query("DELETE FROM berita WHERE id = $id");
    header("Location: dashboard.php?msg=Berita berhasil dihapus");
    exit;
}

// Proses tambah berita
$error = "";
$success = "";

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['tambah_berita'])){
    $judul = $conn->real_escape_string($_POST['judul']);
    $isi = $conn->real_escape_string($_POST['isi']);
    $sumber = $conn->real_escape_string($_POST['sumber']);
    $tanggal = date('Y-m-d');
    
    // Upload foto jika ada
    $foto = '';
    if(isset($_FILES['foto']) && $_FILES['foto']['error'] == 0){
        $target_dir = "../uploads/";
        if(!is_dir($target_dir)){
            mkdir($target_dir, 0777, true);
        }
        $file_extension = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        
        if(!in_array($file_extension, $allowed)){
            $error = "Format foto tidak diizinkan. Gunakan JPG, PNG, GIF, atau WEBP.";
        } else {
            $filename = 'berita_' . time() . '_' . uniqid() . '.' . $file_extension;
            $target_file = $target_dir . $filename;
            
            if(move_uploaded_file($_FILES['foto']['tmp_name'], $target_file)){
                $foto = 'uploads/' . $filename;
            } else {
                $error = "Gagal mengupload foto.";
            }
        }
    }
    
    if(empty($error)){
        $query = "INSERT INTO berita (judul, isi, foto_berita, sumber, tanggal) 
                  VALUES ('$judul', '$isi', '$foto', '$sumber', '$tanggal')";
        
        if($conn->query($query)){
            $success = "Berita berhasil dipublikasikan!";
            // Reset form
            $judul = $isi = $sumber = '';
        } else {
            $error = "Gagal menyimpan berita: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Berita - Admin BPBD</title>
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
            max-width: 1200px;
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
        }

        .btn-back {
            background: rgba(255,255,255,0.1);
            color: white;
            padding: 10px 20px;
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
            padding: 10px 20px;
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

        /* ========== FORM CARD ========== */
        .form-card {
            background: white;
            border-radius: 32px;
            box-shadow: 0 25px 50px -12px rgba(0,0,0,0.15);
            overflow: hidden;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .form-card:hover {
            box-shadow: 0 35px 60px -15px rgba(0,0,0,0.2);
        }

        /* Card Header */
        .card-header {
            background: linear-gradient(135deg, #0f172a, #1e293b);
            padding: 30px;
            text-align: center;
            position: relative;
        }

        .card-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(59,130,246,0.1) 0%, transparent 70%);
            animation: rotate 20s linear infinite;
        }

        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .icon-wrapper {
            position: relative;
            z-index: 1;
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            box-shadow: 0 10px 25px -5px rgba(59,130,246,0.4);
        }

        .icon-wrapper i {
            font-size: 32px;
            color: white;
        }

        .card-header h2 {
            font-size: 26px;
            font-weight: 700;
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
            background: #fef2f2;
            color: #dc2626;
            border-left: 4px solid #ef4444;
        }

        /* Form Group */
        .form-group {
            margin-bottom: 28px;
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
            width: 20px;
        }

        .form-group label .required {
            color: #ef4444;
        }

        .input-group {
            position: relative;
        }

        .input-group input,
        .input-group textarea,
        .input-group select {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid #e2e8f0;
            border-radius: 16px;
            font-size: 15px;
            font-family: 'Inter', sans-serif;
            transition: all 0.3s;
            background: #f8fafc;
        }

        .input-group input:focus,
        .input-group textarea:focus,
        .input-group select:focus {
            outline: none;
            border-color: #3b82f6;
            background: white;
            box-shadow: 0 0 0 3px rgba(59,130,246,0.1);
        }

        .input-group textarea {
            resize: vertical;
            min-height: 150px;
        }

        /* Character Counter */
        .char-counter {
            text-align: right;
            font-size: 12px;
            color: #64748b;
            margin-top: 6px;
        }

        /* File Upload Area */
        .file-upload-area {
            border: 2px dashed #e2e8f0;
            border-radius: 20px;
            padding: 30px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            background: #f8fafc;
        }

        .file-upload-area:hover {
            border-color: #3b82f6;
            background: #eff6ff;
        }

        .file-upload-area.dragover {
            border-color: #3b82f6;
            background: #eff6ff;
        }

        .upload-icon {
            font-size: 48px;
            color: #3b82f6;
            margin-bottom: 15px;
        }

        .upload-text {
            font-size: 14px;
            color: #64748b;
        }

        .upload-text .browse {
            color: #3b82f6;
            font-weight: 600;
            cursor: pointer;
        }

        .file-name {
            margin-top: 15px;
            font-size: 13px;
            color: #16a34a;
            display: none;
        }

        .file-name i {
            margin-right: 5px;
        }

        .form-hint {
            font-size: 12px;
            color: #64748b;
            margin-top: 8px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        /* Image Preview */
        .image-preview {
            margin-top: 15px;
            display: none;
        }

        .image-preview img {
            max-width: 100%;
            max-height: 200px;
            border-radius: 16px;
            object-fit: cover;
        }

        .remove-image {
            background: #ef4444;
            color: white;
            border: none;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            cursor: pointer;
            margin-top: 8px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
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
            margin-top: 10px;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(59,130,246,0.4);
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        /* Preview Card */
        .preview-card {
            background: #f8fafc;
            border-radius: 20px;
            padding: 20px;
            margin-top: 30px;
            border: 1px solid #e2e8f0;
        }

        .preview-card h4 {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .preview-content {
            background: white;
            border-radius: 16px;
            padding: 20px;
            border: 1px solid #e2e8f0;
        }

        .preview-title {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 10px;
            color: #1e293b;
        }

        .preview-meta {
            font-size: 12px;
            color: #64748b;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #e2e8f0;
        }

        .preview-body {
            font-size: 14px;
            line-height: 1.6;
            color: #475569;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .admin-header .container {
                flex-direction: column;
                text-align: center;
            }
            .card-body {
                padding: 25px;
            }
            .file-upload-area {
                padding: 20px;
            }
        }
    </style>
</head>
<body>

<!-- HEADER -->
<div class="admin-header">
    <div class="container">
        <div class="header-title">
            <h1><i class="fas fa-newspaper"></i> Kelola Berita</h1>
            <p>Buat dan publikasikan berita terkait banjir</p>
        </div>
        <div class="header-actions">
            <a href="dashboard.php" class="btn-back">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            <a href="logout.php" class="btn-logout">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </div>
</div>

<div class="main-container">
    <div class="form-card">
        <div class="card-header">
            <div class="icon-wrapper">
                <i class="fas fa-pen-fancy"></i>
            </div>
            <h2>Tambah Berita Baru</h2>
            <p>Isi formulir di bawah ini untuk mempublikasikan berita</p>
        </div>
        
        <div class="card-body">
            <?php if($error): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle"></i> <?= $error ?>
                </div>
            <?php endif; ?>
            
            <?php if($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?= $success ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" enctype="multipart/form-data" id="beritaForm">
                <!-- Judul Berita -->
                <div class="form-group">
                    <label><i class="fas fa-heading"></i> Judul Berita <span class="required">*</span></label>
                    <div class="input-group">
                        <input type="text" name="judul" id="judul" required placeholder="Contoh: Banjir melanda 3 kecamatan di Kabupaten Bekasi" onkeyup="updatePreview()">
                    </div>
                    <div class="char-counter">
                        <span id="judulCount">0</span>/100 karakter
                    </div>
                </div>
                
                <!-- Isi Berita -->
                <div class="form-group">
                    <label><i class="fas fa-align-left"></i> Isi Berita <span class="required">*</span></label>
                    <div class="input-group">
                        <textarea name="isi" id="isi" required placeholder="Tuliskan isi berita lengkap di sini..." onkeyup="updatePreview()"></textarea>
                    </div>
                    <div class="char-counter">
                        <span id="isiCount">0</span> karakter
                    </div>
                </div>
                
                <!-- Sumber -->
                <div class="form-group">
                    <label><i class="fas fa-source"></i> Sumber</label>
                    <div class="input-group">
                        <input type="text" name="sumber" id="sumber" value="BPBD" placeholder="Contoh: ANTARA News, BPBD, Kabarin.com" onkeyup="updatePreview()">
                    </div>
                </div>
                
                <!-- Upload Foto -->
                <div class="form-group">
                    <label><i class="fas fa-image"></i> Foto (Opsional)</label>
                    <div class="file-upload-area" id="fileUploadArea">
                        <div class="upload-icon">
                            <i class="fas fa-cloud-upload-alt"></i>
                        </div>
                        <div class="upload-text">
                            <span class="browse">Klik untuk pilih file</span> atau drag and drop
                        </div>
                        <div class="form-hint">
                            <i class="fas fa-info-circle"></i> Format: JPG, PNG, GIF, WEBP. Maksimal 2MB
                        </div>
                        <input type="file" name="foto" id="fotoInput" accept="image/*" style="display: none;">
                        <div class="file-name" id="fileName">
                            <i class="fas fa-check-circle"></i> <span id="fileNameText"></span>
                        </div>
                        <div class="image-preview" id="imagePreview">
                            <img id="previewImg" src="#" alt="Preview">
                            <button type="button" class="remove-image" onclick="removeImage()">
                                <i class="fas fa-trash-alt"></i> Hapus Foto
                            </button>
                        </div>
                    </div>
                </div>
                
                <button type="submit" name="tambah_berita" class="btn-submit">
                    <i class="fas fa-paper-plane"></i> Publikasikan Berita
                </button>
            </form>
            
            <!-- Preview Berita -->
            <div class="preview-card">
                <h4><i class="fas fa-eye"></i> Preview Berita</h4>
                <div class="preview-content">
                    <div class="preview-title" id="previewTitle">Judul Berita akan tampil di sini</div>
                    <div class="preview-meta">
                        <i class="fas fa-newspaper"></i> <span id="previewSumber">BPBD</span> | 
                        <i class="fas fa-calendar-alt"></i> <?= date('d F Y') ?>
                    </div>
                    <div class="preview-body" id="previewBody">
                        Isi berita akan tampil di sini...
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Update character counter
    const judulInput = document.getElementById('judul');
    const isiInput = document.getElementById('isi');
    const judulCount = document.getElementById('judulCount');
    const isiCount = document.getElementById('isiCount');
    
    judulInput.addEventListener('input', function() {
        judulCount.textContent = this.value.length;
    });
    
    isiInput.addEventListener('input', function() {
        isiCount.textContent = this.value.length;
    });
    
    // Update preview
    function updatePreview() {
        const judul = document.getElementById('judul').value;
        const isi = document.getElementById('isi').value;
        const sumber = document.getElementById('sumber').value;
        
        document.getElementById('previewTitle').textContent = judul || 'Judul Berita akan tampil di sini';
        document.getElementById('previewBody').textContent = isi || 'Isi berita akan tampil di sini...';
        document.getElementById('previewSumber').textContent = sumber || 'BPBD';
    }
    
    // File upload handling
    const fileUploadArea = document.getElementById('fileUploadArea');
    const fotoInput = document.getElementById('fotoInput');
    const fileName = document.getElementById('fileName');
    const fileNameText = document.getElementById('fileNameText');
    const imagePreview = document.getElementById('imagePreview');
    const previewImg = document.getElementById('previewImg');
    
    fileUploadArea.addEventListener('click', () => {
        fotoInput.click();
    });
    
    // Drag and drop
    fileUploadArea.addEventListener('dragover', (e) => {
        e.preventDefault();
        fileUploadArea.classList.add('dragover');
    });
    
    fileUploadArea.addEventListener('dragleave', () => {
        fileUploadArea.classList.remove('dragover');
    });
    
    fileUploadArea.addEventListener('drop', (e) => {
        e.preventDefault();
        fileUploadArea.classList.remove('dragover');
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            fotoInput.files = files;
            handleFileSelect(files[0]);
        }
    });
    
    fotoInput.addEventListener('change', (e) => {
        if (e.target.files.length > 0) {
            handleFileSelect(e.target.files[0]);
        }
    });
    
    function handleFileSelect(file) {
        const validTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
        if (validTypes.includes(file.type)) {
            fileNameText.textContent = file.name;
            fileName.style.display = 'block';
            
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImg.src = e.target.result;
                imagePreview.style.display = 'block';
                fileUploadArea.style.borderColor = '#22c55e';
            };
            reader.readAsDataURL(file);
        } else {
            alert('Format file tidak valid! Gunakan JPG, PNG, GIF, atau WEBP.');
            fotoInput.value = '';
        }
    }
    
    function removeImage() {
        fotoInput.value = '';
        fileName.style.display = 'none';
        imagePreview.style.display = 'none';
        previewImg.src = '#';
        fileUploadArea.style.borderColor = '#e2e8f0';
    }
    
    // Initialize counters
    judulCount.textContent = judulInput.value.length;
    isiCount.textContent = isiInput.value.length;
</script>
</body>
</html>