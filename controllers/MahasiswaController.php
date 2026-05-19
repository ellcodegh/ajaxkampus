<?php
    require_once "../config/Database.php";
    require_once "../models/Mahasiswa.php";

    class MahasiswaController {
        private $model;
        public function __construct() {
            $database = new Database();
            $db = $database->connect();
            $this->model = new Mahasiswa($db);
        }
        public function index($keyword = "") {
            return $this->model->getMahasiswa($keyword);
        }
    }
?>