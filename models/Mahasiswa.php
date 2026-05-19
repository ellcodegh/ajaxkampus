<?php
class Mahasiswa {
    private $conn;
    private $table = "mahasiswa";
    public function __construct($db) {
        $this->conn = $db;
    }
    public function getMahasiswa($keyword = "") {
        if ($keyword != "") {
            $sql = "SELECT * FROM $this->table
                    WHERE nim LIKE ?
                    OR nama LIKE ?
                    ORDER BY nama ASC";
            $stmt = $this->conn->prepare($sql);
            $search = "%{$keyword}%";
            $stmt->bind_param("ss", $search, $search);
        } else {
            $sql = "SELECT * FROM $this->table ORDER BY nama ASC";
            $stmt = $this->conn->prepare($sql);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        $data = [];
        while($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        return $data;
    }
}
?>