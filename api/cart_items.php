<?php
header('Content-Type: application/json');
require_once '../koneksi.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'login_required']);
    exit;
}

$userId = (int)$_SESSION['user_id'];

// Get latest cart id
$stmt = $pdo->prepare(
    'SELECT c.id AS cart_id
     FROM carts c
     WHERE c.user_id = ?
     ORDER BY c.id DESC
     LIMIT 1'
);
$stmt->execute([$userId]);
$cart = $stmt->fetch();

if (!$cart) {
    echo json_encode(['success' => true, 'items' => [], 'total' => 0]);
    exit;
}

$cartId = (int)$cart['cart_id'];

// Fetch items with explicit alias for price
$stmt = $pdo->prepare(
    'SELECT
        ci.id AS cart_item_id,
        ci.quantity,
        p.id AS product_id,
        p.name AS product_name,
        p.image AS product_image,
        p.price AS product_price,
        ci.level,
        ci.toppings,
        ci.drink_type,
        ci.notes
     FROM cart_items ci
     JOIN products p ON p.id = ci.product_id
     WHERE ci.cart_id = ?
     ORDER BY ci.id DESC'
);
$stmt->execute([$cartId]);
$rows = $stmt->fetchAll();

$total = 0;
foreach ($rows as &$r) {
    // normalize output keys for frontend compatibility
    $r['name'] = $r['product_name'] ?? '';
    $r['image'] = $r['product_image'] ?? '';
    $r['price'] = $r['product_price'] ?? 0;

    $qty = (int)($r['quantity'] ?? 0);
    $price = (float)($r['price'] ?? 0);
    $total += $qty * $price;

    // optional: keep toppings/drink_type as-is
}
unset($r);

echo json_encode(['success' => true, 'items' => $rows, 'total' => $total]);


