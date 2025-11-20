<?php
/**
 * About Page
 */

session_start();
require_once '../includes/config.php';
require_once '../includes/database.php';
require_once '../includes/functions.php';

$page = 'about';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="About Nosyfrag - Luxury Furniture, Candles, and Perfumes">
    <title>About Us - Nosyfrag</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/responsive.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <section class="page-header">
        <div class="container">
            <h1>About Nosyfrag</h1>
            <p>Where Elegance Meets Fragrance</p>
        </div>
    </section>

    <section class="about-section">
        <div class="container">
            <div class="about-content">
                <h2>Our Story</h2>
                <p>
                    Nosyfrag was founded on the belief that luxury should be accessible to everyone who appreciates life's finer things. 
                    Our journey began with a simple vision: to curate a collection of premium furniture, elegant tables, exquisite 
                    scented candles, and fine perfumes that transform spaces into sanctuaries of elegance and comfort.
                </p>
                <p>
                    Each product in our collection is carefully selected based on craftsmanship, quality, and design excellence. 
                    We work with artisans and manufacturers who share our commitment to creating pieces that not only look beautiful 
                    but also stand the test of time.
                </p>
            </div>

            <div class="about-values">
                <h2>Our Values</h2>
                <div class="values-grid">
                    <div class="value-card">
                        <div class="value-icon">✨</div>
                        <h3>Elegance</h3>
                        <p>Every product reflects sophistication and refined taste, designed to elevate your living spaces.</p>
                    </div>
                    <div class="value-card">
                        <div class="value-icon">🎯</div>
                        <h3>Quality</h3>
                        <p>We believe in premium craftsmanship and materials that ensure durability and timeless appeal.</p>
                    </div>
                    <div class="value-card">
                        <div class="value-icon">🌿</div>
                        <h3>Sustainability</h3>
                        <p>We're committed to environmentally conscious practices and ethical sourcing of our products.</p>
                    </div>
                    <div class="value-card">
                        <div class="value-icon">💝</div>
                        <h3>Customer Care</h3>
                        <p>Your satisfaction is our priority, with exceptional service and support throughout your journey.</p>
                    </div>
                </div>
            </div>

            <div class="about-mission">
                <div class="mission-content">
                    <h2>Our Mission</h2>
                    <p>
                        To provide our customers with access to the finest luxury furniture, tables, scented candles, and perfumes 
                        that enhance their living experience. We strive to make luxury affordable and accessible, while maintaining 
                        our commitment to quality, sustainability, and exceptional customer service.
                    </p>
                </div>
                <div class="mission-image">
                    <img src="../assets/images/placeholder-about.jpg" alt="Nosyfrag Story">
                </div>
            </div>

            <div class="about-team">
                <h2>Meet Our Team</h2>
                <p>Our dedicated team is passionate about delivering excellence in every interaction.</p>
                <div class="team-grid">
                    <div class="team-member">
                        <img src="../assets/images/placeholder-avatar.jpg" alt="Team Member">
                        <h3>Chioma Okonkwo</h3>
                        <p>Founder & Creative Director</p>
                    </div>
                    <div class="team-member">
                        <img src="../assets/images/placeholder-avatar.jpg" alt="Team Member">
                        <h3>Tunde Adelabu</h3>
                        <p>Operations Manager</p>
                    </div>
                    <div class="team-member">
                        <img src="../assets/images/placeholder-avatar.jpg" alt="Team Member">
                        <h3>Zainab Muhammad</h3>
                        <p>Customer Experience Lead</p>
                    </div>
                </div>
            </div>

            <div class="about-stats">
                <div class="stat">
                    <h3>500+</h3>
                    <p>Happy Customers</p>
                </div>
                <div class="stat">
                    <h3>1000+</h3>
                    <p>Premium Products</p>
                </div>
                <div class="stat">
                    <h3>5+</h3>
                    <p>Years Experience</p>
                </div>
                <div class="stat">
                    <h3>24/7</h3>
                    <p>Customer Support</p>
                </div>
            </div>
        </div>
    </section>

    <?php include '../includes/footer.php'; ?>
    
    <script src="../assets/js/main.js"></script>
</body>
</html>
