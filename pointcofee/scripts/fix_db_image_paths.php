<?php
/**
 * Scan products.image_url and point to existing files under assets/images when possible.
 * Writes mapping to scripts/db_image_mapping.json
 * Usage: php scripts/fix_db_image_paths.php
 */
require_once __DIR__ . '/../config/database.php';
$imagesDir = realpath(__DIR__ . '/../assets/images');
$files = [];
foreach (scandir($imagesDir) as $f) {
    if (in_array($f, ['.', '..'])) continue;
    $files[] = $f;
}

function normalizeBase($name) {
    $name = strtolower(pathinfo($name, PATHINFO_FILENAME));
    $name = preg_replace('/[^a-z0-9]/', '', $name);
    return $name;
}

$fileIndex = [];
foreach ($files as $f) {
    $fileIndex[normalizeBase($f)] = $f;
}

$mapping = [];
$res = mysqli_query($conn, "SELECT id, image_url FROM products");
while ($r = mysqli_fetch_assoc($res)) {
    $id = $r['id'];
    $img = $r['image_url'];
    if (empty($img)) continue;
    // Check if file exists as given
    if (file_exists(__DIR__ . '/..' . DIRECTORY_SEPARATOR . $img)) continue;
    // Try to match by basename
    $basename = pathinfo($img, PATHINFO_BASENAME);
    $norm = normalizeBase($basename);
    if (isset($fileIndex[$norm])) {
        $newRel = 'assets/images/' . $fileIndex[$norm];
        $stmt = mysqli_prepare($conn, "UPDATE products SET image_url = ? WHERE id = ?");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 'si', $newRel, $id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            $mapping[$img] = $newRel;
            echo "Product #$id: $img -> $newRel\n";
        }
    } else {
        // Try fuzzy match: find first file whose normalized base contains the normalized key
        foreach ($fileIndex as $nf => $fname) {
            if (strpos($nf, $norm) !== false || strpos($norm, $nf) !== false) {
                $newRel = 'assets/images/' . $fname;
                $stmt = mysqli_prepare($conn, "UPDATE products SET image_url = ? WHERE id = ?");
                if ($stmt) {
                    mysqli_stmt_bind_param($stmt, 'si', $newRel, $id);
                    mysqli_stmt_execute($stmt);
                    mysqli_stmt_close($stmt);
                    $mapping[$img] = $newRel;
                    echo "Product #$id (fuzzy): $img -> $newRel\n";
                    break;
                }
            }
        }
    }
}

file_put_contents(__DIR__ . '/db_image_mapping.json', json_encode($mapping, JSON_PRETTY_PRINT));
mysqli_close($conn);
echo "Mapping saved to scripts/db_image_mapping.json\n";
