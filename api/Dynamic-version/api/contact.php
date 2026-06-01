<?php
// api/contact.php
// Registers Customer Inquiries and Contact forms in SQLite database
header('Content-Type: application/json');

require_once __DIR__ . '/../includes/db.php';

$input = json_decode(file_get_contents('php://input'), true);

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$input) {
    echo json_encode(['success' => false, 'error' => 'Invalid portal entry.']);
    exit;
}

$name = trim($input['name'] ?? '');
$email = trim($input['email'] ?? '');
$subject = trim($input['subject'] ?? '');
$message = trim($input['message'] ?? '');

if (empty($name) || empty($email) || empty($subject) || empty($message)) {
    echo json_encode(['success' => false, 'error' => 'All enquiry inputs are required.']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'error' => 'Invalid email syntax registered.']);
    exit;
}

try {
    $stmt = $pdo->prepare("INSERT INTO messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
    $stmt->execute([$name, $email, $subject, $message]);

    echo json_encode([
        'success' => true,
        'message' => 'Message registered successfully. We will reply before the coffee cools!'
    ]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'error' => 'Enquiry register breakdown: ' . $e->getMessage()]);
}
