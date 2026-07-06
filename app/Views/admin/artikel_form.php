<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($artikel) ? 'Edit' : 'Tambah' ?> Artikel - Admin TK Diponegoro 132 Ledug</title>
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
        }
        .editor-container {
            background: white;
            border-radius: 10px;
            border: 1px solid #dee2e6;
        }
        .ql-editor {
            min-height: 300px;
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
        .preview-gambar {
            max-width: 200px;
            max-height: 200px;
            border-radius: 10px;
            object-fit: cover;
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
        <div class="row justify-content-center">
            <div class="col-lg-10 col-xl-9">
                
                <div class="card p-4 p-md-5">
                    <div class="mb-4">
                        <h2 class="fw-bold text-success mb-0">
                            <i class="fa-solid fa-<?= isset($artikel) ? 'pen-to-square' : 'plus' ?> me-2"></i> 
                            <?= isset($artikel) ? 'Edit' : 'Tambah' ?> Artikel
                        </h2>
                    </div>
                    <hr class="my-4">

                    <form action="<?= isset($artikel) ? base_url('/admin/artikel/update/' . $artikel['id_artikel']) : base_url('/admin/artikel/simpan') ?>" method="post" enctype="multipart/form-data">

                        <!-- JUDUL -->
                        <div class="mb-4">
                            <label for="judul" class="form-label">Judul Artikel <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-lg" id="judul" name="judul" placeholder="Masukkan judul artikel" required value="<?= isset($artikel) ? esc($artikel['judul']) : '' ?>">
                        </div>

                        <!-- KATEGORI -->
                        <div class="mb-4">
                            <label for="kategori" class="form-label">Kategori <span class="text-danger">*</span></label>
                            <select class="form-select form-select-lg" id="kategori" name="kategori" required>
                                <option value="">-- Pilih Kategori --</option>
                                <option value="Perkembangan Anak" <?= isset($artikel) && $artikel['kategori'] == 'Perkembangan Anak' ? 'selected' : '' ?>>Perkembangan Anak</option>
                                <option value="Pembelajaran" <?= isset($artikel) && $artikel['kategori'] == 'Pembelajaran' ? 'selected' : '' ?>>Pembelajaran</option>
                                <option value="Kesehatan" <?= isset($artikel) && $artikel['kategori'] == 'Kesehatan' ? 'selected' : '' ?>>Kesehatan</option>
                                <option value="Parenting" <?= isset($artikel) && $artikel['kategori'] == 'Parenting' ? 'selected' : '' ?>>Parenting</option>
                                <option value="Tips & Trik" <?= isset($artikel) && $artikel['kategori'] == 'Tips & Trik' ? 'selected' : '' ?>>Tips & Trik</option>
                            </select>
                        </div>

                        <!-- GAMBAR -->
                        <div class="mb-4">
                            <label for="gambar" class="form-label">Gambar Artikel</label>
                            <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*" onchange="previewGambar(event)">
                            <small class="text-muted d-block mt-2">Format: JPG, PNG (Max 2MB)</small>
                            
                            <?php if (isset($artikel) && $artikel['gambar']): ?>
                                <div class="mt-3">
                                    <small class="text-muted">Gambar saat ini:</small>
                                    <br>
                                    <img src="<?= base_url($artikel['gambar']) ?>" alt="Preview" class="preview-gambar mt-2">
                                </div>
                            <?php endif; ?>
                            
                            <div id="previewContainer" class="mt-3"></div>
                        </div>

                        <!-- KONTEN -->
                        <div class="mb-4">
                            <label for="konten" class="form-label">Konten Artikel <span class="text-danger">*</span></label>
                            <div class="editor-container">
                                <div id="editor"><?= isset($artikel) ? $artikel['konten'] : '' ?></div>
                            </div>
                            <input type="hidden" id="konten" name="konten">
                            <small class="text-muted d-block mt-2">Gunakan toolbar di atas untuk format teks, list, dan elemen lainnya.</small>
                        </div>

                        <!-- STATUS -->
                        <div class="mb-4">
                            <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                            <div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="status" id="status_aktif" value="Aktif" required <?= !isset($artikel) || $artikel['status'] == 'Aktif' ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="status_aktif">
                                        Aktif (Tampilkan di website)
                                    </label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="status" id="status_tidak" value="Tidak Aktif" <?= isset($artikel) && $artikel['status'] == 'Tidak Aktif' ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="status_tidak">
                                        Tidak Aktif (Sembunyikan)
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- BUTTONS -->
                        <hr class="my-4">
                        <div class="d-flex gap-2 justify-content-between">
                            <a href="<?= base_url('/admin/artikel') ?>" class="btn btn-secondary px-4">
                                <i class="fa-solid fa-arrow-left me-2"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-submit btn-success text-white px-4">
                                <i class="fa-solid fa-floppy-disk me-2"></i> Simpan Artikel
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
            placeholder: 'Tuliskan konten artikel di sini...',
            modules: {
                toolbar: [
                    ['bold', 'italic', 'underline', 'strike'],
                    ['blockquote', 'code-block'],
                    [{ 'header': 1 }, { 'header': 2 }, { 'header': 3 }],
                    [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                    [{ 'script': 'sub'}, { 'script': 'super' }],
                    [{ 'indent': '-1'}, { 'indent': '+1' }],
                    [{ 'size': ['small', false, 'large', 'huge'] }],
                    [{ 'header': [false, 1, 2, 3, 4, 5, 6] }],
                    [{ 'color': [] }, { 'background': [] }],
                    [{ 'align': [] }],
                    ['clean']
                ]
            }
        });

        // Preview gambar sebelum upload
        function previewGambar(event) {
            const file = event.target.files[0];
            const preview = document.getElementById('previewContainer');
            
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.innerHTML = '<small class="text-muted d-block mb-2">Preview:</small><img src="' + e.target.result + '" alt="Preview" class="preview-gambar">';
                };
                reader.readAsDataURL(file);
            } else {
                preview.innerHTML = '';
            }
        }

        // Isi hidden input dengan konten dari editor saat submit
        document.querySelector('form').addEventListener('submit', function(e) {
            document.getElementById('konten').value = quill.root.innerHTML;
            
            // Validasi konten tidak kosong
            if (quill.getText().trim().length === 0) {
                e.preventDefault();
                alert('Konten artikel tidak boleh kosong!');
            }
        });
    </script>
</body>
</html>
