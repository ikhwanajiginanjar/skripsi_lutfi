<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Visi Misi - Admin TK Diponegoro 132 Ledug</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Quill Editor -->
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    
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
            color: #333;
            margin-bottom: 10px;
        }
        .editor-container {
            background: white;
            border-radius: 10px;
            padding: 15px;
            border: 1px solid #dee2e6;
        }
        .ql-editor {
            min-height: 200px;
            font-size: 1rem;
        }
        .btn-submit {
            background-color: #2e7d32;
            border: none;
            padding: 12px 30px;
            font-weight: 600;
        }
        .btn-submit:hover {
            background-color: #1b5e20;
        }
        .footer {
            background-color: #1b5e20;
            color: rgba(255, 255, 255, 0.8);
        }
        .alert {
            border-radius: 10px;
            border: none;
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
                        <a class="nav-link active" href="<?= base_url('/admin/visimisi') ?>">Visi Misi</a>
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
        
        <!-- Error Alert -->
        <?php if (isset($error)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fa-solid fa-exclamation-triangle me-2"></i>
                <strong>⚠️ Database Error!</strong> 
                <br>Table visimisi belum dibuat. Jalankan perintah berikut di terminal:
                <br>
                <div class="mt-3 p-3" style="background: #f8f9fa; border-radius: 5px; font-family: monospace;">
                    <code>php spark migrate</code>
                    <br>
                    <code style="color: #666;">php spark db:seed VisimisiSeeder</code>
                </div>
                <small class="text-muted d-block mt-2">Setelah itu, refresh halaman ini.</small>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- Success Alert -->
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fa-solid fa-circle-check me-2"></i>
                <?= session()->getFlashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="row justify-content-center">
            <div class="col-lg-10 col-xl-9">
                
                <div class="card p-4 p-md-5">
                    <div class="d-flex align-items-center mb-4">
                        <h2 class="fw-bold text-success mb-0"><i class="fa-solid fa-pen-to-square me-2"></i> Edit Visi & Misi</h2>
                        <a href="<?= base_url('/visimisi') ?>" class="btn btn-sm btn-outline-secondary ms-auto" target="_blank">
                            <i class="fa-solid fa-eye me-1"></i> Lihat di Web
                        </a>
                    </div>
                    <hr class="my-4">

                    <form action="<?= base_url('/admin/visimisi/simpan') ?>" method="post">

                        <!-- VISI SECTION -->
                        <div class="mb-5">
                            <label for="visi" class="form-label">
                                <i class="fa-solid fa-eye text-success me-2"></i> Visi Sekolah
                            </label>
                            <textarea class="form-control" id="visi" name="visi" rows="4" placeholder="Masukkan visi sekolah..." required><?= isset($visimisi['visi']) ? esc($visimisi['visi']) : '' ?></textarea>
                            <small class="text-muted d-block mt-2">Visi adalah gambaran ideal tentang masa depan organisasi.</small>
                        </div>

                        <!-- MISI SECTION -->
                        <div class="mb-5">
                            <label for="misi" class="form-label">
                                <i class="fa-solid fa-bullseye text-success me-2"></i> Misi Sekolah
                            </label>
                            <div class="editor-container">
                                <div id="editor"><?= isset($visimisi['misi']) ? $visimisi['misi'] : '' ?></div>
                            </div>
                            <input type="hidden" id="misi" name="misi">
                            <small class="text-muted d-block mt-2">Misi adalah langkah-langkah konkrit untuk mencapai visi (format: HTML dengan pembatas &lt;li&gt;).</small>
                        </div>

                        <!-- BUTTONS -->
                        <div class="d-flex gap-2 justify-content-between">
                            <a href="<?= base_url('/dashboard') ?>" class="btn btn-secondary px-4">
                                <i class="fa-solid fa-arrow-left me-2"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-submit btn-success text-white px-4">
                                <i class="fa-solid fa-floppy-disk me-2"></i> Simpan Perubahan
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
    <!-- Quill Editor -->
    <script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
    
    <script>
        // Initialize Quill Editor
        const quill = new Quill('#editor', {
            theme: 'snow',
            placeholder: 'Masukkan misi sekolah... Gunakan format bullet points untuk misi-misi.',
            modules: {
                toolbar: [
                    ['bold', 'italic', 'underline'],
                    ['list', 'bullet'],
                    [{ 'header': [1, 2, 3, false] }],
                    ['clean']
                ]
            }
        });

        // Isi hidden input dengan konten dari editor saat submit
        document.querySelector('form').addEventListener('submit', function(e) {
            document.getElementById('misi').value = quill.root.innerHTML;
        });
    </script>
</body>
</html>
