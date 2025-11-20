<?php
/**
 * Product Details Page
 */

session_start();
require_once '../includes/config.php';
require_once '../includes/database.php';
require_once '../includes/functions.php';

$page = 'shop';

if (!isset($_GET['id'])) {
    header('Location: shop.php');
    exit;
}

$product_id = (int)$_GET['id'];
$product = get_product($product_id);

if (!$product) {
    header('Location: shop.php');
    exit;
}

$related_products = get_related_products($product_id, 4);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo htmlspecialchars($product['name']); ?> - Nosyfrag">
    <title><?php echo htmlspecialchars($product['name']); ?> - Nosyfrag</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/responsive.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <section class="page-header">
        <div class="container">
            <h1><?php echo htmlspecialchars($product['name']); ?></h1>
            <p><a href="shop.php">Shop</a> / <?php echo htmlspecialchars($product['category']); ?></p>
        </div>
    </section>

    <section class="product-details">
        <div class="container">
            <div class="product-details-grid">
                <!-- Product Image -->
                <div class="product-image-section">
                    <img src="<?php echo htmlspecialchars($product['image'] ?: '../assets/images/placeholder.jpg'); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-detail-image">
                    <div class="image-gallery" id="imageGallery">
                        <!-- Additional images can be added here -->
                        <img src="<?php echo htmlspecialchars($product['image'] ?: '../assets/images/placeholder.jpg'); ?>" alt="View" class="gallery-thumb" onclick="updateMainImage(this.src)">
                    </div>
                </div>

                <!-- Product Information -->
                <div class="product-info-section">
                    <h1><?php echo htmlspecialchars($product['name']); ?></h1>
                    
                    <div class="product-meta">
                        <span class="category-badge"><?php echo htmlspecialchars($product['category']); ?></span>
                        <span class="stock-status <?php echo $product['stock'] > 0 ? 'in-stock' : 'out-of-stock'; ?>">
                            <?php echo $product['stock'] > 0 ? 'In Stock' : 'Out of Stock'; ?>
                        </span>
                    </div>

                    <div class="price-section">
                        <h2 class="price">₦<?php echo number_format($product['price'], 2); ?></h2>
                    </div>

                    <div class="description">
                        <?php echo nl2br(htmlspecialchars($product['description'])); ?>
                    </div>

                    <div class="add-to-cart-section">
                        <div class="quantity-selector">
                            <button class="qty-btn" onclick="decreaseQuantity()">-</button>
                            <input type="number" id="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>">
                            <button class="qty-btn" onclick="increaseQuantity(<?php echo $product['stock']; ?>)">+</button>
                        </div>
                        <button class="btn btn-primary btn-large" onclick="addToCartWithQty(<?php echo $product['id']; ?>)" <?php echo $product['stock'] <= 0 ? 'disabled' : ''; ?>>
                            Add to Cart
                        </button>
                    </div>

                    <div class="product-details-info">
                        <p><strong>SKU:</strong> <?php echo htmlspecialchars($product['id']); ?></p>
                        <p><strong>Category:</strong> <?php echo htmlspecialchars($product['category']); ?></p>
                        <p><strong>Availability:</strong> <?php echo $product['stock']; ?> items available</p>
                    </div>

                    <div class="product-benefits">
                        <h3>Why Choose This Product?</h3>
                        <ul>
                            <li>✓ Premium quality and craftsmanship</li>
                            <li>✓ Elegant design for any space</li>
                            <li>✓ Safe and secure payment</li>
                            <li>✓ Fast and reliable delivery</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Related Products -->
    <?php if (!empty($related_products)): ?>
    <section class="related-products">
        <div class="container">
            <h2>Related Products</h2>
            <div class="products-grid">
                <?php foreach ($related_products as $rel_product): ?>
                    <div class="product-card">
                        <div class="product-image-wrapper">
                            <img src="<?php echo htmlspecialchars($rel_product['image'] ?: '../assets/images/placeholder.jpg'); ?>" alt="<?php echo htmlspecialchars($rel_product['name']); ?>" class="product-image">
                            <div class="product-overlay">
                                <a href="product-details.php?id=<?php echo $rel_product['id']; ?>" class="btn btn-view">View Details</a>
                            </div>
                        </div>
                        <div class="product-info">
                            <h3><?php echo htmlspecialchars($rel_product['name']); ?></h3>
                            <p class="product-category"><?php echo htmlspecialchars($rel_product['category']); ?></p>
                            <p class="product-price">₦<?php echo number_format($rel_product['price'], 2); ?></p>
                            <button class="btn btn-add-cart" onclick="addToCart(<?php echo $rel_product['id']; ?>)">Add to Cart</button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <?php include '../includes/footer.php'; ?>
    
    <script src="../assets/js/main.js"></script>
    <script src="../assets/js/cart.js"></script>
    <script>
        function updateMainImage(src) {
            document.querySelector('.product-detail-image').src = src;
        }

        function increaseQuantity(max) {
            const input = document.getElementById('quantity');
            if (parseInt(input.value) < max) {
                input.value = parseInt(input.value) + 1;
            }
        }

        function decreaseQuantity() {
            const input = document.getElementById('quantity');
            if (parseInt(input.value) > 1) {
                input.value = parseInt(input.value) - 1;
            }
        }

        function addToCartWithQty(productId) {
            const quantity = parseInt(document.getElementById('quantity').value);
            fetch('../assets/js/cart-api.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    action: 'add',
                    product_id: productId,
                    quantity: quantity
                })
            }).then(r => r.json()).then(data => {
                if (data.success) {
                    alert('Product added to cart!');
                    updateCartCount();
                }
            });
        }
    </script>
</body>
</html>
