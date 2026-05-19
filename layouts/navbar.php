<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">

        <a class="navbar-brand fw-bold" href="#">
            PMB Kampus
        </a>

        <button class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarNav">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav ms-auto align-items-lg-center">

                <li class="nav-item">
                    <a class="nav-link" href="#home">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#alur">Alur</a>
                </li>

                <li class="nav-item ms-lg-3 mt-3 mt-lg-0">
                    <a href="auth/login.php" class="btn btn-warning rounded-pill px-4">
                        Login
                    </a>
                </li>

            </ul>

        </div>

    </div>
</nav>

<style>
    .navbar {
        background: rgba(255, 255, 255, 0.95) !important;
        backdrop-filter: blur(10px);
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        box-shadow: none !important;
        padding: 14px 0;
    }

    .navbar-brand {
        font-size: 24px;
        font-weight: 700;
        color: #0f172a !important;
    }

    .nav-link {
        color: #334155 !important;
        font-weight: 500;
        margin-left: 10px;
        transition: 0.3s;
    }

    .nav-link:hover {
        color: #f59e0b !important;
    }

    .btn-warning {
        background: linear-gradient(135deg, #f59e0b, #facc15);
        border: none;
        color: white !important;
        font-weight: 600;
        padding: 10px 24px;
        transition: 0.3s;
    }

    .btn-warning:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(250, 204, 21, 0.3);
    }

    .navbar-toggler {
        border: none;
        box-shadow: none !important;
    }
</style>