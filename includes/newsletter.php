<?php
/**
 * Newsletter Management
 */

session_start();
header('Content-Type: application/json');

require_once '../includes/config.php';
require_once '../includes/database.php';
require_once '../includes/functions.php';

$response = ['success' => false, 'message' => 'Invalid request'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'subscribe';
    $email = $_POST['email'] ?? '';

    if ($action === 'subscribe' && !empty($email)) {
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            if (subscribe_newsletter($email)) {
                $response = ['success' => true, 'message' => 'Successfully subscribed to newsletter!'];
            } else {
                $response = ['success' => false, 'message' => 'Error subscribing to newsletter'];
            }
        } else {
            $response = ['success' => false, 'message' => 'Invalid email address'];
        }
    }
}

echo json_encode($response);
?>
