<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PMB UIN SSC 2026 - Penerimaan Mahasiswa Baru</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: #f8fafc;
            overflow-x: hidden;
        }

        .navbar {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            box-shadow: 0 5px 20px rgba(0, 0, 0, .05);
        }

        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            background:
                linear-gradient(rgba(15, 23, 42, .75), rgba(15, 23, 42, .85)),
                url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?q=80&w=1600&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            color: white;
            position: relative;
        }

        .hero-badge {
            background: rgba(255, 255, 255, .15);
            border: 1px solid rgba(255, 255, 255, .2);
            padding: 10px 18px;
            border-radius: 50px;
            display: inline-flex;
            gap: 10px;
            align-items: center;
            margin-bottom: 25px;
            backdrop-filter: blur(10px);
        }

        .hero h1 {
            font-size: 4rem;
            font-weight: 800;
            line-height: 1.2;
        }

        .hero h1 span {
            color: #facc15;
        }

        .hero p {
            font-size: 18px;
            opacity: .9;
            margin-top: 20px;
            margin-bottom: 35px;
        }

        .btn-main {
            background: linear-gradient(135deg, #f59e0b, #facc15);
            border: none;
            color: white;
            padding: 14px 35px;
            border-radius: 50px;
            font-weight: 600;
            box-shadow: 0 10px 25px rgba(250, 204, 21, .35);
        }

        .btn-main:hover {
            transform: translateY(-3px);
            color: white;
        }

        .btn-outline-light {
            border-radius: 50px;
            padding: 14px 35px;
        }

        .glass-card {
            background: rgba(255, 255, 255, .12);
            backdrop-filter: blur(10px);
            border-radius: 25px;
            padding: 30px;
            border: 1px solid rgba(255, 255, 255, .15);
        }

        .stats-box {
            text-align: center;
        }

        .stats-box h3 {
            font-weight: 700;
            font-size: 35px;
        }

        .section-title {
            text-align: center;
            margin-bottom: 60px;
        }

        .section-title span {
            background: #fef3c7;
            color: #d97706;
            padding: 8px 18px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 14px;
        }

        .section-title h2 {
            font-weight: 800;
            margin-top: 20px;
        }

        .alur-card {
            background: white;
            border-radius: 25px;
            padding: 35px 25px;
            text-align: center;
            height: 100%;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .05);
            transition: .3s;
            position: relative;
        }

        .alur-card:hover {
            transform: translateY(-10px);
        }

        .alur-icon {
            width: 90px;
            height: 90px;
            margin: auto;
            border-radius: 50%;
            background: linear-gradient(135deg, #f59e0b, #facc15);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 35px;
            color: white;
            margin-bottom: 25px;
        }

        .alur-number {
            position: absolute;
            top: 20px;
            right: 20px;
            background: #0f172a;
            color: white;
            width: 35px;
            height: 35px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }

        .program-card {
            background: white;
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0, 0, 0, .05);
            transition: .3s;
            height: 100%;
        }

        .program-card:hover {
            transform: translateY(-8px);
        }

        .program-top {
            background: linear-gradient(135deg, #1e293b, #334155);
            color: white;
            padding: 40px 30px;
            text-align: center;
        }

        .program-top i {
            font-size: 45px;
            margin-bottom: 15px;
        }

        .program-body {
            padding: 30px;
        }

        .cta-section {
            background: linear-gradient(135deg, #0f172a, #1e293b);
            color: white;
            border-radius: 30px;
            padding: 70px 40px;
        }

        footer {
            background: #0f172a;
            color: rgba(255, 255, 255, .7);
            padding: 25px 0;
            text-align: center;
        }

        @media(max-width:768px) {
            .hero h1 {
                font-size: 2.5rem;
            }
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <?php include 'layouts/navbar.php'; ?>

    <!-- Hero -->
    <section class="hero">

        <div class="container">
            <div class="row align-items-center">

                <div class="col-lg-7">

                    <div class="hero-badge">
                        <i class="bi bi-stars"></i>
                        PMB UIN SSC 2026 RESMI DIBUKA
                    </div>

                    <h1>
                        Bangun Masa Depan Bersama
                        <span>UIN SSC</span>
                    </h1>

                    <p>
                        Platform penerimaan mahasiswa baru berbasis digital modern,
                        cepat, aman, dan transparan untuk calon mahasiswa terbaik Indonesia.
                    </p>

                    <div class="d-flex gap-3 flex-wrap">
                        <a href="auth/register.php" class="btn btn-main">
                            <i class="bi bi-person-plus-fill"></i>
                            Daftar Sekarang
                        </a>

                        <a href="#alur" class="btn btn-outline-light">
                            <i class="bi bi-play-circle"></i>
                            Lihat Informasi
                        </a>
                    </div>

                </div>

                <div class="col-lg-5 mt-5 mt-lg-0">

                    <div class="glass-card">

                        <div class="row g-4">

                            <div class="col-6">
                                <div class="stats-box">
                                    <h3>10K+</h3>
                                    <p>Pendaftar</p>
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="stats-box">
                                    <h3>20+</h3>
                                    <p>Program Studi</p>
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="stats-box">
                                    <h3>100+</h3>
                                    <p>Beasiswa</p>
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="stats-box">
                                    <h3>24/7</h3>
                                    <p>Layanan Online</p>
                                </div>
                            </div>

                        </div>

                    </div>

                </div>

            </div>
        </div>

    </section>

    <!-- Alur -->
    <section class="py-5" id="alur">

        <div class="container">

            <div class="section-title">
                <span>ALUR PENDAFTARAN</span>
                <h2>Langkah Mudah Menjadi Mahasiswa Baru</h2>
            </div>

            <div class="row g-4">

                <div class="col-lg-3 col-md-6">
                    <div class="alur-card">
                        <div class="alur-number">1</div>
                        <div class="alur-icon">
                            <i class="bi bi-pencil-square"></i>
                        </div>

                        <h5 class="fw-bold">Registrasi Akun</h5>

                        <p class="text-secondary">
                            Buat akun PMB menggunakan email aktif dan data diri lengkap.
                        </p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="alur-card">
                        <div class="alur-number">2</div>
                        <div class="alur-icon">
                            <i class="bi bi-file-earmark-check"></i>
                        </div>

                        <h5 class="fw-bold">Upload Dokumen</h5>

                        <p class="text-secondary">
                            Lengkapi seluruh persyaratan dokumen pendaftaran online.
                        </p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="alur-card">
                        <div class="alur-number">3</div>
                        <div class="alur-icon">
                            <i class="bi bi-search"></i>
                        </div>

                        <h5 class="fw-bold">Seleksi Berkas</h5>

                        <p class="text-secondary">
                            Tim PMB akan memverifikasi dan menyeleksi data pendaftaran.
                        </p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="alur-card">
                        <div class="alur-number">4</div>
                        <div class="alur-icon">
                            <i class="bi bi-trophy"></i>
                        </div>

                        <h5 class="fw-bold">Pengumuman</h5>

                        <p class="text-secondary">
                            Lihat hasil seleksi dan lakukan daftar ulang secara online.
                        </p>
                    </div>
                </div>

            </div>

        </div>

    </section>

    <!-- Program -->
    <section class="py-5">

        <div class="container">

            <div class="section-title">
                <span>PROGRAM UNGGULAN</span>
                <h2>Pilihan Fakultas Favorit</h2>
            </div>

            <div class="row g-4">

                <div class="col-lg-4">
                    <div class="program-card">
                        <div class="program-top">
                            <i class="bi bi-laptop"></i>
                            <h4>Teknik Informatika</h4>
                        </div>

                        <div class="program-body">
                            <p>
                                Program studi modern yang fokus pada teknologi,
                                AI, software development, dan cyber security.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="program-card">
                        <div class="program-top">
                            <i class="bi bi-bank"></i>
                            <h4>Ekonomi Syariah</h4>
                        </div>

                        <div class="program-body">
                            <p>
                                Mencetak lulusan profesional dalam bidang ekonomi
                                dan keuangan syariah modern.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="program-card">
                        <div class="program-top">
                            <i class="bi bi-heart-pulse"></i>
                            <h4>Kesehatan Masyarakat</h4>
                        </div>

                        <div class="program-body">
                            <p>
                                Fokus pada pelayanan kesehatan masyarakat dan
                                pengembangan kesehatan modern.
                            </p>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </section>

    <!-- CTA -->
    <section class="py-5">

        <div class="container">

            <div class="cta-section text-center">

                <h2 class="fw-bold mb-3">
                    Ayo Bergabung Bersama UIN SSC
                </h2>

                <p class="mb-4 opacity-75">
                    Jadilah bagian dari generasi unggul, modern,
                    dan berprestasi bersama kampus terbaik.
                </p>

                <a href="auth/register.php" class="btn btn-main">
                    <i class="bi bi-send-fill"></i>
                    Mulai Pendaftaran
                </a>

            </div>

        </div>

    </section>

    <!-- Footer -->
    <?php include 'layouts/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>