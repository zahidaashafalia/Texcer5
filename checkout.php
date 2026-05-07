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
  <title>Checkout - Texcer Hot</title>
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
      <li><a href="orders.php"><i class="fas fa-shopping-bag"></i> Pesanan</a></li>
      <li><a href="cart.php"><i class="fas fa-shopping-cart"></i> Keranjang</a></li>
      <li><a href="profile.php"><i class="fas fa-user"></i> Profile</a></li>
      <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
  </div>

  <section style="padding:110px 20px 140px">
    <h2 style="font-size:22px;margin-bottom:18px">Checkout</h2>

    <div id="checkout-box" class="modal-content" style="margin:0 auto">
      <div class="form-group">
        <label>Alamat default</label>
        <select id="addressSelect" class="form-input" required></select>
      </div>

      <div id="addressEmpty" style="display:none;">
        <div style="color:var(--text-light); font-size:13px; margin-bottom:12px;">
          Kamu belum punya alamat. Buat alamat dulu ya.
        </div>
        <div class="form-group">
          <label>Nama</label>
          <input id="addrName" class="form-input" placeholder="Nama penerima" />
        </div>
        <div class="form-group">
          <label>No HP</label>
          <input id="addrPhone" class="form-input" placeholder="08xxxxxxxx" />
        </div>
        <div class="form-group">
          <label>Alamat lengkap</label>
          <textarea id="addrText" class="form-input" rows="3" placeholder="Alamat lengkap" ></textarea>
        </div>
        <div class="form-group">
          <label>Peta rumah (opsional)</label>
          <input id="addrMap" class="form-input" placeholder="Link Google Maps" />
        </div>
        <button class="btn-primary" id="btnSaveAddress">Simpan Alamat</button>
      </div>

      <div class="form-group">
        <label>Metode pembayaran</label>
        <select id="paymentMethod" class="form-input">
          <option value="cash">Cash</option>
        </select>
      </div>

      <div class="form-group">
        <label>Ringkasan pesanan</label>
        <div style="background:var(--glass-bg); border:1px solid var(--glass-border); border-radius:20px; padding:14px;">
          <div style="display:flex; justify-content:space-between; color:var(--text-light); font-size:13px"><span>Subtotal</span><b id="sumSubtotal">Rp 0</b></div>
          <div style="display:flex; justify-content:space-between; color:var(--text-light); font-size:13px; margin-top:8px"><span>Ongkir</span><b id="sumShipping">Rp 0</b></div>
          <div style="display:flex; justify-content:space-between; font-size:14px; margin-top:12px"><span>Total</span><b id="sumTotal" style="color:var(--accent-gold)">Rp 0</b></div>
        </div>
      </div>

      <button class="btn-primary" id="btnCheckout">Bayar & Buat Pesanan</button>
      <div id="checkoutMsg" style="margin-top:14px; color:var(--text-light); font-size:13px"></div>
    </div>

  </section>

  <nav class="bottom-nav">
    <a href="index.php" class="nav-item" data-page="home"><i class="fas fa-home"></i><span>Home</span></a>
    <a href="orders.php" class="nav-item" data-page="orders"><i class="fas fa-shopping-bag"></i><span>Order</span></a>
    <a href="cart.php" class="nav-item" data-page="cart"><i class="fas fa-shopping-cart"></i><span>Cart</span></a>
    <a href="profile.php" class="nav-item active" data-page="profile"><i class="fas fa-user"></i><span>Profile</span></a>
  </nav>

  <script src="assets/js/app.js"></script>
  <script>
    (async function () {
      const res = await fetch('api/addresses.php');
      const data = await res.json();
      const sel = document.getElementById('addressSelect');
      const empty = document.getElementById('addressEmpty');

      if (!data.success) {
        document.getElementById('checkoutMsg').textContent = 'Silakan login.';
        return;
      }

      if (!data.addresses || data.addresses.length === 0) {
        sel.style.display = 'none';
        empty.style.display = 'block';
        return;
      }

      sel.innerHTML = data.addresses.map(a => `
        <option value="${a.id}">${a.name ? a.name + ' - ' : ''}${a.address}</option>
      `).join('');

      // choose default
      const defaultAddr = data.addresses.find(a => a.is_default);
      if (defaultAddr) sel.value = defaultAddr.id;
    })();


    (async function initSummary(){
      // load cart total (subtotal)
      try {
        const cartRes = await fetch('api/cart_items.php');
        const cart = await cartRes.json();
        const itemsTotal = cart.success ? (cart.total || 0) : 0;
        document.getElementById('sumSubtotal').textContent = 'Rp ' + parseInt(itemsTotal).toLocaleString();

        const shipRes = await fetch('api/shipping.php');
        const ship = await shipRes.json();
        const shipCost = ship.success ? (ship.shipping_cost || 0) : 0;
        document.getElementById('sumShipping').textContent = 'Rp ' + parseInt(shipCost).toLocaleString();

        const grand = (parseInt(itemsTotal) + parseInt(shipCost));
        document.getElementById('sumTotal').textContent = 'Rp ' + grand.toLocaleString();
      } catch(e){}
    })();

    document.getElementById('btnSaveAddress').addEventListener('click', async () => {
      const msg = document.getElementById('checkoutMsg');
      const form = new FormData();
      form.append('name', document.getElementById('addrName').value);
      form.append('phone', document.getElementById('addrPhone').value);
      form.append('address', document.getElementById('addrText').value);
      form.append('map', document.getElementById('addrMap').value);

      msg.textContent = 'Menyimpan alamat...';

      const res = await fetch('api/address_save.php', { method: 'POST', body: form });
      const data = await res.json();
      if (data.success) {
        window.location.reload();
      } else {
        msg.style.color = '#ff6b6b';
        msg.textContent = data.error || 'Gagal simpan alamat';
      }
    });

    document.getElementById('btnCheckout').addEventListener('click', async () => {
      const addrId = document.getElementById('addressSelect').value;
      const payment = document.getElementById('paymentMethod').value;

      const msg = document.getElementById('checkoutMsg');
      msg.textContent = 'Memproses...';

      const form = new FormData();
      form.append('address_id', addrId);
      form.append('payment_method', payment);

      const res = await fetch('api/checkout.php', { method: 'POST', body: form });
      const data = await res.json();

      if (data.success) {
        msg.style.color = 'var(--accent-gold)';
        msg.textContent = 'Selamat! Pesanan kamu sedang di proses.';
        setTimeout(() => window.location.href = 'orders.php', 600);
      } else {
        msg.style.color = '#ff6b6b';
        msg.textContent = data.error || 'Checkout gagal';
      }
    });

  </script>
</body>
</html>

