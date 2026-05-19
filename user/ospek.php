<?php
session_start();

if (!isset($_SESSION['id']) || $_SESSION['role'] != 'user') {
    header("Location: ../auth/login.php");
    exit;
}

require_once __DIR__ . '/../config/koneksi.php';

$user_id = $_SESSION['id'];

/* CEK STATUS KELULUSAN */
$query = mysqli_query($conn, "
    SELECT * FROM pengumuman 
    WHERE user_id='$user_id'
    ORDER BY id DESC LIMIT 1
");

$data = mysqli_fetch_assoc($query);

if (!$data || $data['hasil'] != 'Lulus') {
    header("Location: pengumuman.php");
    exit;
}

/* CEK DATA OSPEK */
$cek = mysqli_query($conn, "
    SELECT * FROM ospek 
    WHERE user_id='$user_id'
");

$ospek = mysqli_fetch_assoc($cek);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran OSPEK</title>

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
        }

        .ospek-card {
            max-width: 750px;
            margin: 50px auto;
            background: white;
            border-radius: 30px;
            overflow: hidden;
            box-shadow: 0 15px 40px rgba(0,0,0,.06);
        }

        .top-header {
            background: linear-gradient(135deg, #f4b400, #ffd54f);
            padding: 45px;
            color: white;
            text-align: center;
        }

        .top-header h1 {
            font-weight: 800;
            margin-bottom: 10px;
        }

        .content-area {
            padding: 40px;
        }

        .info-box {
            background: #fff8e7;
            padding: 20px;
            border-radius: 20px;
            margin-bottom: 30px;
        }

        .btn-custom {
            background: linear-gradient(135deg, #f4b400, #ffd54f);
            border: none;
            color: white;
            padding: 14px 25px;
            border-radius: 50px;
            font-weight: 600;
        }

        .btn-custom:hover {
            color: white;
            transform: translateY(-2px);
        }

        .status-success {
            background: rgba(25,135,84,.1);
            color: #198754;
            padding: 18px;
            border-radius: 18px;
            font-weight: 600;
        }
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
    </style>

</head>

<body>

<?php include '../layouts/navbar_user.php'; ?>

<div class="container">

    <div class="ospek-card">

        <!-- HEADER -->
        <div class="top-header">

            <i class="bi bi-mortarboard-fill fs-1"></i>

            <h1 class="mt-3">
                Pendaftaran OSPEK
            </h1>

            <p class="mb-0">
                Khusus Mahasiswa Baru Yang Lulus Seleksi PMB
            </p>

        </div>

        <!-- CONTENT -->
        <div class="content-area">

            <?php if($ospek): ?>

                <div class="status-success text-center">

                    <i class="bi bi-check-circle-fill"></i>

                    Anda sudah terdaftar sebagai peserta OSPEK.

                </div>

            <?php else: ?>

                <div class="info-box">

                    <h5 class="fw-bold mb-3">
                        Informasi Kegiatan
                    </h5>

                    <ul class="mb-0">
                        <li>Wajib diikuti seluruh mahasiswa baru</li>
                        <li>Menggunakan pakaian formal hitam putih</li>
                        <li>Membawa kartu peserta PMB</li>
                        <li>Jadwal OSPEK akan diumumkan melalui dashboard</li>
                    </ul>

                </div>

                <form action="proses_ospek.php" method="POST">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Nama Lengkap
                        </label>

                        <input type="text"
                            class="form-control"
                            value="<?= $_SESSION['nama']; ?>"
                            readonly>
                    </div>

                    <div class="mb-3">

                    <label class="form-label fw-semibold">
                        Jurusan
                    </label>

                    <select name="jurusan" class="form-select" required>

                        <option value="">Pilih Jurusan</option>

                        <option value="Teknik Informatika"
                            <?= ($d['jurusan'] ?? '') == 'Teknik Informatika' ? 'selected' : ''; ?>>
                            Teknik Informatika
                        </option>

                        <option value="Sistem Informasi"
                            <?= ($d['jurusan'] ?? '') == 'Sistem Informasi' ? 'selected' : ''; ?>>
                            Sistem Informasi
                        </option>

                    </select>

                </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">
                            Nomor WhatsApp
                        </label>

                        <input type="text"
                            name="wa"
                            class="form-control"
                            required
                            placeholder="08xxxxxxxxxx">
                    </div>

                    <button type="submit"
                        class="btn btn-custom w-100">

                        <i class="bi bi-send-fill"></i>
                        Daftar OSPEK

                    </button>

                </form>

            <?php endif; ?>

            <div class="mt-4 text-center">

                <a href="dashboard.php"
                    class="btn btn-outline-secondary rounded-pill px-4">

                    <i class="bi bi-arrow-left"></i>
                    Kembali

                </a>

            </div>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>