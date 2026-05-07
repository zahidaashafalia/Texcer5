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
    'SELECT id, code, title, type, value, min_order, is_active, created_at
     FROM vouchers
     WHERE user_id = ? AND is_active = 1
     ORDER BY id DESC'
);
$stmt->execute([$userId]);
$vouchers = $stmt->fetchAll();

echo json_encode(['success' => true, 'vouchers' => $vouchers]);

