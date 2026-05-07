<?php
header('Content-Type: application/json');
require_once '../koneksi.php';

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

echo json_encode($product ?: []);
?>

