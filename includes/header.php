<?php
/**
 * Header Component
 */
?>

<header class="header">
    <div class="header-top">
        <div class="container">
            <div class="header-contact">
                <span class="contact-item">📞 <?php echo BUSINESS_PHONE; ?></span>
                <span class="contact-item">📧 <?php echo BUSINESS_EMAIL; ?></span>
            </div>
            <div class="header-links">
                <a href="https://wa.me/<?php echo str_replace([' ', '-', '(', ')'], '', BUSINESS_WHATSAPP); ?>" target="_blank" class="social-link">WhatsApp</a>
            </div>
        </div>
    </div>

    <div class="header-main">
        <div class="container">
            <div class="logo-section">
                <h1 class="logo"><a href="<?php echo SITE_URL; ?>/index.php">Nosyfrag</a></h1>
                <p class="tagline">Where Elegance Meets Fragrance</p>
            </div>

            <nav class="main-nav">
                <button class="nav-toggle" id="navToggle">☰</button>
                <ul class="nav-menu" id="navMenu">
                    <li><a href="<?php echo SITE_URL; ?>/index.php" class="<?php echo $page === 'home' ? 'active' : ''; ?>">Home</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/pages/shop.php" class="<?php echo $page === 'shop' ? 'active' : ''; ?>">Shop</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/pages/about.php" class="<?php echo $page === 'about' ? 'active' : ''; ?>">About</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/pages/contact.php" class="<?php echo $page === 'contact' ? 'active' : ''; ?>">Contact</a></li>
                </ul>
            </nav>

            <div class="header-actions">
                <a href="<?php echo SITE_URL; ?>/pages/cart.php" class="cart-icon">
                    🛒 Cart <span class="cart-count"><?php echo get_cart_count(); ?></span>
                </a>
            </div>
        </div>
    </div>
</header>

<style>
    header {
        background: #f5f1ed;
        border-bottom: 2px solid #8b7355;
    }

    .header-top {
        background: #3d3d3d;
        color: #d4af37;
        padding: 10px 0;
        font-size: 12px;
    }

    .header-top .container {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .header-contact {
        display: flex;
        gap: 30px;
    }

    .contact-item {
        margin: 0 10px;
    }

    .header-main .container {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px 0;
        gap: 40px;
    }

    .logo-section {
        flex: 1;
    }

    .logo {
        margin: 0;
        font-size: 32px;
        color: #3d3d3d;
        font-weight: 700;
    }

    .logo a {
        text-decoration: none;
        color: inherit;
    }

    .tagline {
        margin: 5px 0 0 0;
        font-size: 12px;
        color: #8b7355;
        letter-spacing: 1px;
    }

    .main-nav {
        flex: 2;
    }

    .nav-menu {
        list-style: none;
        margin: 0;
        padding: 0;
        display: flex;
        gap: 30px;
    }

    .nav-menu a {
        text-decoration: none;
        color: #3d3d3d;
        font-weight: 500;
        transition: color 0.3s ease;
    }

    .nav-menu a:hover,
    .nav-menu a.active {
        color: #d4af37;
    }

    .nav-toggle {
        display: none;
        background: none;
        border: none;
        font-size: 24px;
        cursor: pointer;
    }

    .header-actions {
        flex: 1;
        text-align: right;
    }

    .cart-icon {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        text-decoration: none;
        color: #3d3d3d;
        font-weight: 600;
        background: #d4af37;
        padding: 10px 20px;
        border-radius: 25px;
        transition: background 0.3s ease;
    }

    .cart-icon:hover {
        background: #c4a427;
    }

    .cart-count {
        background: #3d3d3d;
        color: #d4af37;
        padding: 2px 8px;
        border-radius: 50%;
        min-width: 24px;
        text-align: center;
        font-size: 12px;
    }

    @media (max-width: 768px) {
        .nav-toggle {
            display: block;
        }

        .header-main .container {
            flex-wrap: wrap;
            gap: 15px;
        }

        .main-nav {
            width: 100%;
            order: 3;
        }

        .nav-menu {
            flex-direction: column;
            gap: 15px;
            display: none;
        }

        .nav-menu.active {
            display: flex;
        }

        .header-contact {
            flex-direction: column;
            gap: 10px;
        }
    }
</style>
