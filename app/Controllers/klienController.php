<?php 
require_once 'app/Models/Klien.php';

class klienController{
    public function daftarKlien(){
        $klien = new Klien();
        $data = $klien->tampilkanSemuaKlien();
        require 'app/Views/klien_views.php';
    }
}

