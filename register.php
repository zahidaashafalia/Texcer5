<?php
require_once 'koneksi.php';
session_start();

$error = $success = '';

if ($_POST) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    if ($password !== $confirm_password) {
        $error = "Password tidak cocok";
    } else {
        // Check email exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->rowCount() > 0) {
            $error = "Email sudah terdaftar";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (name, email, phone, password) VALUES (?, ?, ?, ?)");
            if ($stmt->execute([$name, $email, $phone, $hashed_password])) {
                $success = "Registrasi berhasil! Silakan login.";
                $_SESSION['user_id'] = $pdo->lastInsertId();
                header('Location: index.php');
                exit;
            } else {
                $error = "Gagal registrasi. Coba lagi.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Texcer Hot</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="hero" style="height: 100vh; justify-content: center;">
        <div class="hero-overlay" style="max-width: 400px;">
            <h1>Daftar Akun</h1>
            <?php if ($error): ?>
                <div style="background: rgba(255,0,0,0.2); border:1px solid rgba(255,0,0,0.3); border-radius:20px; padding:15px; margin-bottom:20px; color:#ff6b6b;">
                    <?= $error ?>
                </div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div style="background: rgba(0,255,0,0.2); border:1px solid rgba(0,255,0,0.3); border-radius:20px; padding:15px; margin-bottom:20px; color:#00ff88;">
                    <?= $success ?>
                </div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="name" class="form-input" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-input" required>
                </div>
                <div class="form-group">
                    <label>Phone</label>
                    <input type="tel" name="phone" class="form-input">
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-input" required minlength="6">
                </div>
                <div class="form-group">
                    <label>Konfirmasi Password</label>
                    <input type="password" name="confirm_password" class="form-input" required minlength="6">
                </div>
                <button type="submit" class="btn-primary">Daftar Sekarang</button>
            </form>
            
            <div style="text-align:center; margin-top:30px;">
                <a href="login.php" style="color:var(--text-light); text-decoration:none; font-size:14px;">
                    Sudah punya akun? Login
                </a>
            </div>
        </div>
    </div>
</body>
</html>
