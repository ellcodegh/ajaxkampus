# Sistem Data Mahasiswa — Live Search AJAX & Export Excel/PDF

Aplikasi pengelolaan data mahasiswa berbasis **PHP Native (arsitektur MVC)** dan **MySQLi** dengan fitur pencarian langsung (*live search*) menggunakan AJAX (`fetch`), operasi CRUD lengkap, serta ekspor laporan ke format Excel dan PDF.

## Fitur Utama
- **Live Search AJAX:** Pencarian mahasiswa berdasarkan NIM atau nama secara real-time melalui endpoint `ajax/search.php`.
- **CRUD Mahasiswa:** Tambah, tampilkan, ubah, dan hapus data mahasiswa dengan prepared statements MySQLi.
- **Export Excel (`.xlsx`):** Menggunakan `phpoffice/phpspreadsheet` (`export_excel.php`).
- **Export PDF (`.pdf`):** Menggunakan `dompdf/dompdf` (`export_pdf.php`).

## Teknologi
- PHP 8.1+ Native (Arsitektur MVC, MySQLi)
- MySQL / MariaDB
- Vanilla JavaScript (`fetch` API) & Bootstrap 5
- Composer (`phpoffice/phpspreadsheet`, `dompdf/dompdf`)

## Panduan Instalasi Lokal
1. Salin folder proyek ke direktori web server lokal (misalnya `htdocs/ajaxkampus`).
2. Jalankan Composer untuk memasang dependensi:
   ```bash
   composer install
   ```
3. Buat database `kampus` di MySQL/phpMyAdmin dan impor file `kampus.sql`.
4. Cek konfigurasi koneksi pada `config/Database.php`, lalu akses `http://localhost/ajaxkampus/`.
