<?php
/**
 * =====================================================
 * SITE CONFIGURATION
 * Base URL & Path Settings
 * =====================================================
 */

// Deteksi protocol (http atau https)
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' 
             || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";

// Deteksi domain
$domain = $_SERVER['HTTP_HOST'];

// Nama folder project (sesuaikan dengan nama folder Anda)
// Jika di root langsung (domain.com), kosongkan saja
$project_folder = '/pointcofee'; // Ubah sesuai nama folder Anda

// Base URL lengkap
define('BASE_URL', $protocol . $domain . $project_folder);

// Path untuk assets
define('ASSETS_URL', BASE_URL . '/assets');
// CSS dan JS berada langsung di folder assets/ (bukan subfolder)
define('CSS_URL', ASSETS_URL);
define('JS_URL', ASSETS_URL);
define('IMG_URL', ASSETS_URL . '/images');

/**
 * CONTOH PENGGUNAAN:
 * 
 * <link rel="stylesheet" href="<?php echo CSS_URL; ?>/style.css">
 * <script src="<?php echo JS_URL; ?>/script.js"></script>
 * <img src="<?php echo IMG_URL; ?>/logo.png">
 */
?>