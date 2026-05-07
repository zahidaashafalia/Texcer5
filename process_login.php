<?php
// Native login processor (requested structure)
// Note: project already has PDO-based login in login.php; this file provides compatibility.

require_once 'includes/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($email === '' || $password === '') {
    $_SESSION['login_error'] = 'Email dan password wajib diisi.';
    header('Location: login.php');
    exit;
}

// Admin login
$stmt = mysqli_prepare($conn, "SELECT id, email, password FROM admin WHERE email = ?");
mysqli_stmt_bind_param($stmt, 's', $email);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$admin = mysqli_fetch_assoc($res);

if ($admin && password_verify($password, $admin['password'])) {
    $_SESSION['admin_id'] = (int)$admin['id'];
    header('Location: admin/dashboard.php');
    exit;
}

// User login
$stmt = mysqli_prepare($conn, "SELECT id, name, email, password FROM users WHERE email = ?");
mysqli_stmt_bind_param($stmt, 's', $email);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($res);

if ($user && password_verify($password, $user['password'])) {
    $_SESSION['user_id'] = (int)$user['id'];
    $_SESSION['user_name'] = $user['name'] ?? '';
    $_SESSION['user_email'] = $user['email'] ?? '';
    header('Location: profile.php');
    exit;
}

$_SESSION['login_error'] = 'Email atau password salah.';
header('Location: login.php');
exit;

