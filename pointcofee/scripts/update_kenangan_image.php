<?php
/**
 * Script untuk memperbarui image_url produk "Kopi Kenangan Mantan"
 * Jalankan sekali via browser atau CLI: php scripts/update_kenangan_image.php
 */

require_once __DIR__ . '/../config/database.php';

$imagePath = 'assets/images/kopi-kenangan-mantan.jpg';
$productName = 'Kopi Kenangan Mantan';

$sql = "UPDATE products SET image_url = ? WHERE name = ? LIMIT 1";
$stmt = mysqli_prepare($conn, $sql);
if (!$stmt) {
    die('Prepare failed: ' . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, 'ss', $imagePath, $productName);
$exec = mysqli_stmt_execute($stmt);

if ($exec) {
    $affected = mysqli_stmt_affected_rows($stmt);
    echo "Sukses: $affected baris diperbarui.\n";
    echo "Pastikan untuk memuat ulang halaman agar gambar muncul.\n";
} else {
    echo 'Gagal mengeksekusi query: ' . mysqli_error($conn) . "\n";
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
