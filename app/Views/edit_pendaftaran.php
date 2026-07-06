<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Pendaftaran - TK Diponegoro 132 Ledug</title>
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
        .form-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            background: white;
        }
        .form-section-title {
            border-bottom: 2px solid #e8f5e9;
            padding-bottom: 10px;
            margin-bottom: 25px;
            color: #2e7d32;
            font-weight: 700;
        }
        .form-control, .form-select {
            border-radius: 8px;
            padding: 10px 15px;
            border: 1px solid #dee2e6;
            transition: all 0.3s ease;
        }
        .form-control:focus, .form-select:focus {
            border-color: #2e7d32;
            box-shadow: 0 0 0 0.25rem rgba(46, 125, 50, 0.2);
        }
        .btn-save {
            background-color: #2e7d32;
            border: none;
            border-radius: 10px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-save:hover {
            background-color: #1b5e20;
            box-shadow: 0 4px 15px rgba(27, 94, 32, 0.3);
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
                        <a class="nav-link" href="<?= base_url('/dashboard') ?>">Dashboard</a>
                    </li>
                    <li class="nav-item px-2">
                        <a class="nav-link text-warning fw-bold active" href="<?= base_url('/pendaftaran') ?>">Data Pendaftar</a>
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
                    <?php if (session()->get('logged_in')): ?>
                        <li class="nav-item px-2">
                            <a class="nav-link text-warning fw-bold active" href="<?= base_url('/pendaftaran') ?>">Data Pendaftar</a>
                        </li>
                        <li class="nav-item px-2">
                            <a class="nav-link" href="<?= base_url('/dashboard') ?>">Dashboard</a>
                        </li>
                        <li class="nav-item ms-lg-2">
                            <a class="btn btn-outline-light btn-sm px-3 py-1 rounded-pill" href="<?= base_url('/logout') ?>"><i class="fa-solid fa-sign-out-alt me-1"></i> Logout</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item ms-lg-2">
                            <a class="btn btn-light text-success btn-sm px-3 py-1 rounded-pill fw-bold" href="<?= base_url('/login') ?>"><i class="fa-solid fa-user-lock me-1"></i> Login Admin</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- CONTENT -->
    <main class="container my-5 py-3">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-xl-9">
                
                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                    <div>
                        <h2 class="fw-bold text-success mb-1">Edit Data Calon Siswa</h2>
                        <p class="text-muted mb-0">Ubah detail pendaftaran ID: #<?= $siswa['id_pendaftaran']; ?></p>
                    </div>
                    <a href="<?= base_url('/pendaftaran') ?>" class="btn btn-outline-secondary rounded-pill fw-semibold">
                        <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Daftar
                    </a>
                </div>

                <div class="card form-card p-4 p-md-5">
                    
                    <form action="<?= base_url('/pendaftaran/update/' . $siswa['id_pendaftaran']) ?>" method="post">
                        
                        <!-- SECTION 1: DATA CALON SISWA -->
                        <h4 class="form-section-title"><i class="fa-solid fa-graduation-cap me-2"></i> Data Calon Siswa</h4>
                        
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="nama_siswa" class="form-label fw-semibold text-secondary">Nama Lengkap Siswa <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nama_siswa" name="nama_siswa" value="<?= esc($siswa['nama_siswa']); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="agama" class="form-label fw-semibold text-secondary">Agama</label>
                                <input type="text" class="form-control" id="agama" name="agama" value="<?= esc($siswa['agama']); ?>">
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="tempat_lahir" class="form-label fw-semibold text-secondary">Tempat Lahir</label>
                                <input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir" value="<?= esc($siswa['tempat_lahir']); ?>">
                            </div>
                            <div class="col-md-6">
                                <label for="tanggal_lahir" class="form-label fw-semibold text-secondary">Tanggal Lahir</label>
                                <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" value="<?= $siswa['tanggal_lahir']; ?>">
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="jenis_kelamin" class="form-label fw-semibold text-secondary">Jenis Kelamin</label>
                                <select class="form-select" id="jenis_kelamin" name="jenis_kelamin">
                                    <option value="Laki-laki" <?= $siswa['jenis_kelamin'] == 'Laki-laki' ? 'selected' : ''; ?>>Laki-laki</option>
                                    <option value="Perempuan" <?= $siswa['jenis_kelamin'] == 'Perempuan' ? 'selected' : ''; ?>>Perempuan</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-5">
                            <label for="alamat" class="form-label fw-semibold text-secondary">Alamat Lengkap Rumah</label>
                            <textarea class="form-control" id="alamat" name="alamat" rows="3"><?= esc($siswa['alamat']); ?></textarea>
                        </div>


                        <!-- SECTION 2: DATA ORANG TUA / WALI -->
                        <h4 class="form-section-title"><i class="fa-solid fa-users me-2"></i> Data Orang Tua / Wali</h4>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="nama_ayah" class="form-label fw-semibold text-secondary">Nama Lengkap Ayah</label>
                                <input type="text" class="form-control" id="nama_ayah" name="nama_ayah" value="<?= esc($siswa['nama_ayah']); ?>">
                            </div>
                            <div class="col-md-6">
                                <label for="nama_ibu" class="form-label fw-semibold text-secondary">Nama Lengkap Ibu</label>
                                <input type="text" class="form-control" id="nama_ibu" name="nama_ibu" value="<?= esc($siswa['nama_ibu']); ?>">
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="pekerjaan_ayah" class="form-label fw-semibold text-secondary">Pekerjaan Ayah</label>
                                <input type="text" class="form-control" id="pekerjaan_ayah" name="pekerjaan_ayah" value="<?= esc($siswa['pekerjaan_ayah']); ?>">
                            </div>
                            <div class="col-md-6">
                                <label for="pekerjaan_ibu" class="form-label fw-semibold text-secondary">Pekerjaan Ibu</label>
                                <input type="text" class="form-control" id="pekerjaan_ibu" name="pekerjaan_ibu" value="<?= esc($siswa['pekerjaan_ibu']); ?>">
                            </div>
                        </div>

                        <div class="mb-5">
                            <label for="no_hp" class="form-label fw-semibold text-secondary">Nomor HP / WhatsApp Aktif Orang Tua</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted"><i class="fa-solid fa-phone"></i></span>
                                <input type="text" class="form-control" id="no_hp" name="no_hp" value="<?= esc($siswa['no_hp']); ?>">
                            </div>
                        </div>

                        <!-- BUTTON SUBMIT -->
                        <div class="text-center">
                            <button type="submit" class="btn btn-save btn-success btn-lg text-white shadow-sm px-5">
                                <i class="fa-solid fa-floppy-disk me-2"></i> SIMPAN PERUBAHAN
                            </button>
                        </div>

                    </form>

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