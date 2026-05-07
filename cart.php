<?php
require_once 'koneksi.php';
session_start();
$user = getCurrentUser($pdo);
$loggedIn = (bool)$user;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Cart - Texcer Hot</title>
  <link rel="stylesheet" href="assets/css/style.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
</head>
<body>
  <div class="header">
    <div class="header-top">
      <button class="menu-toggle" onclick="app.toggleSidebar()"><i class="fas fa-bars"></i></button>
      <div class="header-icons">
        <div class="icon-btn" onclick="alert('Search nanti via AJAX')"><i class="fas fa-search"></i></div>
        <div class="icon-btn" onclick="alert('Notifikasi nanti')"><i class="fas fa-bell"></i></div>
      </div>
    </div>
  </div>

  <div class="sidebar" id="sidebar">
    <ul>
      <li><a href="index.php"><i class="fas fa-home"></i> Home</a></li>
      <?php if ($loggedIn): ?>
        <li><a href="orders.php"><i class="fas fa-shopping-bag"></i> Pesanan</a></li>
        <li><a href="cart.php" style="font-weight:700"><i class="fas fa-shopping-cart"></i> Keranjang</a></li>
        <li><a href="profile.php"><i class="fas fa-user"></i> Profile</a></li>
        <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
      <?php else: ?>
        <li><a href="login.php"><i class="fas fa-sign-in-alt"></i> Login</a></li>
        <li><a href="register.php"><i class="fas fa-user-plus"></i> Register</a></li>
      <?php endif; ?>
    </ul>
  </div>

  <section style="padding:110px 20px 120px">
    <h2 style="font-size:22px;margin-bottom:18px">Keranjang</h2>

    <div id="cart-list" class="products-grid" style="padding:0; grid-template-columns: 1fr;">
      <div style="grid-column:1/-1; color:var(--text-light); text-align:center; padding:40px;">
        <div class="loading" style="margin-bottom:12px"></div>
        Loading cart...
      </div>
    </div>

    <div style="margin-top:20px">
      <button class="btn-primary" style="max-width:420px; margin:0 auto; display:block" onclick="window.location.href='checkout.php'">
        Checkout
      </button>
    </div>
  </section>

  <nav class="bottom-nav">
    <a href="index.php" class="nav-item" data-page="home"><i class="fas fa-home"></i><span>Home</span></a>
    <a href="orders.php" class="nav-item" data-page="orders"><i class="fas fa-shopping-bag"></i><span>Order</span></a>
    <a href="cart.php" class="nav-item active" data-page="cart"><i class="fas fa-shopping-cart"></i><span>Cart</span></a>
    <a href="<?= $loggedIn ? 'profile.php' : 'login.php' ?>" class="nav-item" data-page="profile"><i class="fas fa-user"></i><span>Profile</span></a>
  </nav>

  <script src="assets/js/app.js"></script>
  <script>
    // Quick load cart
    (async function () {
      const res = await fetch('api/cart_items.php');
      const data = await res.json();
      const container = document.getElementById('cart-list');

      if (!data.success) {
        container.innerHTML = '<div style="padding:30px; color:var(--text-light); text-align:center">Silakan login untuk melihat cart.</div>';
        return;
      }

      if (!data.items || data.items.length === 0) {
        container.innerHTML = '<div style="padding:30px; color:var(--text-light); text-align:center">Cart kamu kosong.</div>';
        return;
      }

      container.innerHTML = data.items.map(it => `
        <div class="product-card" style="display:flex; gap:14px; padding:14px; align-items:center">
          <img src="${it.image}" style="width:74px; height:74px; border-radius:50%; object-fit:cover" />
          <div style="flex:1">
            <div style="font-weight:700">${it.name}</div>
            <div style="color:var(--text-light); font-size:13px">x${it.quantity} • Rp ${parseInt(it.price).toLocaleString()}</div>
          </div>
          <div style="text-align:right">
            <div style="font-weight:800">Rp ${(parseInt(it.price) * parseInt(it.quantity)).toLocaleString()}</div>
          </div>
        </div>
      `).join('');

    })();
  </script>
</body>
</html>

