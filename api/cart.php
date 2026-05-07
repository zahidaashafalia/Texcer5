<?php
header('Content-Type: application/json');
require_once '../koneksi.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'login_required']);
    exit;
}

$userId = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productId = (int)($_POST['product_id'] ?? 0);
    $level = $_POST['level'] ?? null;
    $toppings = $_POST['toppings'] ?? null;
    $drinkType = $_POST['drink_type'] ?? null;
    $notes = $_POST['notes'] ?? null;

    if ($productId <= 0) {
        echo json_encode(['success' => false, 'error' => 'invalid_product']);
        exit;
    }

    // Ensure cart exists
    $stmt = $pdo->prepare('SELECT id FROM carts WHERE user_id = ? ORDER BY id DESC LIMIT 1');
    $stmt->execute([$userId]);
    $cart = $stmt->fetch();

    if (!$cart) {
        $stmt = $pdo->prepare('INSERT INTO carts (user_id) VALUES (?)');
        $stmt->execute([$userId]);
        $cartId = (int)$pdo->lastInsertId();
    } else {
        $cartId = (int)$cart['id'];
    }

    // Get product
    $stmt = $pdo->prepare('SELECT price, stock FROM products WHERE id = ? AND is_active = 1');
    $stmt->execute([$productId]);
    $product = $stmt->fetch();

    if (!$product) {
        echo json_encode(['success' => false, 'error' => 'product_not_found']);
        exit;
    }

    // Insert cart item
    $stmt = $pdo->prepare(
        'INSERT INTO cart_items (cart_id, product_id, quantity, level, toppings, drink_type, notes) VALUES (?, ?, 1, ?, ?, ?, ?)'
    );

    $stmt->execute([
        $cartId,
        $productId,
        $level,
        $toppings ? json_encode($toppings) : null,
        $drinkType,
        $notes
    ]);

    echo json_encode(['success' => true]);
    exit;
}

echo json_encode(['success' => false, 'error' => 'invalid_request']);
?>

