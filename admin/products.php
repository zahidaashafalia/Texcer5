<?php
require_once '../koneksi.php';
session_start();

if (!isAdmin($pdo)) {
    header('Location: ../login.php');
    exit;
}

// Handle form
$message = '';
if ($_POST) {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $category_id = $_POST['category_id'];
    
    $stmt = $pdo->prepare("INSERT INTO products (category_id, name, description, price, stock) VALUES (?, ?, ?, ?, ?)");
    if ($stmt->execute([$category_id, $name, $description, $price, $stock])) {
        $message = 'Produk berhasil ditambahkan';
    }
}

// Get products and categories
$stmt = $pdo->query("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.created_at DESC");
$products = $stmt->fetchAll();

$stmt = $pdo->query("SELECT * FROM categories");
$categories = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Kelola Produk - Texcer Hot Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body style="background: var(--secondary-black); padding: 20px;">
    <h1>Kelola Produk</h1>
    
    <?php if ($message): ?>
        <div style="background: rgba(0,255,0,0.2); padding:15px; border-radius:15px; margin-bottom:20px; color:#00ff88; border:1px solid rgba(0,255,0,0.3);">
            <?= $message ?>
        </div>
    <?php endif; ?>
    
    <!-- Add Product Form -->
    <div style="background: var(--glass-bg); border-radius: 20px; padding: 30px; margin-bottom: 40px; border:1px solid var(--glass-border);">
        <h2>Tambah Produk Baru</h2>
        <form method="POST">
            <div style="display:grid; grid-template-columns: 1fr 1fr; gap:20px;">
                <div class="form-group">
                    <label>Nama Produk</label>
                    <input type="text" name="name" class="form-input" required>
                </div>
                <div class="form-group">
                    <label>Harga (Rp)</label>
                    <input type="number" name="price" class="form-input" required>
                </div>
                <div class="form-group">
                    <label>Kategori</label>
                    <select name="category_id" class="form-input" required>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Stock</label>
                    <input type="number" name="stock" class="form-input" required>
                </div>
            </div>
            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="description" class="form-input" rows="4"></textarea>
            </div>
            <button type="submit" class="btn-primary">Tambah Produk</button>
        </form>
    </div>

    <!-- Products List -->
    <div style="background: var(--glass-bg); border-radius: 20px; padding: 30px; border:1px solid var(--glass-border);">
        <h2>Daftar Produk (<?= count($products) ?>)</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; margin-top: 30px;">
            <?php foreach ($products as $product): ?>
                <div style="background: rgba(255,255,255,0.05); border-radius: 15px; padding: 20px; border:1px solid var(--glass-border);">
                    <div style="font-weight:600; font-size:1.1rem; margin-bottom:10px;"><?= htmlspecialchars($product['name']) ?></div>
                    <div style="color:var(--text-light); margin-bottom:10px;">Rp <?= number_format($product['price']) ?> | Stock: <?= $product['stock'] ?></div>
                    <div style="color:var(--text-light); font-size:0.9rem;"><?= htmlspecialchars($product['category_name'] ?? 'Uncategorized') ?></div>
                    <div style="margin-top:15px;">
                        <a href="?edit=<?= $product['id'] ?>" style="background:var(--accent-gold); color:var(--primary-black); padding:8px 16px; border-radius:10px; text-decoration:none; font-size:0.9rem; margin-right:10px;">Edit</a>
                        <a href="?delete=<?= $product['id'] ?>" onclick="return confirm('Hapus produk?')" style="background:rgba(255,0,0,0.7); color:white; padding:8px 16px; border-radius:10px; text-decoration:none; font-size:0.9rem;">Hapus</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    
    <div style="margin-top:30px; text-align:center;">
        <a href="dashboard.php" style="color:var(--text-light); text-decoration:none;">← Kembali ke Dashboard</a>
    </div>
</body>
</html>

