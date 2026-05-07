<?php
header('Content-Type: application/json');
require_once '../koneksi.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'login_required']);
    exit;
}

$orderId = (int)($_GET['order_id'] ?? 0);

$stmt = $pdo->prepare(
  'SELECT oi.*, p.name, p.image
   FROM order_items oi
   JOIN products p ON p.id = oi.product_id
   WHERE oi.order_id = ?'
);
$stmt->execute([$orderId]);
$items = $stmt->fetchAll();

echo json_encode(['success' => true, 'items' => $items]);

