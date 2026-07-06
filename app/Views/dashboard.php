<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - TK Diponegoro 132 Ledug</title>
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
        .stat-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.03);
            transition: all 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.08);
        }
        .main-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        }
        .table th {
            background-color: #2e7d32;
            color: white;
            font-weight: 600;
        }
        .footer {
            background-color: #1b5e20;
            color: rgba(255, 255, 255, 0.8);
        }
    </style>
</head>
<body>

    <!-- NAVBAR ADMIN -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-success sticky-top shadow-sm py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center fw-bold" href="<?= base_url('/dashboard') ?>">
                <img src="<?= base_url('assets/logo.jpeg') ?>" alt="Logo" class="rounded-circle me-2 border border-2 border-white" style="width: 40px; height: 40px; object-fit: cover;">
                TK DIPONEGORO 132 LEDUG 
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto fw-semibold align-items-center">
                    <li class="nav-item px-2">
                        <a class="nav-link active" href="<?= base_url('/dashboard') ?>">Dashboard</a>
                    </li>
                    <li class="nav-item px-2">
                        <a class="nav-link text-warning fw-bold" href="<?= base_url('/admin/ppdb') ?>">Data Pendaftar</a>
                    </li>
                    <li class="nav-item px-2">
                        <a class="nav-link" href="<?= base_url('/admin/visimisi') ?>">Visi Misi</a>
                    </li>
                    <li class="nav-item px-2">
                        <a class="nav-link" href="<?= base_url('/admin/artikel') ?>">Artikel</a>
                    </li>
                    <li class="nav-item ms-lg-2">
                        <a class="btn btn-outline-light btn-sm px-3 py-1 rounded-pill" href="<?= base_url('/logout') ?>"><i class="fa-solid fa-sign-out-alt me-1"></i> Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- CONTENT -->
    <main class="container my-5 py-3">
        
        <!-- Welcome Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <h2 class="fw-bold text-success mb-1">Dashboard Admin</h2>
                        <p class="text-muted mb-0">Selamat datang kembali, <strong><?= session()->get('nama_admin') ?></strong>. Berikut adalah ikhtisar pendaftaran siswa baru.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics row -->
        <div class="row g-4 mb-5">
            <!-- Total Pendaftar -->
            <div class="col-sm-6 col-lg-3">
                <div class="card stat-card bg-primary text-white h-100 p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50 small text-uppercase fw-bold mb-1">Total Pendaftar</h6>
                            <h2 class="fw-bold mb-0"><?= $total ?></h2>
                        </div>
                        <i class="fa-solid fa-users fa-3x opacity-20"></i>
                    </div>
                </div>
            </div>
            
            <!-- Pending -->
            <div class="col-sm-6 col-lg-3">
                <div class="card stat-card bg-warning text-dark h-100 p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-dark-50 small text-uppercase fw-bold mb-1">Belum Diproses</h6>
                            <h2 class="fw-bold mb-0"><?= $pending ?></h2>
                        </div>
                        <i class="fa-solid fa-clock fa-3x opacity-20"></i>
                    </div>
                </div>
            </div>

            <!-- Diterima -->
            <div class="col-sm-6 col-lg-3">
                <div class="card stat-card bg-success text-white h-100 p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50 small text-uppercase fw-bold mb-1">Siswa Diterima</h6>
                            <h2 class="fw-bold mb-0"><?= $diterima ?></h2>
                        </div>
                        <i class="fa-solid fa-circle-check fa-3x opacity-20"></i>
                    </div>
                </div>
            </div>

            <!-- Ditolak -->
            <div class="col-sm-6 col-lg-3">
                <div class="card stat-card bg-danger text-white h-100 p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50 small text-uppercase fw-bold mb-1">Siswa Ditolak</h6>
                            <h2 class="fw-bold mb-0"><?= $ditolak ?></h2>
                        </div>
                        <i class="fa-solid fa-circle-xmark fa-3x opacity-20"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Registrations Card -->
        <div class="card main-card p-4">
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                <div>
                    <h4 class="fw-bold text-success mb-1"><i class="fa-solid fa-history me-2"></i> Pendaftaran Terbaru</h4>
                    <p class="text-muted small mb-0">Daftar pendaftaran terbaru yang memerlukan tindakan.</p>
                </div>
                <a href="<?= base_url('/admin/ppdb') ?>" class="btn btn-success btn-sm rounded-pill px-3 fw-semibold">
                    Lihat Semua Pendaftar <i class="fa-solid fa-arrow-right ms-1"></i>
                </a>
            </div>

            <div class="table-responsive rounded-3 overflow-hidden shadow-sm">
                <table class="table table-hover table-striped align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="text-center">No</th>
                            <th>Nama Lengkap</th>
                            <th>Jenis Kelamin</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($recent_pendaftaran)): ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">Belum ada data pendaftaran terbaru.</td>
                            </tr>
                        <?php else: ?>
                            <?php $no = 1; foreach($recent_pendaftaran as $row): ?>
                                <tr>
                                    <td class="text-center fw-bold text-secondary"><?= $no++ ?></td>
                                    <td class="fw-semibold text-dark"><?= esc($row['nama_siswa']) ?></td>
                                    <td><?= esc($row['jenis_kelamin']) ?></td>
                                    <td class="text-center">
                                        <?php if($row['status'] == 'Pending'): ?>
                                            <span class="badge bg-warning text-dark px-3 py-1 rounded-pill"><i class="fa-solid fa-clock me-1"></i> Pending</span>
                                        <?php elseif($row['status'] == 'Diterima'): ?>
                                            <span class="badge bg-success text-white px-3 py-1 rounded-pill"><i class="fa-solid fa-circle-check me-1"></i> Diterima</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger text-white px-3 py-1 rounded-pill"><i class="fa-solid fa-circle-xmark me-1"></i> Ditolak</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-1">
                                            <?php if($row['status'] == 'Pending'): ?>
                                                <a href="<?= base_url('/admin/ppdb/terima/' . $row['id_pendaftaran']) ?>" class="btn btn-success btn-sm rounded-pill px-3">
                                                    Terima
                                                </a>
                                                <a href="<?= base_url('/admin/ppdb/tolak/' . $row['id_pendaftaran']) ?>" class="btn btn-danger btn-sm rounded-pill px-3">
                                                    Tolak
                                                </a>
                                            <?php endif; ?>
                                            <a href="<?= base_url('/admin/ppdb/detail/' . $row['id_pendaftaran']) ?>" class="btn btn-light btn-sm text-secondary rounded-pill border px-3">
                                                Detail
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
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