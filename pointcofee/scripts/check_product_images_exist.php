<?php
require_once __DIR__ . '/../config/database.php';
$res = mysqli_query($conn, 'SELECT id,name,image_url FROM products');
$missing = [];
while($r = mysqli_fetch_assoc($res)) {
    $id = $r['id'];
    $url = $r['image_url'];
    $path = __DIR__ . '/..' . DIRECTORY_SEPARATOR . $url;
    if (!file_exists($path)) {
        $missing[] = [$id, $r['name'], $url];
    }
}
if (empty($missing)) {
    echo "All product images exist.\n";
} else {
    echo "Missing product image files for the following products:\n";
    foreach ($missing as $m) {
        echo "#{$m[0]} | {$m[1]} | {$m[2]}\n";
    }
}
mysqli_close($conn);
