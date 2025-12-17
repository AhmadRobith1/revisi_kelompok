<?php
require_once 'app/Models/Laporan.php';

class LaporanController
{

    public function daftarLaporan()
{
    $laporan = new Laporan();

    $start = $_GET['start_date'] ?? "";
    $end   = $_GET['end_date'] ?? "";
    $paket = $_GET['nama_paket'] ?? "";

    $result = $laporan->filterLaporanLengkap($start, $end, $paket);

    $data = [];
    $totalPendapatan = 0;

    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
        $totalPendapatan += $row['pendapatan'];
    }

    // untuk dropdown paket
    $dataPaket = $laporan->getNamaPaket();

    require 'app/Views/laporan_views.php';
}


    public function cetakLaporan()
{
    $laporan = new Laporan();

    $start = $_GET['start_date'] ?? "";
    $end   = $_GET['end_date'] ?? "";
    $paket = $_GET['nama_paket'] ?? "";

    $result = $laporan->filterLaporanLengkap($start, $end, $paket);

    $data = [];
    $totalPendapatan = 0;

    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
        $totalPendapatan += $row['pendapatan'];
    }

    require 'app/Views/laporan_cetak.php';
}

}
