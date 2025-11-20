<?php
/**
 * Helper Functions for Nosyfrag
 */

// Get featured products
function get_featured_products($limit = 8) {
    $db = Database::getInstance();
    $limit = (int)$limit;
    
    $result = $db->query("
        SELECT p.*, c.name as category FROM products p
        LEFT JOIN categories c ON p.category_id = c.id
        WHERE p.is_featured = TRUE
        ORDER BY p.created_at DESC
        LIMIT $limit
    ");
    
    $products = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
    }
    
    return $products;
}

// Get all categories
function get_all_categories() {
    $db = Database::getInstance();
    
    $result = $db->query("SELECT * FROM categories ORDER BY name ASC");
    
    $categories = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $categories[] = $row;
        }
    }
    
    return $categories;
}

// Get products by category
function get_products_by_category($category_id, $limit = 12, $offset = 0) {
    $db = Database::getInstance();
    $category_id = (int)$category_id;
    $limit = (int)$limit;
    $offset = (int)$offset;
    
    $result = $db->query("
        SELECT p.*, c.name as category FROM products p
        LEFT JOIN categories c ON p.category_id = c.id
        WHERE p.category_id = $category_id
        ORDER BY p.created_at DESC
        LIMIT $offset, $limit
    ");
    
    $products = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
    }
    
    return $products;
}

// Get all products with filters
function get_all_products($filters = [], $limit = 12, $offset = 0) {
    $db = Database::getInstance();
    $limit = (int)$limit;
    $offset = (int)$offset;
    
    $where = [];
    
    if (!empty($filters['category'])) {
        $category = $db->real_escape_string($filters['category']);
        $where[] = "c.slug = '$category'";
    }
    
    if (!empty($filters['min_price'])) {
        $min_price = (float)$filters['min_price'];
        $where[] = "p.price >= $min_price";
    }
    
    if (!empty($filters['max_price'])) {
        $max_price = (float)$filters['max_price'];
        $where[] = "p.price <= $max_price";
    }
    
    $where_clause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';
    $sort = isset($filters['sort']) ? $filters['sort'] : 'p.created_at DESC';
    
    $result = $db->query("
        SELECT p.*, c.name as category FROM products p
        LEFT JOIN categories c ON p.category_id = c.id
        $where_clause
        ORDER BY $sort
        LIMIT $offset, $limit
    ");
    
    $products = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
    }
    
    return $products;
}

// Get product by ID
function get_product($product_id) {
    $db = Database::getInstance();
    $product_id = (int)$product_id;
    
    $result = $db->query("
        SELECT p.*, c.name as category FROM products p
        LEFT JOIN categories c ON p.category_id = c.id
        WHERE p.id = $product_id
    ");
    
    if ($result && $row = $result->fetch_assoc()) {
        return $row;
    }
    
    return null;
}

// Get related products
function get_related_products($product_id, $limit = 4) {
    $db = Database::getInstance();
    $product_id = (int)$product_id;
    $limit = (int)$limit;
    
    $product = get_product($product_id);
    if (!$product) return [];
    
    $category_id = (int)$product['category_id'];
    
    $result = $db->query("
        SELECT p.*, c.name as category FROM products p
        LEFT JOIN categories c ON p.category_id = c.id
        WHERE p.category_id = $category_id AND p.id != $product_id
        ORDER BY RAND()
        LIMIT $limit
    ");
    
    $products = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
    }
    
    return $products;
}

// Add to cart
function add_to_cart($product_id, $quantity = 1) {
    $db = Database::getInstance();
    $product_id = (int)$product_id;
    $quantity = (int)$quantity;
    $session_id = session_id();
    
    // Check if product already in cart
    $result = $db->query("
        SELECT * FROM cart WHERE session_id = '$session_id' AND product_id = $product_id
    ");
    
    if ($result && $result->num_rows > 0) {
        // Update quantity
        $db->query("
            UPDATE cart SET quantity = quantity + $quantity
            WHERE session_id = '$session_id' AND product_id = $product_id
        ");
    } else {
        // Add new item
        $db->query("
            INSERT INTO cart (session_id, product_id, quantity)
            VALUES ('$session_id', $product_id, $quantity)
        ");
    }
    
    return true;
}

// Get cart items
function get_cart_items() {
    $db = Database::getInstance();
    $session_id = session_id();
    
    $result = $db->query("
        SELECT c.*, p.name, p.price, p.image FROM cart c
        JOIN products p ON c.product_id = p.id
        WHERE c.session_id = '$session_id'
    ");
    
    $items = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $items[] = $row;
        }
    }
    
    return $items;
}

// Calculate cart total
function get_cart_total() {
    $items = get_cart_items();
    $total = 0;
    
    foreach ($items as $item) {
        $total += $item['price'] * $item['quantity'];
    }
    
    return $total;
}

// Remove from cart
function remove_from_cart($product_id) {
    $db = Database::getInstance();
    $product_id = (int)$product_id;
    $session_id = session_id();
    
    $db->query("DELETE FROM cart WHERE session_id = '$session_id' AND product_id = $product_id");
    
    return true;
}

// Update cart quantity
function update_cart_quantity($product_id, $quantity) {
    $db = Database::getInstance();
    $product_id = (int)$product_id;
    $quantity = (int)$quantity;
    $session_id = session_id();
    
    if ($quantity <= 0) {
        remove_from_cart($product_id);
    } else {
        $db->query("
            UPDATE cart SET quantity = $quantity
            WHERE session_id = '$session_id' AND product_id = $product_id
        ");
    }
    
    return true;
}

// Generate order number
function generate_order_number() {
    return 'ORD-' . strtoupper(substr(md5(uniqid()), 0, 8)) . '-' . date('YmdHis');
}

// Create order
function create_order($customer_data) {
    $db = Database::getInstance();
    
    $order_number = generate_order_number();
    $total = get_cart_total();
    
    $customer_name = $db->real_escape_string($customer_data['name']);
    $customer_email = $db->real_escape_string($customer_data['email']);
    $customer_phone = $db->real_escape_string($customer_data['phone']);
    $delivery_address = $db->real_escape_string($customer_data['address']);
    $payment_method = $db->real_escape_string($customer_data['payment_method']);
    
    // Create order
    $db->query("
        INSERT INTO orders (order_number, customer_name, customer_email, customer_phone, delivery_address, total_amount, payment_method, payment_status)
        VALUES ('$order_number', '$customer_name', '$customer_email', '$customer_phone', '$delivery_address', $total, '$payment_method', 'pending')
    ");
    
    $order_id = $db->insert_id;
    
    // Add order items
    $cart_items = get_cart_items();
    foreach ($cart_items as $item) {
        $product_id = (int)$item['product_id'];
        $quantity = (int)$item['quantity'];
        $price = (float)$item['price'];
        
        $db->query("
            INSERT INTO order_items (order_id, product_id, quantity, price)
            VALUES ($order_id, $product_id, $quantity, $price)
        ");
    }
    
    // Clear cart
    clear_cart();
    
    return [
        'order_id' => $order_id,
        'order_number' => $order_number,
        'total' => $total
    ];
}

// Clear cart
function clear_cart() {
    $db = Database::getInstance();
    $session_id = session_id();
    
    $db->query("DELETE FROM cart WHERE session_id = '$session_id'");
    
    return true;
}

// Get order by ID
function get_order($order_id) {
    $db = Database::getInstance();
    $order_id = (int)$order_id;
    
    $result = $db->query("SELECT * FROM orders WHERE id = $order_id");
    
    if ($result && $row = $result->fetch_assoc()) {
        return $row;
    }
    
    return null;
}

// Subscribe to newsletter
function subscribe_newsletter($email) {
    $db = Database::getInstance();
    $email = $db->real_escape_string(filter_var($email, FILTER_SANITIZE_EMAIL));
    
    $db->query("
        INSERT IGNORE INTO subscribers (email)
        VALUES ('$email')
    ");
    
    return true;
}

// Sanitize input
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Format currency
function format_currency($amount) {
    return CURRENCY . number_format($amount, 2);
}

// Get cart count
function get_cart_count() {
    $db = Database::getInstance();
    $session_id = session_id();
    
    $result = $db->query("SELECT COUNT(*) as count FROM cart WHERE session_id = '$session_id'");
    $row = $result->fetch_assoc();
    
    return $row['count'];
}
?>
