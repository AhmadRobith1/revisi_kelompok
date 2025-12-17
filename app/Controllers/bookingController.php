<?php
require_once 'app/models/Booking.php';

class BookingController
{
    public function daftarBooking()
    {
        $booking = new Booking();

        // 1. Ambil data booking (yang sudah ada)
        $data = $booking->tampilkanSemuaBooking();

        // 2. [PERBAIKAN] Ambil data paket (agar Dropdown di Modal tidak kosong)
        $data_paket = $booking->getDaftarPaket();

        // Kirim kedua data tersebut ke view
        require 'app/Views/booking_views.php';
    }

    // [UPDATE] Load view tambah dengan membawa data paket
    public function tambah()
    {
        $bookingModel = new Booking();
        // Ambil data paket dari model untuk dropdown
        $data_paket = $bookingModel->getDaftarPaket();

        // Kirim variabel $data_paket ke view
        require 'app/Views/tambah_booking.php';
    }

    public function prosesTambah()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $booking = new Booking();
            if ($booking->tambahBooking($_POST)) {
                echo "<script>alert('Booking berhasil ditambahkan!'); window.location.href='index.php?action=booking_views';</script>";
            } else {
                echo "<script>alert('Gagal menambah booking!'); window.location.href='index.php?action=booking_views';</script>";
            }
        }
    }
    public function proses_edit_booking()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $data = [
                'id_booking' => $_POST['id_booking'],
                'nama' => $_POST['nama'],
                'no_hp' => $_POST['no_hp'],
                'email' => $_POST['email'],
                'alamat' => $_POST['alamat'],
                'kode_paket' => $_POST['kode_paket'],
                'tanggal_booking' => $_POST['tanggal_booking'],
                'tanggal_selesai' => $_POST['tanggal_selesai'],
                'status' => isset($_POST['status']) ? $_POST['status'] : null,
            ];

            $booking = new Booking();

            if ($booking->updateBooking($data)) {
                header("Location: index.php?action=booking_views");
                exit;
            } else {
                header("Location: index.php?action=booking_views");
                exit;
            }
        }
    }
    public function hapus_booking()
    {
        if (!isset($_GET['id'])) {
            header("Location: index.php?action=booking_views");
            exit;
        }

        $id = $_GET['id'];

        $booking = new Booking();

        if ($booking->hapusBooking($id)) {
            header("Location: index.php?action=booking_views");
            exit;
        } else {
            echo "<script>alert('Gagal menghapus data'); window.location='index.php?action=booking_views';</script>";
            exit;
        }
    }
}
