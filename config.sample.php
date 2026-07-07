<?php
// Uasin Gishu Public Participation - Database Configuration
// Copy this file to config.php and fill in your own values

define('DB_HOST', 'localhost');
define('DB_USER', 'your_db_username');
define('DB_PASS', 'your_db_password');
define('DB_NAME', 'uasingishu_pp');

// Start session BEFORE any output - critical for login to work
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Create database connection
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Helper functions
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

function generateReference() {
    return 'UG-' . date('Y') . '-' . strtoupper(substr(uniqid(), -6));
}

function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'admin';
}

function isOfficial() {
    return isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'official';
}

function redirect($url) {
    header("Location: " . $url);
    exit();
}

function showAlert($message, $type = 'success') {
    $colors = [
        'success' => '#10b981',
        'error' => '#ef4444',
        'warning' => '#f59e0b',
        'info' => '#3b82f6'
    ];
    $color = $colors[$type] ?? $colors['info'];
    return "<div style='background: {$color}; color: white; padding: 12px 20px; border-radius: 8px; margin: 10px 0; font-weight: 500;'>" . sanitize($message) . "</div>";
}
?>