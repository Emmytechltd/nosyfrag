<?php
/**
 * Nosyfrag Theme - WooCommerce Product Archive
 * 
 * @package Nosyfrag
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<div class="container shop-page">
    <div class="shop-header">
        <h1 class="page-title"><?php woocommerce_page_title(); ?></h1>
    </div>
    
    <div class="shop-content">
        <aside class="shop-sidebar">
            <?php
            // WooCommerce sidebar
            if (is_active_sidebar('shop-sidebar')) {
                dynamic_sidebar('shop-sidebar');
            }
            ?>
        </aside>
        
        <div class="products-container">
            <?php
            if (have_posts()) {
                echo '<div class="products-grid">';
                while (have_posts()) {
                    the_post();
                    wc_get_template_part('content', 'product');
                }
                echo '</div>';
                
                // Pagination
                woocommerce_pagination();
            } else {
                _e('No products found', 'nosyfrag');
            }
            ?>
        </div>
    </div>
</div>

<?php get_footer();
