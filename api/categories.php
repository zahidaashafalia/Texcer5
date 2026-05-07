<?php
header('Content-Type: application/json');
require_once '../koneksi.php';
session_start();

$stmt = $pdo->query("SELECT * FROM categories ORDER BY id");
$rows = $stmt->fetchAll();

echo json_encode($rows);

