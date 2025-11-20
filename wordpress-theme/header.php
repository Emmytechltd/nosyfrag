<?php
/**
 * Nosyfrag Theme - Header Template
 * 
 * @package Nosyfrag
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?php bloginfo('description'); ?>">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>
    
    <div id="site-wrapper">
        <header id="site-header" class="site-header">
            <div class="header-top">
                <div class="container">
                    <div class="header-content">
                        <div class="site-branding">
                            <?php
                            if (has_custom_logo()) {
                                the_custom_logo();
                            } else {
                                ?>
                                <div class="logo-text">
                                    <h1 class="site-title">
                                        <a href="<?php echo esc_url(home_url('/')); ?>" rel="home">
                                            <?php bloginfo('name'); ?>
                                        </a>
                                    </h1>
                                    <?php
                                    $tagline = get_bloginfo('description');
                                    if ($tagline) {
                                        ?>
                                        <p class="site-tagline"><?php echo esc_html($tagline); ?></p>
                                        <?php
                                    }
                                    ?>
                                </div>
                                <?php
                            }
                            ?>
                        </div>
                        
                        <nav id="site-navigation" class="main-navigation">
                            <?php
                            wp_nav_menu(array(
                                'theme_location' => 'primary',
                                'menu_class' => 'nav-menu',
                                'container' => false,
                                'fallback_cb' => 'wp_page_menu',
                                'depth' => 3,
                            ));
                            ?>
                        </nav>
                        
                        <div class="header-actions">
                            <?php
                            if (class_exists('WooCommerce')) {
                                ?>
                                <a href="<?php echo esc_url(wc_get_cart_url()); ?>" class="cart-link" title="<?php esc_attr_e('View Cart', 'nosyfrag'); ?>">
                                    <i class="fas fa-shopping-cart"></i>
                                    <span class="cart-count"><?php echo WC()->cart->get_cart_contents_count(); ?></span>
                                </a>
                                <?php
                            }
                            ?>
                            <button class="menu-toggle" aria-label="<?php esc_attr_e('Toggle menu', 'nosyfrag'); ?>" aria-expanded="false">
                                <span></span>
                                <span></span>
                                <span></span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        
        <main id="site-content" class="site-content">
