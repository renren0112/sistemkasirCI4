<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Sistem Kasir Urban Mart">
    <meta name="author" content="">

    <title>Login - Urban Mart POS</title>

    <!-- Menggunakan Font & Icon dari Aset Frontend Lokal -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Jika ingin offline total, pastikan folder vendor ada di public/frontend/assets -->
    <link href="<?= base_url('frontend/assets/vendor/bootstrap/css/bootstrap.min.css'); ?>" rel="stylesheet">
    <link href="<?= base_url('frontend/assets/vendor/bootstrap-icons/bootstrap-icons.css'); ?>" rel="stylesheet">
    <link href="<?= base_url('frontend/assets/vendor/boxicons/css/boxicons.min.css'); ?>" rel="stylesheet">

    <!-- Kita gunakan CSS SB Admin 2 dari CDN sebagai fallback utama layout login -->
    <!-- Jika ingin offline, Anda perlu download sb-admin-2.min.css dan taruh di public/css/ -->
    <link href="https://startbootstrap.github.io/startbootstrap-sb-admin-2/css/sb-admin-2.min.css" rel="stylesheet">

    <style>
        body {
            /* Background Modern Urban Mart */
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card-login {
            border: 0;
            border-radius: 1rem;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            overflow: hidden;
        }
        .login-title {
            font-weight: 800;
            color: #2563eb;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .btn-user {
            font-size: 0.9rem;
            border-radius: 50px;
            padding: 0.75rem 1rem;
            letter-spacing: 0.5px;
            font-weight: 600;
            transition: 0.3s;
        }
        .btn-user:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(37, 99, 235, 0.4);
        }
        .form-control-user {
            border-radius: 50px;
            padding: 1.5rem 1rem;
            height: auto;
            border: 1px solid #e2e8f0;
        }
        .form-control-user:focus {
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.2);
            border-color: #2563eb;
        }
    </style>
</head>

<body>

    <div class="container">
        <!-- Outer Row -->
        <div class="row justify-content-center">
            <div class="col-xl-5 col-lg-6 col-md-8">
                <div class="card o-hidden border-0 shadow-lg card-login">
                    <div class="card-body p-0">
                        <!-- Nested Row within Card Body -->
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="p-5">
                                    <div class="text-center">
                                        <div class="mb-4">
                                            <!-- Icon Keranjang Belanja -->
                                            <i class="bi bi-bag-check-fill text-primary" style="font-size: 3rem;"></i>
                                        </div>
                                        <h1 class="h4 text-gray-900 mb-2 font-weight-bold">Selamat Datang!</h1>
                                        <p class="mb-4 text-gray-600">Sistem Kasir <span class="login-title">Urban Mart</span></p>
                                    </div>

                                    <!-- Alert Error -->
                                    <?php if(session()->getFlashdata('error')): ?>
                                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                            <i class="bi bi-exclamation-triangle-fill mr-2"></i>
                                            <?= session()->getFlashdata('error') ?>
                                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                    <?php endif; ?>

                                    <!-- Alert Success -->
                                    <?php if(session()->getFlashdata('success')): ?>
                                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                                            <i class="bi bi-check-circle-fill mr-2"></i>
                                            <?= session()->getFlashdata('success') ?>
                                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                    <?php endif; ?>

                                    <form class="user" action="<?= base_url('login'); ?>" method="post">
                                        <?= csrf_field(); ?>
                                        
                                        <div class="form-group">
                                            <input type="text" class="form-control form-control-user"
                                                name="username" placeholder="Masukkan Username..." required autofocus>
                                        </div>
                                        <div class="form-group">
                                            <input type="password" class="form-control form-control-user"
                                                name="password" placeholder="Password" required>
                                        </div>
                                        
                                        <button type="submit" class="btn btn-primary btn-user btn-block shadow-sm" style="background-color: #2563eb; border-color: #2563eb;">
                                            Login Masuk
                                        </button>
                                    </form>
                                    
                                    <hr>
                                    
                                    <div class="text-center">
                                        <a class="small" href="<?= base_url('forgot-password'); ?>">Lupa Password?</a>
                                    </div>

                                    <div class="text-center">
                                        <a class="small" href="<?= base_url(); ?>">Kembali ke Halaman Utama</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap core JavaScript-->
    <!-- Menggunakan JS Lokal dari folder Frontend agar konsisten -->
    <script src="<?= base_url('frontend/assets/vendor/bootstrap/js/bootstrap.bundle.min.js'); ?>"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>

</body>
</html>