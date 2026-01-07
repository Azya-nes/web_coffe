<?php
/**
 * Revert fuzzy mappings that pointed to undesirable files (like logo.svg)
 */
$mappingFile = __DIR__ . '/db_image_mapping_fuzzy.json';
if (!file_exists($mappingFile)) {
    echo "No fuzzy mapping file.\n";
    exit;
}
$map = json_decode(file_get_contents($mappingFile), true);
require_once __DIR__ . '/../config/database.php';
$reverted = [];
foreach ($map as $old => $new) {
    if (strpos($new, 'logo') !== false) {
        // revert: set products with image_url == $new back to $old
        $stmt = mysqli_prepare($conn, "UPDATE products SET image_url = ? WHERE image_url = ?");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 'ss', $old, $new);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            $reverted[$old] = $new;
            echo "Reverted $new back to $old\n";
        }
        unset($map[$old]);
    }
}
file_put_contents($mappingFile, json_encode($map, JSON_PRETTY_PRINT));
mysqli_close($conn);
echo "Done. Updated $mappingFile\n";
