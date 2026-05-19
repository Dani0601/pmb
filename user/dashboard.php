<?php
session_start();

if (!isset($_SESSION['id']) || $_SESSION['role'] != 'user') {
    header("Location: ../auth/login.php");
    exit;
}

require_once __DIR__ . '/../config/koneksi.php';

$user_id = $_SESSION['id'];

$sql = "SELECT p.*, 
        (SELECT COUNT(*) FROM berkas WHERE user_id='$user_id') as total_berkas 
        FROM pendaftaran p 
        WHERE p.user_id='$user_id'";

$cek = mysqli_query($conn, $sql);

$data = ($cek && mysqli_num_rows($cek) > 0)
    ? mysqli_fetch_assoc($cek)
    : [];

$status = $data['status'] ?? 'Belum Lengkap';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard PMB UINSSC</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icon -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: #f5f7fb;
            overflow-x: hidden;
        }

        /* NAVBAR */

        .custom-navbar {
            background: #1f1f1f;
            padding-top: 16px;
            padding-bottom: 16px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.05);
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

        /* CONTENT */

        .content {
            padding: 35px;
        }

        /* TOP BANNER */

        .top-banner {
            background: linear-gradient(135deg, #f4b400, #ffd54f);
            border-radius: 35px;
            padding: 50px;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .top-banner::before {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            background: rgba(255, 255, 255, .15);
            border-radius: 50%;
            top: -120px;
            right: -120px;
        }

        .top-banner h1 {
            font-size: 42px;
            font-weight: 800;
        }

        .top-banner p {
            font-size: 16px;
            opacity: .9;
        }

        .status-badge {
            background: rgba(255, 255, 255, .2);
            display: inline-block;
            padding: 12px 24px;
            border-radius: 50px;
            margin-top: 20px;
            backdrop-filter: blur(10px);
            font-weight: 600;
        }

        /* TITLE */

        .section-title {
            font-size: 30px;
            font-weight: 800;
            color: #1f1f1f;
            margin-bottom: 30px;
        }

        /* CARD */

        .menu-card {
            border-radius: 30px;
            padding: 35px;
            background: white;
            overflow: hidden;
            transition: .4s;
            height: 100%;
            box-shadow: 0 10px 35px rgba(0, 0, 0, 0.05);
        }

        .menu-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.08);
        }

        .menu-image {
            max-height: 180px;
            object-fit: contain;
            animation: floating 3s ease-in-out infinite;
        }

        .card-form {
            background: linear-gradient(135deg, #fff8e7, #ffffff);
        }

        .card-upload {
            background: linear-gradient(135deg, #f8f8f8, #ffffff);
        }

        .card-info {
            background: linear-gradient(135deg, #f1fff6, #ffffff);
        }

        .card-payment {
            background: linear-gradient(135deg, #fff9eb, #ffffff);
        }

        /* BUTTON */

        .btn-custom {
            background: linear-gradient(135deg, #f4b400, #ffd54f);
            border: none;
            color: white;
            padding: 12px 24px;
            border-radius: 50px;
            font-weight: 600;
            transition: .3s;
        }

        .btn-custom:hover {
            color: white;
            transform: translateY(-2px);
        }

        /* FLOAT IMAGE */

        @keyframes floating {
            0% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-10px);
            }

            100% {
                transform: translateY(0px);
            }
        }

        /* RESPONSIVE */

        @media(max-width:991px) {

            .navbar-collapse {
                margin-top: 20px;
            }

            .nav-link {
                margin-bottom: 10px;
            }

            .content {
                padding: 20px;
            }

            .top-banner {
                padding: 35px;
            }

            .top-banner h1 {
                font-size: 30px;
            }
        }
    </style>
</head>

<body>

   <?php include '../layouts/navbar_user.php'; ?>  

    <!-- CONTENT -->
    <div class="content">

        <!-- TOP BANNER -->
        <div class="top-banner mb-5">

            <h1>
                Halo, <?= $_SESSION['nama']; ?> 👋
            </h1>

            <p class="mt-3 mb-0">
                Selamat datang di dashboard PMB UINSSC.
                Lengkapi seluruh proses pendaftaran secara online dengan mudah dan cepat.
            </p>

            <div class="status-badge">
                <i class="bi bi-patch-check-fill"></i>
                Status Pendaftaran :
                <strong><?= $status; ?></strong>
            </div>

        </div>

        <!-- TITLE -->
        <div class="section-title">
            Menu Dashboard
        </div>

        <!-- MENU -->
        <div class="row g-4">

            <!-- FORMULIR -->
            <div class="col-lg-6">

                <div class="menu-card card-form">

                    <div class="row align-items-center">

                        <div class="col-md-7">

                            <span class="badge bg-warning text-dark px-3 py-2 mb-3">
                                PENDAFTARAN
                            </span>

                            <h3 class="fw-bold mb-3">
                                Lengkapi Biodata PMB
                            </h3>

                            <p class="text-secondary mb-4">
                                Isi data diri lengkap untuk melanjutkan proses seleksi mahasiswa baru.
                            </p>

                            <a href="formulir.php" class="btn btn-custom">
                                <i class="bi bi-pencil-square"></i>
                                Isi Formulir
                            </a>

                        </div>

                        <div class="col-md-5 text-center">

                            <img src="../assets/img/formulir.png"
                                class="img-fluid menu-image"
                                onerror="this.src='https://placehold.co/300x220/f4b400/ffffff?text=FORMULIR'">

                        </div>

                    </div>

                </div>

            </div>

            <!-- UPLOAD -->
            <div class="col-lg-6">

                <div class="menu-card card-upload">

                    <div class="row align-items-center">

                        <div class="col-md-7">

                            <span class="badge bg-dark px-3 py-2 mb-3">
                                DOKUMEN
                            </span>

                            <h3 class="fw-bold mb-3">
                                Upload Persyaratan
                            </h3>

                            <p class="text-secondary mb-4">
                                Upload dokumen seperti ijazah, foto, dan file pendukung lainnya.
                            </p>

                            <a href="upload.php" class="btn btn-dark rounded-pill px-4">
                                <i class="bi bi-cloud-upload-fill"></i>
                                Upload File
                            </a>

                        </div>

                        <div class="col-md-5 text-center">

                            <img src="../assets/img/upload.png"
                                class="img-fluid menu-image"
                                onerror="this.src='https://placehold.co/300x220/1f1f1f/ffffff?text=UPLOAD'">

                        </div>

                    </div>

                </div>

            </div>

            <!-- PENGUMUMAN -->
            <div class="col-lg-6">

                <div class="menu-card card-info">

                    <div class="row align-items-center">

                        <div class="col-md-7">

                            <span class="badge bg-success px-3 py-2 mb-3">
                                INFORMASI
                            </span>

                            <h3 class="fw-bold mb-3">
                                Hasil Seleksi PMB
                            </h3>

                            <p class="text-secondary mb-4">
                                Pantau informasi terbaru dan cek status hasil seleksi pendaftaran.
                            </p>

                            <a href="pengumuman.php" class="btn btn-success rounded-pill px-4">
                                <i class="bi bi-megaphone-fill"></i>
                                Lihat Info
                            </a>

                        </div>

                        <div class="col-md-5 text-center">

                            <img src="../assets/img/info.png"
                                class="img-fluid menu-image"
                                onerror="this.src='https://placehold.co/300x220/198754/ffffff?text=INFO'">

                        </div>

                    </div>

                </div>

            </div>

            <!-- PEMBAYARAN -->
            <div class="col-lg-6">

                <div class="menu-card card-payment">

                    <div class="row align-items-center">

                        <div class="col-md-7">

                            <span class="badge bg-warning text-dark px-3 py-2 mb-3">
                                PEMBAYARAN
                            </span>

                            <h3 class="fw-bold mb-3">
                                Upload Bukti Bayar
                            </h3>

                            <p class="text-secondary mb-4">
                                Selesaikan pembayaran registrasi dan upload bukti transaksi.
                            </p>

                            <a href="pembayaran.php" class="btn btn-custom">
                                <i class="bi bi-wallet2"></i>
                                Upload Bukti
                            </a>

                        </div>

                        <div class="col-md-5 text-center">

                            <img src="../assets/img/payment.png"
                                class="img-fluid menu-image"
                                onerror="this.src='https://placehold.co/300x220/f4b400/ffffff?text=PAYMENT'">

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>
<?php include '../layouts/footer.php'; ?>
    <!-- JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>

