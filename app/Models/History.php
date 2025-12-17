<?php
require_once 'config/database.php';

class History {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function tampilkanSemuaHistory() {
    $query = "SELECT * FROM view_history";
    $result = mysqli_query($this->conn, $query);
    return $result;
}


}