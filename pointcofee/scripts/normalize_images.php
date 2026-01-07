<?php
/**
 * Normalize image filenames in assets/images to kebab-case,
 * backup the images folder, update products.image_url in DB,
 * and write a mapping file to scripts/rename_mapping.json
 *
 * Usage: php scripts/normalize_images.php
 */

require_once __DIR__ . '/../config/database.php';

$imagesDir = realpath(__DIR__ . '/../assets/images');
if (!$imagesDir || !is_dir($imagesDir)) {
    die("Images directory not found: {$imagesDir}\n");
}

$timestamp = date('Ymd_His');
$backupDir = $imagesDir . '_backup_' . $timestamp;
mkdir($backupDir, 0755, true);

// Backup files
$files = scandir($imagesDir);
foreach ($files as $f) {
    if (in_array($f, ['.', '..'])) continue;
    $src = $imagesDir . DIRECTORY_SEPARATOR . $f;
    if (is_file($src)) {
        copy($src, $backupDir . DIRECTORY_SEPARATOR . $f);
    }
}

function kebabName($filename) {
    $ext = pathinfo($filename, PATHINFO_EXTENSION);
    $name = pathinfo($filename, PATHINFO_FILENAME);
    // Normalize: lowercase, replace spaces and underscores with -, remove invalid chars
    $name = strtolower($name);
    $name = preg_replace('/[\s_]+/', '-', $name);
    $name = preg_replace('/[^a-z0-9\-]/', '', $name);
    $name = preg_replace('/\-+/', '-', $name);
    $name = trim($name, '-');
    $ext = strtolower($ext);
    return $name . '.' . $ext;
}

$mapping = [];
$allowedExt = ['jpg','jpeg','png','gif','svg','webp'];

foreach ($files as $file) {
    if (in_array($file, ['.', '..'])) continue;
    $filePath = $imagesDir . DIRECTORY_SEPARATOR . $file;
    if (!is_file($filePath)) continue;

    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedExt)) continue;

    $newName = kebabName($file);
    if ($newName !== $file) {
        $newPath = $imagesDir . DIRECTORY_SEPARATOR . $newName;
        // Ensure unique name
        $i = 1;
        while (file_exists($newPath)) {
            $newName = pathinfo($newName, PATHINFO_FILENAME) . '-' . $i . '.' . $ext;
            $newPath = $imagesDir . DIRECTORY_SEPARATOR . $newName;
            $i++;
        }
        if (rename($filePath, $newPath)) {
            $mapping[$file] = $newName;
            echo "Renamed: $file -> $newName\n";
            // Update DB entries referencing the old filename
            $oldRel = 'assets/images/' . $file;
            $newRel = 'assets/images/' . $newName;

            // Update exact matches
            $stmt = mysqli_prepare($conn, "UPDATE products SET image_url = ? WHERE image_url = ? LIMIT 1");
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, 'ss', $newRel, $oldRel);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
            }

            // Update entries where only basename was stored
            $basenameOld = $file;
            $res = mysqli_query($conn, "SELECT id, image_url FROM products WHERE image_url LIKE '%" . mysqli_real_escape_string($conn, $basenameOld) . "%'");
            while ($r = mysqli_fetch_assoc($res)) {
                $cur = $r['image_url'];
                $updated = str_replace($basenameOld, $newName, $cur);
                $stmt2 = mysqli_prepare($conn, "UPDATE products SET image_url = ? WHERE id = ?");
                if ($stmt2) {
                    mysqli_stmt_bind_param($stmt2, 'si', $updated, $r['id']);
                    mysqli_stmt_execute($stmt2);
                    mysqli_stmt_close($stmt2);
                }
            }
        } else {
            echo "Failed to rename: $file\n";
        }
    }
}

file_put_contents(__DIR__ . '/rename_mapping.json', json_encode($mapping, JSON_PRETTY_PRINT));

// Close DB connection
mysqli_close($conn);

echo "Backup stored in: $backupDir\n";
echo "Mapping written to scripts/rename_mapping.json\n";
echo "Done.\n";
