<?php
header('Content-Type: application/json');
require_once '../koneksi.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'login_required']);
    exit;
}

$userId = (int)$_SESSION['user_id'];

$stmt = $pdo->prepare(
    'SELECT o.id,
            o.status,
            o.total,
            o.tracking_code,
            o.payment_method,
            o.created_at
     FROM orders o
     WHERE o.user_id = ?
     ORDER BY o.id DESC
     LIMIT 50'
);
$stmt->execute([$userId]);
$orders = $stmt->fetchAll();

echo json_encode(['success' => true, 'orders' => $orders]);

