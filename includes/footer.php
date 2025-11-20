<?php
/**
 * Footer Component
 */
?>

<footer class="footer">
    <div class="footer-content">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-section">
                    <h4>About Nosyfrag</h4>
                    <p>Nosyfrag brings together the finest furniture, elegant tables, exquisite scented candles, and premium perfumes. Discover luxury with every purchase.</p>
                </div>

                <div class="footer-section">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="<?php echo SITE_URL; ?>/index.php">Home</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/pages/shop.php">Shop</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/pages/about.php">About</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/pages/contact.php">Contact</a></li>
                    </ul>
                </div>

                <div class="footer-section">
                    <h4>Contact Info</h4>
                    <p>📍 <?php echo BUSINESS_ADDRESS; ?></p>
                    <p>📞 <?php echo BUSINESS_PHONE; ?></p>
                    <p>📧 <?php echo BUSINESS_EMAIL; ?></p>
                    <p>💬 <a href="https://wa.me/<?php echo str_replace([' ', '-', '(', ')'], '', BUSINESS_WHATSAPP); ?>" target="_blank">WhatsApp</a></p>
                </div>

                <div class="footer-section">
                    <h4>Follow Us</h4>
                    <div class="social-links">
                        <a href="https://instagram.com" target="_blank" class="social-icon">Instagram</a>
                        <a href="https://facebook.com" target="_blank" class="social-icon">Facebook</a>
                        <a href="https://twitter.com" target="_blank" class="social-icon">Twitter</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="container">
            <p>&copy; 2025 <?php echo SITE_NAME; ?>. All rights reserved. | <a href="#">Privacy Policy</a> | <a href="#">Terms & Conditions</a></p>
        </div>
    </div>
</footer>

<style>
    footer {
        background: #3d3d3d;
        color: #f5f1ed;
        margin-top: 80px;
    }

    .footer-content {
        padding: 60px 0 30px;
    }

    .footer-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 40px;
        margin-bottom: 40px;
    }

    .footer-section h4 {
        color: #d4af37;
        margin-bottom: 15px;
        font-size: 16px;
    }

    .footer-section p {
        line-height: 1.6;
        margin: 10px 0;
        font-size: 14px;
    }

    .footer-section ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .footer-section li {
        margin: 8px 0;
    }

    .footer-section a {
        color: #f5f1ed;
        text-decoration: none;
        transition: color 0.3s ease;
    }

    .footer-section a:hover {
        color: #d4af37;
    }

    .social-links {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
    }

    .social-icon {
        display: inline-block;
        padding: 8px 15px;
        background: #d4af37;
        color: #3d3d3d;
        border-radius: 5px;
        text-decoration: none;
        transition: background 0.3s ease;
        font-size: 12px;
    }

    .social-icon:hover {
        background: #c4a427;
    }

    .footer-bottom {
        background: #2d2d2d;
        padding: 20px 0;
        text-align: center;
        border-top: 1px solid #d4af37;
    }

    .footer-bottom p {
        margin: 0;
        font-size: 13px;
    }

    .footer-bottom a {
        color: #d4af37;
        text-decoration: none;
    }

    .footer-bottom a:hover {
        text-decoration: underline;
    }

    @media (max-width: 768px) {
        .footer-grid {
            grid-template-columns: 1fr;
            gap: 30px;
        }
    }
</style>
