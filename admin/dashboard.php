<?php
require_once '../koneksi.php';
session_start();

if (!isAdmin($pdo)) {
    header('Location: ../login.php');
    exit;
}

// Stats
$total_orders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$total_revenue = $pdo->query("SELECT SUM(total) FROM orders")->fetchColumn();
$total_products = $pdo->query("SELECT COUNT(*) FROM products WHERE is_active = 1")->fetchColumn();
$new_orders = $pdo->query("SELECT COUNT(*) FROM orders WHERE status IN ('pending', 'confirmed') AND created_at > DATE_SUB(NOW(), INTERVAL 24 HOUR)")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Texcer Hot</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body style="background: var(--secondary-black);">
    <div style="padding: 20px;">
        <h1 style="font-size:2.5rem; margin-bottom:40px;">Admin Dashboard</h1>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 25px; margin-bottom: 40px;">
            <div style="background: var(--glass-bg); border-radius: 25px; padding: 30px; text-align:center; border:1px solid var(--glass-border);">
                <div style="font-size:2rem; color:var(--accent-gold); font-weight:700; margin-bottom:10px;"><?= number_format($total_orders) ?></div>
                <div style="color:var(--text-light);">Total Pesanan</div>
            </div>
            <div style="background: var(--glass-bg); border-radius: 25px; padding: 30px; text-align:center; border:1px solid var(--glass-border);">
                <div style="font-size:2rem; color:var(--accent-gold); font-weight:700; margin-bottom:10px;">Rp <?= number_format($total_revenue) ?></div>
                <div style="color:var(--text-light);">Total Pendapatan</div>
            </div>
            <div style="background: var(--glass-bg); border-radius: 25px; padding: 30px; text-align:center; border:1px solid var(--glass-border);">
                <div style="font-size:2rem; color:var(--accent-gold); font-weight:700; margin-bottom:10px;"><?= $total_products ?></div>
                <div style="color:var(--text-light);">Produk Aktif</div>
            </div>
            <div style="background: var(--glass-bg); border-radius: 25px; padding: 30px; text-align:center; border:1px solid var(--glass-border);">
                <div style="font-size:2rem; color:var(--accent-gold); font-weight:700; margin-bottom:10px;"><?= $new_orders ?></div>
                <div style="color:var(--text-light);">Pesanan Baru</div>
            </div>
        </div>

        <div style="display:flex; gap:25px; flex-wrap:wrap;">
            <a href="products.php" style="background: var(--glass-bg); border-radius: 20px; padding: 25px; text-decoration:none; color:var(--text-white); border:1px solid var(--glass-border); flex:1; min-width:250px; text-align:center;">
                <i class="fas fa-utensils" style="font-size:2rem; color:var(--accent-gold); margin-bottom:10px; display:block;"></i>
                <div style="font-weight:600; font-size:1.1rem;">Kelola Produk</div>
            </a>
            <a href="orders.php" style="background: var(--glass-bg); border-radius: 20px; padding: 25px; text-decoration:none; color:var(--text-white); border:1px solid var(--glass-border); flex:1; min-width:250px; text-align:center;">
                <i class="fas fa-shopping-bag" style="font-size:2rem; color:var(--accent-gold); margin-bottom:10px; display:block;"></i>
                <div style="font-weight:600; font-size:1.1rem;">Kelola Pesanan</div>
            </a>
        </div>

        <div style="margin-top:40px; text-align:center;">
            <a href="../logout.php" style="background:rgba(255,0,0,0.8); color:white; padding:15px 30px; border-radius:25px; text-decoration:none; font-weight:600;">Logout</a>
        </div>
    </div>
</body>
</html>

