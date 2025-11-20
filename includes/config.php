<?php
/**
 * Configuration File for Nosyfrag
 */

// Start session before any output
if (!session_id()) {
    ini_set('session.gc_maxlifetime', 86400); // 24 hours
    session_start();
}

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'nosyfrag_db');

// Site Configuration
define('SITE_URL', 'http://localhost/nosyfrag');
define('SITE_NAME', 'Nosyfrag');
define('SITE_TAGLINE', 'Where Elegance Meets Fragrance');

// Business Information
define('BUSINESS_EMAIL', 'info@nosyfrag.com');
define('BUSINESS_PHONE', '+234 (701) 234-5678');
define('BUSINESS_WHATSAPP', '+234 (701) 234-5678');
define('BUSINESS_ADDRESS', 'Lagos, Nigeria');

// Payment Configuration
define('PAYSTACK_PUBLIC_KEY', 'pk_test_xxxxxxxxxxxxxxxxxxxxx'); // Replace with your key
define('PAYSTACK_SECRET_KEY', 'sk_test_xxxxxxxxxxxxxxxxxxxxx'); // Replace with your key
define('STRIPE_PUBLIC_KEY', 'pk_test_xxxxxxxxxxxxxxxxxxxxx');
define('STRIPE_SECRET_KEY', 'sk_test_xxxxxxxxxxxxxxxxxxxxx');

// Currency
define('CURRENCY', '₦');
define('CURRENCY_CODE', 'NGN');

// Pagination
define('ITEMS_PER_PAGE', 12);

// File Upload Paths
define('UPLOAD_DIR', dirname(__DIR__) . '/assets/uploads/');
define('UPLOAD_URL', SITE_URL . '/assets/uploads/');

// Error Reporting
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', dirname(__DIR__) . '/logs/error.log');
?>
