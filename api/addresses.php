<?php
header('Content-Type: application/json');
require_once '../koneksi.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'login_required']);
    exit;
}

$userId = (int)$_SESSION['user_id'];

$stmt = $pdo->prepare('SELECT * FROM addresses WHERE user_id = ? ORDER BY is_default DESC, id DESC');
$stmt->execute([$userId]);
$addresses = $stmt->fetchAll();

echo json_encode(['success' => true, 'addresses' => $addresses]);

