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
  'SELECT id, title, message, type, is_read, created_at
   FROM notifications
   WHERE user_id = ?
   ORDER BY is_read ASC, id DESC
   LIMIT 20'
);
$stmt->execute([$userId]);
$rows = $stmt->fetchAll();

// unread count
$uc = $pdo->prepare('SELECT COUNT(*) AS cnt FROM notifications WHERE user_id = ? AND is_read = 0');
$uc->execute([$userId]);
$unread = (int)($uc->fetch()['cnt'] ?? 0);

echo json_encode(['success' => true, 'notifications' => $rows, 'unread_count' => $unread]);


