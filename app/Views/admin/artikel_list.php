<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Artikel - Admin TK Diponegoro 132 Ledug</title>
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
        .btn-tambah {
            background-color: #2e7d32;
            border: none;
        }
        .btn-tambah:hover {
            background-color: #1b5e20;
        }
        .badge-aktif {
            background-color: #4caf50;
        }
        .badge-tidak {
            background-color: #f44336;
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
                        <a class="nav-link text-warning fw-bold" href="<?= base_url('/admin/ppdb') ?>">Data Pendaftar</a>
                    </li>
                    <li class="nav-item px-2">
                        <a class="nav-link" href="<?= base_url('/admin/visimisi') ?>">Visi Misi</a>
                    </li>
                    <li class="nav-item px-2">
                        <a class="nav-link active" href="<?= base_url('/admin/artikel') ?>">Artikel</a>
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

        <div class="row">
            <div class="col-12">
                <div class="card p-4 p-md-5">
                    
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2 class="fw-bold text-success mb-0"><i class="fa-solid fa-newspaper me-2"></i> Kelola Artikel</h2>
                        <a href="<?= base_url('/admin/artikel/tambah') ?>" class="btn btn-tambah btn-success text-white px-4">
                            <i class="fa-solid fa-plus me-2"></i> Tambah Artikel
                        </a>
                    </div>
                    <hr class="my-4">

                    <?php if (empty($artikel)): ?>
                        <div class="text-center py-5">
                            <i class="fa-solid fa-inbox text-muted" style="font-size: 48px;"></i>
                            <p class="text-muted mt-3">Belum ada artikel. <a href="<?= base_url('/admin/artikel/tambah') ?>">Tambah artikel sekarang</a></p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th style="width: 5%;">No</th>
                                        <th>Judul</th>
                                        <th style="width: 15%;">Kategori</th>
                                        <th style="width: 10%;">Status</th>
                                        <th style="width: 15%;">Tanggal</th>
                                        <th style="width: 20%;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1; foreach($artikel as $row): ?>
                                        <tr>
                                            <td class="fw-bold"><?= $no++ ?></td>
                                            <td>
                                                <strong><?= esc($row['judul']) ?></strong>
                                                <br><small class="text-muted"><?= esc($row['slug']) ?></small>
                                            </td>
                                            <td><span class="badge bg-light text-dark"><?= esc($row['kategori']) ?></span></td>
                                            <td>
                                                <?php if($row['status'] == 'Aktif'): ?>
                                                    <span class="badge badge-aktif text-white"><i class="fa-solid fa-check me-1"></i> Aktif</span>
                                                <?php else: ?>
                                                    <span class="badge badge-tidak text-white"><i class="fa-solid fa-xmark me-1"></i> Tidak Aktif</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><small><?= date('d-m-Y', strtotime($row['created_at'])) ?></small></td>
                                            <td>
                                                <div class="btn-group btn-group-sm" role="group">
                                                    <a href="<?= base_url('/admin/artikel/edit/' . $row['id_artikel']) ?>" class="btn btn-warning text-dark" title="Edit">
                                                        <i class="fa-solid fa-pen-to-square"></i>
                                                    </a>
                                                    <a href="<?= base_url('/artikel/' . $row['slug']) ?>" target="_blank" class="btn btn-info text-white" title="Lihat">
                                                        <i class="fa-solid fa-eye"></i>
                                                    </a>
                                                    <a href="<?= base_url('/admin/artikel/hapus/' . $row['id_artikel']) ?>" class="btn btn-danger btn-delete" title="Hapus">
                                                        <i class="fa-solid fa-trash"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>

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
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.querySelectorAll('.btn-delete').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const url = this.getAttribute('href');
                
                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: "Artikel ini akan dihapus permanen!",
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
