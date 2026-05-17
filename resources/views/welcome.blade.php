<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Sistem Inventaris">
    <meta name="author" content="">

    <title>Selamat Datang - Sistem Inventaris</title>

    <!-- Custom fonts for this template-->
    <link href="/sbadmin/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    
    <!-- Custom styles for this template-->
    <link href="/sbadmin/css/sb-admin-2.min.css" rel="stylesheet">

    <style>
        .welcome-header {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .welcome-content {
            text-align: center;
            animation: fadeInUp 0.8s ease;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .logo-container {
            margin-bottom: 40px;
        }

        .logo-container img {
            max-width: 150px;
            height: auto;
        }

        .welcome-title {
            font-size: 48px;
            font-weight: 700;
            color: #2e59d9;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
        }

        .welcome-subtitle {
            font-size: 24px;
            color: #858796;
            margin-bottom: 40px;
            font-weight: 300;
        }

        .welcome-description {
            font-size: 16px;
            color: #858796;
            margin-bottom: 50px;
            line-height: 1.6;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .btn-welcome {
            margin: 0 10px;
            padding: 12px 40px;
            font-size: 16px;
            border-radius: 25px;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-login {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
        }

        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
            color: white;
            text-decoration: none;
        }

        .btn-register {
            background: white;
            color: #2e59d9;
            border: 2px solid #2e59d9;
        }

        .btn-register:hover {
            background: #2e59d9;
            color: white;
            text-decoration: none;
            transform: translateY(-3px);
        }

        .features {
            margin-top: 80px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
            padding: 0 20px;
        }

        .feature-item {
            padding: 20px;
        }

        .feature-icon {
            font-size: 40px;
            color: #2e59d9;
            margin-bottom: 15px;
        }

        .feature-title {
            font-size: 18px;
            font-weight: 600;
            color: #2e59d9;
            margin-bottom: 10px;
        }

        .feature-text {
            font-size: 14px;
            color: #858796;
        }
    </style>
</head>

<body class="bg-gradient-primary welcome-header">
    <div class="container">
        <div class="welcome-content">
            <!-- Logo -->
            <div class="logo-container">
                <img src="/sbadmin/logo.png" alt="Logo Inventaris">
            </div>

            <!-- Title -->
            <h1 class="welcome-title">SISTEM INVENTARIS</h1>
            <p class="welcome-subtitle">Manajemen Barang Terpadu dan Efisien</p>

            <!-- Description -->
            <p class="welcome-description">
                Selamat datang di Sistem Inventaris. Platform kami dirancang untuk membantu Anda mengelola inventori 
                dengan mudah dan efisien.
            </p>

            <!-- Action Buttons -->
            <div>
                <a href="/login" class="btn btn-welcome btn-login">
                    <i class="fas fa-sign-in-alt"></i> Masuk
                </a>
                <a href="/register" class="btn btn-welcome btn-register">
                    <i class="fas fa-user-plus"></i> Daftar
                </a>
            </div>

            <!-- Features -->
            <div class="features">
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-box"></i>
                    </div>
                    <div class="feature-title">Kelola Barang</div>
                    <div class="feature-text">Kelola semua barang inventori dengan mudah</div>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="feature-title">Laporan</div>
                    <div class="feature-text">Dapatkan laporan lengkap dan terpercaya</div>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-lock"></i>
                    </div>
                    <div class="feature-title">Aman</div>
                    <div class="feature-text">Data Anda terlindungi dengan keamanan terbaik</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="/sbadmin/vendor/jquery/jquery.min.js"></script>
    <script src="/sbadmin/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="/sbadmin/vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="/sbadmin/js/sb-admin-2.min.js"></script>
</body>

</html>
