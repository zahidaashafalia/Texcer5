<?php
header('Content-Type: application/json');
require_once '../koneksi.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM products WHERE id = ? AND is_active = 1');
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    echo json_encode(['success' => false, 'error' => 'not_found']);
    exit;
}

// reviews summary
$st2 = $pdo->prepare(
    'SELECT r.rating, r.comment, r.user_id, u.name, r.created_at
     FROM reviews r
     JOIN users u ON u.id = r.user_id
     WHERE r.product_id = ?
     ORDER BY r.id DESC
     LIMIT 20'
);
$st2->execute([$id]);
$reviews = $st2->fetchAll();

$ratingAvg = null;
$ratingCount = 0;
$st3 = $pdo->prepare('SELECT AVG(rating) AS avg_rating, COUNT(*) AS cnt FROM reviews WHERE product_id = ?');
$st3->execute([$id]);
$row = $st3->fetch();
if ($row) {
    $ratingAvg = $row['avg_rating'];
    $ratingCount = (int)$row['cnt'];
}

echo json_encode([
    'success' => true,
    'product' => $product,
    'reviews' => $reviews,
    'rating_avg' => $ratingAvg,
    'rating_count' => $ratingCount
]);
?>

