<?php
/**
 * Nosyfrag Theme - Footer Template
 * 
 * @package Nosyfrag
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

?>
        </main>
        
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
                                'menu_class' => 'footer-menu',
                                'depth' => 1,
                            ));
                            ?>
                        </div>
                        
                        <div class="footer-column">
                            <h4><?php _e('Contact', 'nosyfrag'); ?></h4>
                            <p>
                                <a href="mailto:<?php echo esc_attr(get_theme_mod('nosyfrag_contact_email', get_option('admin_email'))); ?>">
                                    <?php echo esc_html(get_theme_mod('nosyfrag_contact_email', get_option('admin_email'))); ?>
                                </a><br>
                                <?php 
                                $phone = get_theme_mod('nosyfrag_contact_phone', '');
                                if ($phone) {
                                    echo esc_html($phone);
                                }
                                ?>
                            </p>
                        </div>
                        
                        <div class="footer-column">
                            <h4><?php _e('Follow Us', 'nosyfrag'); ?></h4>
                            <ul class="social-links">
                                <?php
                                $social_links = array(
                                    'facebook' => array('label' => 'Facebook', 'icon' => 'fab fa-facebook'),
                                    'instagram' => array('label' => 'Instagram', 'icon' => 'fab fa-instagram'),
                                    'twitter' => array('label' => 'Twitter', 'icon' => 'fab fa-twitter'),
                                    'whatsapp' => array('label' => 'WhatsApp', 'icon' => 'fab fa-whatsapp'),
                                );
                                
                                foreach ($social_links as $platform => $info) {
                                    $url = get_theme_mod('nosyfrag_' . $platform, '');
                                    if ($url) {
                                        printf(
                                            '<li><a href="%s" target="_blank" rel="noopener noreferrer" title="%s"><i class="%s"></i></a></li>',
                                            esc_url($url),
                                            esc_attr($info['label']),
                                            esc_attr($info['icon'])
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
                    <p>
                        &copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. 
                        <?php _e('All rights reserved.', 'nosyfrag'); ?>
                    </p>
                </div>
            </div>
        </footer>
    </div>
    
    <?php wp_footer(); ?>
</body>
</html>
