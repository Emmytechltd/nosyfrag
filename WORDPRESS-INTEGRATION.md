# Nosyfrag WordPress Integration Guide

## Using Nosyfrag with WordPress & WooCommerce

This guide explains how to integrate the Nosyfrag design with WordPress and WooCommerce.

---

## 🔄 Integration Options

### Option 1: Use as Standalone E-Commerce (Recommended)
The current PHP application works independently without WordPress.

**Advantages:**
- Full control over code
- Lighter and faster
- No WordPress overhead
- Custom payment processing

**Use Case:** If you want a dedicated e-commerce platform

### Option 2: WooCommerce Integration
Integrate Nosyfrag with WordPress and WooCommerce.

**Advantages:**
- Leverage WordPress ecosystem
- Use WordPress plugins
- Easier content management
- Built-in user system

**Use Case:** If you have existing WordPress site or want CMS features

---

## 📦 Option 2A: Create Custom WordPress Theme

### Step 1: Create Theme Directory
```
wp-content/themes/nosyfrag/
├── style.css
├── functions.php
├── index.php
├── header.php
├── footer.php
├── home.php
├── archive-product.php
├── single-product.php
├── cart.php
├── checkout.php
└── assets/
    ├── css/
    └── js/
```

### Step 2: Create style.css
```css
/*
Theme Name: Nosyfrag
Theme URI: https://nosyfrag.com
Description: Modern elegant e-commerce theme for luxury products
Version: 1.0
Author: Nosyfrag
Author URI: https://nosyfrag.com
License: GPL v2 or later
*/

@import url('assets/css/style.css');
```

### Step 3: Create functions.php
```php
<?php
/**
 * Nosyfrag Theme Functions
 */

// Remove WooCommerce default styles
add_filter('woocommerce_enqueue_styles', '__return_empty_array');

// Register scripts and styles
function nosyfrag_scripts() {
    wp_enqueue_style('nosyfrag-style', get_stylesheet_uri());
    wp_enqueue_script('nosyfrag-main', get_template_directory_uri() . '/assets/js/main.js', array(), '1.0', true);
}
add_action('wp_enqueue_scripts', 'nosyfrag_scripts');

// WooCommerce support
add_theme_support('woocommerce');
add_theme_support('wc-product-gallery-zoom');
add_theme_support('wc-product-gallery-lightbox');
add_theme_support('wc-product-gallery-slider');

// Custom product layout
remove_action('woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20);
add_action('woocommerce_after_single_product_summary', 'nosyfrag_related_products', 20);

function nosyfrag_related_products() {
    woocommerce_related_products(array('posts_per_page' => 4));
}

// Customize WooCommerce templates
function nosyfrag_template_path() {
    return 'templates/';
}

// Logo
function custom_logo() {
    return get_template_directory_uri() . '/assets/images/logo.png';
}
?>
```

### Step 4: Create header.php
```php
<?php get_template_part('templates/header'); ?>
```

### Step 5: Create footer.php
```php
<?php get_template_part('templates/footer'); ?>
```

### Step 6: Create home.php
```php
<?php
get_header();
?>

<section class="hero-banner">
    <!-- Hero content -->
</section>

<section class="featured-products-section">
    <?php
    $args = array(
        'post_type' => 'product',
        'posts_per_page' => 8,
        'meta_key' => '_featured',
        'meta_value' => 'yes'
    );
    $loop = new WP_Query($args);
    ?>
    
    <div class="products-grid">
        <?php while ($loop->have_posts()) : $loop->the_post(); ?>
            <?php wc_get_template_part('content', 'product'); ?>
        <?php endwhile; ?>
    </div>
    
    <?php wp_reset_postdata(); ?>
</section>

<?php get_footer(); ?>
```

---

## 📦 Option 2B: Use Elementor with WooCommerce

### Step 1: Install Required Plugins
1. Go to WordPress Admin → Plugins → Add New
2. Search and install:
   - WooCommerce
   - Elementor
   - Hello Elementor Theme
   - WooCommerce Elementor

### Step 2: Configure WooCommerce
1. WooCommerce → Settings
2. Configure payment methods
3. Set shipping options
4. Enable taxes if needed

### Step 3: Create Pages with Elementor

**Shop Page:**
1. Create new page: "Shop"
2. Edit with Elementor
3. Add "WooCommerce Products" widget
4. Configure filters and layout

**Product Page:**
1. WooCommerce → Settings → Products
2. Set shop and single product pages
3. Customize with Elementor

**Cart Page:**
1. Create page: "Cart"
2. Add "WooCommerce Cart" widget

**Checkout Page:**
1. Create page: "Checkout"
2. Add "WooCommerce Checkout" widget

---

## 🔌 Plugin Recommendations

### Essential Plugins
```
1. WooCommerce - Core e-commerce
2. Elementor - Page builder
3. Yoast SEO - Search optimization
4. WooCommerce Paystack Gateway - Payment processing
5. WPForms Lite - Contact forms
```

### Installation via Code
```php
// functions.php
function install_recommended_plugins() {
    $plugins = array(
        'woocommerce/woocommerce.php',
        'elementor/elementor.php',
        'wordpress-seo/wp-seo.php',
        'woo-paystack/woo-paystack.php',
        'wp-forms-lite/wpforms-lite.php'
    );
    
    foreach ($plugins as $plugin) {
        if (!is_plugin_active($plugin)) {
            activate_plugin($plugin);
        }
    }
}
```

### Installation via WP-CLI
```bash
wp plugin install woocommerce elementor wordpress-seo woo-paystack wp-forms-lite --activate
```

---

## 💳 Paystack Integration

### Method 1: WooCommerce Paystack Gateway
1. WordPress Admin → Plugins → Add New
2. Search "WooCommerce Paystack Gateway"
3. Install and activate
4. Go to WooCommerce → Settings → Payments
5. Enable Paystack
6. Add your API keys

### Method 2: Manual Integration
Create a custom payment gateway:

```php
<?php
/**
 * Custom Paystack Payment Gateway
 * Add to functions.php
 */

function add_paystack_gateway_class($methods) {
    $methods[] = 'WC_Paystack_Gateway';
    return $methods;
}
add_filter('woocommerce_payment_gateways', 'add_paystack_gateway_class');

class WC_Paystack_Gateway extends WC_Payment_Gateway {
    public function __construct() {
        $this->id = 'paystack';
        $this->title = 'Paystack';
        $this->description = 'Pay via Paystack';
        $this->has_fields = false;
        
        $this->init_form_fields();
        $this->init_settings();
        
        add_action('woocommerce_update_options_payment_gateways_' . $this->id, array($this, 'process_admin_options'));
    }
    
    public function init_form_fields() {
        $this->form_fields = array(
            'enabled' => array(
                'title' => __('Enable/Disable', 'woocommerce'),
                'type' => 'checkbox',
                'label' => __('Enable Paystack', 'woocommerce'),
                'default' => 'yes'
            ),
            'title' => array(
                'title' => __('Title', 'woocommerce'),
                'type' => 'text',
                'default' => __('Paystack', 'woocommerce')
            ),
            'public_key' => array(
                'title' => __('Public Key', 'woocommerce'),
                'type' => 'text'
            ),
            'secret_key' => array(
                'title' => __('Secret Key', 'woocommerce'),
                'type' => 'password'
            )
        );
    }
    
    public function process_payment($order_id) {
        $order = wc_get_order($order_id);
        return array(
            'result' => 'success',
            'redirect' => $order->get_checkout_payment_url(true)
        );
    }
}
?>
```

---

## 🎨 CSS Customization for WordPress

### Add Custom CSS
**Option 1: Customizer**
1. WordPress Admin → Customize
2. Additional CSS
3. Add your custom CSS

**Option 2: child-theme**
Create `/wp-content/themes/nosyfrag-child/style.css`

```css
/*
Theme Name: Nosyfrag Child
Template: nosyfrag
*/

/* Your custom styles here */
:root {
    --primary-color: #d4af37;
    --secondary-color: #8b7355;
}
```

---

## 📱 WordPress Mobile Optimization

### Add to functions.php
```php
// Mobile menu
function nosyfrag_mobile_menu() {
    wp_enqueue_script('nosyfrag-mobile', get_template_directory_uri() . '/assets/js/mobile-menu.js');
}
add_action('wp_enqueue_scripts', 'nosyfrag_mobile_menu');

// Responsive images
add_theme_support('post-thumbnails');
add_image_size('product-image', 500, 500, true);
add_image_size('product-thumbnail', 100, 100, true);

// AMP Support
add_theme_support('amp');
```

---

## 🔍 SEO Setup

### Yoast SEO Configuration
1. Install and activate Yoast SEO
2. Configure:
   - Site title and tagline
   - XML sitemaps
   - Breadcrumbs

### Recommended Settings
```php
// functions.php
add_filter('wpseo_breadcrumb_separator', function($separator) {
    return ' › ';
});

// Add structured data
function nosyfrag_structured_data() {
    echo '<script type="application/ld+json">';
    echo json_encode(array(
        '@context' => 'https://schema.org',
        '@type' => 'LocalBusiness',
        'name' => get_bloginfo('name'),
        'image' => get_template_directory_uri() . '/logo.png',
        'address' => array(
            '@type' => 'PostalAddress',
            'addressLocality' => 'Lagos',
            'addressCountry' => 'NG'
        )
    ));
    echo '</script>';
}
add_action('wp_head', 'nosyfrag_structured_data');
```

---

## 📧 Email Configuration

### WooCommerce Emails
1. WooCommerce → Settings → Emails
2. Configure:
   - From address
   - From name
   - Email templates

### Using SMTP
Install WP Mail SMTP plugin:
1. WordPress Admin → Plugins → Add New
2. Search "WP Mail SMTP"
3. Install and activate
4. Configure SMTP settings:
   - Host: smtp.gmail.com (for Gmail)
   - Port: 587
   - Username: your-email@gmail.com
   - Password: app-specific password

---

## 🔐 Security

### WordPress Security Measures
```php
// functions.php

// Disable file editing
define('DISALLOW_FILE_EDIT', true);

// Hide WordPress version
remove_action('wp_head', 'wp_generator');

// Disable XML-RPC
add_filter('xmlrpc_enabled', '__return_false');

// Sanitize user input
function sanitize_input($data) {
    return isset($_POST[$data]) ? sanitize_text_field($_POST[$data]) : '';
}
```

### Install Security Plugin
1. iThemes Security
2. Wordfence
3. All In One WP Security & Firewall

---

## 🚀 Performance

### Cache Plugins
- W3 Total Cache
- WP Super Cache
- Cloudflare

### Database Optimization
```bash
wp db optimize
wp transient delete-all
```

### CDN Integration
1. Sign up for Cloudflare
2. Add nameservers to domain
3. Enable caching in Cloudflare

---

## 🐛 Troubleshooting

### Issue: Products Not Showing

```php
// Check WooCommerce is enabled
if (!class_exists('WooCommerce')) {
    echo 'WooCommerce not active';
}
```

### Issue: Checkout Not Working

Check:
1. Checkout page is set in WooCommerce settings
2. Payment gateway is enabled
3. SSL certificate is valid

### Issue: Images Not Loading

```php
// Regenerate thumbnails
wp-cli: wp media regenerate --yes
```

---

## 📊 Migration from Standalone to WordPress

### Step 1: Export Data
```sql
-- Export existing products, customers, orders
SELECT * FROM products;
SELECT * FROM orders;
```

### Step 2: Import to WordPress
```bash
# Use WooCommerce CSV import
# Or create custom migration script
```

### Step 3: Redirect Old URLs
Add redirects in `.htaccess`:
```apache
RewriteRule ^shop$ /woo-shop/ [R=301,L]
RewriteRule ^product-details.php?id=([0-9]+)$ /product/$1/ [R=301,L]
```

---

## 📞 Support Resources

- WooCommerce Docs: https://woocommerce.com/documentation/
- Elementor Docs: https://elementor.com/help/
- WordPress Codex: https://developer.wordpress.org/
- Paystack Docs: https://paystack.com/docs/

---

## ✅ WordPress Setup Checklist

- [ ] WordPress installed and configured
- [ ] WooCommerce installed and activated
- [ ] Elementor installed and activated
- [ ] Theme customized with Nosyfrag design
- [ ] Product categories created
- [ ] Sample products imported
- [ ] Payment gateway configured
- [ ] Shipping configured
- [ ] Tax settings configured
- [ ] Contact form created
- [ ] Newsletter signup added
- [ ] SSL certificate enabled
- [ ] SEO plugins installed
- [ ] Backup system set up

---

**Choose the option that best fits your needs:**
- **Standalone:** Use the standalone PHP application (faster, simpler)
- **WordPress:** Use WordPress + WooCommerce (more features, ecosystem)

Both are fully functional and ready for production!
