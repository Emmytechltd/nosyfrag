<?php
/**
 * Nosyfrag Theme - Single Product Page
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

<div class="container">
    <div class="product-detail-page">
        <?php
        while (have_posts()) {
            the_post();
            wc_get_template_part('content', 'single-product');
        }
        ?>
    </div>
    
    <?php
    // Related products
    $args = array(
        'posts_per_page' => 4,
        'columns' => 4,
        'orderby' => 'rand',
        'order' => 'rand',
    );
    woocommerce_output_related_products($args);
    ?>
</div>

<?php get_footer();
