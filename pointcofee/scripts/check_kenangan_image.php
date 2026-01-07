<?php
require_once __DIR__ . '/../config/database.php';
$res = mysqli_query($conn, "SELECT image_url FROM products WHERE name='Kopi Kenangan Mantan' LIMIT 1");
$row = mysqli_fetch_assoc($res);
echo isset($row['image_url']) ? $row['image_url'] . "\n" : "Not found\n";
mysqli_close($conn);
