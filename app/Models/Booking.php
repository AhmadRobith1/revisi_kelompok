<?php
require_once 'config/database.php';

class Booking
{
    private $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function tampilkanSemuaBooking()
    {
        $query = "SELECT * FROM booking ORDER BY id_booking DESC";
        $result = mysqli_query($this->conn, $query);
        return $result;
    }

    // [BARU] Mengambil daftar paket untuk Dropdown
    public function getDaftarPaket()
    {
        $query = "SELECT kode_paket, nama_paket, harga FROM paket";
        $result = mysqli_query($this->conn, $query);

        $data = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
        return $data;
    }

    // [UPDATE] Menyimpan data dengan field baru
    public function tambahBooking($data)
    {
        $nama = htmlspecialchars($data['nama']);
        $no_hp = htmlspecialchars($data['no_hp']);
        $email = htmlspecialchars($data['email']);
        $alamat = htmlspecialchars($data['alamat']);

        // Field Baru
        $kode_paket = htmlspecialchars($data['kode_paket']);
        $tanggal_booking = htmlspecialchars($data['tanggal_booking']); // Tanggal Mulai
        $tanggal_selesai = htmlspecialchars($data['tanggal_selesai']); // Tanggal Selesai
        $status = htmlspecialchars($data['status']); // Status dari form

        $query = "INSERT INTO booking (nama, no_hp, email, alamat, kode_paket, tanggal_booking, tanggal_selesai, status) 
                  VALUES ('$nama', '$no_hp', '$email', '$alamat', '$kode_paket', '$tanggal_booking', '$tanggal_selesai', '$status')";

        return mysqli_query($this->conn, $query);
    }

    public function updateBooking($data)
    {
        $id_booking = mysqli_real_escape_string($this->conn, $data['id_booking']);
        $nama = mysqli_real_escape_string($this->conn, $data['nama']);
        $no_hp = mysqli_real_escape_string($this->conn, $data['no_hp']);
        $email = mysqli_real_escape_string($this->conn, $data['email']);
        $alamat = mysqli_real_escape_string($this->conn, $data['alamat']);

        $kode_paket = mysqli_real_escape_string($this->conn, $data['kode_paket']);
        $tanggal_booking = mysqli_real_escape_string($this->conn, $data['tanggal_booking']);
        $tanggal_selesai = mysqli_real_escape_string($this->conn, $data['tanggal_selesai']);

        $status = mysqli_real_escape_string($this->conn, $data['status']);

        $query = "UPDATE booking SET 
                nama = '$nama',
                no_hp = '$no_hp',
                email = '$email',
                alamat = '$alamat',
                kode_paket = '$kode_paket',
                tanggal_booking = '$tanggal_booking',
                tanggal_selesai = '$tanggal_selesai',
                status = '$status'
              WHERE id_booking = '$id_booking'";

        return mysqli_query($this->conn, $query);
    }





    // pastikan class Booking memiliki properti koneksi yang sama (misal $this->conn)
    public function hitungTotalKlien()
    {
        $sql = "SELECT COUNT(DISTINCT nama) AS total FROM booking";
        $res = mysqli_query($this->conn, $sql);
        $row = mysqli_fetch_assoc($res);
        return $row['total'] ?? 0;
    }

    public function hitungTotalBooking()
    {
        $sql = "SELECT COUNT(*) AS total FROM booking WHERE status IN ('pending', 'confirmed')";
        $res = mysqli_query($this->conn, $sql);
        $row = mysqli_fetch_assoc($res);

        return $row['total'] ?? 0;
    }

    public function hitungBookingSelesai()
    {
        // sesuaikan 'done' dengan value status di db jika beda (misal 'selesai')
        $sql = "SELECT COUNT(*) AS total FROM booking WHERE status = 'done'";
        $res = mysqli_query($this->conn, $sql);
        $row = mysqli_fetch_assoc($res);
        return $row['total'] ?? 0;
    }

    public function hitungCancel()
    {
        $sql = "SELECT COUNT(*) AS total FROM booking WHERE status = 'cancelled'";
        $res = mysqli_query($this->conn, $sql);
        $row = mysqli_fetch_assoc($res);
        return $row['total'] ?? 0;
    }

    public function paketTerbanyak()
    {
        $sql = "SELECT 
            p.kode_paket,
            p.nama_paket,
            COUNT(b.kode_paket) AS total_dipakai
        FROM booking b
        JOIN paket p ON b.kode_paket = p.kode_paket
        WHERE b.status = 'done'
        GROUP BY p.kode_paket, p.nama_paket
        ORDER BY total_dipakai DESC
        LIMIT 1";

        $res = mysqli_query($this->conn, $sql);
        return mysqli_fetch_assoc($res);
    }
    public function hapusBooking($id)
{
    $query = "DELETE FROM booking WHERE id_booking = ?";
    $stmt = $this->conn->prepare($query);
    $stmt->bind_param("i", $id);
    return $stmt->execute();
}

}
