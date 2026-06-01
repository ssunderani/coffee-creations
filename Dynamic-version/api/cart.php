<?php
// api/cart.php
// Asynchronously syncs cart data with PHP Sessions
header('Content-Type: application/json');
session_start();

$input = json_decode(file_get_contents('php://input'), true);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($input['action'])) {
        if ($input['action'] === 'sync') {
            $_SESSION['cart'] = $input['cart'] ?? [];
            echo json_encode(['success' => true, 'message' => 'Cart synced with backend session.']);
            exit;
        }
    }
}

// Return current session cart
echo json_encode([
    'success' => true,
    'cart' => $_SESSION['cart'] ?? []
]);
