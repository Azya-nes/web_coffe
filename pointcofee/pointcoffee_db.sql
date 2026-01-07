-- =====================================================
-- DATABASE: Point Coffee Replica
-- =====================================================

-- Buat Database
CREATE DATABASE IF NOT EXISTS pointcoffee_db 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE pointcoffee_db;

-- =====================================================
-- Tabel: categories
-- =====================================================
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================
-- Tabel: products
-- =====================================================
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(150) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    image_url VARCHAR(255),
    is_featured TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =====================================================
-- Tabel: promotions
-- =====================================================
CREATE TABLE promotions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    image_banner VARCHAR(255),
    valid_until DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================
-- INSERT DATA DUMMY: Categories
-- =====================================================
INSERT INTO categories (name, slug) VALUES
('Coffee', 'coffee'),
('Non Coffee', 'non-coffee'),
('Tea', 'tea'),
('Food', 'food');

-- =====================================================
-- INSERT DATA DUMMY: Products
-- =====================================================
INSERT INTO products (category_id, name, description, price, image_url, is_featured) VALUES
-- Coffee Category
(1, 'Kopi Kenangan Mantan', 'Kopi hitam dengan rasa pahit yang memorable, seperti kenangan mantan yang tak terlupakan', 25000, 'assets/images/kopi-kenangan-mantan.jpg', 1),
(1, 'Cafe Latte', 'Espresso shot dengan steamed milk yang creamy, perfect balance antara kopi dan susu', 28000, 'assets/images/cafe-latte.jpg', 1),
(1, 'Cappuccino', 'Espresso dengan foam susu tebal, tekstur yang lembut dan nikmat', 27000, 'assets/images/cappuccino-1.jpg', 1),
(1, 'Americano', 'Espresso shot dengan air panas, untuk pecinta kopi strong', 22000, 'assets/images/products/americano.jpg', 0),
(1, 'Caramel Macchiato', 'Espresso dengan vanilla syrup, steamed milk, dan caramel drizzle', 32000, 'assets/images/caramel-macchiato.jpg', 1),
(1, 'Mocha', 'Espresso dengan chocolate sauce dan steamed milk, surga bagi pecinta cokelat', 30000, 'assets/images/products/mocha.jpg', 0),

-- Non Coffee Category
(2, 'Chocolate Milkshake', 'Minuman cokelat dingin yang creamy dengan whipped cream', 28000, 'assets/images/chocolate-milkshake.jpg', 1),
(2, 'Vanilla Latte', 'Minuman susu vanilla yang hangat dan menenangkan', 26000, 'assets/images/products/vanilla-latte.jpg', 0),
(2, 'Matcha Latte', 'Green tea latte dengan rasa matcha authentic dari Jepang', 30000, 'assets/images/matcha-latte.jpg', 1),

-- Tea Category
(3, 'Thai Tea', 'Teh Thailand yang manis dengan susu kental', 20000, 'assets/images/products/thai-tea.jpg', 0),
(3, 'Lemon Tea', 'Teh dengan perasan lemon segar, menyegarkan', 18000, 'assets/images/products/lemon-tea.jpg', 0),

-- Food Category
(4, 'Croissant', 'Pastry Prancis yang renyah di luar, lembut di dalam', 22000, 'assets/images/products/croissant.jpg', 0),
(4, 'Sandwich Tuna', 'Sandwich segar dengan isian tuna mayo dan sayuran', 28000, 'assets/images/products/sandwich-tuna.jpg', 1),
(4, 'Brownies', 'Brownies cokelat lumer dengan topping kacang', 20000, 'assets/images/products/brownies.jpg', 0);

-- =====================================================
-- INSERT DATA DUMMY: Promotions
-- =====================================================
INSERT INTO promotions (title, image_banner, valid_until) VALUES
('Promo Buy 1 Get 1 - Semua Menu Kopi', 'assets/images/banners/promo-buy1get1.jpg', '2025-01-31'),
('Diskon 30% untuk Member Baru', 'assets/images/banners/promo-member-baru.jpg', '2025-02-15'),
('Happy Hour: Diskon 20% Setiap Jam 14:00-16:00', 'assets/images/banners/promo-happy-hour.jpg', '2025-12-31'),
('Paket Hemat: 2 Kopi + 1 Snack Rp 50.000', 'assets/images/banners/promo-paket-hemat.jpg', '2025-01-25');

-- =====================================================
-- SELESAI
-- =====================================================