<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visi Misi - TK Diponegoro 132 Ledug</title>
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
        .logo-img {
            width: 180px;
            height: 180px;
            object-fit: cover;
            border: 5px solid white;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        .visi-box {
            border-left: 6px solid #2e7d32;
        }
        .misi-list li {
            font-size: 1.1rem;
            line-height: 1.8;
            margin-bottom: 12px;
            position: relative;
            list-style: none;
            padding-left: 30px;
        }
        .misi-list li::before {
            content: "\f00c";
            font-family: "Font Awesome 6 Free";
            font-weight: 900;
            position: absolute;
            left: 0;
            color: #2e7d32;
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
                        <a class="nav-link active" href="<?= base_url('/visimisi') ?>">Visi Misi</a>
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

    <!-- HEADER BANNER -->
    <header class="header-banner text-center shadow-sm">
        <div class="container">
            <h1 class="display-5 fw-bold mb-2">Visi & Misi</h1>
            <p class="lead mb-0 opacity-90">TK Diponegoro 132 Ledug - Membentuk Generasi Unggul Sejak Dini</p>
        </div>
    </header>

    <!-- CONTENT -->
    <main class="container my-5 py-3">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- LOGO CARD -->
                <div class="text-center mb-5">
                    <img src="<?= base_url('assets/logo.jpeg') ?>" alt="Logo TK Diponegoro 132 Ledug" class="rounded-circle logo-img">
                </div>

                <!-- VISI CARD -->
                <div class="card content-card visi-box p-4 mb-4">
                    <div class="d-flex align-items-center mb-3">
                        <i class="fa-solid fa-eye fa-2x text-success me-3"></i>
                        <h3 class="fw-bold text-success mb-0">Visi Kami</h3>
                    </div>
                    <p class="lead text-dark mb-0 fs-5 lh-base italic">
                        "<?= esc($visimisi['visi'] ?? 'Menjadikan anak yang semangat, cerdas, dan berakhlak mulia.') ?>"
                    </p>
                </div>

                <!-- MISI CARD -->
                <div class="card content-card p-4">
                    <div class="d-flex align-items-center mb-4">
                        <i class="fa-solid fa-bullseye fa-2x text-success me-3"></i>
                        <h3 class="fw-bold text-success mb-0">Misi Kami</h3>
                    </div>
                    <div class="misi-list">
                        <?= $visimisi['misi'] ?? '<ul><li>Membiasakan anak didik untuk bersemangat dalam semua kegiatan pembelajaran.</li><li>Menyiapkan anak didik untuk berfikir cerdas sesuai tingkat usia.</li><li>Membiasakan anak didik untuk bersikap dan bertutur kata meneladani Rasulullah SAW.</li></ul>' ?>
                    </div>
                </div>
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