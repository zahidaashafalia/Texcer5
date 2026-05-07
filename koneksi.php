<?php
// Database connection for Texcer Hot
$host = 'localhost';
$dbname = 'texcer_db';
$username = 'root'; // Default XAMPP
$password = ''; // Default XAMPP

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Function to get current user from session
function getCurrentUser($pdo) {
    if (!isset($_SESSION['user_id'])) {
        return null;
    }
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch();
}

// Function to check admin login
function isAdmin($pdo) {
    if (!isset($_SESSION['admin_id'])) {
        return false;
    }
    $stmt = $pdo->prepare("SELECT id FROM admin WHERE id = ?");
    $stmt->execute([$_SESSION['admin_id']]);
    return $stmt->rowCount() > 0;
}
?>
