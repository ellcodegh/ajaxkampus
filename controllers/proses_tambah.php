<?php
// 1. Panggil file koneksi database menggunakan jalur aman __DIR__
require_once "../config/Database.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // 2. Tangkap data dari form
    $nim     = trim($_POST['nim']);
    $nama    = trim($_POST['nama']);
    $jurusan = trim($_POST['jurusan']);

    // Validasi input kosong
    if (empty($nim) || empty($nama) || empty($jurusan)) {
        die("Data tidak boleh kosong. <a href='../views/mahasiswa/tambah.php'>Kembali</a>");
    }

    // 3. Instansiasi Class Database dan panggil fungsinya
    $db = new Database();
    $conn = $db->connect(); // Sekarang variabel $conn sudah aktif dan berisi koneksi MySQLi

    // 4. Siapkan query INSERT menggunakan MySQLi Prepared Statement
    $sql = "INSERT INTO mahasiswa (nim, nama, jurusan) VALUES (?, ?, ?)";
    
    if ($stmt = $conn->prepare($sql)) {
        
        // "sss" artinya kita mengikat 3 data dengan tipe String (NIM, Nama, Jurusan)
        $stmt->bind_param("sss", $nim, $nama, $jurusan);
        
        // 5. Eksekusi query
        if ($stmt->execute()) {
            // Tutup statement dan koneksi demi performa server
            $stmt->close();
            $conn->close();
            
            // Redirect kembali ke halaman utama jika sukses
            header("Location: ../index.php?pesan=tambah_sukses");
            exit;
        } else {
            // Cek jika error disebabkan karena NIM duplikat (Error code 1062 di MySQL)
            if ($conn->errno === 1062) {
                die("Error: NIM '$nim' sudah terdaftar! <a href='../views/mahasiswa/tambah.php'>Kembali</a>");
            } else {
                die("Gagal mengeksekusi query: " . $conn->error);
            }
        }

    } else {
        die("Gagal menyiapkan query (Prepare Failed): " . $conn->error);
    }

} else {
    header("Location: ../index.php");
    exit;
}