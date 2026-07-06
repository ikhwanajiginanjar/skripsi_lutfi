<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TK Diponegoro 132 Ledug - Beranda</title>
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
        .hero-section {
            background: linear-gradient(rgba(27, 94, 32, 0.85), rgba(46, 125, 50, 0.85)), url('<?= base_url('assets/logo.jpeg') ?>') no-repeat center center;
            background-size: cover;
            color: white;
            padding: 100px 0;
            border-radius: 0 0 50px 50px;
        }
        .feature-card {
            border: none;
            border-radius: 15px;
            transition: all 0.3s ease;
            background: white;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 25px rgba(46, 125, 50, 0.15);
        }
        .icon-box {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background-color: #e8f5e9;
            color: #2e7d32;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            margin: 0 auto 20px auto;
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
                        <a class="nav-link active" href="<?= base_url('/home') ?>">Home</a>
                    </li>
                    <li class="nav-item px-2">
                        <a class="nav-link" href="<?= base_url('/visimisi') ?>">Visi Misi</a>
                    </li>
                    <li class="nav-item px-2">
                        <a class="nav-link" href="<?= base_url('/edukasi') ?>">Edukasi</a>
                    </li>
                    <li class="nav-item px-2">
                        <a class="nav-link" href="<?= base_url('/ppdb') ?>">PPDB</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- HERO SECTION -->
    <header class="hero-section text-center shadow-sm">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-9 col-lg-8">
                    <span class="badge bg-light text-success fw-bold px-3 py-2 rounded-pill mb-3 text-uppercase">Penerimaan Peserta Didik Baru 2026</span>
                    <h1 class="display-4 fw-bold mb-3">Membangun Fondasi Sejak Dini</h1>
                    <p class="lead mb-4 opacity-90">Selamat datang di TK Diponegoro 132 Ledug. Kami berkomitmen untuk mendidik generasi muda yang semangat, cerdas, ceria, dan berakhlak mulia.</p>
                    <div class="d-flex justify-content-center gap-3 flex-wrap">
                        <a href="<?= base_url('/ppdb') ?>" class="btn btn-warning btn-lg px-4 py-3 rounded-pill fw-bold text-dark shadow-sm"><i class="fa-solid fa-file-signature me-2"></i> Daftar Sekarang</a>
                        <a href="<?= base_url('/visimisi') ?>" class="btn btn-outline-light btn-lg px-4 py-3 rounded-pill fw-semibold shadow-sm"><i class="fa-solid fa-info-circle me-2"></i> Kenali Visi Misi</a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- MAIN FEATURES / GALERI -->
    <main class="container my-5 py-4">
        <section class="mb-5 text-center">
            <h2 class="fw-bold text-success mb-2">Program Pembelajaran & Galeri</h2>
            <p class="text-muted">Aktivitas belajar dan bermain interaktif untuk menunjang tumbuh kembang anak didik.</p>
            
            <div class="row g-4 mt-3">
                <div class="col-sm-6 col-lg-3">
                    <div class="card h-100 feature-card p-4">
                        <div class="icon-box">
                            <i class="fa-solid fa-shapes"></i>
                        </div>
                        <h5 class="fw-bold text-success mb-2">Belajar & Bermain</h5>
                        <p class="text-muted small mb-0">Pembelajaran menyenangkan dengan metode eksplorasi sensorik, motorik, dan kognitif.</p>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="card h-100 feature-card p-4">
                        <div class="icon-box">
                            <i class="fa-solid fa-palette"></i>
                        </div>
                        <h5 class="fw-bold text-success mb-2">Kreativitas & Seni</h5>
                        <p class="text-muted small mb-0">Mengembangkan bakat anak melalui kegiatan melukis, mewarnai, musik, dan menari.</p>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="card h-100 feature-card p-4">
                        <div class="icon-box">
                            <i class="fa-solid fa-users"></i>
                        </div>
                        <h5 class="fw-bold text-success mb-2">Sosial & Karakter</h5>
                        <p class="text-muted small mb-0">Menanamkan nilai-nilai kebersamaan, kejujuran, dan empati sejak dini.</p>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="card h-100 feature-card p-4">
                        <div class="icon-box">
                            <i class="fa-solid fa-star-and-crescent"></i>
                        </div>
                        <h5 class="fw-bold text-success mb-2">Keagamaan</h5>
                        <p class="text-muted small mb-0">Pembiasaan bersikap dan bertutur kata baik dengan meneladani ajaran Rasulullah SAW.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- LOKASI -->
        <section class="row align-items-center g-4 my-5">
            <div class="col-lg-6">
                <h2 class="fw-bold text-success mb-3">Lokasi Strategis & Lingkungan Nyaman</h2>
                <p class="text-muted leading-relaxed mb-4">Gedung TK Diponegoro 132 Ledug berada di lokasi yang strategis, mudah dijangkau, dan dilengkapi dengan fasilitas bermain anak yang aman dan nyaman. Kunjungi kami untuk melihat langsung proses pembelajaran!</p>
                <div class="d-flex align-items-center mb-3">
                    <i class="fa-solid fa-map-location-dot fa-2x text-success me-3"></i>
                    <div>
                        <h6 class="fw-bold text-success mb-1">Alamat Sekolah</h6>
                        <span class="text-muted small">Ledug, Kec. Kembaran, Kabupaten Banyumas, Jawa Tengah</span>
                    </div>
                </div>
                <a href="https://maps.app.goo.gl/kQ884qGTdcZsrHHy5" target="_blank" class="btn btn-success px-4 py-2 rounded-pill fw-semibold shadow-sm"><i class="fa-solid fa-map-marked-alt me-2"></i> Rute Google Maps</a>
            </div>
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden" style="height: 350px;">
                    <iframe
                        src="https://maps.google.com/maps?q=TK%20Diponegoro%20132%20Ledug&t=&z=15&ie=UTF8&iwloc=&output=embed"
                        width="100%"
                        height="100%"
                        style="border:0;"
                        allowfullscreen=""
                        loading="lazy">
                    </iframe>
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
