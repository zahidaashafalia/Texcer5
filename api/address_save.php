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

$name = trim($_POST['name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$address = trim($_POST['address'] ?? '');
$map = trim($_POST['map'] ?? '');

if ($name === '' || $address === '') {
    echo json_encode(['success' => false, 'error' => 'address_required']);
    exit;
}

// mark previous default false if new address is default
$pdo->beginTransaction();
try {
    // If no addresses exist, set is_default=1
    $st = $pdo->prepare('SELECT COUNT(*) AS cnt FROM addresses WHERE user_id = ?');
    $st->execute([$userId]);
    $cnt = (int)($st->fetch()['cnt'] ?? 0);

    $isDefault = $cnt === 0 ? 1 : 0;

    // store map link appended to address for now
    $finalAddress = $address;
    if ($map !== '') {
        $finalAddress .= "\n[Maps] $map";
    }

    // insert
    $ins = $pdo->prepare(
        'INSERT INTO addresses (user_id, name, phone, address, lat, lng, is_default)
         VALUES (?, ?, ?, ?, NULL, NULL, ?)'
    );
    $ins->execute([$userId, $name, $phone, $finalAddress, $isDefault]);

    if ($isDefault) {
        $upd = $pdo->prepare('UPDATE addresses SET is_default = 0 WHERE user_id = ? AND id <> ?');
        $upd->execute([$userId, (int)$pdo->lastInsertId()]);
    }

    $pdo->commit();
    echo json_encode(['success' => true]);
} catch (Throwable $e) {
    $pdo->rollBack();
    echo json_encode(['success' => false, 'error' => 'address_save_failed']);
}
?>


