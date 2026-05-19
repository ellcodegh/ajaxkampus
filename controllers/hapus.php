<?php
require_once __DIR__ . '/../config/Database.php';

// Ubah pengecekan ke $_GET['id']
if (isset($_GET['id'])) {
    $id = trim($_GET['id']);
    
    $db = new Database();
    $conn = $db->connect();
    
    // Query diubah berdasarkan id
    $sql = "DELETE FROM mahasiswa WHERE id = ?";
    
    if ($stmt = $conn->prepare($sql)) {
        
        // "i" karena ID bertipe integer
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            $stmt->close();
            $conn->close();
            header("Location: ../index.php?pesan=hapus_sukses");
            exit;
        } else {
            die("Gagal menghapus data: " . $conn->error);
        }
    } else {
        die("Prepare Failed: " . $conn->error);
    }
} else {
    header("Location: ../index.php");
    exit;
}