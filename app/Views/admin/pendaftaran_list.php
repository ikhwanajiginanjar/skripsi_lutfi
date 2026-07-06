<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pendaftaran - Admin TK Diponegoro 132 Ledug</title>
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
        .table th {
            background-color: #2e7d32;
            color: white;
            font-weight: 600;
        }
        .badge-pending {
            background-color: #ffc107;
            color: #000;
        }
        .badge-diterima {
            background-color: #28a745;
            color: white;
        }
        .badge-ditolak {
            background-color: #dc3545;
            color: white;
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
    <main class="container-fluid my-5 px-md-5">
        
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
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
                <div>
                    <h2 class="fw-bold text-success mb-1"><i class="fa-solid fa-clipboard-list me-2"></i> Data Pendaftaran Siswa Baru</h2>
                    <p class="text-muted mb-0">Kelola dan tinjau status pendaftaran PPDB secara real-time.</p>
                </div>
                <a href="<?= base_url('/admin/ppdb/tambah') ?>" class="btn btn-success rounded-pill px-4 fw-semibold">
                    <i class="fa-solid fa-plus me-2"></i> Tambah Data Pendaftar
                </a>
            </div>

            <div class="table-responsive rounded-3 overflow-hidden shadow-sm">
                <table class="table table-hover table-striped align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="text-center">No</th>
                            <th>Nama Siswa</th>
                            <th>Agama</th>
                            <th>TTL</th>
                            <th>JK</th>
                            <th>No HP</th>
                            <th class="text-center">Status</th>
                            <th class="text-center" style="min-width: 200px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($pendaftaran)): ?>
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    <i class="fa-solid fa-inbox fa-2x mb-2 d-block"></i>
                                    Belum ada data pendaftar.
                                </td>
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
                                        <a href="https://wa.me/<?= preg_replace('/^0/', '62', esc($row['no_hp'])) ?>" target="_blank" class="text-decoration-none text-success fw-semibold">
                                            <i class="fa-brands fa-whatsapp me-1"></i> <?= esc($row['no_hp']); ?>
                                        </a>
                                    </td>
                                    <td class="text-center">
                                        <?php if($row['status'] == 'Pending'): ?>
                                            <span class="badge badge-pending px-3 py-2 rounded-pill fw-bold"><i class="fa-solid fa-clock me-1"></i> Pending</span>
                                        <?php elseif($row['status'] == 'Diterima'): ?>
                                            <span class="badge badge-diterima px-3 py-2 rounded-pill fw-bold"><i class="fa-solid fa-circle-check me-1"></i> Diterima</span>
                                        <?php else: ?>
                                            <span class="badge badge-ditolak px-3 py-2 rounded-pill fw-bold"><i class="fa-solid fa-circle-xmark me-1"></i> Ditolak</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="<?= base_url('/admin/ppdb/detail/' . $row['id_pendaftaran']); ?>" class="btn btn-primary btn-sm rounded-start" title="Lihat Detail">
                                                <i class="fa-solid fa-eye"></i>
                                            </a>
                                            <?php if($row['status'] == 'Pending'): ?>
                                                <a href="<?= base_url('/admin/ppdb/terima/' . $row['id_pendaftaran']); ?>" class="btn btn-success btn-sm" title="Terima">
                                                    <i class="fa-solid fa-check"></i>
                                                </a>
                                                <a href="<?= base_url('/admin/ppdb/tolak/' . $row['id_pendaftaran']); ?>" class="btn btn-danger btn-sm" title="Tolak">
                                                    <i class="fa-solid fa-times"></i>
                                                </a>
                                            <?php endif; ?>
                                            <a href="<?= base_url('/admin/ppdb/hapus/' . $row['id_pendaftaran']); ?>" class="btn btn-warning btn-sm rounded-end btn-delete" title="Hapus">
                                                <i class="fa-solid fa-trash"></i>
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
    <footer class="footer mt-5 py-4">
        <div class="container text-center">
            <p class="mb-0">&copy; 2024 TK Diponegoro 132 Ledug. All rights reserved.</p>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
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
