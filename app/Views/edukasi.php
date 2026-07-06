<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edukasi Orang Tua - TK Diponegoro 132 Ledug</title>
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
        .header-banner {
            background: linear-gradient(135deg, #1b5e20 0%, #4caf50 100%);
            color: white;
            padding: 60px 0;
            border-radius: 0 0 30px 30px;
        }
        .content-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            background: white;
            transition: all 0.3s ease;
        }
        .content-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(46, 125, 50, 0.1);
        }
        .icon-box {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background-color: #e8f5e9;
            color: #2e7d32;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            flex-shrink: 0;
        }
        .card-artikel {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            height: 100%;
        }
        .card-artikel:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 25px rgba(46, 125, 50, 0.15);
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
            font-weight: 700;
            color: #1b5e20;
            margin-bottom: 10px;
            font-size: 1.05rem;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .card-artikel-kategori {
            background-color: #e8f5e9;
            color: #2e7d32;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            display: inline-block;
            margin-bottom: 10px;
        }
        .card-artikel-text {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 15px;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            line-height: 1.5;
        }
        .btn-baca {
            background-color: #2e7d32;
            color: white;
            text-decoration: none;
            display: inline-block;
            padding: 8px 16px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.9rem;
            transition: background-color 0.3s ease;
        }
        .btn-baca:hover {
            background-color: #1b5e20;
            color: white;
        }
        .section-title {
            position: relative;
            display: inline-block;
            font-weight: 700;
            color: #1b5e20;
            margin-bottom: 30px;
        }
        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 60px;
            height: 4px;
            background-color: #2e7d32;
            border-radius: 2px;
        }
        .footer {
            background-color: #1b5e20;
            color: rgba(255, 255, 255, 0.8);
        }
    </style>
</head>
<body>

    <!-- NAVBAR -->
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
                <ul class="navbar-nav ms-auto fw-semibold align-items-center">
                    <li class="nav-item px-2">
                        <a class="nav-link" href="<?= base_url('/home') ?>">Home</a>
                    </li>
                    <li class="nav-item px-2">
                        <a class="nav-link" href="<?= base_url('/visimisi') ?>">Visi Misi</a>
                    </li>
                    <li class="nav-item px-2">
                        <a class="nav-link active" href="<?= base_url('/edukasi') ?>">Edukasi</a>
                    </li>
                    <li class="nav-item px-2">
                        <a class="nav-link" href="<?= base_url('/ppdb') ?>">PPDB</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- HEADER BANNER -->
    <header class="header-banner text-center shadow-sm">
        <div class="container">
            <h1 class="display-5 fw-bold mb-2">Edukasi & Informasi Orang Tua</h1>
            <p class="lead mb-0 opacity-90">Artikel dan panduan mendampingi tumbuh kembang buah hati tercinta.</p>
        </div>
    </header>

    <!-- CONTENT -->
    <main class="container my-5 py-3">
        
        <!-- TIPS SECTION -->
        <div class="row g-4 justify-content-center mb-5">
            
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 content-card p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="icon-box me-3">
                            <i class="fa-solid fa-graduation-cap"></i>
                        </div>
                        <h4 class="fw-bold text-success mb-0">Pentingnya PAUD</h4>
                    </div>
                    <p class="text-muted leading-relaxed small mb-0">
                        Pendidikan Anak Usia Dini (PAUD) membantu merangsang perkembangan otak, melatih kemampuan bersosialisasi, serta menumbuhkan rasa percaya diri anak sebelum memasuki pendidikan dasar.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card h-100 content-card p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="icon-box me-3">
                            <i class="fa-solid fa-child-reaching"></i>
                        </div>
                        <h4 class="fw-bold text-success mb-0">Persiapan Masuk TK</h4>
                    </div>
                    <p class="text-muted leading-relaxed small mb-0">
                        Kenalkan lingkungan TK secara perlahan kepada anak, ajarkan kemandirian sederhana seperti memakai sepatu sendiri, serta biasakan pola tidur yang teratur demi kenyamanan hari pertamanya.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card h-100 content-card p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="icon-box me-3">
                            <i class="fa-solid fa-puzzle-piece"></i>
                        </div>
                        <h4 class="fw-bold text-success mb-0">Belajar & Bermain</h4>
                    </div>
                    <p class="text-muted leading-relaxed small mb-0">
                        Bermain adalah hak dasar anak. Melalui mainan edukatif, puzzle, dan permainan kelompok, anak belajar memecahkan masalah, mengasah kreativitas, dan mengelola emosi secara menyenangkan.
                    </p>
                </div>
            </div>

        </div>

        <!-- ARTIKEL SECTION -->
        <?php if (!empty($artikel)): ?>
            <section class="my-5">
                <h2 class="section-title mb-4"><i class="fa-solid fa-newspaper me-2"></i> Artikel Terbaru</h2>
                
                <div class="row g-4">
                    <?php foreach ($artikel as $item): ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="card-artikel">
                                <?php if ($item['gambar']): ?>
                                    <img src="<?= base_url($item['gambar']) ?>" alt="<?= esc($item['judul']) ?>" class="card-artikel-img">
                                <?php else: ?>
                                    <div class="card-artikel-img d-flex align-items-center justify-content-center bg-light">
                                        <i class="fa-solid fa-image text-muted" style="font-size: 48px;"></i>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="card-artikel-body d-flex flex-column">
                                    <span class="card-artikel-kategori"><?= esc($item['kategori']) ?></span>
                                    <h5 class="card-artikel-title"><?= esc($item['judul']) ?></h5>
                                    
                                    <p class="card-artikel-text">
                                        <?= strip_tags(substr($item['konten'], 0, 150)) ?>...
                                    </p>
                                    
                                    <div class="mt-auto">
                                        <a href="<?= base_url('/artikel/' . $item['slug']) ?>" class="btn-baca">
                                            <i class="fa-solid fa-arrow-right me-1"></i> Baca Selengkapnya
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>

        <section class="mt-5 py-4">
            <div class="card content-card p-5 bg-success bg-gradient text-white border-0 text-center">
                <h3 class="fw-bold mb-3">Punya Pertanyaan Seputar Pendaftaran?</h3>
                <p class="mb-4 opacity-90 mx-auto" style="max-width: 600px;">Tim administrasi kami siap menjawab segala pertanyaan Anda mengenai proses belajar mengajar, fasilitas sekolah, dan syarat pendaftaran.</p>
                <div class="d-flex justify-content-center gap-3 flex-wrap">
                    <a href="<?= base_url('/ppdb') ?>" class="btn btn-warning px-4 py-2 rounded-pill fw-bold text-dark shadow-sm"><i class="fa-solid fa-file-signature me-2"></i> Daftar Sekarang</a>
                    <a href="https://wa.me/6281234567890" target="_blank" class="btn btn-light text-success px-4 py-2 rounded-pill fw-bold shadow-sm"><i class="fa-brands fa-whatsapp me-2"></i> Hubungi WhatsApp</a>
                </div>
            </div>
        </section>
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
