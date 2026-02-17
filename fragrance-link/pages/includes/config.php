<?php
session_start();

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'fragrance_link');

// Site Configuration
define('SITE_URL', 'http://localhost/fragrance-link/');
define('SITE_NAME', 'FragranceLink');
define('SITE_TAGLINE', 'Premium Perfume Store Finder - Mumbai');

// Create connection
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set timezone
date_default_timezone_set('Asia/Kolkata');

// Generate Order Number
function generateOrderNumber() {
    return 'ORD' . date('Ymd') . strtoupper(uniqid());
}

// Sanitize Input
function sanitize($input) {
    global $conn;
    return mysqli_real_escape_string($conn, htmlspecialchars(strip_tags(trim($input))));
}

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Check if user is admin
function isAdmin() {
    return isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == true;
}

// Redirect function
function redirect($url) {
    header("Location: " . $url);
    exit();
}
?>