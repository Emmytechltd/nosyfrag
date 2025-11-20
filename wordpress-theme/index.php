<?php
/**
 * Nosyfrag Theme - Index Template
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

<div class="container page-content">
    <div class="content-area">
        <?php
        if (have_posts()) {
            ?>
            <div class="posts-grid">
                <?php
                while (have_posts()) {
                    the_post();
                    ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class('post-item'); ?>>
                        <header class="post-header">
                            <h2 class="post-title">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_title(); ?>
                                </a>
                            </h2>
                        </header>
                        
                        <div class="post-excerpt">
                            <?php the_excerpt(); ?>
                        </div>
                        
                        <footer class="post-footer">
                            <a href="<?php the_permalink(); ?>" class="btn btn-primary">
                                <?php _e('Read More', 'nosyfrag'); ?>
                            </a>
                        </footer>
                    </article>
                    <?php
                }
                
                // Pagination
                the_posts_pagination(array(
                    'before_page_number' => '<span class="page-number">',
                    'after_page_number' => '</span>',
                ));
                ?>
            </div>
            <?php
        } else {
            ?>
            <div class="no-posts">
                <p><?php _e('No posts found.', 'nosyfrag'); ?></p>
            </div>
            <?php
        }
        ?>
    </div>
</div>

<?php get_footer();
