<?php

session_start();

require_once 'config/database.php';

// Controllers
require_once 'app/Controllers/DashboardController.php';
require_once 'app/Controllers/paketController.php';
require_once 'app/Controllers/klienController.php';
require_once 'app/Controllers/bookingController.php';
require_once 'app/Controllers/historyController.php';
require_once 'app/Controllers/laporanController.php';
require_once 'app/Controllers/authController.php';

// Default action = DASHBOARD
$action = $_GET['action'] ?? 'login';

$auth = new AuthController($koneksi);

switch ($action) {

    // ============================
    // DASHBOARD
    // ============================
    case 'index':
        (new DashboardController())->index();
        break;


    // ============================
    // AUTH
    // ============================
    case 'login':
        $auth->login();
        break;

    case 'loginProcess':
        $auth->loginProcess();
        break;


    // ============================
    // BOOKING
    // ============================
    case 'booking_views':
        (new BookingController())->daftarBooking();
        break;

    case 'tambah_booking':
        (new BookingController())->tambah();
        break;

    case 'simpan_booking':
        (new BookingController())->prosesTambah();
        break;

    case 'proses_edit_booking':
    (new BookingController())->proses_edit_booking();
        break;
    case 'hapus_booking':
        $controller = new BookingController();
        $controller->hapus_booking();
        break;



    // ============================
    // KLIEN
    // ============================
    case 'klien_views':
        (new klienController())->daftarKlien();
        break;


    // ============================
    // HISTORY
    // ============================
    case 'history_views':
        (new HistoryController())->daftarHistory();
        break;


    // ============================
    // LAPORAN
    // ============================
    case 'laporan_views':
        (new LaporanController())->daftarLaporan();
        break;

    case 'laporan_cetak':
        (new LaporanController())->cetakLaporan();
        break;


    // ============================
    // PAKET
    // ============================
    case 'paket_views':
        (new paketController())->daftarPaket();
        break;

    case 'simpan_paket':
        (new paketController())->simpanPaket();
        break;

    case 'edit_paket':
        (new paketController())->formEditPaket();
        break;

    case 'update_paket':
        (new paketController())->prosesUpdatePaket();
        break;

    case 'hapus_paket':
        (new paketController())->hapusPaket();
        break;


    // ============================
    // DEFAULT → DASHBOARD
    // ============================
    default:
        (new DashboardController())->index();
        break;
}
