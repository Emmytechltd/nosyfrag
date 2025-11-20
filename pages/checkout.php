<?php
/**
 * Checkout Page with Payment Integration
 */

session_start();
require_once '../includes/config.php';
require_once '../includes/database.php';
require_once '../includes/functions.php';

$page = 'checkout';
$cart_items = get_cart_items();
$cart_total = get_cart_total();

if (empty($cart_items)) {
    header('Location: cart.php');
    exit;
}

// Handle form submission
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate form data
    $name = sanitize_input($_POST['name'] ?? '');
    $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
    $phone = sanitize_input($_POST['phone'] ?? '');
    $address = sanitize_input($_POST['address'] ?? '');
    $payment_method = $_POST['payment_method'] ?? 'paystack';

    if (empty($name) || empty($email) || empty($phone) || empty($address)) {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email address.';
    } else {
        // Create order
        $customer_data = [
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'address' => $address,
            'payment_method' => $payment_method
        ];

        $order = create_order($customer_data);
        $_SESSION['order'] = $order;
        $_SESSION['customer'] = $customer_data;

        // Redirect to payment
        header('Location: payment.php');
        exit;
    }
}

$tax = $cart_total * 0.075;
$total_with_tax = $cart_total + $tax;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Checkout - Nosyfrag">
    <title>Checkout - Nosyfrag</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/responsive.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <section class="page-header">
        <div class="container">
            <h1>Checkout</h1>
        </div>
    </section>

    <section class="checkout-section">
        <div class="container">
            <div class="checkout-grid">
                <!-- Checkout Form -->
                <div class="checkout-form">
                    <h2>Delivery Information</h2>

                    <?php if ($error): ?>
                        <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
                    <?php endif; ?>

                    <form method="POST" class="form">
                        <div class="form-group">
                            <label for="name">Full Name *</label>
                            <input type="text" id="name" name="name" required>
                        </div>

                        <div class="form-group">
                            <label for="email">Email Address *</label>
                            <input type="email" id="email" name="email" required>
                        </div>

                        <div class="form-group">
                            <label for="phone">Phone Number *</label>
                            <input type="tel" id="phone" name="phone" required>
                        </div>

                        <div class="form-group">
                            <label for="address">Delivery Address *</label>
                            <textarea id="address" name="address" rows="4" required placeholder="Street address, city, state..."></textarea>
                        </div>

                        <h2 style="margin-top: 40px;">Payment Method</h2>

                        <div class="payment-options">
                            <label class="payment-option">
                                <input type="radio" name="payment_method" value="paystack" checked>
                                <span class="option-label">
                                    <strong>Paystack</strong>
                                    <small>Nigerian payment gateway - Fast & Secure</small>
                                </span>
                            </label>
                            <label class="payment-option">
                                <input type="radio" name="payment_method" value="stripe">
                                <span class="option-label">
                                    <strong>Stripe</strong>
                                    <small>International payment - Credit/Debit Card</small>
                                </span>
                            </label>
                            <label class="payment-option">
                                <input type="radio" name="payment_method" value="bank_transfer">
                                <span class="option-label">
                                    <strong>Bank Transfer</strong>
                                    <small>Direct bank payment - Manual processing</small>
                                </span>
                            </label>
                        </div>

                        <button type="submit" class="btn btn-primary btn-large btn-block" style="margin-top: 30px;">
                            Proceed to Payment
                        </button>
                    </form>
                </div>

                <!-- Order Summary -->
                <aside class="checkout-summary">
                    <div class="summary-box">
                        <h3>Order Summary</h3>

                        <div class="summary-items">
                            <?php foreach ($cart_items as $item): ?>
                                <div class="summary-item">
                                    <div class="item-info">
                                        <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                                        <div>
                                            <p class="item-name"><?php echo htmlspecialchars($item['name']); ?></p>
                                            <p class="item-qty">Qty: <?php echo $item['quantity']; ?></p>
                                        </div>
                                    </div>
                                    <p class="item-price">₦<?php echo number_format($item['price'] * $item['quantity'], 2); ?></p>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <hr>

                        <div class="summary-details">
                            <div class="detail-row">
                                <span>Subtotal:</span>
                                <span>₦<?php echo number_format($cart_total, 2); ?></span>
                            </div>
                            <div class="detail-row">
                                <span>Tax (7.5%):</span>
                                <span>₦<?php echo number_format($tax, 2); ?></span>
                            </div>
                            <div class="detail-row">
                                <span>Shipping:</span>
                                <span>₦0.00</span>
                            </div>
                        </div>

                        <hr>

                        <div class="detail-row total">
                            <strong>Total Amount:</strong>
                            <strong>₦<?php echo number_format($total_with_tax, 2); ?></strong>
                        </div>

                        <div class="trust-badges">
                            <p>🔒 Secure Checkout</p>
                            <p>✓ SSL Encrypted</p>
                            <p>🚚 Fast Delivery</p>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    <?php include '../includes/footer.php'; ?>
    
    <script src="../assets/js/main.js"></script>
</body>
</html>
