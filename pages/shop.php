<?php
/**
 * Shop Page - Display all products with filters
 */

session_start();
require_once '../includes/config.php';
require_once '../includes/database.php';
require_once '../includes/functions.php';

$page = 'shop';
$current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($current_page - 1) * ITEMS_PER_PAGE;

// Build filters
$filters = [];
if (!empty($_GET['category'])) {
    $filters['category'] = sanitize_input($_GET['category']);
}
if (!empty($_GET['min_price'])) {
    $filters['min_price'] = (float)$_GET['min_price'];
}
if (!empty($_GET['max_price'])) {
    $filters['max_price'] = (float)$_GET['max_price'];
}
if (!empty($_GET['sort'])) {
    $sort_map = [
        'latest' => 'p.created_at DESC',
        'price_low' => 'p.price ASC',
        'price_high' => 'p.price DESC',
        'popular' => 'p.id DESC'
    ];
    $filters['sort'] = $sort_map[sanitize_input($_GET['sort'])] ?? 'p.created_at DESC';
}

$products = get_all_products($filters, ITEMS_PER_PAGE, $offset);
$categories = get_all_categories();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Shop all products at Nosyfrag - Furniture, Tables, Candles, and Perfumes">
    <title>Shop - Nosyfrag</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/responsive.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <section class="page-header">
        <div class="container">
            <h1>Shop Our Collection</h1>
            <p>Discover our curated selection of luxury furniture, tables, scented candles, and perfumes.</p>
        </div>
    </section>

    <div class="shop-container">
        <aside class="shop-sidebar">
            <h3>Filters</h3>

            <!-- Category Filter -->
            <div class="filter-group">
                <h4>Category</h4>
                <div class="filter-options">
                    <a href="shop.php" class="filter-option <?php echo empty($_GET['category']) ? 'active' : ''; ?>">All Categories</a>
                    <?php foreach ($categories as $cat): ?>
                        <a href="shop.php?category=<?php echo urlencode($cat['slug']); ?>" class="filter-option <?php echo !empty($_GET['category']) && $_GET['category'] === $cat['slug'] ? 'active' : ''; ?>">
                            <?php echo htmlspecialchars($cat['name']); ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Price Filter -->
            <div class="filter-group">
                <h4>Price Range</h4>
                <form method="get" action="shop.php" class="price-filter">
                    <div class="price-inputs">
                        <input type="number" name="min_price" placeholder="Min" value="<?php echo $_GET['min_price'] ?? ''; ?>">
                        <input type="number" name="max_price" placeholder="Max" value="<?php echo $_GET['max_price'] ?? ''; ?>">
                    </div>
                    <button type="submit" class="btn btn-primary">Apply</button>
                </form>
            </div>

            <!-- Sort -->
            <div class="filter-group">
                <h4>Sort By</h4>
                <form method="get" action="shop.php">
                    <select name="sort" onchange="this.form.submit()">
                        <option value="latest" <?php echo !isset($_GET['sort']) || $_GET['sort'] === 'latest' ? 'selected' : ''; ?>>Latest</option>
                        <option value="price_low" <?php echo isset($_GET['sort']) && $_GET['sort'] === 'price_low' ? 'selected' : ''; ?>>Price: Low to High</option>
                        <option value="price_high" <?php echo isset($_GET['sort']) && $_GET['sort'] === 'price_high' ? 'selected' : ''; ?>>Price: High to Low</option>
                        <option value="popular" <?php echo isset($_GET['sort']) && $_GET['sort'] === 'popular' ? 'selected' : ''; ?>>Popular</option>
                    </select>
                </form>
            </div>
        </aside>

        <main class="shop-main">
            <div class="products-grid">
                <?php if (!empty($products)): ?>
                    <?php foreach ($products as $product): ?>
                        <div class="product-card">
                            <div class="product-image-wrapper">
                                <img src="<?php echo htmlspecialchars($product['image'] ?: '../assets/images/placeholder.jpg'); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-image">
                                <div class="product-overlay">
                                    <a href="product-details.php?id=<?php echo $product['id']; ?>" class="btn btn-view">View Details</a>
                                </div>
                            </div>
                            <div class="product-info">
                                <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                                <p class="product-category"><?php echo htmlspecialchars($product['category']); ?></p>
                                <p class="product-price">₦<?php echo number_format($product['price'], 2); ?></p>
                                <button class="btn btn-add-cart" onclick="addToCart(<?php echo $product['id']; ?>)">Add to Cart</button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div style="grid-column: 1/-1; text-align: center; padding: 40px;">
                        <p>No products found. Try adjusting your filters.</p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Pagination -->
            <div class="pagination">
                <?php if ($current_page > 1): ?>
                    <a href="?page=<?php echo $current_page - 1; ?><?php echo !empty($_GET['category']) ? '&category=' . urlencode($_GET['category']) : ''; ?>" class="btn btn-secondary">← Previous</a>
                <?php endif; ?>
                
                <span class="page-info">Page <?php echo $current_page; ?></span>
                
                <?php if (count($products) == ITEMS_PER_PAGE): ?>
                    <a href="?page=<?php echo $current_page + 1; ?><?php echo !empty($_GET['category']) ? '&category=' . urlencode($_GET['category']) : ''; ?>" class="btn btn-secondary">Next →</a>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <?php include '../includes/footer.php'; ?>
    
    <script src="../assets/js/main.js"></script>
    <script src="../assets/js/cart.js"></script>
</body>
</html>
