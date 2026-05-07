<?php
header('Content-Type: application/json');
require_once '../koneksi.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'login_required']);
    exit;
}

$userId = (int)$_SESSION['user_id'];

$stmt = $pdo->prepare('SELECT id, name, email, phone FROM users WHERE id = ?');
$stmt->execute([$userId]);
$user = $stmt->fetch();

echo json_encode(['success' => true, 'user' => $user]);

