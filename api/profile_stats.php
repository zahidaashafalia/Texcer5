<?php
header('Content-Type: application/json');
require_once '../koneksi.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'login_required']);
    exit;
}

$userId = (int)$_SESSION['user_id'];

// total orders
$stmt = $pdo->prepare('SELECT COUNT(*) AS cnt FROM orders WHERE user_id = ?');
$stmt->execute([$userId]);
$totalOrders = (int)($stmt->fetch()['cnt'] ?? 0);

// voucher count
$stmt = $pdo->prepare('SELECT COUNT(*) AS cnt FROM vouchers WHERE user_id = ? AND is_active = 1');
$stmt->execute([$userId]);
$voucherCount = (int)($stmt->fetch()['cnt'] ?? 0);

// points (dummy rule: totalOrders * 120 + voucherCount * 50)
$poin = $totalOrders * 120 + $voucherCount * 50;

// favorites count
$stmt = $pdo->prepare('SELECT COUNT(*) AS cnt FROM favorites WHERE user_id = ?');
$stmt->execute([$userId]);
$favoriteCount = (int)($stmt->fetch()['cnt'] ?? 0);

// unread notifications
$stmt = $pdo->prepare('SELECT COUNT(*) AS cnt FROM notifications WHERE user_id = ? AND is_read = 0');
$stmt->execute([$userId]);
$unreadNotifications = (int)($stmt->fetch()['cnt'] ?? 0);

// membership badge (simple rule)
$membership = $voucherCount >= 2 ? 'VIP' : ($totalOrders >= 1 ? 'Hot Member' : 'Member');

echo json_encode([
    'success' => true,
    'stats' => [
        'total_orders' => $totalOrders,
        'voucher_count' => $voucherCount,
        'poin' => $poin,
        'favorite_count' => $favoriteCount,
        'unread_notifications' => $unreadNotifications,
        'membership' => $membership
    ]
]);

