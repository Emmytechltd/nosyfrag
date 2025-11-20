<?php
/**
 * Nosyfrag E-Commerce Website
 * Home Page - Main Entry Point
 */

session_start();
require_once 'includes/config.php';
require_once 'includes/database.php';
require_once 'includes/functions.php';

$page = 'home';
$products = get_featured_products(8);
$categories = get_all_categories();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Nosyfrag - Where Elegance Meets Fragrance. Discover luxury furniture, tables, scented candles, and perfumes.">
    <meta name="keywords" content="furniture, candles, perfumes, luxury, home décor">
    <title>Nosyfrag - Where Elegance Meets Fragrance</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
    <link rel="icon" type="image/x-icon" href="assets/images/favicon.ico">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <!-- Hero Banner Section -->
    <section class="hero-banner">
        <div class="hero-content">
            <h1>Where Elegance Meets Fragrance</h1>
            <p>Discover Nosyfrag</p>
            <a href="pages/shop.php" class="cta-button">Shop Now</a>
        </div>
    </section>

    <!-- Intro Section -->
    <section class="intro-section">
        <div class="container">
            <div class="intro-content">
                <h2>Welcome to Nosyfrag</h2>
                <p>Experience the perfect blend of luxury furniture, elegant tables, exquisite scented candles, and premium perfumes. Each product is carefully curated to bring sophistication and sensory delight to your space.</p>
            </div>
        </div>
    </section>

    <!-- Featured Categories Section -->
    <section class="categories-section">
        <div class="container">
            <h2>Shop by Category</h2>
            <div class="categories-grid">
                <a href="pages/shop.php?category=furniture" class="category-card">
                    <div class="category-image furniture-bg"></div>
                    <h3>Furniture</h3>
                </a>
                <a href="pages/shop.php?category=tables" class="category-card">
                    <div class="category-image tables-bg"></div>
                    <h3>Tables</h3>
                </a>
                <a href="pages/shop.php?category=candles" class="category-card">
                    <div class="category-image candles-bg"></div>
                    <h3>Scented Candles</h3>
                </a>
                <a href="pages/shop.php?category=perfumes" class="category-card">
                    <div class="category-image perfumes-bg"></div>
                    <h3>Perfumes</h3>
                </a>
            </div>
        </div>
    </section>

    <!-- Featured Products Section -->
    <section class="featured-products-section">
        <div class="container">
            <h2>Featured Products</h2>
            <div class="products-grid">
                <?php foreach ($products as $product): ?>
                    <div class="product-card">
                        <div class="product-image-wrapper">
                            <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-image">
                            <div class="product-overlay">
                                <a href="pages/product-details.php?id=<?php echo $product['id']; ?>" class="btn btn-view">View Details</a>
                            </div>
                        </div>
                        <div class="product-info">
                            <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                            <p class="product-category"><?php echo htmlspecialchars($product['category']); ?></p>
                            <p class="product-price">₦<?php echo number_format($product['price'], 2); ?></p>
                            <button class="btn btn-add-cart" onclick="addToCart(<?php echo $product['id']; ?>)">Add to Cart</button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="text-center">
                <a href="pages/shop.php" class="cta-button">View All Products</a>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials-section">
        <div class="container">
            <h2>What Our Customers Say</h2>
            <div class="testimonials-slider">
                <div class="testimonial-card">
                    <div class="stars">★★★★★</div>
                    <p>"Nosyfrag's furniture is absolutely stunning. The quality and elegance exceeded my expectations!"</p>
                    <p class="testimonial-author">- Chioma A.</p>
                </div>
                <div class="testimonial-card">
                    <div class="stars">★★★★★</div>
                    <p>"The scented candles create such a beautiful ambiance. I've purchased multiple times and recommended to friends."</p>
                    <p class="testimonial-author">- Tunde O.</p>
                </div>
                <div class="testimonial-card">
                    <div class="stars">★★★★★</div>
                    <p>"Their perfume collection is exquisite. Each scent tells a story. Absolutely love it!"</p>
                    <p class="testimonial-author">- Zainab M.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Newsletter Section -->
    <section class="newsletter-section">
        <div class="container">
            <h2>Subscribe to Our Newsletter</h2>
            <p>Get the latest updates on new products and exclusive offers.</p>
            <form class="newsletter-form" id="newsletterForm">
                <input type="email" placeholder="Enter your email" required>
                <button type="submit" class="btn btn-primary">Subscribe</button>
            </form>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
    
    <script src="assets/js/main.js"></script>
    <script src="assets/js/cart.js"></script>
</body>
</html>
