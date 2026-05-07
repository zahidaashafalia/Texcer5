<?php
header('Content-Type: application/json');
require_once '../koneksi.php';

$search = $_GET['search'] ?? '';
$category = $_GET['category'] ?? '';

$query = "SELECT * FROM products WHERE is_active = 1";
$params = [];

if ($search) {
    $query .= " AND name LIKE ?";
    $params[] = "%$search%";
}

if ($category && $category != 1) {
    $query .= " AND category_id = ?";
    $params[] = $category;
}

$query .= " ORDER BY name LIMIT 20";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$products = $stmt->fetchAll();

echo json_encode($products);
?>