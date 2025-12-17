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
    <link href="css/styles2.css" rel="stylesheet" />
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
    </style>
</head>

<body class="sb-nav-fixed body-1">
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-pink">
        <!-- Navbar Brand-->
        <a class="navbar-brand ps-3" href="index.php?action=index">MUA Ainun Mardiah</a>
        <!-- Sidebar Toggle-->
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!"><i class="fas fa-bars"></i></button>
        <!-- Navbar Search-->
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
                            <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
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

        <!-- ... (Bagian Head dan Nav sama seperti sebelumnya) ... -->

        <div id="layoutSidenav_content">
            <div class="container-fluid px-4">
                <h1 class="mt-4">Paket MUA</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item active">Daftar Paket</li>
                </ol>

                <a href="index.php?action=tambah_paket" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalTambahPaket">+ Tambah Paket</a>

                <!-- ===== Modal Tambah Paket ===== -->
                <div class="modal fade" id="modalTambahPaket" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Tambah Paket</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <!-- INCLUDE FILE FORM TAMBAH -->
                                <?php include 'tambah_paket.php'; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row row-cols-1 row-cols-md-3 g-4 mb-4">
                    <?php foreach ($data as $dataPaket) {
                    ?>
                        <div class="col">
                            <div class="card card-1 h-100">

                                <div class="card-body">
                                    <h5 class="card-title fw-bold"><?= $dataPaket['nama_paket']; ?></h5>
                                    <span class="badge bg-secondary mb-2">Kode: <?= $dataPaket['kode_paket']; ?></span>
                                    <p class="text-muted" style="font-size: 14px;">
                                        <?= $dataPaket['deskripsi']; ?>
                                    </p>

                                    <h4 class="text-primary fw-bold mb-3">
                                        Rp <?= number_format($dataPaket['harga'], 0, ',', '.'); ?>
                                    </h4>

                                    <div class="d-flex justify-content-between">
                                        <a href="#"
                                            class="btn btn-warning w-50 me-2 edit-btn"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalEditPaket"

                                            data-id="<?= $dataPaket['kode_paket']; ?>"
                                            data-nama="<?= $dataPaket['nama_paket']; ?>"
                                            data-deskripsi="<?= htmlspecialchars($dataPaket['deskripsi']); ?>"
                                            data-harga="<?= $dataPaket['harga']; ?>">

                                            Edit
                                        </a>


                                        <!-- ===== Modal Tambah Paket ===== -->
                                        <div class="modal fade" id="modalEditPaket" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-lg">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Edit Paket</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <?php include 'edit_paket.php'; ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <a href="index.php?action=hapus_paket&id=<?= $dataPaket['kode_paket']; ?>"
                                            class="btn btn-danger w-50"
                                            onclick="return confirm('Yakin ingin menghapus paket ini?');">Hapus</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>

            </div>
            <!-- ... (Script JS sama seperti sebelumnya) ... -->

            <footer class="py-4 bg-light mt-auto">
                <div class="container-fluid px-4">
                    <div class="d-flex align-items-center justify-content-between small">
                        <div class="text-muted">Copyright &copy; Your Website 2023</div>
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
    <script>
        document.querySelectorAll('.edit-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelector('#modalEditPaket input[name="kode_paket"]').value = this.dataset.id;
                document.querySelector('#modalEditPaket input[name="nama_paket"]').value = this.dataset.nama;
                document.querySelector('#modalEditPaket textarea[name="deskripsi"]').value = this.dataset.deskripsi;
                document.querySelector('#modalEditPaket input[name="harga"]').value = this.dataset.harga;
            });
        });
    </script>

</body>

</html>