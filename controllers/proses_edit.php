<?php
// 1. Panggil file koneksi database
require_once __DIR__ . '/../config/Database.php';

// 2. Pastikan data dikirim via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // 3. Tangkap data dari form (Sekarang menangkap 'id', bukan 'nim_lama')
    $id      = trim($_POST['id']); 
    $nim     = trim($_POST['nim']);
    $nama    = trim($_POST['nama']);
    $jurusan = trim($_POST['jurusan']);

    // Validasi input kosong
    if (empty($id) || empty($nim) || empty($nama) || empty($jurusan)) {
        die("Semua data harus diisi! <a href='../views/mahasiswa/edit.php?id=$id'>Kembali</a>");
    }

    // 4. Hubungkan ke database
    $db = new Database();
    $conn = $db->connect();

    // 5. Query UPDATE berdasarkan id
    $sql = "UPDATE mahasiswa SET nim = ?, nama = ?, jurusan = ? WHERE id = ?";
    
    if ($stmt = $conn->prepare($sql)) {
        
        // "sssi" -> nim (string), nama (string), jurusan (string), id (integer)
        $stmt->bind_param("sssi", $nim, $nama, $jurusan, $id);
        
        // 6. Eksekusi query
        if ($stmt->execute()) {
            $stmt->close();
            $conn->close();
            
            // Redirect ke halaman utama jika sukses
            header("Location: ../index.php?pesan=edit_sukses");
            exit;
        } else {
            // Jika ada NIM kembar dengan mahasiswa lain
            if ($conn->errno === 1062) {
                die("Error: NIM '$nim' sudah digunakan oleh mahasiswa lain! <a href='../views/mahasiswa/edit.php?id=$id'>Kembali</a>");
            } else {
                die("Gagal memperbarui data: " . $conn->error);
            }
        }

    } else {
        die("Gagal menyiapkan query (Prepare Failed): " . $conn->error);
    }

} else {
    header("Location: ../index.php");
    exit;
}