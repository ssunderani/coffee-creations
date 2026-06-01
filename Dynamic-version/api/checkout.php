<?php
// api/checkout.php
// Secure Order & Dynamic Payment Processor using SQLite PDO Transactions
header('Content-Type: application/json');
session_start();

require_once __DIR__ . '/../includes/db.php';

$input = json_decode(file_get_contents('php://input'), true);

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$input) {
    echo json_encode(['success' => false, 'error' => 'Invalid gateway access protocol.']);
    exit;
}

// Extract fields
$name = trim($input['customer_name'] ?? '');
$email = trim($input['email'] ?? '');
$phone = trim($input['phone'] ?? '');
$zip = trim($input['zip'] ?? '');
$address = trim($input['address'] ?? '');
$items = $input['items'] ?? [];
$promo = trim($input['promo'] ?? '');

// Simple server-side validation
if (empty($name) || empty($email) || empty($phone) || empty($zip) || empty($address) || empty($items)) {
    echo json_encode(['success' => false, 'error' => 'All checkout coordinates are required.']);
    exit;
}

try {
    $pdo->beginTransaction();

    // Verify subtotal securely using SQLite database prices instead of client values!
    $subtotal = 0;
    $verifiedItems = [];

    foreach ($items as $item) {
        $prodId = $item['id'];
        $grind = $item['grind'];
        $qty = (int)$item['quantity'];

        if ($qty <= 0) continue;

        // Fetch product from DB to avoid client-side price tampering
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$prodId]);
        $product = $stmt->fetch();

        if (!$product) {
            throw new Exception("Product ID '{$prodId}' does not exist in store inventory.");
        }

        $itemPrice = (int)$product['price'];
        $subtotal += ($itemPrice * $qty);

        $verifiedItems[] = [
            'id' => $prodId,
            'title' => $product['title'],
            'price' => $itemPrice,
            'grind' => $grind,
            'quantity' => $qty
        ];
    }

    if (empty($verifiedItems)) {
        throw new Exception("Shopping Bag is completely empty.");
    }

    // Apply Promo Code
    $discount = 0;
    if (strtoupper($promo) === 'COFFEE10') {
        $discount = (int)floor($subtotal * 0.10);
    }

    // Free delivery over 1500
    $shipping = $subtotal > 1500 ? 0 : 100;
    $tax = (int)floor(($subtotal - $discount) * 0.05);
    $total = ($subtotal - $discount) + $shipping + $tax;

    // Generate unique reference ID
    $refId = "CC-" . rand(1000, 9999) . "-" . chr(rand(65, 90));

    // Insert Order into DB
    $stmt = $pdo->prepare("INSERT INTO orders (ref_id, customer_name, email, phone, zip, address, subtotal, shipping, tax, total, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pending')");
    $stmt->execute([$refId, $name, $email, $phone, $zip, $address, $subtotal, $shipping, $tax, $total]);
    $orderId = $pdo->lastInsertId();

    // Insert order items
    $itemStmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, title, price, grind, quantity) VALUES (?, ?, ?, ?, ?, ?)");
    foreach ($verifiedItems as $vItem) {
        $itemStmt->execute([$orderId, $vItem['id'], $vItem['title'], $vItem['price'], $vItem['grind'], $vItem['quantity']]);
    }

    $pdo->commit();

    // Reset backend PHP cart sessions
    $_SESSION['cart'] = [];

    // Return receipt capture
    echo json_encode([
        'success' => true,
        'ref_id' => $refId,
        'total' => $total
    ]);
} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
