<?php
require_once 'config/database.php';
class User {
    private $db;

    public function __construct($koneksi)
    {
        $this->db = $koneksi;
    }

    public function login($username, $password) {
    $query = mysqli_query($this->db,
        "SELECT * FROM user WHERE username='$username' AND password='$password'"
    );

    return mysqli_fetch_assoc($query);

}
}