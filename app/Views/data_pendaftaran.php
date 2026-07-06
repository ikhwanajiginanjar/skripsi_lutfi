<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pendaftar PPDB - TK Diponegoro 132 Ledug</title>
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
        .main-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            background: white;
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

    <!-- CONTENT -->
    <main class="container-fluid my-5 px-md-5">
        <div class="card main-card p-4">
            
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
                <div>
                    <h2 class="fw-bold text-success mb-1">Data Pendaftaran Siswa Baru</h2>
                    <p class="text-muted mb-0">Kelola status dan informasi pendaftaran PPDB online.</p>
                </div>
                <a href="<?= base_url('/dashboard') ?>" class="btn btn-outline-success rounded-pill fw-semibold">
                    <i class="fa-solid fa-gauge me-1"></i> Dashboard Admin
                </a>
            </div>

            <div class="table-responsive rounded-3 overflow-hidden shadow-sm">
                <table class="table table-hover table-striped align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="text-center">ID</th>
                            <th>Nama Siswa</th>
                            <th>Agama</th>
                            <th>TTL</th>
                            <th>JK</th>
                            <th>Alamat</th>
                            <th>Orang Tua (Ayah / Ibu)</th>
                            <th>Pekerjaan (Ayah / Ibu)</th>
                            <th>No HP</th>
                            <th class="text-center">Status</th>
                            <th class="text-center" style="min-width: 250px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($pendaftaran)): ?>
                            <tr>
                                <td colspan="11" class="text-center text-muted py-4">Belum ada data pendaftar.</td>
                            </tr>
                        <?php else: ?>
                            <?php $no = 1; foreach($pendaftaran as $row): ?>
                                <tr>
                                    <td class="text-center fw-bold text-secondary"><?= $no++; ?></td>
                                    <td class="fw-semibold text-dark"><?= esc($row['nama_siswa']); ?></td>
                                    <td><?= esc($row['agama']); ?></td>
                                    <td>
                                        <small class="d-block fw-semibold text-secondary"><?= esc($row['tempat_lahir']); ?></small>
                                        <small class="text-muted"><?= $row['tanggal_lahir'] ? date('d-m-Y', strtotime($row['tanggal_lahir'])) : '-'; ?></small>
                                    </td>
                                    <td><?= esc($row['jenis_kelamin']); ?></td>
                                    <td>
                                        <div class="text-truncate" style="max-width: 150px;" title="<?= esc($row['alamat']); ?>">
                                            <?= esc($row['alamat']); ?>
                                        </div>
                                    </td>
                                    <td>
                                        <small class="d-block text-dark"><i class="fa-solid fa-person text-primary me-1"></i> A: <?= esc($row['nama_ayah']); ?></small>
                                        <small class="d-block text-dark"><i class="fa-solid fa-person-dress text-danger me-1"></i> I: <?= esc($row['nama_ibu']); ?></small>
                                    </td>
                                    <td>
                                        <small class="d-block text-muted">A: <?= esc($row['pekerjaan_ayah']); ?></small>
                                        <small class="d-block text-muted">I: <?= esc($row['pekerjaan_ibu']); ?></small>
                                    </td>
                                    <td>
                                        <a href="https://wa.me/<?= preg_replace('/^0/', '62', esc($row['no_hp'])) ?>" target="_blank" class="text-decoration-none text-success fw-semibold">
                                            <i class="fa-brands fa-whatsapp me-1"></i> <?= esc($row['no_hp']); ?>
                                        </a>
                                    </td>
                                    <td class="text-center">
                                        <?php if($row['status'] == 'Pending'): ?>
                                            <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold"><i class="fa-solid fa-clock me-1"></i> Pending</span>
                                        <?php elseif($row['status'] == 'Diterima'): ?>
                                            <span class="badge bg-success text-white px-3 py-2 rounded-pill fw-bold"><i class="fa-solid fa-circle-check me-1"></i> Diterima</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger text-white px-3 py-2 rounded-pill fw-bold"><i class="fa-solid fa-circle-xmark me-1"></i> Ditolak</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-1">
                                            <?php if($row['status'] == 'Pending'): ?>
                                                <a href="<?= base_url('/pendaftaran/terima/' . $row['id_pendaftaran']); ?>" class="btn btn-success btn-sm rounded-pill px-3">
                                                    <i class="fa-solid fa-check me-1"></i> Terima
                                                </a>
                                                <a href="<?= base_url('/pendaftaran/tolak/' . $row['id_pendaftaran']); ?>" class="btn btn-danger btn-sm rounded-pill px-3">
                                                    <i class="fa-solid fa-xmark me-1"></i> Tolak
                                                </a>
                                            <?php endif; ?>
                                            <a href="<?= base_url('/pendaftaran/edit/' . $row['id_pendaftaran']); ?>" class="btn btn-warning btn-sm text-dark rounded-pill px-3">
                                                <i class="fa-solid fa-pen-to-square me-1"></i> Edit
                                            </a>
                                            <a href="<?= base_url('/pendaftaran/hapus/' . $row['id_pendaftaran']); ?>" class="btn btn-outline-danger btn-sm rounded-pill px-3 btn-delete">
                                                <i class="fa-solid fa-trash me-1"></i> Hapus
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
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.querySelectorAll('.btn-delete').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const url = this.getAttribute('href');
                
                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: "Data pendaftaran ini akan dihapus permanen!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal',
                    customClass: {
                        popup: 'rounded-4 shadow'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = url;
                    }
                });
            });
        });
    </script>
</body>
</html>