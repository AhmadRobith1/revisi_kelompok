<?php
require_once "app/Models/User.php";

class AuthController {

    private $user;

    public function __construct($koneksi)
    {
        $this->user = new User($koneksi); // <-- WAJIB ADA!
    }

    public function login()
    {
        require "app/Views/login.php";
    }

    public function loginProcess()
    {
        session_start();

        // Pastikan hanya dipanggil saat submit POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?action=login");
            exit;
        }

        $username = $_POST['username'] ?? null;
        $password = $_POST['password'] ?? null;

        if (!$username || !$password) {
            $_SESSION['error'] = "Form tidak boleh kosong!";
            header("Location: index.php?action=login");
            exit;
        }

        $data = $this->user->login($username, $password);

        if($data) {
            $_SESSION['user'] = $data;
            header("Location: index.php?action=dashboard");
            exit;
        } else {
            $_SESSION['error'] = "Username atau password salah!";
            header("Location: index.php?action=login");
            exit;
        }
    }

}
