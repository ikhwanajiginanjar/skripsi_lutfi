<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pendaftaran - Admin TK Diponegoro 132 Ledug</title>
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
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        .form-label {
            font-weight: 600;
            color: #2e7d32;
        }
        .form-control {
            border-radius: 10px;
            border: 1px solid #ddd;
        }
        .form-control:focus {
            border-color: #2e7d32;
            box-shadow: 0 0 0 0.2rem rgba(46, 125, 50, 0.25);
        }
        .btn-primary {
            background-color: #2e7d32;
            border: none;
            border-radius: 10px;
        }
        .btn-primary:hover {
            background-color: #1b5e20;
        }
        .footer {
            background-color: #1b5e20;
            color: rgba(255, 255, 255, 0.8);
        }
        .status-badge {
            font-size: 1.1rem;
            padding: 0.5rem 1.5rem;
        }
        .section-title {
            background-color: #f0f0f0;
            padding: 1rem;
            border-left: 4px solid #2e7d32;
            margin-top: 1.5rem;
            margin-bottom: 1rem;
            border-radius: 5px;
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
                        <a class="nav-link text-warning fw-bold active" href="<?= base_url('/admin/ppdb') ?>">Data Pendaftar</a>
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
        
        <!-- Alert Messages -->
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fa-solid fa-circle-check me-2"></i>
                <?= session()->getFlashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fa-solid fa-circle-xmark me-2"></i>
                <?= session()->getFlashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="card p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold text-success mb-1"><i class="fa-solid fa-user-check me-2"></i> Detail Pendaftaran</h2>
                    <p class="text-muted mb-0">ID Pendaftaran: #<?= esc($siswa['id_pendaftaran']); ?></p>
                </div>
                <a href="<?= base_url('/admin/ppdb') ?>" class="btn btn-outline-success rounded-pill">
                    <i class="fa-solid fa-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <!-- Status Badge -->
            <div class="mb-4">
                <?php if($siswa['status'] == 'Pending'): ?>
                    <span class="badge bg-warning text-dark status-badge"><i class="fa-solid fa-clock me-1"></i> Pending</span>
                <?php elseif($siswa['status'] == 'Diterima'): ?>
                    <span class="badge bg-success text-white status-badge"><i class="fa-solid fa-circle-check me-1"></i> Diterima</span>
                <?php else: ?>
                    <span class="badge bg-danger text-white status-badge"><i class="fa-solid fa-circle-xmark me-1"></i> Ditolak</span>
                <?php endif; ?>
            </div>

            <form action="<?= base_url('/admin/ppdb/update/' . $siswa['id_pendaftaran']); ?>" method="POST">
                <?= csrf_field(); ?>

                <!-- Data Siswa -->
                <div class="section-title">
                    <h5 class="mb-0 fw-bold"><i class="fa-solid fa-child me-2"></i> Data Siswa</h5>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="nama_siswa" class="form-label">Nama Siswa</label>
                        <input type="text" class="form-control" id="nama_siswa" name="nama_siswa" value="<?= esc($siswa['nama_siswa']); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                        <select class="form-control" id="jenis_kelamin" name="jenis_kelamin" required>
                            <option value="">-- Pilih --</option>
                            <option value="Laki-laki" <?= $siswa['jenis_kelamin'] == 'Laki-laki' ? 'selected' : ''; ?>>Laki-laki</option>
                            <option value="Perempuan" <?= $siswa['jenis_kelamin'] == 'Perempuan' ? 'selected' : ''; ?>>Perempuan</option>
                        </select>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                        <input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir" value="<?= esc($siswa['tempat_lahir']); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                        <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" value="<?= esc($siswa['tanggal_lahir']); ?>" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="agama" class="form-label">Agama</label>
                        <select class="form-control" id="agama" name="agama" required>
                            <option value="">-- Pilih --</option>
                            <option value="Islam" <?= $siswa['agama'] == 'Islam' ? 'selected' : ''; ?>>Islam</option>
                            <option value="Kristen" <?= $siswa['agama'] == 'Kristen' ? 'selected' : ''; ?>>Kristen</option>
                            <option value="Katolik" <?= $siswa['agama'] == 'Katolik' ? 'selected' : ''; ?>>Katolik</option>
                            <option value="Hindu" <?= $siswa['agama'] == 'Hindu' ? 'selected' : ''; ?>>Hindu</option>
                            <option value="Buddha" <?= $siswa['agama'] == 'Buddha' ? 'selected' : ''; ?>>Buddha</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="alamat" class="form-label">Alamat</label>
                        <textarea class="form-control" id="alamat" name="alamat" rows="3" required><?= esc($siswa['alamat']); ?></textarea>
                    </div>
                </div>

                <!-- Data Orang Tua -->
                <div class="section-title">
                    <h5 class="mb-0 fw-bold"><i class="fa-solid fa-users me-2"></i> Data Orang Tua</h5>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="nama_ayah" class="form-label">Nama Ayah</label>
                        <input type="text" class="form-control" id="nama_ayah" name="nama_ayah" value="<?= esc($siswa['nama_ayah']); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label for="pekerjaan_ayah" class="form-label">Pekerjaan Ayah</label>
                        <input type="text" class="form-control" id="pekerjaan_ayah" name="pekerjaan_ayah" value="<?= esc($siswa['pekerjaan_ayah']); ?>" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="nama_ibu" class="form-label">Nama Ibu</label>
                        <input type="text" class="form-control" id="nama_ibu" name="nama_ibu" value="<?= esc($siswa['nama_ibu']); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label for="pekerjaan_ibu" class="form-label">Pekerjaan Ibu</label>
                        <input type="text" class="form-control" id="pekerjaan_ibu" name="pekerjaan_ibu" value="<?= esc($siswa['pekerjaan_ibu']); ?>" required>
                    </div>
                </div>

                <!-- Kontak -->
                <div class="section-title">
                    <h5 class="mb-0 fw-bold"><i class="fa-solid fa-phone me-2"></i> Kontak</h5>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <label for="no_hp" class="form-label">Nomor HP</label>
                        <input type="text" class="form-control" id="no_hp" name="no_hp" value="<?= esc($siswa['no_hp']); ?>" required>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="d-flex gap-2 justify-content-between">
                    <div>
                        <a href="<?= base_url('/admin/ppdb') ?>" class="btn btn-secondary rounded-pill px-4">
                            <i class="fa-solid fa-times me-1"></i> Batal
                        </a>
                    </div>
                    <div class="d-flex gap-2">
                        <?php if($siswa['status'] == 'Pending'): ?>
                            <a href="<?= base_url('/admin/ppdb/terima/' . $siswa['id_pendaftaran']); ?>" class="btn btn-success rounded-pill px-4">
                                <i class="fa-solid fa-check me-1"></i> Terima
                            </a>
                            <a href="<?= base_url('/admin/ppdb/tolak/' . $siswa['id_pendaftaran']); ?>" class="btn btn-danger rounded-pill px-4">
                                <i class="fa-solid fa-times me-1"></i> Tolak
                            </a>
                        <?php endif; ?>
                        <button type="submit" class="btn btn-primary rounded-pill px-4">
                            <i class="fa-solid fa-save me-1"></i> Simpan Perubahan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </main>

    <!-- FOOTER -->
    <footer class="footer mt-5 py-4">
        <div class="container text-center">
            <p class="mb-0">&copy; 2024 TK Diponegoro 132 Ledug. All rights reserved.</p>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
