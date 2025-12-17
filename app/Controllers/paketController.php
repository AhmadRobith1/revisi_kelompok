<?php 
require_once 'app/Models/Paketmua.php';

class paketController{
    
    // Menampilkan daftar paket
    public function daftarPaket(){
        $paket = new Paketmua();
        $data = $paket->tampilkanSemuaPaket();
        require 'app/Views/paket_views.php';
    }

    // 1. PROSES TAMBAH DATA (+ FOTO)
    public function simpanPaket() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $kode = $_POST['kode_paket']; // Ambil Input Kode
            $nama = $_POST['nama_paket'];
            $deskripsi = $_POST['deskripsi'];
            $harga = $_POST['harga'];

            // --- LOGIKA UPLOAD FOTO ---
            // Foto akan disimpan dengan nama: kode_paket.jpg (misal: 101.jpg)
            if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
                $targetDir = "uploads/";
                // Pastikan folder uploads ada
                if (!file_exists($targetDir)) {
                    mkdir($targetDir, 0777, true);
                }
                // Paksa ekstensi jadi jpg atau png, atau ambil ekstensi asli
                $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
                $fileName = $kode . "." . $ext; // Nama file = kode paket
                $targetFile = $targetDir . $fileName;
                
                move_uploaded_file($_FILES["foto"]["tmp_name"], $targetFile);
            }

            $paket = new Paketmua();
            // Kirim kode ke model
            if ($paket->tambahPaket($kode, $nama, $deskripsi, $harga)) {
                header("Location: index.php?action=paket_views&status=success_add");
            } else {
                header("Location: index.php?action=paket_views&status=error_add");
            }
            exit();
        }
    }

    // 2. MENAMPILKAN FORM EDIT
    public function formEditPaket() {
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            $paketModel = new Paketmua();
            $dataPaket = $paketModel->getPaketById($id);

            if ($dataPaket) {
                require 'app/Views/edit_paket.php';
            } else {
                echo "Data tidak ditemukan!";
            }
        }
    }

    // 3. PROSES UPDATE DATA (+ UPDATE FOTO)
    public function prosesUpdatePaket() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['kode_paket']; // ID Lama/Tetap
            $nama = $_POST['nama_paket'];
            $deskripsi = $_POST['deskripsi'];
            $harga = $_POST['harga'];

            // --- LOGIKA UPDATE FOTO ---
            // Jika ada foto baru yang diupload, timpa foto lama
            if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
                $targetDir = "uploads/";
                $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
                $fileName = $id . "." . $ext; 
                $targetFile = $targetDir . $fileName;

                // Hapus foto lama jika ekstensi beda (opsional), tapi di sini kita timpa saja
                move_uploaded_file($_FILES["foto"]["tmp_name"], $targetFile);
            }

            $paket = new Paketmua();
            if ($paket->updatePaket($id, $nama, $deskripsi, $harga)) {
                header("Location: index.php?action=paket_views&status=success_edit");
            } else {
                header("Location: index.php?action=paket_views&status=error_edit");
            }
            exit();
        }
    }

    // 4. HAPUS DATA (+ HAPUS FOTO FISIK)
    public function hapusPaket()
    {
        if (isset($_GET['id'])) {
            $id_paket = $_GET['id'];
            $paket = new Paketmua();
            
            if ($paket->hapusPaketById($id_paket)) {
                // --- HAPUS FOTO FISIK ---
                // Cek kemungkinan ekstensi file
                $possible_files = ["uploads/$id_paket.jpg", "uploads/$id_paket.png", "uploads/$id_paket.jpeg"];
                foreach($possible_files as $file){
                    if(file_exists($file)){
                        unlink($file); // Hapus file
                    }
                }

                header("Location: index.php?action=paket_views&status=success_delete");
                exit();
            } else {
                header("Location: index.php?action=paket_views&status=error_delete");
                exit();
            }
        } else {
            header("Location: index.php?action=paket_views&status=no_id");
            exit();
        }
    }
}
?>