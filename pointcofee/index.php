<?php
/**
 * =====================================================
 * HOMEPAGE - Point Coffee Replica
 * =====================================================
 */

// Include konfigurasi dan koneksi database
require_once 'config/config.php';
require_once 'config/database.php';
require_once 'includes/functions.php';

// Set page title untuk header
$page_title = 'Home';

// Ambil data dari database
$promos = getPromos($conn, 4);
$featuredProducts = getFeaturedProducts($conn, 6);
$categories = getCategories($conn);

// Include header
include 'includes/header.php';
?>


<!-- Hero Section / Slider Promo -->
<section class="hero-slider">
    <div class="slider-container">
        <?php if (!empty($promos)): ?>
            <?php foreach ($promos as $index => $promo): ?>
                <div class="slide <?php echo $index === 0 ? 'active' : ''; ?>">
                    <img src="<?php echo getImageOrPlaceholder($promo['image_banner']); ?>" 
                         alt="<?php echo sanitize($promo['title']); ?>">
                    <div class="slide-content">
                        <div class="container">
                            <h2><?php echo sanitize($promo['title']); ?></h2>
                            <p>Valid until: <?php echo date('d M Y', strtotime($promo['valid_until'])); ?></p>
                            <a href="promo.php" class="btn-primary">View Details</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
            
            <!-- Slider Navigation -->
            <button class="slider-btn prev" id="prevBtn">
                <i class="fas fa-chevron-left"></i>
            </button>
            <button class="slider-btn next" id="nextBtn">
                <i class="fas fa-chevron-right"></i>
            </button>
            
            <!-- Slider Indicators -->
            <div class="slider-indicators">
                <?php foreach ($promos as $index => $promo): ?>
                    <span class="indicator <?php echo $index === 0 ? 'active' : ''; ?>" 
                          data-slide="<?php echo $index; ?>"></span>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <!-- Fallback jika tidak ada promo -->
            <div class="slide active">
                
                <div class="slide-content">
                    <div class="container">
                        <h2>Welcome to Point Coffee</h2>
                        <p>Your Daily Coffee Partner</p>
                        <a href="menu/" class="btn-primary">Explore Menu</a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Welcome Section -->
<section class="welcome-section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Experience The Best Coffee</h2>
            <p class="section-subtitle">
                Nikmati berbagai pilihan kopi berkualitas tinggi yang diseduh dengan sempurna 
                oleh barista profesional kami. Setiap cangkir dirancang untuk memberikan 
                pengalaman kopi terbaik untuk Anda.
            </p>
        </div>
    </div>
</section>

<!-- Featured Products Section -->
<section class="featured-products">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Our Featured Menu</h2>
            <p class="section-subtitle">Pilihan favorit pelanggan kami</p>
        </div>
        
        <div class="products-grid">
            <?php if (!empty($featuredProducts)): ?>
                <?php foreach ($featuredProducts as $product): ?>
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
                                echo strlen($desc) > 80 ? substr($desc, 0, 80) . '...' : $desc;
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
                <p class="no-products">Belum ada produk featured tersedia.</p>
            <?php endif; ?>
        </div>
        
        <!-- View All Button -->
        <div class="text-center" style="margin-top: 3rem;">
            <a href="menu/" class="btn-secondary">View All Menu</a>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="categories-section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Browse by Category</h2>
            <p class="section-subtitle">Temukan menu favorit Anda berdasarkan kategori</p>
        </div>
        
        <div class="categories-grid">
            <?php if (!empty($categories)): ?>
                <?php foreach ($categories as $category): ?>
                    <a href="menu/?category=<?php echo $category['slug']; ?>" class="category-card">
                        <?php
                            // Map kategori ke file gambar di assets/images
                            $img_map = [
                                'coffee' => 'cafe-latte.jpg',
                                'non-coffee' => 'chocolate-milkshake.jpg',
                                'tea' => 'Lemon Tea.jpg',
                                'food' => 'Croissant.jpg'
                            ];
                            $imgFile = isset($img_map[$category['slug']]) ? $img_map[$category['slug']] : null;
                            $imgPath = $imgFile ? __DIR__ . '/assets/images/' . $imgFile : null;
                            if ($imgPath && file_exists($imgPath)) {
                                echo '<div class="category-image"><img src="' . IMG_URL . '/' . $imgFile . '" alt="' . sanitize($category['name']) . '"></div>';
                            } else {
                                // Fallback ke ikon jika gambar tidak ada
                                switch($category['slug']) {
                                    case 'coffee': $icon='coffee'; break;
                                    case 'non-coffee': $icon='mug-hot'; break;
                                    case 'tea': $icon='leaf'; break;
                                    case 'food': $icon='utensils'; break;
                                    default: $icon='circle'; break;
                                }
                                echo '<i class="fas fa-' . $icon . '"></i>';
                            }
                        ?>
                        <h3><?php echo sanitize($category['name']); ?></h3>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container">
        <div class="cta-content">
            <h2>Join Our Coffee Community</h2>
            <p>Dapatkan promo eksklusif dan update menu terbaru langsung ke email Anda</p>
            <form class="newsletter-form" id="newsletterForm">
                <input type="email" placeholder="Enter your email" required>
                <button type="submit" class="btn-primary">Subscribe</button>
            </form>
        </div>
    </div>
</section>

<?php
// Include footer
include 'includes/footer.php';

// Tutup koneksi database
mysqli_close($conn);
?>