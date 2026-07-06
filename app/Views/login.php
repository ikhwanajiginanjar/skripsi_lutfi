<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - TK Diponegoro 132 Ledug</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background: linear-gradient(135deg, #1b5e20 0%, #4caf50 100%);
            min-height: 100vh;
        }
        .login-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .login-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.25);
        }
        .logo-container {
            width: 110px;
            height: 110px;
            border-radius: 50%;
            overflow: hidden;
            border: 4px solid #2e7d32;
            box-shadow: 0 4px 15px rgba(46, 125, 50, 0.25);
            background: white;
            margin: -75px auto 20px auto;
        }
        .logo-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .form-control {
            border-radius: 10px;
            padding: 12px 15px;
            border: 1px solid #dee2e6;
            transition: all 0.3s ease;
        }
        .form-control:focus {
            border-color: #2e7d32;
            box-shadow: 0 0 0 0.25rem rgba(46, 125, 50, 0.2);
        }
        .input-group-text {
            border-radius: 10px;
            border: 1px solid #dee2e6;
        }
        .btn-login {
            background-color: #2e7d32;
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-login:hover {
            background-color: #1b5e20;
            box-shadow: 0 4px 15px rgba(27, 94, 32, 0.3);
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100 py-5">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4 px-4">
                <div class="login-card p-4 mt-5">
                    <div class="logo-container">
                        <img src="<?= base_url('assets/logo.jpeg') ?>" alt="Logo TK Diponegoro 132 Ledug">
                    </div>
                    
                    <div class="text-center mb-4">
                        <h4 class="fw-bold text-success mb-1">TK DIPONEGORO 132</h4>
                        <p class="text-muted small">Silakan masuk menggunakan akun admin Anda</p>
                    </div>

                    <form action="<?= base_url('login/auth') ?>" method="post">
                        <div class="mb-3">
                            <label for="username" class="form-label small fw-bold text-secondary">Username</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted" id="user-addon"><i class="fa-solid fa-user"></i></span>
                                <input type="text" class="form-control border-start-0 ps-0" id="username" name="username" placeholder="Masukkan Username" aria-describedby="user-addon" required autocomplete="off">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label small fw-bold text-secondary">Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted" id="pass-addon"><i class="fa-solid fa-lock"></i></span>
                                <input type="password" class="form-control border-start-0 ps-0" id="password" name="password" placeholder="Masukkan Password" aria-describedby="pass-addon" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-login btn-success w-100 text-white shadow-sm mb-3">
                            <i class="fa-solid fa-right-to-bracket me-2"></i> LOGIN
                        </button>
                    </form>

                    <div class="text-center mt-3">
                        <a href="<?= base_url('/home') ?>" class="text-decoration-none text-success small fw-semibold">
                            <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Beranda
                        </a>
                    </div>
                </div>
                
                <div class="text-center mt-4 text-white-50 small">
                    &copy; 2026 TK Diponegoro 132 Ledug. All rights reserved.
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>