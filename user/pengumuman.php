<?php
session_start();

if (!isset($_SESSION['id']) || $_SESSION['role'] != 'user') {
    header("Location: ../auth/login.php");
    exit;
}

require_once __DIR__ . '/../config/koneksi.php';

$user_id = $_SESSION['id'];

$sql = "SELECT * FROM pengumuman 
        WHERE user_id='$user_id' 
        ORDER BY id DESC LIMIT 1";

$query = mysqli_query($conn, $sql);

$data = ($query && mysqli_num_rows($query) > 0)
    ? mysqli_fetch_assoc($query)
    : [];

$pendaftaran = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT status FROM pendaftaran WHERE user_id='$user_id'")
);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengumuman Seleksi PMB</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icon -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }

        body {
            background:
                linear-gradient(rgba(255, 255, 255, 0.92),
                    rgba(255, 255, 255, 0.92)),
                url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?q=80&w=1600&auto=format&fit=crop');

            background-size: cover;
            background-position: center;
            min-height: 100vh;
        }

        /* NAVBAR */

        .custom-navbar {
            background: rgba(31, 31, 31, 0.95) !important;
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
            box-shadow: none;
            padding-top: 16px;
            padding-bottom: 16px;
        }

        .navbar-brand {
            color: white !important;
            font-weight: 800;
            font-size: 28px;
        }

        .navbar-brand span {
            color: #f4b400;
        }

        .nav-link {
            color: #dcdcdc !important;
            font-weight: 500;
            padding: 12px 18px !important;
            border-radius: 14px;
            transition: .3s;
        }

        .nav-link:hover,
        .nav-link.active {
            background: linear-gradient(135deg, #f4b400, #ffd54f);
            color: white !important;
        }

        .navbar-toggler {
            border: none !important;
            box-shadow: none !important;
        }

        /* CARD */

        .announcement-card {
            max-width: 720px;
            margin: 50px auto;
            background: white;
            border-radius: 35px;
            overflow: hidden;
            box-shadow: 0 15px 45px rgba(0, 0, 0, 0.08);
        }

        .top-header {
            background: linear-gradient(135deg, #f4b400, #ffd54f);
            padding: 40px;
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .top-header::before {
            content: '';
            position: absolute;
            width: 250px;
            height: 250px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 50%;
            top: -120px;
            right: -100px;
        }

        .top-header h2 {
            font-weight: 800;
            margin-bottom: 8px;
        }

        .top-header p {
            margin-bottom: 0;
            opacity: .9;
        }

        .content-area {
            padding: 50px;
            text-align: center;
        }

        .result-icon {
            width: 130px;
            height: 130px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: auto;
            font-size: 60px;
            margin-bottom: 25px;
        }

        .icon-success {
            background: rgba(25, 135, 84, 0.1);
            color: #198754;
        }

        .icon-danger {
            background: rgba(220, 53, 69, 0.1);
            color: #dc3545;
        }

        .icon-warning {
            background: rgba(244, 180, 0, 0.12);
            color: #f4b400;
        }

        .result-title {
            font-size: 34px;
            font-weight: 800;
            margin-bottom: 15px;
        }

        .result-text {
            color: #6c757d;
            line-height: 1.8;
            margin-bottom: 30px;
        }

        .status-box {
            background: #fff8e7;
            border-radius: 20px;
            padding: 18px;
            margin-bottom: 30px;
            color: #1f1f1f;
            font-weight: 600;
        }

        .btn-custom {
            background: linear-gradient(135deg, #f4b400, #ffd54f);
            border: none;
            color: white;
            padding: 14px 30px;
            border-radius: 50px;
            font-weight: 600;
            transition: .3s;
        }

        .btn-custom:hover {
            transform: translateY(-3px);
            color: white;
        }

        .btn-outline-custom {
            border-radius: 50px;
            padding: 14px 30px;
            font-weight: 600;
        }

        @media(max-width:768px) {

            .content-area {
                padding: 35px 25px;
            }

            .top-header {
                padding: 30px 20px;
            }

            .result-title {
                font-size: 28px;
            }
        }
    </style>

</head>

<body>

    <?php include '../layouts/navbar_user.php'; ?>

    <div class="container py-5">

        <div class="announcement-card">

            <!-- HEADER -->
            <div class="top-header">

                <h2>
                    Pengumuman Hasil Seleksi
                </h2>

                <p>
                    Sistem PMB Online UINSSC 2026
                </p>

            </div>

            <!-- CONTENT -->
            <div class="content-area">

                <?php if (isset($data['hasil'])): ?>

                    <!-- LULUS -->
                    <?php if ($data['hasil'] == 'Lulus'): ?>

                        <div class="result-icon icon-success">
                            <i class="bi bi-patch-check-fill"></i>
                        </div>

                        <div class="result-title text-success">
                            Selamat, Anda Lulus!
                        </div>

                        <p class="result-text">
                            Anda dinyatakan berhasil lolos seleksi PMB UINSSC 2026.
                            Silahkan melanjutkan proses registrasi ulang dan pembayaran administrasi.
                        </p>

                        <div class="status-box">
                            Status Seleksi :
                            <span class="text-success">
                                LULUS SELEKSI
                            </span>
                        </div>

                        <a href="pembayaran.php" class="btn btn-custom">
                            <i class="bi bi-wallet2"></i>
                            Lanjut Pembayaran
                        </a>

                    <?php else: ?>

                        <!-- TIDAK LULUS -->

                        <div class="result-icon icon-danger">
                            <i class="bi bi-x-circle-fill"></i>
                        </div>

                        <div class="result-title text-danger">
                            Maaf, Belum Lulus
                        </div>

                        <p class="result-text">
                            Terima kasih telah mengikuti proses seleksi PMB UINSSC.
                            Tetap semangat dan jangan menyerah untuk terus mencoba kesempatan berikutnya.
                        </p>

                        <div class="status-box">
                            Status Seleksi :
                            <span class="text-danger">
                                TIDAK LULUS
                            </span>
                        </div>

                    <?php endif; ?>

                <?php else: ?>

                    <!-- BELUM ADA -->

                    <div class="result-icon icon-warning">
                        <i class="bi bi-hourglass-split"></i>
                    </div>

                    <div class="result-title">
                        Pengumuman Belum Tersedia
                    </div>

                    <p class="result-text">
                        Saat ini hasil seleksi belum diumumkan.
                        Pastikan seluruh data dan dokumen sudah lengkap agar proses verifikasi dapat dilakukan.
                    </p>

                    <div class="status-box">
                        Status Pendaftaran :
                        <span class="text-warning">
                            <?= $pendaftaran['status'] ?? 'Belum Lengkap'; ?>
                        </span>
                    </div>

                    <a href="dashboard.php" class="btn btn-custom">
                        <i class="bi bi-arrow-left"></i>
                        Kembali ke Dashboard
                    </a>

                <?php endif; ?>

                <!-- BUTTON -->
                <div class="mt-4">

                    <a href="dashboard.php"
                        class="btn btn-outline-secondary btn-outline-custom">

                        <i class="bi bi-house-door-fill"></i>
                        Dashboard

                    </a>

                </div>

            </div>

        </div>

    </div>

    <?php include '../layouts/footer.php'; ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>