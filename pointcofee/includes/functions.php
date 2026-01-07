<?php
/**
 * =====================================================
 * FUNCTIONS LIBRARY
 * Point Coffee Replica - Reusable PHP Functions
 * =====================================================
 */

// Pastikan file ini tidak diakses langsung
if (!defined('DB_NAME')) {
    require_once __DIR__ . '/../config/database.php';
}

/**
 * Fungsi untuk mengambil semua produk dari database
 * 
 * @param mysqli $conn - Koneksi database
 * @param int $limit - Jumlah maksimal data (default: semua)
 * @return array - Array berisi data produk
 */
function getProducts($conn, $limit = null) {
    $sql = "SELECT p.*, c.name as category_name, c.slug as category_slug 
            FROM products p 
            INNER JOIN categories c ON p.category_id = c.id 
            ORDER BY p.created_at DESC";
    
    if ($limit !== null) {
        $sql .= " LIMIT " . intval($limit);
    }
    
    $result = mysqli_query($conn, $sql);
    
    if (!$result) {
        return [];
    }
    
    $products = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $products[] = $row;
    }
    
    return $products;
}

/**
 * Fungsi untuk mengambil produk featured (unggulan)
 * 
 * @param mysqli $conn - Koneksi database
 * @param int $limit - Jumlah maksimal data
 * @return array - Array berisi produk featured
 */
function getFeaturedProducts($conn, $limit = 6) {
    $sql = "SELECT p.*, c.name as category_name, c.slug as category_slug 
            FROM products p 
            INNER JOIN categories c ON p.category_id = c.id 
            WHERE p.is_featured = 1 
            ORDER BY p.created_at DESC 
            LIMIT " . intval($limit);
    
    $result = mysqli_query($conn, $sql);
    
    if (!$result) {
        return [];
    }
    
    $products = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $products[] = $row;
    }
    
    return $products;
}

/**
 * Fungsi untuk mengambil produk berdasarkan kategori
 * 
 * @param mysqli $conn - Koneksi database
 * @param int $category_id - ID kategori
 * @return array - Array berisi produk dari kategori tertentu
 */
function getProductsByCategory($conn, $category_id) {
    $sql = "SELECT p.*, c.name as category_name, c.slug as category_slug 
            FROM products p 
            INNER JOIN categories c ON p.category_id = c.id 
            WHERE p.category_id = ? 
            ORDER BY p.name ASC";
    
    // Menggunakan prepared statement untuk keamanan
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $category_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    $products = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $products[] = $row;
    }
    
    mysqli_stmt_close($stmt);
    return $products;
}

/**
 * Fungsi untuk mengambil produk berdasarkan slug kategori
 * 
 * @param mysqli $conn - Koneksi database
 * @param string $slug - Slug kategori (contoh: 'coffee')
 * @return array - Array berisi produk dari kategori tertentu
 */
function getProductsByCategorySlug($conn, $slug) {
    $sql = "SELECT p.*, c.name as category_name, c.slug as category_slug 
            FROM products p 
            INNER JOIN categories c ON p.category_id = c.id 
            WHERE c.slug = ? 
            ORDER BY p.name ASC";
    
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $slug);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    $products = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $products[] = $row;
    }
    
    mysqli_stmt_close($stmt);
    return $products;
}

/**
 * Fungsi untuk mengambil semua kategori
 * 
 * @param mysqli $conn - Koneksi database
 * @return array - Array berisi semua kategori
 */
function getCategories($conn) {
    $sql = "SELECT * FROM categories ORDER BY name ASC";
    $result = mysqli_query($conn, $sql);
    
    if (!$result) {
        return [];
    }
    
    $categories = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $categories[] = $row;
    }
    
    return $categories;
}

/**
 * Fungsi untuk mengambil data promo/banner
 * 
 * @param mysqli $conn - Koneksi database
 * @param int $limit - Jumlah maksimal banner (default: 5)
 * @return array - Array berisi data promosi
 */
function getPromos($conn, $limit = 5) {
    $sql = "SELECT * FROM promotions 
            WHERE valid_until >= CURDATE() 
            ORDER BY created_at DESC 
            LIMIT " . intval($limit);
    
    $result = mysqli_query($conn, $sql);
    
    if (!$result) {
        return [];
    }
    
    $promos = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $promos[] = $row;
    }
    
    return $promos;
}

/**
 * Fungsi untuk format harga ke Rupiah
 * 
 * @param float $price - Harga dalam angka
 * @return string - Format Rupiah (contoh: Rp 25.000)
 */
function formatRupiah($price) {
    return 'Rp ' . number_format($price, 0, ',', '.');
}

/**
 * Fungsi untuk sanitasi input (mencegah XSS)
 * 
 * @param string $data - Data yang akan disanitasi
 * @return string - Data yang sudah aman
 */
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

/**
 * Fungsi untuk escape string untuk query SQL (jika tidak pakai prepared statement)
 * 
 * @param mysqli $conn - Koneksi database
 * @param string $data - Data yang akan di-escape
 * @return string - Data yang sudah di-escape
 */
function escapeString($conn, $data) {
    return mysqli_real_escape_string($conn, $data);
}

/**
 * Cari file gambar di folder assets/images berdasarkan nama produk/kata kunci
 * Mengembalikan URL ke file jika ditemukan, atau null jika tidak
 */
function findImageByName($name) {
    $imagesDir = __DIR__ . '/../assets/images/';
    if (!is_dir($imagesDir) || empty($name)) return null;

    $needle = preg_replace('/[^a-z0-9]/', '', strtolower($name));

    $files = scandir($imagesDir);
    foreach ($files as $f) {
        if ($f === '.' || $f === '..') continue;
        $lower = preg_replace('/[^a-z0-9]/', '', strtolower($f));
        if (strpos($lower, $needle) !== false) {
            return IMG_URL . '/' . $f;
        }
    }

    return null;
}

/**
 * Fungsi untuk mengecek apakah gambar ada
 * Jika tidak ada, coba fallback cari berdasarkan nama (jika disediakan), jika masih tidak ada kembalikan placeholder
 * 
 * @param string $image_path - Path gambar (bisa relatif atau URL)
 * @param string|null $fallbackName - Nama produk untuk dicari di assets/images jika $image_path kosong/tidak ada
 * @return string - URL gambar atau placeholder
 */
function getImageOrPlaceholder($image_path, $fallbackName = null) {
    $placeholder = 'https://via.placeholder.com/300x300/006241/FFFFFF?text=Point+Coffee';

    // Normalisasi input
    if (!is_string($image_path)) $image_path = '';
    $image_path = trim($image_path);

    // Jika kosong -> coba cari berdasarkan nama produk, lalu placeholder
    if (empty($image_path)) {
        $found = findImageByName($fallbackName);
        return $found ? $found : $placeholder;
    }

    // Jika sudah URL http(s)
    if (filter_var($image_path, FILTER_VALIDATE_URL)) {
        return $image_path;
    }

    // Normalisasi slash (Windows path handling)
    $norm = str_replace('\\', '/', $image_path);

    // Jika absolute filesystem path (Windows C:/... atau Unix /...)
    if (preg_match('#^[A-Za-z]:/|^/#', $norm)) {
        $fileName = basename($norm);
        $candidate = __DIR__ . '/../assets/images/' . $fileName;
        if (file_exists($candidate)) {
            return IMG_URL . '/' . $fileName;
        }
        $found = findImageByName($fallbackName);
        return $found ? $found : $placeholder;
    }

    // Jika relative path (mis. assets/images/xxx.jpg atau assets/images/products/xxx.jpg)
    $assetPath = __DIR__ . '/../' . ltrim($norm, '/');
    if (file_exists($assetPath)) {
        $fileName = basename($assetPath);
        return IMG_URL . '/' . $fileName;
    }

    // Jika hanya nama file saja
    $candidate = __DIR__ . '/../assets/images/' . basename($norm);
    if (file_exists($candidate)) {
        return IMG_URL . '/' . basename($norm);
    }

    // Fallback terakhir: cari berdasar nama produk
    $found = findImageByName($fallbackName);
    return $found ? $found : $placeholder;
}
?>