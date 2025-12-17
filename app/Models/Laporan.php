<?php
require_once 'config/database.php';

class Laporan
{
    public $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // Semua data
    public function tampilkanSemuaLaporan()
    {
        $query = "SELECT * FROM view_laporan ORDER BY tanggal_booking DESC";
        return mysqli_query($this->conn, $query);
    }

    public function filterLaporanLengkap($start, $end, $paket)
    {
        $query = "SELECT * FROM view_laporan WHERE 1=1";

        if ($start != "" && $end != "") {
            $query .= " AND tanggal_booking BETWEEN '$start' AND '$end'";
        }

        if ($paket != "") {
            $query .= " AND nama_paket = '$paket'";
        }

        $query .= " ORDER BY tanggal_booking ASC";

        return mysqli_query($this->conn, $query);
    }


    public function hitungTotalPendapatan()
    {
        $sql = "SELECT SUM(pendapatan) AS total FROM view_laporan";
        $res = mysqli_query($this->conn, $sql);
        $row = mysqli_fetch_assoc($res);
        return $row['total'] ?? 0;
    }

    public function getNamaPaket()
    {
        $sql = "SELECT DISTINCT nama_paket FROM view_laporan ORDER BY nama_paket ASC";
        return mysqli_query($this->conn, $sql);
    }
}
