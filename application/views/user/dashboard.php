<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Pasien</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">

    <style>
        body {
            background: #f4f6f9;
        }

        .header {
            background: linear-gradient(135deg, #4facfe, #00f2fe);
            color: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 20px;
        }

        .card-menu {
            transition: 0.3s;
            border: none;
            border-radius: 15px;
        }

        .card-menu:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }

        .menu-icon {
            font-size: 40px;
            margin-bottom: 10px;
        }

        .btn-logout {
            position: absolute;
            top: 20px;
            right: 20px;
        }
    </style>
</head>

<body>

<div class="container mt-4">

    <!-- HEADER -->
    <div class="header position-relative">
        <h3>👋 Selamat Datang, Pasien</h3>
        <p>Silakan pilih menu layanan di bawah ini</p>

        <a href="<?= base_url('auth/logout'); ?>" class="btn btn-danger btn-sm btn-logout">
            Logout
        </a>
    </div>

    <!-- MENU -->
    <div class="row text-center">

        <!-- FORM PENDAFTARAN -->
        <div class="col-md-4 mb-3">
            <div class="card card-menu p-4">
                <div class="menu-icon">📝</div>
                <h5>Isi Form Pendaftaran</h5>
                <p>Daftarkan kunjungan Anda</p>
                <a href="<?= base_url('user/form'); ?>" class="btn btn-primary">
                    Buka Form
                </a>
            </div>
        </div>

        <!-- CEK STATUS -->
        <div class="col-md-4 mb-3">
            <div class="card card-menu p-4">
                <div class="menu-icon">📊</div>
                <h5>Cek Status</h5>
                <p>Lihat status pendaftaran</p>
                <a href="<?= base_url('user/status'); ?>" class="btn btn-success">
                    Lihat Status
                </a>
            </div>
        </div>

        <!-- PROFIL / INFO -->
        <div class="col-md-4 mb-3">
            <div class="card card-menu p-4">
                <div class="menu-icon">👤</div>
                <h5>Akun Saya</h5>
                <p>Informasi akun pasien</p>
                <button class="btn btn-secondary" disabled>
                    Coming Soon
                </button>
            </div>
        </div>

    </div>

</div>

</body>
</html>