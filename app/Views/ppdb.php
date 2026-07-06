<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPDB Online - TK Diponegoro 132 Ledug</title>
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
        .btn-submit {
            background-color: #2e7d32;
            border: none;
            border-radius: 10px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-submit:hover {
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
                        <a class="nav-link" href="<?= base_url('/visimisi') ?>">Visi Misi</a>
                    </li>
                    <li class="nav-item px-2">
                        <a class="nav-link" href="<?= base_url('/edukasi') ?>">Edukasi</a>
                    </li>
                    <li class="nav-item px-2">
                        <a class="nav-link active" href="<?= base_url('/ppdb') ?>">PPDB</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- HEADER BANNER -->
    <header class="header-banner text-center shadow-sm">
        <div class="container">
            <h1 class="display-5 fw-bold mb-2">Penerimaan Peserta Didik Baru (PPDB)</h1>
            <p class="lead mb-0 opacity-90">Formulir Pendaftaran Online Calon Siswa Baru Tahun Pelajaran 2026/2027</p>
        </div>
    </header>

    <!-- CONTENT -->
    <main class="container my-5 py-3">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-xl-9">
                <div class="card form-card p-4 p-md-5">
                    
                    <form id="formPPDB" action="<?= base_url('/ppdb/simpan') ?>" method="post">
                        
                        <!-- SECTION 1: DATA CALON SISWA -->
                        <h4 class="form-section-title"><i class="fa-solid fa-graduation-cap me-2"></i> Data Calon Siswa</h4>
                        
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="nama_siswa" class="form-label fw-semibold text-secondary">Nama Lengkap Siswa <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nama_siswa" name="nama_siswa" placeholder="Contoh: Budi Pratama" required>
                            </div>
                            <div class="col-md-6">
                                <label for="agama" class="form-label fw-semibold text-secondary">Agama</label>
                                <input type="text" class="form-control" id="agama" name="agama" placeholder="Contoh: Islam">
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="tempat_lahir" class="form-label fw-semibold text-secondary">Tempat Lahir</label>
                                <input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir" placeholder="Contoh: Banyumas">
                            </div>
                            <div class="col-md-6">
                                <label for="tanggal_lahir" class="form-label fw-semibold text-secondary">Tanggal Lahir</label>
                                <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir">
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="jenis_kelamin" class="form-label fw-semibold text-secondary">Jenis Kelamin</label>
                                <select class="form-select" id="jenis_kelamin" name="jenis_kelamin">
                                    <option value="Laki-laki">Laki-laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-5">
                            <label for="alamat" class="form-label fw-semibold text-secondary">Alamat Lengkap Rumah</label>
                            <textarea class="form-control" id="alamat" name="alamat" rows="3" placeholder="Tuliskan alamat lengkap beserta RT/RW, Dusun, Kelurahan, dan Kecamatan"></textarea>
                        </div>


                        <!-- SECTION 2: DATA ORANG TUA / WALI -->
                        <h4 class="form-section-title"><i class="fa-solid fa-users me-2"></i> Data Orang Tua / Wali</h4>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="nama_ayah" class="form-label fw-semibold text-secondary">Nama Lengkap Ayah</label>
                                <input type="text" class="form-control" id="nama_ayah" name="nama_ayah" placeholder="Nama lengkap ayah kandung">
                            </div>
                            <div class="col-md-6">
                                <label for="nama_ibu" class="form-label fw-semibold text-secondary">Nama Lengkap Ibu</label>
                                <input type="text" class="form-control" id="nama_ibu" name="nama_ibu" placeholder="Nama lengkap ibu kandung">
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="pekerjaan_ayah" class="form-label fw-semibold text-secondary">Pekerjaan Ayah</label>
                                <input type="text" class="form-control" id="pekerjaan_ayah" name="pekerjaan_ayah" placeholder="Contoh: Karyawan Swasta">
                            </div>
                            <div class="col-md-6">
                                <label for="pekerjaan_ibu" class="form-label fw-semibold text-secondary">Pekerjaan Ibu</label>
                                <input type="text" class="form-control" id="pekerjaan_ibu" name="pekerjaan_ibu" placeholder="Contoh: Ibu Rumah Tangga">
                            </div>
                        </div>

                        <div class="mb-5">
                            <label for="no_hp" class="form-label fw-semibold text-secondary">Nomor HP / WhatsApp Aktif Orang Tua</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted"><i class="fa-solid fa-phone"></i></span>
                                <input type="text" class="form-control" id="no_hp" name="no_hp" placeholder="Contoh: 081234567890">
                            </div>
                            <div class="form-text">Pastikan nomor aktif untuk keperluan konfirmasi hasil pendaftaran.</div>
                        </div>

                        <!-- BUTTON SUBMIT -->
                        <div class="text-center">
                            <button type="submit" id="btnSubmit" class="btn btn-submit btn-success btn-lg text-white shadow-sm px-5">
                                <i class="fa-solid fa-paper-plane me-2"></i> KIRIM PENDAFTARAN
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

    <!-- Modal Sukses Pendaftaran -->
    <div class="modal fade" id="modalSuccess" tabindex="-1" aria-labelledby="modalSuccessLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
                <div class="modal-body text-center py-5">
                    <div class="mb-4">
                        <i class="fa-solid fa-circle-check text-success" style="font-size: 60px;"></i>
                    </div>
                    <h4 class="fw-bold text-success mb-3">Pendaftaran Berhasil!</h4>
                    <p class="text-muted mb-4">Data pendaftaran Anda telah kami terima dan akan segera diproses. Kami akan menghubungi Anda melalui WhatsApp untuk hasil seleksi.</p>
                    <div class="d-flex gap-2 justify-content-center">
                        <button type="button" class="btn btn-success px-4" onclick="window.location.href='<?= base_url('/home') ?>'">
                            <i class="fa-solid fa-arrow-left me-2"></i> Kembali ke Beranda
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.getElementById('formPPDB').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const form = this;
            const submitBtn = document.getElementById('btnSubmit');
            const originalBtnText = submitBtn.innerHTML;
            
            // Disable button saat loading
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-2"></i> Mengirim...';
            
            // Submit via AJAX
            fetch(form.action, {
                method: 'POST',
                body: new FormData(form)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Reset form
                    form.reset();
                    // Tampilkan modal sukses
                    const modal = new bootstrap.Modal(document.getElementById('modalSuccess'));
                    modal.show();
                } else {
                    alert('Error: ' + data.message);
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalBtnText;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat mengirim data');
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalBtnText;
            });
        });
    </script>
</body>
</html>