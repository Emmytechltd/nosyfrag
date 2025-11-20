<?php
/**
 * Contact Page
 */

session_start();
require_once '../includes/config.php';
require_once '../includes/database.php';
require_once '../includes/functions.php';

$page = 'contact';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize_input($_POST['name'] ?? '');
    $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
    $subject = sanitize_input($_POST['subject'] ?? '');
    $message_text = sanitize_input($_POST['message'] ?? '');

    if (empty($name) || empty($email) || empty($subject) || empty($message_text)) {
        $message = '<div class="alert alert-error">All fields are required.</div>';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = '<div class="alert alert-error">Invalid email address.</div>';
    } else {
        // Send email
        $to = BUSINESS_EMAIL;
        $headers = "From: $email\r\nReply-To: $email\r\n";
        $body = "Name: $name\nEmail: $email\n\nMessage:\n$message_text";

        if (mail($to, "Contact Form: $subject", $body, $headers)) {
            $message = '<div class="alert alert-success">Thank you! Your message has been sent. We\'ll get back to you soon.</div>';
        } else {
            $message = '<div class="alert alert-error">Error sending message. Please try again.</div>';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Contact Nosyfrag - Get in Touch">
    <title>Contact Us - Nosyfrag</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/responsive.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <section class="page-header">
        <div class="container">
            <h1>Contact Us</h1>
            <p>We'd love to hear from you. Get in touch with us today.</p>
        </div>
    </section>

    <section class="contact-section">
        <div class="container">
            <div class="contact-grid">
                <!-- Contact Info -->
                <aside class="contact-info">
                    <div class="info-card">
                        <h3>📍 Visit Us</h3>
                        <p><?php echo BUSINESS_ADDRESS; ?></p>
                    </div>

                    <div class="info-card">
                        <h3>📞 Call Us</h3>
                        <p><?php echo BUSINESS_PHONE; ?></p>
                        <p style="font-size: 12px; color: #666;">Available Monday - Friday, 9AM - 6PM</p>
                    </div>

                    <div class="info-card">
                        <h3>📧 Email Us</h3>
                        <p><a href="mailto:<?php echo BUSINESS_EMAIL; ?>"><?php echo BUSINESS_EMAIL; ?></a></p>
                    </div>

                    <div class="info-card">
                        <h3>💬 WhatsApp</h3>
                        <p>
                            <a href="https://wa.me/<?php echo str_replace([' ', '-', '(', ')'], '', BUSINESS_WHATSAPP); ?>" target="_blank" class="btn btn-secondary">
                                Message on WhatsApp
                            </a>
                        </p>
                    </div>

                    <div class="info-card social-media">
                        <h3>Follow Us</h3>
                        <div class="social-links">
                            <a href="https://instagram.com" target="_blank">Instagram</a>
                            <a href="https://facebook.com" target="_blank">Facebook</a>
                            <a href="https://twitter.com" target="_blank">Twitter</a>
                        </div>
                    </div>
                </aside>

                <!-- Contact Form -->
                <div class="contact-form-wrapper">
                    <h2>Send us a Message</h2>
                    
                    <?php echo $message; ?>

                    <form method="POST" class="form">
                        <div class="form-group">
                            <label for="name">Your Name *</label>
                            <input type="text" id="name" name="name" required>
                        </div>

                        <div class="form-group">
                            <label for="email">Email Address *</label>
                            <input type="email" id="email" name="email" required>
                        </div>

                        <div class="form-group">
                            <label for="subject">Subject *</label>
                            <input type="text" id="subject" name="subject" required>
                        </div>

                        <div class="form-group">
                            <label for="message">Message *</label>
                            <textarea id="message" name="message" rows="6" required placeholder="Tell us what's on your mind..."></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary btn-large">Send Message</button>
                    </form>
                </div>
            </div>

            <!-- Map Section (Optional) -->
            <div class="map-section" style="margin-top: 60px;">
                <h2>Find Us On The Map</h2>
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3964.1543599999998!2d3.3238!3d6.6271!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNsKwMzcnMzguNiJOIDPCsDE5JzI0LjciRQ!5e0!3m2!1sen!2sng!4v1234567890" 
                    width="100%" height="450" style="border:0; border-radius: 10px; margin-top: 20px;" allowfullscreen="" loading="lazy"></iframe>
            </div>
        </div>
    </section>

    <?php include '../includes/footer.php'; ?>
    
    <script src="../assets/js/main.js"></script>
</body>
</html>
