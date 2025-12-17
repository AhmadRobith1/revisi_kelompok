<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Dashboard - SB Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link href="css/styles.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <style>
        /* ======= GLOBAL ======= */
        body {
            background-color: #fff7fb;
            /* soft pink pastel */
            font-family: 'Poppins', sans-serif;
            color: #3a3a3a;
        }

        /* ======= NAVBAR ======= */
        .navbar.bg-pink {
            background: linear-gradient(90deg, #d81b60, #ec407a);
            box-shadow: 0 2px 10px rgba(236, 64, 122, 0.25);
        }

        .navbar-brand {
            font-weight: 700;
            letter-spacing: .5px;
        }

        /* ======= SIDEBAR ======= */
        .sb-sidenav-dark {
            background: #ffffff !important;
            color: #d81b60;
            border-right: 1px solid #f2dce5;
        }

        .sb-sidenav .nav-link {
            color: #8b3a5e !important;
            font-weight: 500;
            border-radius: 8px;
            margin: 4px 6px;
            transition: all 0.25s ease;
        }

        .sb-sidenav .nav-link:hover {
            background-color: #f9e3ed;
            color: #d81b60 !important;
            transform: translateX(4px);
        }

        .sb-sidenav .sb-sidenav-menu-heading {
            color: #d81b60;
        }

        /* ======= CARD STYLE (Modern Soft Pink) ======= */
        .card {
            border-radius: 14px;
            border: none !important;
            box-shadow: 0 5px 15px rgba(216, 27, 96, 0.08);
        }

        .card-header {
            background: linear-gradient(90deg, #d81b60, #ec407a);
            border-radius: 14px 14px 0 0 !important;
            font-weight: bold;
        }

        /* ======= BADGE STATUS ======= */
        .badge.bg-success {
            background-color: #8bc34a !important;
        }

        .badge.bg-warning {
            background-color: #ffb74d !important;
        }

        .badge.bg-secondary {
            background-color: #b39ddb !important;
        }

        /* ======= TABLE ======= */
        .table thead {
            background-color: #fce4ec;
            color: #d81b60;
            font-weight: bold;
        }

        .table-bordered {
            border-color: #f3d5df;
        }

        .table-hover tbody tr:hover {
            background: #f9e3ed;
        }

        /* ======= FOOTER ======= */
        footer.bg-light {
            background-color: #fff0f7 !important;
            border-top: 1px solid #f3d5df;
        }

        /* ======= BUTTONS ======= */
        .btn-primary {
            background-color: #d81b60;
            border-color: #d81b60;
        }

        .btn-primary:hover {
            background-color: #c2185b;
            border-color: #c2185b;
        }

        /* ======= SCROLLBAR ======= */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-thumb {
            background: #ec407a;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-track {
            background: #ffd9e8;
        }

        /* =========================================================
   STATISTIC CARD MODERN — SOFT PINK THEME
   ========================================================= */
        .stat-card {
            padding: 22px;
            border-radius: 16px;
            color: white;
            display: flex;
            flex-direction: column;
            gap: 6px;
            position: relative;
            overflow: hidden;
            transition: 0.25s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12);
        }

        /* Icon bulat */
        .stat-icon {
            position: absolute;
            right: 18px;
            top: 18px;
            font-size: 40px;
            opacity: 0.25;
        }

        /* Title */
        .stat-title {
            font-size: 15px;
            font-weight: 600;
            opacity: 0.95;
        }

        /* Value */
        .stat-value {
            font-size: 34px;
            font-weight: 700;
            margin-top: 4px;
        }

        /* Gradient colors */
        .bg-gradient-primary {
            background: linear-gradient(135deg, #ec407a, #d81b60);
        }

        .bg-gradient-success {
            background: linear-gradient(135deg, #66bb6a, #43a047);
        }

        .bg-gradient-warning {
            background: linear-gradient(135deg, #ffb74d, #fb8c00);
        }

        .bg-gradient-dark {
            background: linear-gradient(135deg, #6a6a6a, #424242);
        }

        /* =========================================================
   WIDE CARD (Total Pendapatan)
   ========================================================= */
        .stat-card-wide {
            padding: 30px 35px;
            border-radius: 18px;
            color: white;
            position: relative;
            overflow: hidden;
            transition: 0.25s ease;
        }

        .stat-card-wide:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.18);
        }

        .wide-icon {
            position: absolute;
            right: 25px;
            top: 25px;
            font-size: 55px;
            opacity: 0.20;
        }

        .wide-title {
            font-size: 20px;
            font-weight: 600;
        }

        .wide-value {
            font-size: 42px;
            font-weight: 800;
            margin-top: 10px;
        }

        .bg-gradient-danger {
            background: linear-gradient(135deg, #e53935, #c62828);
        }
    </style>
</head>

<body class="sb-nav-fixed">
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-pink">
        <!-- Navbar Brand-->
        <a class="navbar-brand ps-3" href="index.php?action=index">MUA Ainun Mardiah</a>
        <!-- Sidebar Toggle-->
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!"><i class="fas fa-bars"></i></button>
        <!-- Logo User -->
        <form class="d-none d-md-inline-block form-inline ms-auto me-0 me-md-3 my-2 my-md-0">
        </form>
        <!-- Navbar-->
        <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="fas fa-user fa-fw"></i></a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                    <li><a class="dropdown-item" href="#!">Settings</a></li>
                    <li>
                        <hr class="dropdown-divider" />
                    </li>
                    <li><a class="dropdown-item" href="index.php?action=login">Logout</a></li>
                </ul>
            </li>
        </ul>
    </nav>
    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                <div class="sb-sidenav-menu">
                    <div class="nav">
                        <div class="sb-sidenav-menu-heading">Menu Navigasi</div>
                        <a class="nav-link" href="index.php?action=index">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-gauge"></i></div>
                            Dashboard
                        </a>
                        <a class="nav-link" href="index.php?action=klien_views">
                            <div class="sb-nav-link-icon"><i class="fas fa-users"></i></div>
                            Klien
                        </a>
                        <a class="nav-link" href="index.php?action=paket_views">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-cart-plus"></i></div>
                            Paket
                        </a>
                        <a class="nav-link" href="index.php?action=booking_views">
                            <div class="sb-nav-link-icon"><i class="fas fa-chart-area"></i></div>
                            Booking
                        </a>
                        <a class="nav-link" href="index.php?action=history_views">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-clock-rotate-left"></i></div>
                            History
                        </a>
                        <a class="nav-link" href="index.php?action=laporan_views">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-file"></i></div>
                            Laporan
                        </a>
                        <a class="nav-link" href="index.php?action=login">
                            <div class="sb-nav-link-icon"><i class="fas fa-table"></i></div>
                            Logout
                        </a>
                    </div>
                </div>
                <div class="sb-sidenav-footer">
                    <div class="small">Logged in as:</div>
                    <?php
                    echo $_SESSION['user']['nama']
                    ?>
                </div>
            </nav>
        </div>
        <div id="layoutSidenav_content">
            <div class="container-fluid px-4 py-4">

                <div class="dashboard-header mb-5">
                    <h1>MUA Ainun Mardiah</h1>
                    <span>Manajemen Data & Layanan Make Up Artist Profesional</span>
                </div>

                <!-- ====== ROW STATISTIK ====== -->
                <div class="row g-4 mb-4">

                    <!-- Total Klien -->
                    <div class="col-xl-3 col-md-6">
                        <div class="stat-card bg-gradient-primary shadow-sm">
                            <div class="stat-icon"><i class="fas fa-users"></i></div>
                            <h6 class="stat-title">Total Klien</h6>
                            <h2 class="stat-value"><?= $totalKlien ?></h2>
                        </div>
                    </div>

                    <!-- Proses -->
                    <div class="col-xl-3 col-md-6">
                        <div class="stat-card bg-gradient-success shadow-sm">
                            <div class="stat-icon"><i class="fas fa-spinner"></i></div>
                            <h6 class="stat-title">Proses</h6>
                            <h2 class="stat-value"><?= $totalBooking ?></h2>
                        </div>
                    </div>

                    <!-- Selesai -->
                    <div class="col-xl-3 col-md-6">
                        <div class="stat-card bg-gradient-warning shadow-sm">
                            <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
                            <h6 class="stat-title">Selesai</h6>
                            <h2 class="stat-value"><?= $totalSelesai ?></h2>
                        </div>
                    </div>

                    <!-- Cancel -->
                    <div class="col-xl-3 col-md-6">
                        <div class="stat-card bg-gradient-dark shadow-sm">
                            <div class="stat-icon"><i class="fas fa-ban"></i></div>
                            <h6 class="stat-title">Cancel</h6>
                            <h2 class="stat-value"><?= $totalCancel ?></h2>
                        </div>
                    </div>

                </div>
                <!-- ====== END ROW STATISTIK ====== -->


                <!-- ====== TOTAL PENDAPATAN (FULL WIDTH CARD) ====== -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="stat-card-wide bg-gradient-danger shadow-sm">
                            <div class="wide-icon"><i class="fas fa-money-bill-wave"></i></div>
                            <h4 class="wide-title">Total Pendapatan</h4>
                            <h1 class="wide-value">Rp <?= number_format($totalPendapatan, 0, ',', '.') ?></h1>
                        </div>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-12">
                        <div class="stat-card-wide bg-primary text-white shadow-sm">

                            <div class="wide-icon">
                                <i class="fas fa-crown"></i>
                            </div>

                            <h4 class="wide-title mb-1">Paket Terlaris</h4>

                            <h3 class="wide-value">
                                <?= $dataPaketTerbanyak['nama_paket'] ?>
                            </h3>

                            <p class="mt-2 mb-0" style="font-size: 18px;">
                                Dipesan sebanyak
                                <strong><?= $dataPaketTerbanyak['total_dipakai'] ?></strong> kali
                            </p>

                        </div>
                    </div>
                </div>


            </div>
        </div>
    </div>

    <!-- Footer tetap -->
    <footer class="py-4 bg-light mt-auto">
        <div class="container-fluid px-4">
            <div class="d-flex align-items-center justify-content-between small">
                <div class="text-muted">Copyright &copy; MUA Ainun Mardiah</div>
                <div>
                    <a href="#">Privacy Policy</a>
                    &middot;
                    <a href="#">Terms &amp; Conditions</a>
                </div>
            </div>
        </div>
    </footer>

    </div>

    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="js/scripts.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
    <script src="js/datatables-simple-demo.js"></script>
</body>

</html>