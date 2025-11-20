<?php
/**
 * Nosyfrag Theme Functions
 * 
 * @package Nosyfrag
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Theme setup and feature support
 */
function nosyfrag_setup() {
    // Add theme support
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');
    
    // WooCommerce support
    add_theme_support('woocommerce');
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');
    
    // Menu support
    register_nav_menu('primary', __('Primary Menu', 'nosyfrag'));
    
    // Translation support
    load_theme_textdomain('nosyfrag', get_template_directory() . '/languages');
}
add_action('after_setup_theme', 'nosyfrag_setup');

/**
 * Enqueue scripts and styles
 */
function nosyfrag_scripts() {
    // Main stylesheet
    wp_enqueue_style('nosyfrag-style', get_stylesheet_uri(), array(), '1.0.0');
    
    // Responsive stylesheet
    wp_enqueue_style('nosyfrag-responsive', get_template_directory_uri() . '/assets/css/responsive.css', array('nosyfrag-style'), '1.0.0');
    
    // Main JavaScript
    wp_enqueue_script('nosyfrag-main', get_template_directory_uri() . '/assets/js/main.js', array(), '1.0.0', true);
    
    // Cart JavaScript
    if (class_exists('WooCommerce')) {
        wp_enqueue_script('nosyfrag-cart', get_template_directory_uri() . '/assets/js/cart.js', array(), '1.0.0', true);
    }
    
    // Comment reply script
    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
}
add_action('wp_enqueue_scripts', 'nosyfrag_scripts');

/**
 * Remove WooCommerce default styles to use our custom ones
 */
add_filter('woocommerce_enqueue_styles', '__return_empty_array');

/**
 * Customize WooCommerce product grid columns
 */
function nosyfrag_product_columns() {
    return 3;
}
add_filter('woocommerce_product_loop_columns', 'nosyfrag_product_columns');

/**
 * Customize number of products per page
 */
function nosyfrag_products_per_page() {
    return 12;
}
add_filter('woocommerce_posts_per_page', 'nosyfrag_products_per_page');

/**
 * Customize WooCommerce single product related products
 */
function nosyfrag_related_products_count() {
    return array('posts_per_page' => 4, 'columns' => 4);
}
add_filter('woocommerce_output_related_products_args', 'nosyfrag_related_products_count');

/**
 * Custom header content
 */
function nosyfrag_header() {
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
                                }
                                ?>
                            </div>
                            
                            <nav id="site-navigation" class="main-navigation">
                                <?php
                                wp_nav_menu(array(
                                    'theme_location' => 'primary',
                                    'fallback_cb' => 'wp_page_menu',
                                    'container' => false,
                                    'depth' => 3,
                                ));
                                ?>
                            </nav>
                            
                            <div class="header-actions">
                                <?php
                                if (class_exists('WooCommerce')) {
                                    ?>
                                    <a href="<?php echo esc_url(wc_get_cart_url()); ?>" class="cart-link">
                                        <i class="fas fa-shopping-cart"></i>
                                        <span class="cart-count"><?php echo WC()->cart->get_cart_contents_count(); ?></span>
                                    </a>
                                    <?php
                                }
                                ?>
                                <button class="menu-toggle" aria-label="<?php esc_attr_e('Toggle menu', 'nosyfrag'); ?>">
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </header>
    <?php
}

/**
 * Custom footer content
 */
function nosyfrag_footer() {
    ?>
            <footer id="site-footer" class="site-footer">
                <div class="footer-content">
                    <div class="container">
                        <div class="footer-grid">
                            <div class="footer-column">
                                <h3><?php bloginfo('name'); ?></h3>
                                <p><?php bloginfo('description'); ?></p>
                            </div>
                            
                            <div class="footer-column">
                                <h4><?php _e('Quick Links', 'nosyfrag'); ?></h4>
                                <?php
                                wp_nav_menu(array(
                                    'theme_location' => 'primary',
                                    'fallback_cb' => false,
                                    'container' => false,
                                    'depth' => 1,
                                    'echo' => true,
                                ));
                                ?>
                            </div>
                            
                            <div class="footer-column">
                                <h4><?php _e('Contact', 'nosyfrag'); ?></h4>
                                <p>
                                    <?php echo esc_html(get_theme_mod('nosyfrag_contact_email', get_option('admin_email'))); ?><br>
                                    <?php echo esc_html(get_theme_mod('nosyfrag_contact_phone', '')); ?>
                                </p>
                            </div>
                            
                            <div class="footer-column">
                                <h4><?php _e('Follow Us', 'nosyfrag'); ?></h4>
                                <ul class="social-links">
                                    <?php
                                    $social_links = array(
                                        'facebook' => get_theme_mod('nosyfrag_facebook', ''),
                                        'instagram' => get_theme_mod('nosyfrag_instagram', ''),
                                        'twitter' => get_theme_mod('nosyfrag_twitter', ''),
                                    );
                                    
                                    foreach ($social_links as $platform => $url) {
                                        if ($url) {
                                            printf(
                                                '<li><a href="%s" target="_blank" rel="noopener noreferrer">%s</a></li>',
                                                esc_url($url),
                                                ucfirst($platform)
                                            );
                                        }
                                    }
                                    ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="footer-bottom">
                    <div class="container">
                        <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. <?php _e('All rights reserved.', 'nosyfrag'); ?></p>
                    </div>
                </div>
            </footer>
        </div>
        <?php wp_footer(); ?>
    </body>
    </html>
    <?php
}
