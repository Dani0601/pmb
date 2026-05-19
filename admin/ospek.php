<?php
session_start();

if (!isset($_SESSION['id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

require_once __DIR__ . '/../config/koneksi.php';

$data = mysqli_query($conn, "
    SELECT ospek.*, users.nama 
    FROM ospek
    JOIN users ON ospek.user_id = users.id
    ORDER BY ospek.id DESC
");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data OSPEK</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        *{
            font-family:'Poppins',sans-serif;
        }

        body{
            background:#f5f7fb;
        }

        .page-title{
            font-size:32px;
            font-weight:800;
            margin-bottom:30px;
        }

        .table-card{
            background:white;
            border-radius:25px;
            padding:30px;
            box-shadow:0 10px 35px rgba(0,0,0,.05);
        }

        .badge-pending{
            background:#fff3cd;
            color:#856404;
        }

        .badge-success{
            background:#d1e7dd;
            color:#0f5132;
        }

        .badge-danger{
            background:#f8d7da;
            color:#842029;
        }

        .btn-custom{
            border-radius:12px;
            font-weight:600;
        }
        
    </style>

</head>

<body>

<div class="container py-5">
<div class="sidebar">
        <h4 class="mb-4"><i class="bi bi-shield-lock-fill"></i> Admin PMB</h4>
        <a href="dashboard.php" class="active"><i class="bi bi-grid-fill"></i> Dashboard</a>
        <a href="pendaftaran.php"><i class="bi bi-people-fill"></i> Data Pendaftar</a>
        <a href="verifikasi.php"><i class="bi bi-patch-check-fill"></i> Verifikasi</a>
        <a href="pengumuman.php"><i class="bi bi-megaphone-fill"></i> Pengumuman</a>
        <a href="pembayaran.php"><i class="bi bi-wallet2"></i> Pembayaran</a>
        <a href="ospek.php"><i class="bi bi-mortarboard-fill"></i> OSPEK</a>
        <a href="../auth/logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </div>
    <div class="page-title">
        <i class="bi bi-mortarboard-fill"></i>
        Data Pendaftaran OSPEK
    </div>

    <div class="table-card">

        <div class="table-responsive">

            <table class="table align-middle">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Jurusan</th>
                        <th>WhatsApp</th>
                        <th>Status</th>
                        <th width="220">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <?php $no = 1; ?>
                    <?php while($d = mysqli_fetch_assoc($data)): ?>

                    <tr>

                        <td><?= $no++; ?></td>

                        <td>
                            <?= $d['nama']; ?>
                        </td>

                        <td>
                            <?= $d['jurusan']; ?>
                        </td>

                        <td>
                            <?= $d['wa']; ?>
                        </td>

                        <td>

                            <?php if($d['status'] == 'Pending'): ?>

                                <span class="badge badge-pending">
                                    Pending
                                </span>

                            <?php elseif($d['status'] == 'Disetujui'): ?>

                                <span class="badge badge-success">
                                    Disetujui
                                </span>

                            <?php else: ?>

                                <span class="badge badge-danger">
                                    Ditolak
                                </span>

                            <?php endif; ?>

                        </td>

                        <td>

                            <?php if($d['status'] == 'Pending'): ?>

                                <a href="setujui_ospek.php?id=<?= $d['id']; ?>"
                                    class="btn btn-success btn-sm btn-custom">

                                    <i class="bi bi-check-circle"></i>
                                    Setujui

                                </a>

                                <a href="tolak_ospek.php?id=<?= $d['id']; ?>"
                                    class="btn btn-danger btn-sm btn-custom">

                                    <i class="bi bi-x-circle"></i>
                                    Tolak

                                </a>

                            <?php else: ?>

                                <span class="text-secondary">
                                    Sudah diproses
                                </span>

                            <?php endif; ?>

                        </td>

                    </tr>

                    <?php endwhile; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>

</html>