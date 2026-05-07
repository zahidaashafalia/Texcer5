<?php
require_once '../koneksi.php';
session_start();

if (!isAdmin($pdo)) {
    header('Location: ../login.php');
    exit;
}

// Handle status update
if ($_POST['update_status']) {
    $order_id = (int)$_POST['order_id'];
    $status = trim($_POST['status']);

    // Load order owner for notifications
    $st = $pdo->prepare('SELECT user_id, tracking_code FROM orders WHERE id = ?');
    $st->execute([$order_id]);
    $orderRow = $st->fetch();
    if ($orderRow) {
        $userId = (int)$orderRow['user_id'];
        $trackingCode = $orderRow['tracking_code'] ?: ('TC' . $order_id);

        // 1) Update orders.status + ensure tracking_code exists
        $upd = $pdo->prepare('UPDATE orders SET status = ?, tracking_code = ? WHERE id = ?');
        $upd->execute([$status, $trackingCode, $order_id]);

        // 2) Upsert shipments row (timeline via updated_at)
        $insShip = $pdo->prepare('SELECT id FROM shipments WHERE order_id = ? LIMIT 1');
        $insShip->execute([$order_id]);
        $ship = $insShip->fetch();

        if ($ship) {
            $updShip = $pdo->prepare('UPDATE shipments SET tracking_code = ?, status = ? WHERE id = ?');
            $updShip->execute([$trackingCode, $status, (int)$ship['id']]);
        } else {
            $insS = $pdo->prepare('INSERT INTO shipments (order_id, tracking_code, status) VALUES (?, ?, ?)');
            $insS->execute([$order_id, $trackingCode, $status]);
        }

        // 3) Insert notification
        $msg = 'Status pesanan #' . $order_id . ' berubah menjadi: ' . $status;
        $insN = $pdo->prepare('INSERT INTO notifications (user_id, title, message, type, is_read) VALUES (?, ?, ?, "order", 0)');
        $insN->execute([$userId, 'Update Status Pesanan', $msg]);
    } else {
        // fallback: just update status
        $stmt = $pdo->prepare('UPDATE orders SET status = ? WHERE id = ?');
        $stmt->execute([$status, $order_id]);
    }
}


$stmt = $pdo->query("SELECT o.*, u.name as user_name FROM orders o LEFT JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC");
$orders = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Kelola Pesanan - Texcer Hot Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body style="background: var(--secondary-black); padding: 20px;">
    <h1>Kelola Pesanan</h1>
    
    <div style="background: var(--glass-bg); border-radius: 20px; padding: 30px; border:1px solid var(--glass-border); margin-bottom: 30px;">
        <h2>Pesanan Terbaru (<?= count($orders) ?>)</h2>
        <div style="overflow-x:auto;">
            <table style="width:100%; border-collapse:collapse;">
                <thead>
                    <tr style="background:var(--primary-black);">
                        <th style="padding:15px; text-align:left;">No Pesanan</th>
                        <th style="padding:15px; text-align:left;">Pelanggan</th>
                        <th style="padding:15px; text-align:right;">Total</th>
                        <th style="padding:15px; text-align:center;">Status</th>
                        <th style="padding:15px; text-align:center;">Tanggal</th>
                        <th style="padding:15px; text-align:center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                        <tr style="border-bottom:1px solid var(--glass-border);">
                            <td style="padding:15px; font-weight:600;">#<?= str_pad($order['id'], 5, '0', STR_PAD_LEFT) ?></td>
                            <td style="padding:15px;"><?= htmlspecialchars($order['user_name'] ?? 'Guest') ?></td>
                            <td style="padding:15px; text-align:right; font-weight:600; color:var(--accent-gold);">Rp <?= number_format($order['total']) ?></td>
                            <td style="padding:15px; text-align:center;">
                                <span style="padding:8px 15px; border-radius:20px; font-size:0.85rem; font-weight:600; 
                                    <?= $order['status'] == 'delivered' ? 'background:rgba(0,255,0,0.2); color:#00ff88;' : 
                                       ($order['status'] == 'pending' ? 'background:rgba(255,180,0,0.2); color:var(--accent-gold);' : 
                                       'background:rgba(100,100,255,0.2); color:#8888ff;') ?>">
                                    <?= ucwords(str_replace('_', ' ', $order['status'])) ?>
                                </span>
                            </td>
                            <td style="padding:15px; text-align:center; color:var(--text-light);"><?= date('d/m H:i', strtotime($order['created_at'])) ?></td>
                            <td style="padding:15px; text-align:center;">
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                    <select name="status" onchange="this.form.submit()" style="background:var(--glass-bg); border:1px solid var(--glass-border); padding:8px; border-radius:10px; color:var(--text-white);">
                                        <option value="pending" <?= $order['status']=='pending' ? 'selected' : '' ?>>Pending</option>
                                        <option value="confirmed" <?= $order['status']=='confirmed' ? 'selected' : '' ?>>Confirmed</option>
                                        <option value="preparing" <?= $order['status']=='preparing' ? 'selected' : '' ?>>Preparing</option>
                                        <option value="shipping" <?= $order['status']=='shipping' ? 'selected' : '' ?>>Shipping</option>
                                        <option value="delivered" <?= $order['status']=='delivered' ? 'selected' : '' ?>>Delivered</option>
                                    </select>
                                    <input type="hidden" name="update_status" value="1">
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <div style="text-align:center;">
        <a href="dashboard.php" style="color:var(--text-light); text-decoration:none;">← Dashboard</a>
    </div>
</body>
</html>
