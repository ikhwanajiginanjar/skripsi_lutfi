<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($artikel['judul']) ?> - TK Diponegoro 132 Ledug</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background-color: #f8f9fa;
        }
        .hero-artikel {
            background: linear-gradient(135deg, #2e7d32 0%, #1b5e20 100%);
            color: white;
            padding: 60px 0;
            text-align: center;
        }
        .hero-artikel h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 15px;
        }
        .artikel-gambar {
            width: 100%;
            max-height: 400px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .artikel-meta {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
            flex-wrap: wrap;
            font-size: 0.95rem;
            color: #666;
        }
        .artikel-meta span {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .artikel-konten {
            font-size: 1.1rem;
            line-height: 1.8;
            color: #333;
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin: 30px 0;
        }
        .artikel-konten p {
            margin-bottom: 20px;
        }
        .artikel-konten h2,
        .artikel-konten h3 {
            color: #1b5e20;
            margin-top: 30px;
            margin-bottom: 15px;
            font-weight: 600;
        }
        .artikel-konten ol,
        .artikel-konten ul {
            margin-left: 20px;
            margin-bottom: 20px;
        }
        .artikel-konten li {
            margin-bottom: 10px;
        }
        .badge-kategori {
            background-color: #2e7d32;
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
        }
        .artikel-terkait {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin: 40px 0;
        }
        .artikel-terkait h3 {
            color: #1b5e20;
            margin-bottom: 30px;
            font-weight: 600;
        }
        .card-artikel {
            border: none;
            border-radius: 10px;
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .card-artikel:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        .card-artikel-img {
            height: 200px;
            object-fit: cover;
            background-color: #e0e0e0;
        }
        .card-artikel-body {
            padding: 20px;
        }
        .card-artikel-title {
            font-weight: 600;
            color: #333;
            margin-bottom: 10px;
            font-size: 1rem;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .card-artikel-text {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 15px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .btn-baca {
            background-color: #2e7d32;
            color: white;
            text-decoration: none;
            display: inline-block;
            padding: 8px 15px;
            border-radius: 5px;
            font-weight: 600;
            transition: background-color 0.3s ease;
        }
        .btn-baca:hover {
            background-color: #1b5e20;
            color: white;
        }
        .footer {
            background-color: #1b5e20;
            color: rgba(255, 255, 255, 0.8);
        }
        .no-artikel {
            text-align: center;
            padding: 40px;
            color: #999;
        }
    </style>
</head>
<body>

    <!-- NAVBAR USER -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-success sticky-top shadow-sm py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center fw-bold" href="<?= base_url('/home') ?>">
                <img src="<?= base_url('assets/logo.jpeg') ?>" alt="Logo" class="rounded-circle me-2 border border-2 border-white" style="width: 40px; height: 40px; object-fit: cover;">
                TK DIPONEGORO 132 LEDUG
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto fw-semibold">
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('/home') ?>">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('/visimisi') ?>">Visi Misi</a></li>
                    <li class="nav-item"><a class="nav-link active" href="<?= base_url('/edukasi') ?>">Edukasi</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('/ppdb') ?>">PPDB</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- HERO ARTIKEL -->
    <section class="hero-artikel">
        <div class="container py-5">
            <div class="row align-items-center justify-content-center">
                <div class="col-lg-10 col-xl-9">
                    <span class="badge-kategori mb-3"><?= esc($artikel['kategori']) ?></span>
                    <h1 class="mb-3"><?= esc($artikel['judul']) ?></h1>
                    <div class="artikel-meta justify-content-center">
                        <span><i class="fa-solid fa-calendar me-1"></i> <?= date('d M Y', strtotime($artikel['created_at'])) ?></span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- KONTEN ARTIKEL -->
    <main class="container my-5 py-3">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-xl-9">
                
                <!-- GAMBAR -->
                <?php if ($artikel['gambar']): ?>
                    <img src="<?= base_url($artikel['gambar']) ?>" alt="<?= esc($artikel['judul']) ?>" class="artikel-gambar">
                <?php endif; ?>

                <!-- KONTEN -->
                <div class="artikel-konten">
                    <?= $artikel['konten'] ?>
                </div>

                <!-- TOMBOL KEMBALI -->
                <div class="mb-5">
                    <a href="<?= base_url('/edukasi') ?>" class="btn btn-secondary">
                        <i class="fa-solid fa-arrow-left me-2"></i> Kembali ke Edukasi
                    </a>
                </div>

                <!-- ARTIKEL TERKAIT -->
                <?php if (!empty($artikel_terkait)): ?>
                    <div class="artikel-terkait">
                        <h3><i class="fa-solid fa-link me-2"></i> Artikel Terkait</h3>
                        <div class="row g-4">
                            <?php foreach ($artikel_terkait as $terkait): ?>
                                <div class="col-md-6 col-lg-4">
                                    <a href="<?= base_url('/artikel/' . $terkait['slug']) ?>" class="text-decoration-none">
                                        <div class="card-artikel h-100">
                                            <?php if ($terkait['gambar']): ?>
                                                <img src="<?= base_url($terkait['gambar']) ?>" alt="<?= esc($terkait['judul']) ?>" class="card-artikel-img">
                                            <?php else: ?>
                                                <div class="card-artikel-img d-flex align-items-center justify-content-center">
                                                    <i class="fa-solid fa-image" style="font-size: 48px; color: #ccc;"></i>
                                                </div>
                                            <?php endif; ?>
                                            <div class="card-artikel-body">
                                                <p class="card-artikel-title"><?= esc($terkait['judul']) ?></p>
                                                <span class="badge-kategori" style="font-size: 0.75rem; padding: 4px 8px;"><?= esc($terkait['kategori']) ?></span>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </main>

    <!-- FOOTER -->
    <footer class="footer py-5 mt-5">
        <div class="container text-center">
            <img src="<?= base_url('assets/logo.jpeg') ?>" alt="Logo" class="rounded-circle mb-3 border border-2 border-white-50" style="width: 60px; height: 60px; object-fit: cover;">
            <h5 class="fw-bold text-white mb-2">TK DIPONEGORO 132 LEDUG</h5>
            <p class="small text-white-50 mb-0">&copy; 2026 TK Diponegoro 132 Ledug. Hak Cipta Dilindungi Undang-Undang.</p>
        </div>
    </footer>

    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
