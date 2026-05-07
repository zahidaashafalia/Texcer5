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
$addressId = (int)($_POST['address_id'] ?? 0);
$paymentMethod = trim($_POST['payment_method'] ?? 'cash');

if ($addressId <= 0) {
    echo json_encode(['success' => false, 'error' => 'address_required']);
    exit;
}

// Latest cart
$stmt = $pdo->prepare('SELECT id FROM carts WHERE user_id = ? ORDER BY id DESC LIMIT 1');
$stmt->execute([$userId]);
$cart = $stmt->fetch();
if (!$cart) {
    echo json_encode(['success' => false, 'error' => 'cart_empty']);
    exit;
}
$cartId = (int)$cart['id'];

// Validate address belongs to user
$stmt = $pdo->prepare('SELECT id FROM addresses WHERE id = ? AND user_id = ?');
$stmt->execute([$addressId, $userId]);
if (!$stmt->fetch()) {
    echo json_encode(['success' => false, 'error' => 'address_invalid']);
    exit;
}

// Compute total
$stmt = $pdo->prepare(
    'SELECT ci.quantity, p.price, ci.level, ci.toppings, ci.drink_type, ci.notes, ci.product_id
     FROM cart_items ci
     JOIN products p ON p.id = ci.product_id
     WHERE ci.cart_id = ?'
);
$stmt->execute([$cartId]);
$items = $stmt->fetchAll();
if (!$items) {
    echo json_encode(['success' => false, 'error' => 'cart_empty']);
    exit;
}

$total = 0;
foreach ($items as $it) {
    $total += ((int)$it['quantity']) * ((float)$it['price']);
}

$pdo->beginTransaction();
try {
    // Shipping & total
    $shippingCost = 15000; // fixed ongkir placeholder
    $subtotal = $total;
    $grandTotal = $subtotal + $shippingCost;

    // Create order
    $stmt = $pdo->prepare(
        'INSERT INTO orders (cart_id, user_id, address_id, subtotal, shipping_cost, total, status, payment_method)
         VALUES (?, ?, ?, ?, ?, ?, "confirmed", ?)'
    );
    $stmt->execute([$cartId, $userId, $addressId, $subtotal, $shippingCost, $grandTotal, $paymentMethod]);
    $orderId = (int)$pdo->lastInsertId();


    // Create order items
    $ins = $pdo->prepare(
        'INSERT INTO order_items (order_id, product_id, quantity, price, level, toppings, drink_type, notes)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
    );

    foreach ($items as $it) {
        $ins->execute([
            $orderId,
            (int)$it['product_id'],
            (int)$it['quantity'],
            (float)$it['price'],
            $it['level'],
            $it['toppings'] ? $it['toppings'] : null,
            $it['drink_type'],
            $it['notes'],
        ]);
    }

    // Clear cart items
    $stmt = $pdo->prepare('DELETE FROM cart_items WHERE cart_id = ?');
    $stmt->execute([$cartId]);

    $pdo->commit();

    echo json_encode(['success' => true, 'order_id' => $orderId]);
} catch (Throwable $e) {
    $pdo->rollBack();
    echo json_encode(['success' => false, 'error' => 'checkout_failed']);
}

