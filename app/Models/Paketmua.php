<?php 
require_once 'config/database.php';

class Paketmua{
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function tampilkanSemuaPaket(){
        $sql = "SELECT * FROM paket";
        $result = $this->conn->query($sql);
        // Cek jika result ada isinya
        if ($result) {
            return $result->fetch_all(MYSQLI_ASSOC);
        }
        return []; // Kembalikan array kosong jika error/kosong
    }

    // --- FITUR TAMBAH (Update: Tambah kode_paket) ---
    public function tambahPaket($kode, $nama, $deskripsi, $harga) {
        // Pastikan tabel paket kolom kode_paket bukan AUTO_INCREMENT jika ingin input manual
        $sql = "INSERT INTO paket (kode_paket, nama_paket, deskripsi, harga) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssi", $kode, $nama, $deskripsi, $harga); // asumsikan kode integer
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // --- FITUR AMBIL 1 DATA ---
    public function getPaketById($id) {
        $sql = "SELECT * FROM paket WHERE kode_paket = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    // --- FITUR UPDATE (PERBAIKAN) ---
    public function updatePaket($id, $nama, $deskripsi, $harga) {
        $sql = "UPDATE paket SET nama_paket = ?, deskripsi = ?, harga = ? WHERE kode_paket = ?";
        $stmt = $this->conn->prepare($sql);
        
        // PERUBAHAN PENTING DI SINI: "ssis"
        // s = nama (string)
        // s = deskripsi (string)
        // i = harga (integer)
        // s = id/kode_paket (string -> biar aman kalau kodenya ada hurufnya atau angka besar)
        $stmt->bind_param("ssis", $nama, $deskripsi, $harga, $id);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // --- FITUR HAPUS (PERBAIKAN "Noda Membandel") ---
    public function hapusPaketById($id) {
        
        // 2. Baru hapus Paketnya
        $sql = "DELETE FROM paket WHERE kode_paket = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $id); // Pakai "s" biar aman
        
        try {
            if ($stmt->execute()) {
                return true;
            }
            return false;
        } catch (Exception $e) {
            // Jika gagal (biasanya karena masih ada di tabel booking tapi kode di atas dimatikan)
            return false;
        }
    }
}
?>