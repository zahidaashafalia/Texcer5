<?php
require_once 'koneksi.php';
session_start();

$user = getCurrentUser($pdo);

// Fetch categories
$stmt = $pdo->query("SELECT * FROM categories ORDER BY name");
$categories = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Texcer Hot - Food Delivery Modern</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="header-top">
            <button class="menu-toggle"><i class="fas fa-bars"></i></button>
            <div class="header-icons">
                <div class="icon-btn search-toggle"><i class="fas fa-search"></i></div>
                <div class="icon-btn notify-btn"><i class="fas fa-bell"></i></div>
            </div>
        </div>
    </div>

    <!-- Sidebar Menu -->
    <div class="sidebar">
        <ul>
            <li><a href="index.php"><i class="fas fa-home"></i> Home</a></li>
            <?php if ($user): ?>
                <li><a href="orders.php"><i class="fas fa-shopping-bag"></i> Pesanan</a></li>
                <li><a href="cart.php"><i class="fas fa-shopping-cart"></i> Keranjang</a></li>
                <li><a href="profile.php"><i class="fas fa-user"></i> Profile</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            <?php else: ?>
                <li><a href="login.php"><i class="fas fa-sign-in-alt"></i> Login</a></li>
                <li><a href="register.php"><i class="fas fa-user-plus"></i> Register</a></li>
            <?php endif; ?>
        </ul>
    </div>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-overlay">
            <h1>Find Your Favorite Food</h1>
            <p style="color: var(--text-light); font-size: 1.2rem; margin-bottom: 30px;">Pesan makanan favoritmu sekarang!</p>
            <div class="search-container">
                <input type="text" class="search-input" placeholder="Cari makanan...">
                <button class="filter-btn">Filter <i class="fas fa-chevron-down"></i></button>
            </div>
        </div>
    </section>

    <!-- Featured Section -->
    <section class="featured">
        <img src="https://images.unsplash.com/photo-1541599468178-0b560a229440?w=400" alt="Epic Deals" class="featured-img">
        <div class="featured-content">
            <h2>EPIC DEALS<br>30% OFF</h2>
            <p style="color: var(--text-light); margin-bottom: 25px; font-size: 1.1rem;">Pesan sekarang dan hemat hingga 30% untuk semua mie pedas!</p>
            <button class="order-now">Order Now</button>
        </div>
    </section>

    <!-- Category Tabs -->
    <section class="categories">
        <div class="category-tabs">
            <?php foreach ($categories as $cat): ?>
                <div class="category-tab <?= $cat['id'] == 1 ? 'active' : '' ?>" data-category="<?= $cat['id'] ?>">
                    <?= htmlspecialchars($cat['name']) ?>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Products Grid -->
<section class="products" style="min-height: 50vh;">
    <div class="products-grid" id="products-grid">

        <?php
        // Ambil semua produk
        $stmt = $pdo->query("
            SELECT products.*, categories.name AS category_name
            FROM products
            LEFT JOIN categories ON products.category_id = categories.id
            ORDER BY products.id DESC
        ");

        $products = $stmt->fetchAll();
        ?>

        <?php foreach ($products as $product): ?>

            <div class="product-card">

                <div class="product-image">
                    <img src="<?= !empty($product['image']) 
                        ? htmlspecialchars($product['image']) 
                        : 'assets/img/default-food.jpg'; ?>" 
                        alt="<?= htmlspecialchars($product['name']) ?>">
                    
                    <div class="product-badge">
                        <?= htmlspecialchars($product['category_name']) ?>
                    </div>
                </div>

                <div class="product-content">

                    <h3 class="product-title">
                        <?= htmlspecialchars($product['name']) ?>
                    </h3>

                    <p class="product-desc">
                        <?= htmlspecialchars($product['description']) ?>
                    </p>

                    <div class="product-footer">

                        <div class="product-price">
                            Rp <?= number_format($product['price'], 0, ',', '.') ?>
                        </div>

                        <button 
                            class="add-cart-btn"
                            onclick="addToCart(<?= $product['id'] ?>)">
                            <i class="fas fa-cart-plus"></i>
                        </button>

                    </div>

                </div>

            </div>

        <?php endforeach; ?>

    </div>
<!-- Products Grid -->
<section class="products" style="min-height: 50vh;">
    <div class="products-grid" id="products-grid">

        <?php
        $stmt = $pdo->query("
            SELECT products.*, categories.name AS category_name
            FROM products
            LEFT JOIN categories ON products.category_id = categories.id
            ORDER BY products.id DESC
        ");

        $products = $stmt->fetchAll();
        ?>

        <?php foreach ($products as $product): ?>

            <div class="product-card">

                <div class="product-image">
                    <img src="<?= !empty($product['image']) 
                        ? htmlspecialchars($product['image']) 
                        : 'assets/img/default-food.jpg'; ?>" 
                        alt="<?= htmlspecialchars($product['name']) ?>">
                    
                    <div class="product-badge">
                        <?= htmlspecialchars($product['category_name']) ?>
                    </div>
                </div>

                <div class="product-content">

                    <h3 class="product-title">
                        <?= htmlspecialchars($product['name']) ?>
                    </h3>

                    <p class="product-desc">
                        <?= htmlspecialchars($product['description']) ?>
                    </p>

                    <div class="product-footer">

                        <div class="product-price">
                            Rp <?= number_format($product['price'], 0, ',', '.') ?>
                        </div>

                        <button 
                            class="add-cart-btn"
                            onclick="addToCart(<?= $product['id'] ?>)">
                            <i class="fas fa-cart-plus"></i>
                        </button>

                    </div>

                </div>

            </div>

        <?php endforeach; ?>

    </div>
</section>

    <!-- Bottom Navigation -->
    <nav class="bottom-nav">
        <a href="index.php" class="nav-item active" data-page="home">
            <i class="fas fa-home"></i>
            <span>Home</span>
        </a>
        <a href="orders.php" class="nav-item" data-page="orders">
            <i class="fas fa-shopping-bag"></i>
            <span>Order</span>
        </a>
        <a href="cart.php" class="nav-item" data-page="cart">
            <i class="fas fa-shopping-cart"></i>
            <span>Cart</span>
        </a>
        <a href="<?= $user ? 'profile.php' : 'login.php' ?>" class="nav-item" data-page="profile">
            <i class="fas fa-user"></i>
            <span>Profile</span>
        </a>
    </nav>

    <!-- Product Modal -->
    <div class="modal" id="product-modal"></div>

    <!-- Notification Toast Container -->
    <div id="toast-container"></div>

    <script src="assets/js/app.js"></script>
    
</body>
</html>