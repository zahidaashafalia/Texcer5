<?php
require_once 'koneksi.php';
session_start();

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Realtime fetch from DB (native PHP)
$userId = (int)$_SESSION['user_id'];

function fetchUserProfile($pdo, int $userId): ?array {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch();
    return $user ?: null;
}

function fetchStats($pdo, int $userId): array {
    // Defensive: if DB import/schema incomplete, prevent fatal crash.
    // Return 0 stats for missing tables.
    $totalOrders = 0;
    $voucherCount = 0;
    $favoriteCount = 0;
    $unreadNotifications = 0;
    $membership = 'Member';

    // orders
    try {
        $stmt = $pdo->prepare('SELECT COUNT(*) AS cnt FROM orders WHERE user_id = ?');
        $stmt->execute([$userId]);
        $totalOrders = (int)($stmt->fetch()['cnt'] ?? 0);
    } catch (PDOException $e) {}

    // vouchers
    try {
        $stmt = $pdo->prepare('SELECT COUNT(*) AS cnt FROM vouchers WHERE user_id = ? AND is_active = 1');
        $stmt->execute([$userId]);
        $voucherCount = (int)($stmt->fetch()['cnt'] ?? 0);
    } catch (PDOException $e) {}

    // favorites
    try {
        $stmt = $pdo->prepare('SELECT COUNT(*) AS cnt FROM favorites WHERE user_id = ?');
        $stmt->execute([$userId]);
        $favoriteCount = (int)($stmt->fetch()['cnt'] ?? 0);
    } catch (PDOException $e) {}

    // notifications
    try {
        $stmt = $pdo->prepare('SELECT COUNT(*) AS cnt FROM notifications WHERE user_id = ? AND is_read = 0');
        $stmt->execute([$userId]);
        $unreadNotifications = (int)($stmt->fetch()['cnt'] ?? 0);
    } catch (PDOException $e) {}

    // poin
    $poin = $totalOrders * 120 + $voucherCount * 50;

    // membership badge rule
    $membership = $voucherCount >= 2 ? 'VIP' : ($totalOrders >= 1 ? 'Hot Member' : 'Member');


    return [
        'total_orders' => $totalOrders,
        'voucher_count' => $voucherCount,
        'poin' => $poin,
        'favorite_count' => $favoriteCount,
        'unread_notifications' => $unreadNotifications,
        'membership' => $membership,
    ];
}

$user = fetchUserProfile($pdo, $userId);
$stats = fetchStats($pdo, $userId);

// If somehow user missing, force logout
if (!$user) {
    session_destroy();
    header('Location: login.php');
    exit;
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Profile / Akun Saya - Texcer Hot</title>
  <link rel="stylesheet" href="assets/css/style.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <style>
    /* Page-specific lightweight overrides for the requested native profile layout */
    .profile-page{padding:110px 16px 140px;}
    .profile-page .profile-header{position:relative;overflow:hidden;border-radius:28px;border:1px solid rgba(255,255,255,.10);background:rgba(255,255,255,.04);box-shadow:0 18px 60px rgba(0,0,0,.55);}
    .profile-page .profile-header-pattern{position:absolute;inset:-40px;background:
      radial-gradient(circle at 20% 20%, rgba(255,87,34,.25), transparent 50%),
      radial-gradient(circle at 80% 30%, rgba(255,140,0,.18), transparent 45%),
      linear-gradient(135deg, rgba(255,0,80,.15), rgba(255,140,0,.08));
      opacity:.9;}
    .profile-page .profile-header-glow{position:absolute;inset:-2px;background:linear-gradient(90deg, rgba(255,0,80,.0), rgba(255,80,0,.35), rgba(255,180,0,.28), rgba(255,0,80,.0));transform:translateX(-50%);animation:texcer-gradient-move 2.5s linear infinite;mix-blend-mode:screen;}
    @keyframes texcer-gradient-move{0%{transform:translateX(-60%);}100%{transform:translateX(60%);}}

    .profile-header-inner{position:relative;display:flex;gap:16px;align-items:center;justify-content:space-between;flex-wrap:wrap;padding:22px 18px;}
    .profile-avatar-wrap{display:flex;align-items:center;gap:14px;}
    .avatar-border{padding:4px;border-radius:50%;background:conic-gradient(from 180deg, #ff2d55, #ff7a18, #ffcc00, #ff2d55);animation:avatar-spin 3.2s linear infinite;}
    @keyframes avatar-spin{0%{filter:hue-rotate(0deg);}100%{filter:hue-rotate(360deg);}}
    .profile-avatar{width:78px;height:78px;border-radius:50%;display:block;border:2px solid rgba(0,0,0,.35);object-fit:cover;}
    .profile-identity{flex:1;min-width:220px;}
    .profile-name{font-size:22px;font-weight:900;letter-spacing:-.3px;}
    .profile-email{color:rgba(255,255,255,.75);margin-top:6px;font-size:13px;font-weight:600;}
    .membership-row{display:flex;gap:10px;margin-top:12px;align-items:center;flex-wrap:wrap;}
    .badge{display:inline-flex;align-items:center;gap:8px;padding:8px 12px;border-radius:999px;border:1px solid rgba(255,255,255,.12);background:rgba(0,0,0,.20);font-weight:800;font-size:12px;color:#fff;backdrop-filter: blur(10px);}
    .badge.membership{border-color:rgba(255,140,0,.45);box-shadow:0 0 20px rgba(255,92,0,.25);}
    .badge.mini{opacity:.95;}

    .profile-cta{display:flex;align-items:center;gap:10px;}
    .btn-ghost{background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.12);color:rgba(255,255,255,.85);padding:12px 14px;border-radius:18px;cursor:pointer;font-weight:800;transition:all .25s ease;}
    .btn-ghost:hover{transform:translateY(-2px);box-shadow:0 0 22px rgba(255,92,0,.35);border-color:rgba(255,140,0,.45)}

    .profile-stats{display:grid;grid-template-columns:1fr 1fr;gap:12px;padding:0 18px 18px;}
    .stat-card{display:flex;gap:12px;align-items:center;padding:14px;border-radius:20px;background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.10);backdrop-filter:blur(10px);box-shadow:0 12px 40px rgba(0,0,0,.35)}
    .stat-icon{width:42px;height:42px;border-radius:14px;display:flex;align-items:center;justify-content:center;background:rgba(255,90,0,.14);border:1px solid rgba(255,90,0,.25);}
    .stat-label{font-size:12px;color:rgba(255,255,255,.75);font-weight:700;}
    .stat-value{font-size:18px;font-weight:950;margin-top:3px;}

    .profile-body{margin-top:18px;}
    .profile-section-title{display:flex;gap:10px;align-items:center;font-weight:900;letter-spacing:.2px;margin:18px 4px 14px;}
    .title-glow{color:#ffb000;text-shadow:0 0 22px rgba(255,140,0,.5)}

    .profile-menu-grid{display:grid;grid-template-columns:1fr;gap:12px;}
    .menu-card{display:flex;gap:14px;align-items:center;padding:16px;border-radius:22px;border:1px solid rgba(255,255,255,.10);background:rgba(255,255,255,.04);text-decoration:none;color:#fff;transition:all .25s ease;backdrop-filter:blur(12px)}
    .menu-card i{opacity:.95}
    .menu-card:hover{transform:translateY(-4px);box-shadow:0 0 26px rgba(255,92,0,.35);border-color:rgba(255,140,0,.38)}
    .menu-card.active{box-shadow:0 0 30px rgba(255,92,0,.55);border-color:rgba(255,140,0,.6)}
    .menu-card-title{font-weight:950;font-size:15px;}
    .menu-card-sub{font-size:12px;color:rgba(255,255,255,.72);margin-top:3px;font-weight:600;}

    .profile-lists{display:grid;grid-template-columns:1fr;gap:12px;}
    .glass{background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.10);border-radius:22px;padding:16px;backdrop-filter:blur(12px);}

    .list-card-header{display:flex;justify-content:space-between;gap:10px;align-items:center;margin-bottom:12px;}
    .list-card-title{font-weight:950}
    .list-card-badge{font-size:12px;padding:7px 10px;border-radius:999px;border:1px solid rgba(255,140,0,.35);background:rgba(255,140,0,.12);font-weight:900}

    .addr-list .empty{color:rgba(255,255,255,.72);font-weight:700;font-size:13px;padding:6px 0;}

    .addr-item{padding:12px;border-radius:18px;border:1px solid rgba(255,255,255,.08);background:rgba(0,0,0,.18);margin-top:10px;}
    .addr-name{font-weight:950;font-size:14px;}
    .addr-text{margin-top:6px;color:rgba(255,255,255,.78);font-size:13px;white-space:pre-wrap;}
    .is-default{color:#ffb000;font-size:11px;font-weight:950;margin-left:8px;}

    .voucher-list{display:flex;flex-direction:column;gap:10px}
    .voucher-item{padding:12px;border-radius:18px;border:1px solid rgba(255,255,255,.08);background:rgba(0,0,0,.18)}
    .voucher-code{font-weight:950;color:#ffb000}
    .voucher-title{margin-top:4px;font-weight:900;font-size:13px;color:rgba(255,255,255,.9)}
    .voucher-meta{margin-top:8px;display:flex;justify-content:space-between;gap:10px;align-items:center}
    .voucher-badge{padding:7px 10px;border-radius:999px;border:1px solid rgba(255,140,0,.35);background:rgba(255,140,0,.12);font-weight:950;font-size:12px}
    .voucher-min{color:rgba(255,255,255,.72);font-weight:700;font-size:12px}

    /* Skeleton */
    .profile-skeleton{position:relative;border-radius:28px;padding:18px;border:1px solid rgba(255,255,255,.10);background:rgba(255,255,255,.04);overflow:hidden;}
    .profile-skeleton:after{content:'';position:absolute;inset:0;background:linear-gradient(90deg, transparent, rgba(255,255,255,.08), transparent);transform:translateX(-100%);animation:sk-shimmer 1.1s infinite;}
    @keyframes sk-shimmer{to{transform:translateX(100%);}}
    .sk-line{height:14px;border-radius:10px;background:rgba(255,255,255,.08);margin:10px 0;}
    .sk-w-30{width:30%}
    .sk-w-60{width:60%}
    .sk-cards{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-top:18px}
    .sk-card{height:72px;border-radius:20px;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.06)}

    /* Responsive */
    @media (min-width:768px){
      .profile-page{padding:120px 24px 160px}
      .profile-stats{grid-template-columns:repeat(4,1fr)}
      .profile-menu-grid{grid-template-columns:repeat(2,1fr)}
      .profile-lists{grid-template-columns:1.2fr .8fr}
    }
  </style>
</head>
<body>
  <div class="header">
    <div class="header-top">
      <button class="menu-toggle" onclick="app.toggleSidebar()"><i class="fas fa-bars"></i></button>
      <div class="header-icons">
        <div class="icon-btn" style="position:relative">
          <span class="notif-dot" id="top-notif-dot" style="position:absolute;top:8px;right:10px;width:10px;height:10px;border-radius:50%;background:#ff2d55;opacity:<?php echo ($stats['unread_notifications']>0)?'1':'0'; ?>;box-shadow:0 0 18px rgba(255,45,85,.55);"></span>
          <i class="fas fa-bell"></i>
        </div>
      </div>
    </div>
  </div>

  <div class="sidebar" id="sidebar">
    <ul>
      <li><a href="index.php"><i class="fas fa-home"></i> Home</a></li>
      <li><a href="orders.php"><i class="fas fa-shopping-bag"></i> Pesanan</a></li>
      <li><a href="cart.php"><i class="fas fa-shopping-cart"></i> Keranjang</a></li>
      <li><a href="profile.php" style="font-weight:700"><i class="fas fa-user"></i> Profile</a></li>
      <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
  </div>

  <section class="profile-page">
    <div class="profile-header">
      <div class="profile-header-pattern" aria-hidden="true"></div>
      <div class="profile-header-glow" aria-hidden="true"></div>

      <div class="profile-header-inner">
        <div class="profile-avatar-wrap">
          <div class="avatar-border">
            <img class="profile-avatar" src="https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?w=200&auto=format&fit=crop&q=80" alt="Avatar user" />
          </div>
          <div class="profile-identity">
            <div class="profile-name"><?php echo htmlspecialchars($user['name'] ?? ''); ?></div>
            <div class="profile-email"><?php echo htmlspecialchars($user['email'] ?? ''); ?></div>
            <div class="membership-row">
              <span class="badge membership"><?php echo htmlspecialchars($stats['membership']); ?></span>
              <span class="badge mini">Hot Tier</span>
            </div>
          </div>
        </div>

        <div class="profile-cta">
          <button class="btn-ghost" type="button" id="profile-refresh"><i class="fas fa-rotate"></i> Refresh Data</button>
          <a class="btn-ghost" href="logout.php" style="display:inline-flex;align-items:center;gap:10px;text-decoration:none"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
      </div>

      <div class="profile-stats">
        <div class="stat-card glass">
          <div class="stat-icon"><i class="fas fa-receipt"></i></div>
          <div class="stat-meta">
            <div class="stat-label">Total Pesanan</div>
            <div class="stat-value" id="stat-orders"><?php echo (int)$stats['total_orders']; ?></div>
          </div>
        </div>
        <div class="stat-card glass">
          <div class="stat-icon"><i class="fas fa-ticket"></i></div>
          <div class="stat-meta">
            <div class="stat-label">Voucher</div>
            <div class="stat-value" id="stat-voucher"><?php echo (int)$stats['voucher_count']; ?></div>
          </div>
        </div>
        <div class="stat-card glass">
          <div class="stat-icon"><i class="fas fa-bolt"></i></div>
          <div class="stat-meta">
            <div class="stat-label">Poin</div>
            <div class="stat-value" id="stat-poin"><?php echo (int)$stats['poin']; ?></div>
          </div>
        </div>
        <div class="stat-card glass">
          <div class="stat-icon"><i class="fas fa-heart"></i></div>
          <div class="stat-meta">
            <div class="stat-label">Favorit</div>
            <div class="stat-value" id="stat-fav"><?php echo (int)$stats['favorite_count']; ?></div>
          </div>
        </div>
      </div>
    </div>

    <div class="profile-body">
      <div class="profile-section-title">
        <span class="title-glow"><i class="fas fa-user-shield"></i></span>
        Menu Akun
      </div>

      <div class="profile-menu-grid">
        <a class="menu-card active" href="orders.php">
          <i class="fas fa-receipt"></i>
          <div>
            <div class="menu-card-title">Pesanan Saya</div>
            <div class="menu-card-sub">Tracking status & histori</div>
          </div>
        </a>
        <a class="menu-card" href="orders.php">
          <i class="fas fa-history"></i>
          <div>
            <div class="menu-card-title">Riwayat Pesanan</div>
            <div class="menu-card-sub">Lihat detail transaksi</div>
          </div>
        </a>
        <a class="menu-card" href="#" onclick="app.showStub('voucher');return false;">
          <i class="fas fa-ticket"></i>
          <div>
            <div class="menu-card-title">Voucher Saya</div>
            <div class="menu-card-sub" id="menu-voucher-sub">0 voucher aktif</div>
          </div>
        </a>
        <a class="menu-card" href="#" onclick="app.showStub('alamat');return false;">
          <i class="fas fa-location-dot"></i>
          <div>
            <div class="menu-card-title">Alamat Saya</div>
            <div class="menu-card-sub">Default untuk checkout</div>
          </div>
        </a>
        <a class="menu-card" href="#" onclick="app.showStub('payment');return false;">
          <i class="fas fa-credit-card"></i>
          <div>
            <div class="menu-card-title">Pembayaran</div>
            <div class="menu-card-sub">Metode & tagihan</div>
          </div>
        </a>
        <a class="menu-card" href="#" onclick="app.showStub('notifications');return false;">
          <i class="fas fa-bell"></i>
          <div>
            <div class="menu-card-title">Notifikasi</div>
            <div class="menu-card-sub">Update promo & order</div>
          </div>
        </a>
        <a class="menu-card" href="#" onclick="app.showStub('help');return false;">
          <i class="fas fa-life-buoy"></i>
          <div>
            <div class="menu-card-title">Bantuan</div>
            <div class="menu-card-sub">FAQ & dukungan</div>
          </div>
        </a>
        <a class="menu-card" href="logout.php">
          <i class="fas fa-sign-out-alt"></i>
          <div>
            <div class="menu-card-title">Logout</div>
            <div class="menu-card-sub">Keluar dari akun</div>
          </div>
        </a>
      </div>

      <div class="profile-lists">
        <div class="glass">
          <div class="list-card-header">
            <div class="list-card-title"><i class="fas fa-location-dot"></i> Alamat Saya</div>
            <div class="list-card-badge">Realtime</div>
          </div>
          <div id="addr-list" class="addr-list"></div>
        </div>

        <div class="glass" style="margin-top:0">
          <div class="list-card-header">
            <div class="list-card-title"><i class="fas fa-ticket"></i> Voucher (Aktif)</div>
            <div class="list-card-badge" id="voucher-count-badge"><?php echo (int)$stats['voucher_count']; ?></div>
          </div>
          <div id="voucher-list" class="voucher-list"></div>
        </div>
      </div>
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
    // Fill menu voucher subtitle
    (function(){
      const v = parseInt(document.getElementById('stat-voucher').textContent || '0',10);
      const sub = document.getElementById('menu-voucher-sub');
      if(sub) sub.textContent = `${v} voucher aktif`;
    })();

    async function loadRealtime() {
      const page = document.body;
      const sk = document.createElement('div');
      sk.className = 'profile-skeleton';
      sk.style.marginBottom = '12px';
      // Simple skeleton overlay
      page.style.pointerEvents = 'none';
      document.querySelector('.profile-page').insertBefore(sk, document.querySelector('.profile-page').firstChild);

      try {
        const [addrRes, vRes, statsRes] = await Promise.all([
          fetch('api/addresses.php').then(r=>r.json()),
          fetch('api/vouchers.php').then(r=>r.json()),
          fetch('api/profile_stats.php').then(r=>r.json()),
        ]);

        const addrList = document.getElementById('addr-list');
        if(addrRes.success && addrRes.addresses && addrRes.addresses.length) {
          addrList.innerHTML = addrRes.addresses.map(a=>`
            <div class="addr-item">
              <div class="addr-name">${a.name || 'Alamat'}${a.is_default ? ' <span class="is-default">Default</span>' : ''}</div>
              <div class="addr-text">${(a.address||'').replace(/\n/g,'<br>')}</div>
            </div>
          `).join('');
        } else {
          addrList.innerHTML = '<div class="empty">Belum ada alamat.</div>';
        }

        const voucherList = document.getElementById('voucher-list');
        const voucherBadge = document.getElementById('voucher-count-badge');
        if(vRes.success && vRes.vouchers && vRes.vouchers.length) {
          voucherBadge.textContent = vRes.vouchers.length;
          document.getElementById('menu-voucher-sub').textContent = `${vRes.vouchers.length} voucher aktif`;
          voucherList.innerHTML = vRes.vouchers.map(v=>{
            const badge = v.type === 'percent' ? `${v.value}%` : `Rp ${Number(v.value).toLocaleString()}`;
            return `
              <div class="voucher-item">
                <div class="voucher-code">${v.code}</div>
                <div class="voucher-title">${v.title}</div>
                <div class="voucher-meta">
                  <span class="voucher-badge">${badge}</span>
                  <span class="voucher-min">Min Rp ${Number(v.min_order).toLocaleString()}</span>
                </div>
              </div>
            `;
          }).join('');
        } else {
          voucherBadge.textContent = '0';
          document.getElementById('menu-voucher-sub').textContent = '0 voucher aktif';
          voucherList.innerHTML = '<div class="empty">Tidak ada voucher aktif.</div>';
        }

        if(statsRes.success && statsRes.stats) {
          document.getElementById('stat-orders').textContent = statsRes.stats.total_orders;
          document.getElementById('stat-voucher').textContent = statsRes.stats.voucher_count;
          document.getElementById('stat-poin').textContent = statsRes.stats.poin;
          document.getElementById('stat-fav').textContent = statsRes.stats.favorite_count;

          const dot = document.getElementById('top-notif-dot');
          const unread = Number(statsRes.stats.unread_notifications || 0);
          if(dot) dot.style.opacity = unread > 0 ? '1' : '0';
        }

      } catch (e) {
        console.error(e);
      } finally {
        sk.remove();
        page.style.pointerEvents = '';
      }
    }

    document.getElementById('profile-refresh')?.addEventListener('click', loadRealtime);
  </script>
</body>
</html>

