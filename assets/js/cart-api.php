<?php
/**
 * Cart API - Handles all cart operations via AJAX
 */

// Get the correct path to includes
$base_path = dirname(dirname(__DIR__)) . '/nosyfrag';

session_start();
header('Content-Type: application/json');

require_once $base_path . '/includes/config.php';
require_once $base_path . '/includes/database.php';
require_once $base_path . '/includes/functions.php';

$action = $_GET['action'] ?? ($_POST['action'] ?? null);
$response = ['success' => false, 'message' => 'Invalid action'];

try {
    switch ($action) {
        case 'add':
            $data = json_decode(file_get_contents('php://input'), true);
            $product_id = (int)($data['product_id'] ?? 0);
            $quantity = (int)($data['quantity'] ?? 1);

            if ($product_id > 0) {
                add_to_cart($product_id, $quantity);
                $response = ['success' => true, 'message' => 'Product added to cart'];
            } else {
                $response = ['success' => false, 'message' => 'Invalid product'];
            }
            break;

        case 'remove':
            $data = json_decode(file_get_contents('php://input'), true);
            $product_id = (int)($data['product_id'] ?? 0);

            if ($product_id > 0) {
                remove_from_cart($product_id);
                $response = ['success' => true, 'message' => 'Product removed from cart'];
            }
            break;

        case 'update':
            $data = json_decode(file_get_contents('php://input'), true);
            $product_id = (int)($data['product_id'] ?? 0);
            $quantity = (int)($data['quantity'] ?? 1);

            if ($product_id > 0) {
                update_cart_quantity($product_id, $quantity);
                $response = ['success' => true, 'message' => 'Cart updated'];
            }
            break;

        case 'clear':
            clear_cart();
            $response = ['success' => true, 'message' => 'Cart cleared'];
            break;

        case 'count':
            $count = get_cart_count();
            $response = ['success' => true, 'count' => $count];
            break;

        case 'get':
            $items = get_cart_items();
            $total = get_cart_total();
            $response = [
                'success' => true,
                'items' => $items,
                'total' => $total,
                'count' => count($items)
            ];
            break;

        case 'promo':
            $data = json_decode(file_get_contents('php://input'), true);
            $code = $data['code'] ?? '';
            
            // Simple promo code validation (expand this as needed)
            $valid_codes = ['SAVE10' => 0.10, 'SAVE20' => 0.20];
            
            if (isset($valid_codes[$code])) {
                $_SESSION['promo_code'] = $code;
                $_SESSION['promo_discount'] = $valid_codes[$code];
                $response = ['success' => true, 'message' => 'Promo code applied', 'discount' => $valid_codes[$code]];
            } else {
                $response = ['success' => false, 'message' => 'Invalid promo code'];
            }
            break;

        default:
            $response = ['success' => false, 'message' => 'Unknown action'];
    }
} catch (Exception $e) {
    $response = ['success' => false, 'message' => $e->getMessage()];
}

echo json_encode($response);
?>
