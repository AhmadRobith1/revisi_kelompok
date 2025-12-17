<?php
// app/Controllers/DashboardController.php

require_once 'app/Models/Booking.php';
require_once 'app/Models/Laporan.php';

class dashboardController
{
    public function index()
    {
        $bookingModel = new Booking();
        $laporanModel = new Laporan();

        // ambil statistic dasar
        $totalKlien      = (int) $bookingModel->hitungTotalKlien();
        $totalBooking    = (int) $bookingModel->hitungTotalBooking();
        $totalSelesai    = (int) $bookingModel->hitungBookingSelesai();
        $totalPendapatan = (float) $laporanModel->hitungTotalPendapatan();
        $totalCancel = (int) $bookingModel->hitungCancel();
        $dataPaketTerbanyak = $bookingModel->paketTerbanyak();

        // kirim ke view (variabel tersedia di view)
        require 'app/Views/index.php';
    }
}
