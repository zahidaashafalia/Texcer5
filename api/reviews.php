<?php
header('Content-Type: application/json');
require_once '../koneksi.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'login_required']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'invalid_request']);
    exit;
}

$userId = (int)$_SESSION['user_id'];
$orderId = (int)($_POST['order_id'] ?? 0);
$productId = (int)($_POST['product_id'] ?? 0);
$rating = (int)($_POST['rating'] ?? 0);
$comment = trim($_POST['comment'] ?? '');

if ($orderId <= 0 || $productId <= 0) {
    echo json_encode(['success' => false, 'error' => 'invalid_input']);
    exit;
}

if ($rating < 1 || $rating > 5) {
    echo json_encode(['success' => false, 'error' => 'invalid_rating']);
    exit;
}

// Ensure user owns the order + only allow review if delivered
$st = $pdo->prepare('SELECT id, status FROM orders WHERE id = ? AND user_id = ?');
$st->execute([$orderId, $userId]);
$order = $st->fetch();
if (!$order) {
    echo json_encode(['success' => false, 'error' => 'order_not_owned']);
    exit;
}

if (($order['status'] ?? '') !== 'delivered') {
    echo json_encode(['success' => false, 'error' => 'order_not_delivered']);
    exit;
}

// Insert or update review
$st = $pdo->prepare('SELECT id FROM reviews WHERE order_id = ? AND product_id = ? AND user_id = ?');
$st->execute([$orderId, $productId, $userId]);
$existing = $st->fetch();

if ($existing) {
    $st = $pdo->prepare('UPDATE reviews SET rating = ?, comment = ?, created_at = CURRENT_TIMESTAMP WHERE id = ?');
    $st->execute([$rating, $comment, (int)$existing['id']]);
} else {
    $st = $pdo->prepare('INSERT INTO reviews (order_id, product_id, user_id, rating, comment) VALUES (?, ?, ?, ?, ?)');
    $st->execute([$orderId, $productId, $userId, $rating, $comment]);
}

echo json_encode(['success' => true]);
?>


