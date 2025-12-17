<?php 
require_once 'app/Models/History.php';

class historyController{
    public function daftarHistory(){
        $history = new History();
        $data = $history->tampilkanSemuaHistory();
        require 'app/Views/history_views.php';
    }
}

