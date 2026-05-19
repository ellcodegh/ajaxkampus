<?php
require_once "../../config/Database.php";

// Ubah pengecekan dari nim menjadi id
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("ID tidak ditentukan!");
}

$id = $_GET['id'];

$db = new Database();
$conn = $db->connect();

// Query diganti berdasarkan id
$sql = "SELECT * FROM mahasiswa WHERE id = ?";
$row = null;

if ($stmt = $conn->prepare($sql)) {
    // "i" artinya tipe data integer untuk ID
    $stmt->bind_param("i", $id); 
    $stmt->execute();
    
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    
    $stmt->close();
    $conn->close();
}

if (!$row) {
    die("Data tidak ditemukan!");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Koreksi Data Mahasiswa</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
<div class="container">
    <h2 class="mb-4">Koreksi Data Mahasiswa</h2>
    
    <form action="../../controllers/proses_edit.php" method="POST">
        <!-- Input hidden sekarang menyimpan ID bukan NIM lama -->
        <input type="hidden" name="id" value="<?= $row['id'] ?>">
        
        <div class="mb-3">
            <label class="form-label">NIM</label>
            <input type="text" class="form-control" name="nim" value="<?= $row['nim'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" class="form-control" name="nama" value="<?= $row['nama'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Jurusan</label>
            <input type="text" class="form-control" name="jurusan" value="<?= $row['jurusan'] ?>" required>
        </div>
        
        <button type="submit" class="btn btn-success">Update Data</button>
        <a href="../../index.php" class="btn btn-secondary">Batal</a>
    </form>
</div>
</body>
</html>