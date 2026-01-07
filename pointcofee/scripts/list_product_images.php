<?php
require_once __DIR__ . '/../config/database.php';
$res = mysqli_query($conn, 'SELECT id,name,image_url FROM products');
while($r = mysqli_fetch_assoc($res)) {
    echo $r['id'] . ' | ' . $r['name'] . ' | ' . $r['image_url'] . "\n";
}
mysqli_close($conn);
