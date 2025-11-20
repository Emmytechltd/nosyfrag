<?php
/**
 * Shopping Cart Page
 */

session_start();
require_once '../includes/config.php';
require_once '../includes/database.php';
require_once '../includes/functions.php';

$page = 'cart';
$cart_items = get_cart_items();
$cart_total = get_cart_total();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Shopping Cart - Nosyfrag">
    <title>Shopping Cart - Nosyfrag</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/responsive.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <section class="page-header">
        <div class="container">
            <h1>Shopping Cart</h1>
        </div>
    </section>

    <section class="cart-section">
        <div class="container">
            <?php if (!empty($cart_items)): ?>
                <div class="cart-grid">
                    <!-- Cart Items -->
                    <div class="cart-items">
                        <table class="cart-table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($cart_items as $item): ?>
                                    <tr class="cart-item">
                                        <td class="product-cell">
                                            <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" class="cart-product-image">
                                            <div>
                                                <a href="product-details.php?id=<?php echo $item['product_id']; ?>">
                                                    <?php echo htmlspecialchars($item['name']); ?>
                                                </a>
                                            </div>
                                        </td>
                                        <td class="price-cell">₦<?php echo number_format($item['price'], 2); ?></td>
                                        <td class="quantity-cell">
                                            <div class="quantity-input">
                                                <button class="qty-btn" onclick="updateQuantity(<?php echo $item['product_id']; ?>, <?php echo $item['quantity'] - 1; ?>)">-</button>
                                                <input type="number" value="<?php echo $item['quantity']; ?>" min="1" readonly>
                                                <button class="qty-btn" onclick="updateQuantity(<?php echo $item['product_id']; ?>, <?php echo $item['quantity'] + 1; ?>)">+</button>
                                            </div>
                                        </td>
                                        <td class="total-cell">₦<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                                        <td class="action-cell">
                                            <button class="btn btn-danger btn-sm" onclick="removeFromCart(<?php echo $item['product_id']; ?>)">Remove</button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Cart Summary -->
                    <aside class="cart-summary">
                        <div class="summary-box">
                            <h3>Order Summary</h3>
                            
                            <div class="summary-row">
                                <span>Subtotal:</span>
                                <span id="subtotal">₦<?php echo number_format($cart_total, 2); ?></span>
                            </div>
                            
                            <div class="summary-row">
                                <span>Shipping:</span>
                                <span id="shipping">₦0.00</span>
                            </div>
                            
                            <div class="summary-row tax-row">
                                <span>Tax (VAT 7.5%):</span>
                                <span id="tax">₦<?php echo number_format($cart_total * 0.075, 2); ?></span>
                            </div>
                            
                            <hr>
                            
                            <div class="summary-row total-row">
                                <strong>Total:</strong>
                                <strong id="total">₦<?php echo number_format($cart_total * 1.075, 2); ?></strong>
                            </div>

                            <div class="promo-code">
                                <input type="text" placeholder="Enter promo code" id="promoCode">
                                <button class="btn btn-secondary" onclick="applyPromo()">Apply</button>
                            </div>

                            <div class="checkout-actions">
                                <a href="checkout.php" class="btn btn-primary btn-block">Proceed to Checkout</a>
                                <a href="shop.php" class="btn btn-secondary btn-block">Continue Shopping</a>
                            </div>

                            <div class="security-info">
                                <p>🔒 Secure checkout with encrypted payment</p>
                                <p>✓ Money-back guarantee</p>
                                <p>🚚 Fast delivery available</p>
                            </div>
                        </div>
                    </aside>
                </div>
            <?php else: ?>
                <div class="empty-cart">
                    <div class="empty-cart-content">
                        <h2>Your Cart is Empty</h2>
                        <p>You haven't added any products to your cart yet.</p>
                        <a href="shop.php" class="btn btn-primary btn-large">Start Shopping</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <?php include '../includes/footer.php'; ?>
    
    <script src="../assets/js/main.js"></script>
    <script src="../assets/js/cart.js"></script>
    <script>
        function updateQuantity(productId, newQuantity) {
            if (newQuantity < 1) {
                removeFromCart(productId);
                return;
            }
            
            fetch('../assets/js/cart-api.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    action: 'update',
                    product_id: productId,
                    quantity: newQuantity
                })
            }).then(r => r.json()).then(data => {
                if (data.success) {
                    location.reload();
                }
            });
        }

        function removeFromCart(productId) {
            if (confirm('Remove this item from cart?')) {
                fetch('../assets/js/cart-api.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        action: 'remove',
                        product_id: productId
                    })
                }).then(r => r.json()).then(data => {
                    if (data.success) {
                        location.reload();
                    }
                });
            }
        }

        function applyPromo() {
            alert('Promo code feature coming soon!');
        }
    </script>
</body>
</html>
