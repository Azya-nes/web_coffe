<?php
// Menu page (placeholder)
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$page_title = 'Menu';
include __DIR__ . '/../includes/header.php';
?>

<?php
// Cek apakah ada filter kategori
$selectedCategory = null;
if (isset($_GET['category']) && !empty($_GET['category'])) {
    $slug = sanitize($_GET['category']);
    $products = getProductsByCategorySlug($conn, $slug);
    $catRes = mysqli_query($conn, "SELECT name FROM categories WHERE slug = '" . escapeString($conn, $slug) . "' LIMIT 1");
    if ($catRes && mysqli_num_rows($catRes) > 0) {
        $selectedCategory = mysqli_fetch_assoc($catRes)['name'];
    }
} else {
    $products = getProducts($conn);
}
?>

<section class="page-content container">
    <div class="section-header">
        <h1 class="section-title"><?php echo $selectedCategory ? sanitize($selectedCategory) : 'Our Menu'; ?></h1>
        <p class="section-subtitle"><?php echo $selectedCategory ? 'Daftar ' . sanitize($selectedCategory) . ' kami.' : 'Daftar menu kami yang tersedia.'; ?></p>
    </div>

    <div class="products-grid">
        <?php if (!empty($products)): ?>
            <?php foreach ($products as $product): ?>
                <div class="product-card">
                    <div class="product-image">
                        <img src="<?php echo getImageOrPlaceholder($product['image_url'], $product['name']); ?>" 
                             alt="<?php echo sanitize($product['name']); ?>">
                        <span class="product-badge"><?php echo sanitize($product['category_name']); ?></span>
                    </div>
                    <div class="product-info">
                        <h3 class="product-name"><?php echo sanitize($product['name']); ?></h3>
                        <p class="product-description">
                            <?php 
                            $desc = sanitize($product['description']);
                            echo strlen($desc) > 100 ? substr($desc, 0, 100) . '...' : $desc;
                            ?>
                        </p>
                        <div class="product-footer">
                            <span class="product-price"><?php echo formatRupiah($product['price']); ?></span>
                            <button class="btn-add-cart">
                                <i class="fas fa-shopping-cart"></i> Add to Cart
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="no-products">Belum ada produk untuk kategori ini.</p>
        <?php endif; ?>
    </div>

</section>

<?php include __DIR__ . '/../includes/footer.php';
