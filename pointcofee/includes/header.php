<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Point Coffee - Tempat terbaik untuk menikmati kopi berkualitas dengan suasana nyaman">
    <meta name="keywords" content="kopi, coffee shop, point coffee, cafe">
    <title><?php echo isset($page_title) ? $page_title . ' - Point Coffee' : 'Point Coffee - Your Daily Coffee Partner'; ?></title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo CSS_URL; ?>/style.css">

    <!-- App base URL for JavaScript -->
    <script>const APP_BASE_URL = '<?php echo rtrim(BASE_URL, '/'); ?>';</script>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar" id="navbar">
        <div class="container nav-container">
            <!-- Logo -->
            <div class="nav-logo">
                <a href="<?php echo BASE_URL; ?>/index.php">
                    <img src="<?php echo IMG_URL; ?>/logo.svg" alt="Point Coffee Logo" onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                    <span class="logo-text" style="display:none;">Point Coffee</span>
                </a>
            </div>
            
            <!-- Hamburger Menu (Mobile) -->
            <button class="hamburger" id="hamburger" aria-label="Toggle Navigation">
                <span></span>
                <span></span>
                <span></span>
            </button>
            
            <!-- Navigation Links -->
            <?php $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH); ?>
            <ul class="nav-menu" id="navMenu">
                <li><a href="<?php echo BASE_URL; ?>/" class="nav-link <?php echo ($uri === '/' || $uri === rtrim(parse_url(BASE_URL, PHP_URL_PATH), '/')) ? 'active' : ''; ?>">Home</a></li>
                <li><a href="<?php echo BASE_URL; ?>/menu" class="nav-link <?php echo (strpos($uri, '/menu') !== false) ? 'active' : ''; ?>">Menu</a></li>
                <li><a href="<?php echo BASE_URL; ?>/promo" class="nav-link <?php echo (strpos($uri, '/promo') !== false) ? 'active' : ''; ?>">Promo</a></li>
                <li><a href="<?php echo BASE_URL; ?>/locations" class="nav-link <?php echo (strpos($uri, '/locations') !== false) ? 'active' : ''; ?>">Locations</a></li>
                <li><a href="<?php echo BASE_URL; ?>/contact" class="nav-link <?php echo (strpos($uri, '/contact') !== false) ? 'active' : ''; ?>">Contact</a></li>
            </ul>
            
            <!-- CTA Button -->
            <div class="nav-cta">
                <a href="#order" class="btn-order">Order Now</a>
            </div>
        </div>
    </nav>
    <div class="nav-spacer" aria-hidden="true"></div>