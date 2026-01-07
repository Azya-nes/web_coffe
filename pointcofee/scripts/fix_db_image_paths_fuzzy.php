<?php
/**
 * Try more aggressive fuzzy matching using levenshtein to map missing product images
 * to existing files under assets/images
 * Usage: php scripts/fix_db_image_paths_fuzzy.php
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
    $fileIndex[$f] = normalizeBase($f);
}

$res = mysqli_query($conn, "SELECT id, name, image_url FROM products");
$updated = [];
while ($r = mysqli_fetch_assoc($res)) {
    $id = $r['id'];
    $img = $r['image_url'];
    if (empty($img)) continue;

    if (file_exists(__DIR__ . '/..' . DIRECTORY_SEPARATOR . $img)) continue;

    $basename = pathinfo($img, PATHINFO_BASENAME);
    $norm = normalizeBase($basename);

    $best = null;
    $bestFile = null;
    foreach ($fileIndex as $fname => $fnorm) {
        $dist = levenshtein($norm, $fnorm);
        if ($best === null || $dist < $best) {
            $best = $dist;
            $bestFile = $fname;
        }
    }
    if ($best !== null) {
        // threshold: allow if best distance <= 4 or <= length/4
        $len = max(strlen($norm), 1);
        if ($best <= 4 || $best <= ($len / 4)) {
            $newRel = 'assets/images/' . $bestFile;
            $stmt = mysqli_prepare($conn, "UPDATE products SET image_url = ? WHERE id = ?");
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, 'si', $newRel, $id);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
                $updated[$img] = $newRel;
                echo "Product #$id (fuzzy2): $img -> $newRel (dist=$best)\n";
            }
        }
    }
}
file_put_contents(__DIR__ . '/db_image_mapping_fuzzy.json', json_encode($updated, JSON_PRETTY_PRINT));
mysqli_close($conn);
echo "Done. Mapping saved to scripts/db_image_mapping_fuzzy.json\n";
