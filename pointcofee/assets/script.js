/**
 * =====================================================
 * POINT COFFEE - INTERACTIVE SCRIPTS
 * Vanilla JavaScript - No Dependencies
 * =====================================================
 */

// ===== GLOBAL VARIABLES =====
let currentSlide = 0;
let slideInterval;
const SLIDE_DURATION = 4000; // 4 detik auto-slide

// ===== DOM CONTENT LOADED =====
document.addEventListener('DOMContentLoaded', function() {
    initNavbar();
    initSlider();
    initNewsletterForm();
    initSmoothScroll();
    initAnimateOnScroll();
});

// ===== NAVBAR FUNCTIONALITY =====
function initNavbar() {
    const navbar = document.getElementById('navbar');
    const hamburger = document.getElementById('hamburger');
    const navMenu = document.getElementById('navMenu');
    const navLinks = document.querySelectorAll('.nav-link');
    
    // Sticky Navbar on Scroll
    window.addEventListener('scroll', function() {
        if (window.scrollY > 100) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });
    
    // Hamburger Menu Toggle
    if (hamburger) {
        hamburger.addEventListener('click', function() {
            hamburger.classList.toggle('active');
            navMenu.classList.toggle('active');
            
            // Prevent body scroll when menu is open
            if (navMenu.classList.contains('active')) {
                document.body.style.overflow = 'hidden';
            } else {
                document.body.style.overflow = '';
            }
        });
    }
    
    // Close mobile menu when link is clicked
    navLinks.forEach(link => {
        link.addEventListener('click', function() {
            if (window.innerWidth <= 768) {
                hamburger.classList.remove('active');
                navMenu.classList.remove('active');
                document.body.style.overflow = '';
            }
        });
    });
    
    // Close mobile menu when clicking outside
    document.addEventListener('click', function(e) {
        if (!navMenu.contains(e.target) && !hamburger.contains(e.target)) {
            if (navMenu.classList.contains('active')) {
                hamburger.classList.remove('active');
                navMenu.classList.remove('active');
                document.body.style.overflow = '';
            }
        }
    });
}

// ===== HERO SLIDER FUNCTIONALITY =====
function initSlider() {
    const slides = document.querySelectorAll('.slide');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    const indicators = document.querySelectorAll('.indicator');
    
    // Jika tidak ada slide, return
    if (slides.length === 0) return;
    
    // Function to show specific slide
    function showSlide(index) {
        // Normalize index
        if (index >= slides.length) {
            currentSlide = 0;
        } else if (index < 0) {
            currentSlide = slides.length - 1;
        } else {
            currentSlide = index;
        }
        
        // Remove active class from all slides and indicators
        slides.forEach(slide => slide.classList.remove('active'));
        indicators.forEach(indicator => indicator.classList.remove('active'));
        
        // Add active class to current slide and indicator
        slides[currentSlide].classList.add('active');
        if (indicators[currentSlide]) {
            indicators[currentSlide].classList.add('active');
        }
    }
    
    // Function to go to next slide
    function nextSlide() {
        showSlide(currentSlide + 1);
    }
    
    // Function to go to previous slide
    function prevSlide() {
        showSlide(currentSlide - 1);
    }
    
    // Auto-slide functionality
    function startAutoSlide() {
        slideInterval = setInterval(nextSlide, SLIDE_DURATION);
    }
    
    function stopAutoSlide() {
        clearInterval(slideInterval);
    }
    
    // Event Listeners for buttons
    if (prevBtn) {
        prevBtn.addEventListener('click', function() {
            prevSlide();
            stopAutoSlide();
            startAutoSlide(); // Restart auto-slide after manual control
        });
    }
    
    if (nextBtn) {
        nextBtn.addEventListener('click', function() {
            nextSlide();
            stopAutoSlide();
            startAutoSlide();
        });
    }
    
    // Event Listeners for indicators
    indicators.forEach((indicator, index) => {
        indicator.addEventListener('click', function() {
            showSlide(index);
            stopAutoSlide();
            startAutoSlide();
        });
    });
    
    // Pause auto-slide on hover
    const sliderContainer = document.querySelector('.slider-container');
    if (sliderContainer) {
        sliderContainer.addEventListener('mouseenter', stopAutoSlide);
        sliderContainer.addEventListener('mouseleave', startAutoSlide);
    }
    
    // Keyboard navigation
    document.addEventListener('keydown', function(e) {
        if (e.key === 'ArrowLeft') {
            prevSlide();
            stopAutoSlide();
            startAutoSlide();
        } else if (e.key === 'ArrowRight') {
            nextSlide();
            stopAutoSlide();
            startAutoSlide();
        }
    });
    
    // Touch/Swipe support for mobile
    let touchStartX = 0;
    let touchEndX = 0;
    
    if (sliderContainer) {
        sliderContainer.addEventListener('touchstart', function(e) {
            touchStartX = e.changedTouches[0].screenX;
        });
        
        sliderContainer.addEventListener('touchend', function(e) {
            touchEndX = e.changedTouches[0].screenX;
            handleSwipe();
        });
    }
    
    function handleSwipe() {
        const swipeThreshold = 50;
        const diff = touchStartX - touchEndX;
        
        if (Math.abs(diff) > swipeThreshold) {
            if (diff > 0) {
                // Swipe left - next slide
                nextSlide();
            } else {
                // Swipe right - previous slide
                prevSlide();
            }
            stopAutoSlide();
            startAutoSlide();
        }
    }
    
    // Start auto-slide on page load
    startAutoSlide();
}

// ===== NEWSLETTER FORM =====
function initNewsletterForm() {
    const form = document.getElementById('newsletterForm');
    
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const emailInput = form.querySelector('input[type="email"]');
            const email = emailInput.value;
            
            // Simple validation
            if (validateEmail(email)) {
                // Success feedback
                showNotification('Thank you for subscribing! 🎉', 'success');
                emailInput.value = '';
            } else {
                // Error feedback
                showNotification('Please enter a valid email address.', 'error');
            }
        });
    }
}

// ===== EMAIL VALIDATION =====
function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

// ===== NOTIFICATION SYSTEM =====
function showNotification(message, type = 'success') {
    // Remove existing notification if any
    const existingNotif = document.querySelector('.notification');
    if (existingNotif) {
        existingNotif.remove();
    }
    
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.textContent = message;
    
    // Styling
    Object.assign(notification.style, {
        position: 'fixed',
        top: '100px',
        right: '20px',
        backgroundColor: type === 'success' ? '#006241' : '#e74c3c',
        color: 'white',
        padding: '1rem 1.5rem',
        borderRadius: '8px',
        boxShadow: '0 4px 12px rgba(0,0,0,0.2)',
        zIndex: '9999',
        animation: 'slideInRight 0.3s ease',
        fontWeight: '600'
    });
    
    // Add to body
    document.body.appendChild(notification);
    
    // Auto remove after 3 seconds
    setTimeout(() => {
        notification.style.animation = 'slideOutRight 0.3s ease';
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

// Add animation keyframes dynamically
const style = document.createElement('style');
style.textContent = `
    @keyframes slideInRight {
        from {
            transform: translateX(400px);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    @keyframes slideOutRight {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(400px);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);

// ===== SMOOTH SCROLL =====
function initSmoothScroll() {
    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            
            // Skip if href is just "#"
            if (href === '#') return;
            
            const target = document.querySelector(href);
            if (target) {
                e.preventDefault();
                const offsetTop = target.offsetTop - 80; // 80px offset for navbar
                
                window.scrollTo({
                    top: offsetTop,
                    behavior: 'smooth'
                });
            }
        });
    });
}

// ===== ANIMATE ON SCROLL =====
function initAnimateOnScroll() {
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -100px 0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('fade-in');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);
    
    // Observe product cards
    document.querySelectorAll('.product-card').forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(30px)';
        card.style.transition = 'all 0.6s ease';
        observer.observe(card);
    });
    
    // Observe category cards
    document.querySelectorAll('.category-card').forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(30px)';
        card.style.transition = 'all 0.6s ease';
        observer.observe(card);
    });
}

// Add fade-in class styles
const animStyle = document.createElement('style');
animStyle.textContent = `
    .fade-in {
        opacity: 1 !important;
        transform: translateY(0) !important;
    }
`;
document.head.appendChild(animStyle);

// ===== ADD TO CART FUNCTIONALITY =====
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('btn-add-cart') || 
        e.target.closest('.btn-add-cart')) {
        
        const button = e.target.classList.contains('btn-add-cart') 
            ? e.target 
            : e.target.closest('.btn-add-cart');
        
        const productCard = button.closest('.product-card');
        const productName = productCard.querySelector('.product-name').textContent;
        
        // Animation feedback
        button.style.transform = 'scale(0.9)';
        setTimeout(() => {
            button.style.transform = '';
        }, 200);
        
        // Show notification
        showNotification(`${productName} added to cart! 🛒`, 'success');
    }
});

// ===== LAZY LOADING IMAGES =====
function initLazyLoading() {
    const images = document.querySelectorAll('img[data-src]');
    
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.removeAttribute('data-src');
                observer.unobserve(img);
            }
        });
    });
    
    images.forEach(img => imageObserver.observe(img));
}

// ===== BACK TO TOP BUTTON =====
function initBackToTop() {
    // Create back to top button
    const backToTopBtn = document.createElement('button');
    backToTopBtn.innerHTML = '<i class="fas fa-arrow-up"></i>';
    backToTopBtn.className = 'back-to-top';
    backToTopBtn.setAttribute('aria-label', 'Back to top');
    
    // Styling
    Object.assign(backToTopBtn.style, {
        position: 'fixed',
        bottom: '30px',
        right: '30px',
        width: '50px',
        height: '50px',
        backgroundColor: '#006241',
        color: 'white',
        border: 'none',
        borderRadius: '50%',
        cursor: 'pointer',
        fontSize: '1.2rem',
        boxShadow: '0 4px 12px rgba(0,0,0,0.2)',
        opacity: '0',
        visibility: 'hidden',
        transition: 'all 0.3s ease',
        zIndex: '999'
    });
    
    document.body.appendChild(backToTopBtn);
    
    // Show/hide based on scroll position
    window.addEventListener('scroll', function() {
        if (window.scrollY > 500) {
            backToTopBtn.style.opacity = '1';
            backToTopBtn.style.visibility = 'visible';
        } else {
            backToTopBtn.style.opacity = '0';
            backToTopBtn.style.visibility = 'hidden';
        }
    });
    
    // Scroll to top on click
    backToTopBtn.addEventListener('click', function() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
    
    // Hover effect
    backToTopBtn.addEventListener('mouseenter', function() {
        this.style.backgroundColor = '#c49a6c';
        this.style.transform = 'translateY(-5px)';
    });
    
    backToTopBtn.addEventListener('mouseleave', function() {
        this.style.backgroundColor = '#006241';
        this.style.transform = 'translateY(0)';
    });
}

// ===== MENU AJAX / CLIENT-SIDE FILTERING =====
function renderProducts(products) {
    const container = document.querySelector('.products-grid');
    if (!container) return;

    if (!products || products.length === 0) {
        container.innerHTML = '<p class="no-products">Belum ada produk untuk kategori ini.</p>';
        return;
    }

    const html = products.map(p => {
        return `
            <div class="product-card">
                <div class="product-image">
                    <img src="${p.image}" alt="${escapeHtml(p.name)}">
                    <span class="product-badge">${escapeHtml(p.category_name)}</span>
                </div>
                <div class="product-info">
                    <h3 class="product-name">${escapeHtml(p.name)}</h3>
                    <p class="product-description">${escapeHtml(truncate(p.description, 100))}</p>
                    <div class="product-footer">
                        <span class="product-price">${formatRupiah(p.price)}</span>
                        <button class="btn-add-cart">
                            <i class="fas fa-shopping-cart"></i> Add to Cart
                        </button>
                    </div>
                </div>
            </div>
        `;
    }).join('');

    container.innerHTML = html;

    // Re-init observers for animate on scroll and lazy loading
    initAnimateOnScroll();
    initLazyLoading();
}

function showLoadingState() {
    const container = document.querySelector('.products-grid');
    if (!container) return;
    container.innerHTML = '<p class="no-products">Loading...</p>';
}

function showErrorState() {
    const container = document.querySelector('.products-grid');
    if (!container) return;
    container.innerHTML = '<p class="no-products">Terjadi kesalahan saat memuat produk.</p>';
}

function loadMenuProducts(categorySlug = null, pushUrl = true) {
    const apiUrl = `${APP_BASE_URL}/menu/api.php` + (categorySlug ? `?category=${encodeURIComponent(categorySlug)}` : '');
    showLoadingState();

    fetch(apiUrl, { credentials: 'same-origin' })
        .then(res => res.json())
        .then(data => {
            if (!data.success) throw new Error('API error');
            renderProducts(data.products);

            // Update heading and subtitle
            const title = document.querySelector('.page-content .section-title');
            const subtitle = document.querySelector('.page-content .section-subtitle');
            if (title) title.textContent = data.category ? data.category : 'Our Menu';
            if (subtitle) subtitle.textContent = data.category ? `Daftar ${data.category} kami.` : 'Daftar menu kami yang tersedia.';

            // Update URL
            if (pushUrl) {
                const newUrl = `${APP_BASE_URL}/menu` + (categorySlug ? `?category=${encodeURIComponent(categorySlug)}` : '');
                history.pushState({ category: categorySlug }, '', newUrl);
            }
        })
        .catch(err => {
            console.error(err);
            showErrorState();
        });
}

// Helper utilities
function truncate(str, max) {
    if (!str) return '';
    return str.length > max ? str.slice(0, max) + '...' : str;
}

function escapeHtml(str) {
    if (!str) return '';
    return str.replace(/[&"'<>]/g, function (s) {
        return ({'&':'&amp;','"':'&quot;','\'':'&#39;','<':'&lt;','>':'&gt;'})[s];
    });
}

function formatRupiah(num) {
    // Expect num as number
    return 'Rp ' + Number(num).toLocaleString('id-ID');
}

// Intercept menu/category links on menu page
document.addEventListener('click', function (e) {
    const link = e.target.closest('a');
    if (!link) return;

    // only intercept when the products grid is present (we are on the menu page)
    const productsContainer = document.querySelector('.products-grid');
    if (!productsContainer) return;

    // handle /menu and /menu/?category= links
    try {
        const href = link.getAttribute('href');
        if (!href) return;

        // Links targeting menu with query
        if (href.startsWith('/menu') || href.startsWith('menu')) {
            // Allow full navigation if user holds ctrl/meta or middle-click
            if (e.ctrlKey || e.metaKey || e.button === 1) return;

            e.preventDefault();

            // Parse category param
            const url = new URL(href, APP_BASE_URL);
            const cat = url.searchParams.get('category');
            loadMenuProducts(cat, true);
        }
    } catch (err) {
        // ignore invalid URLs
    }
});

// Set initial history state on page load
document.addEventListener('DOMContentLoaded', function() {
    const params = new URL(location.href).searchParams;
    const cat = params.get('category');
    history.replaceState({ category: cat }, '', location.href);
});

// Handle browser back/forward
window.addEventListener('popstate', function (e) {
    const cat = e.state && e.state.category ? e.state.category : null;
    loadMenuProducts(cat, false);
});

// Initialize back to top button
initBackToTop();

// ===== LOADING STATE =====
window.addEventListener('load', function() {
    // Hide any loading spinner if exists
    const loader = document.querySelector('.loader');
    if (loader) {
        loader.style.opacity = '0';
        setTimeout(() => loader.remove(), 300);
    }
    
    // Initialize lazy loading for images
    initLazyLoading();
});

// ===== CONSOLE MESSAGE =====
console.log('%c🚀 Point Coffee Website ', 'background: #006241; color: white; padding: 10px; font-size: 16px; font-weight: bold;');
console.log('%cDeveloped with ❤️ using PHP Native, MySQL & Vanilla JS', 'color: #c49a6c; font-size: 12px;');

/**
 * =====================================================
 * END OF SCRIPT
 * =====================================================
 */