<?php
// API endpoint to return products as JSON
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json; charset=utf-8');

$response = [
    'success' => false,
    'category' => null,
    'products' => []
];

$category = null;
if (isset($_GET['category']) && !empty($_GET['category'])) {
    $slug = sanitize($_GET['category']);
    $products = getProductsByCategorySlug($conn, $slug);
    $catRes = mysqli_query($conn, "SELECT name FROM categories WHERE slug = '" . escapeString($conn, $slug) . "' LIMIT 1");
    if ($catRes && mysqli_num_rows($catRes) > 0) {
        $category = mysqli_fetch_assoc($catRes)['name'];
    }
} else {
    $products = getProducts($conn);
}

// Normalize product data for JSON
foreach ($products as $p) {
    $response['products'][] = [
        'id' => (int)$p['id'],
        'name' => sanitize($p['name']),
        'description' => sanitize($p['description']),
        'price' => (float)$p['price'],
        'image' => getImageOrPlaceholder($p['image_url']),
        'category_name' => sanitize($p['category_name']),
        'category_slug' => sanitize($p['category_slug'])
    ];
}

$response['success'] = true;
$response['category'] = $category;

echo json_encode($response);
exit;