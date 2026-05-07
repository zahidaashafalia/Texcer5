<?php
header('Content-Type: application/json');
require_once '../koneksi.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'login_required']);
    exit;
}

$userId = (int)$_SESSION['user_id'];

// count
$stmt = $pdo->prepare('SELECT COUNT(*) AS cnt FROM favorites WHERE user_id = ?');
$stmt->execute([$userId]);
$cnt = (int)($stmt->fetch()['cnt'] ?? 0);

echo json_encode(['success' => true, 'favorite_count' => $cnt]);

