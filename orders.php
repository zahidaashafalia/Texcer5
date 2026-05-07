<?php
require_once 'koneksi.php';
session_start();
$user = getCurrentUser($pdo);
if (!$user) {
  header('Location: login.php');
  exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Orders - Texcer Hot</title>
  <link rel="stylesheet" href="assets/css/style.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
</head>
<body>
  <div class="header">
    <div class="header-top">
      <button class="menu-toggle" onclick="app.toggleSidebar()"><i class="fas fa-bars"></i></button>
      <div class="header-icons">
        <div class="icon-btn"><i class="fas fa-bell"></i></div>
      </div>
    </div>
  </div>

  <div class="sidebar" id="sidebar">
    <ul>
      <li><a href="index.php"><i class="fas fa-home"></i> Home</a></li>
      <li><a href="orders.php" style="font-weight:700"><i class="fas fa-shopping-bag"></i> Pesanan</a></li>
      <li><a href="cart.php"><i class="fas fa-shopping-cart"></i> Keranjang</a></li>
      <li><a href="profile.php"><i class="fas fa-user"></i> Profile</a></li>
      <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
  </div>

  <section style="padding:110px 20px 140px">
    <h2 style="font-size:22px;margin-bottom:18px">Riwayat Pesanan</h2>

    <div id="orders-list" class="products-grid" style="padding:0; grid-template-columns: 1fr; gap:14px"></div>
  </section>

  <nav class="bottom-nav">
    <a href="index.php" class="nav-item" data-page="home"><i class="fas fa-home"></i><span>Home</span></a>
    <a href="orders.php" class="nav-item active" data-page="orders"><i class="fas fa-shopping-bag"></i><span>Order</span></a>
    <a href="cart.php" class="nav-item" data-page="cart"><i class="fas fa-shopping-cart"></i><span>Cart</span></a>
    <a href="profile.php" class="nav-item" data-page="profile"><i class="fas fa-user"></i><span>Profile</span></a>
  </nav>

  <script src="assets/js/app.js"></script>
  <script>
    (async function () {
      const res = await fetch('api/orders.php');
      const data = await res.json();
      const container = document.getElementById('orders-list');

      if (!data.success) {
        container.innerHTML = '<div style="color:var(--text-light); padding:30px; text-align:center">Gagal memuat pesanan.</div>';
        return;
      }

      if (!data.orders || data.orders.length === 0) {
        container.innerHTML = '<div style="color:var(--text-light); padding:30px; text-align:center">Belum ada pesanan.</div>';
        return;
      }

      container.innerHTML = data.orders.map(o => `
        <div class="product-card" style="padding:16px">
          <div style="display:flex; justify-content:space-between; gap:10px; align-items:flex-start">
            <div>
              <div style="font-weight:800">Order #${o.id}</div>
              <div style="color:var(--text-light); font-size:13px">${new Date(o.created_at).toLocaleString()}</div>
              <div style="margin-top:8px; display:inline-block; padding:8px 12px; border-radius:20px; border:1px solid var(--glass-border); color:var(--text-light);">
                ${o.status}
              </div>
            </div>
            <div style="text-align:right">
              <div style="font-weight:900; color:var(--accent-gold); font-size:18px">Rp ${parseInt(o.total).toLocaleString()}</div>
              <div style="color:var(--text-light); font-size:13px">${o.payment_method ?? ''}</div>
              ${o.tracking_code ? `<div style="color:var(--text-light); font-size:13px; margin-top:4px">Tracking: ${o.tracking_code}</div>` : ''}
            </div>
          </div>
        </div>
      `).join('');
    })();
  </script>
</body>
</html>

