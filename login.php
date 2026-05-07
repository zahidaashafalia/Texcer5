<?php
require_once 'koneksi.php';
session_start();

if ($_POST) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    // Check if admin login
    $stmt = $pdo->prepare("SELECT * FROM admin WHERE email = ?");
    $stmt->execute([$email]);
    $admin = $stmt->fetch();
    
    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_id'] = $admin['id'];
        header('Location: admin/dashboard.php');
        exit;
    }
    
    // User login
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        header('Location: index.php');
        exit;
    }
    
    $error = "Invalid email or password";
}

$isAdminAttempt = isset($_POST['admin']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Texcer Hot</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="hero" style="height: 100vh; justify-content: center;">
        <div class="hero-overlay" style="max-width: 400px;">
            <h1>Login</h1>
            <?php if (isset($error)): ?>
                <div style="background: rgba(255,0,0,0.2); border:1px solid rgba(255,0,0,0.3); border-radius:20px; padding:15px; margin-bottom:20px; color:#ff6b6b;">
                    <?= $error ?>
                </div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-input" required 
                           placeholder="texcerhot@gmail.com" value="<?= $_POST['email'] ?? '' ?>">
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-input" required placeholder="Password">
                </div>
                <button type="submit" class="btn-primary">Login</button>
            </form>
            
            <div style="text-align:center; margin-top:30px;">
                <a href="register.php" style="color:var(--text-light); text-decoration:none; font-size:14px;">
                    Belum punya akun? Daftar
                </a>
            </div>
            
            <div style="margin-top:30px; text-align:center;">
                <p style="color:var(--text-light); font-size:12px;">Admin: texcerhot@gmail.com / texcerhot</p>
            </div>
        </div>
    </div>
    
    <script src="assets/js/app.js"></script>
</body>
</html>
