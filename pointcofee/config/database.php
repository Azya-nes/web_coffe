<?php
/**
 * =====================================================
 * DATABASE CONNECTION
 * Point Coffee Replica - Configuration File
 * =====================================================
 */

// Konfigurasi Database
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'pointcoffee_db');

// Membuat koneksi
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Cek koneksi
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Set charset untuk mendukung karakter UTF-8
mysqli_set_charset($conn, "utf8mb4");

/**
 * Note: Jangan tutup koneksi di file ini.
 * Koneksi akan ditutup otomatis saat script selesai dijalankan,
 * atau bisa ditutup manual dengan mysqli_close($conn) di akhir file yang memanggil.
 */
?>