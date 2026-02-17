<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include config and functions
require_once 'config.php';
require_once 'functions.php';

// Get current page from URL or default to 'home'
$page = isset($_GET['page']) ? sanitize($_GET['page']) : 'home';

// Get cart count
$cart_count = isLoggedIn() ? getCartCount($_SESSION['user_id']) : 0;

// Define site constants if not defined in config
if (!defined('SITE_NAME')) {
    define('SITE_NAME', 'FragranceLink');
}
if (!defined('SITE_TAGLINE')) {
    define('SITE_TAGLINE', 'Premium Perfume Store Finder - Mumbai');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Find perfume stores, refill stations, and 5ml decants across Mumbai. Your complete guide to premium Arabian fragrances.">
    <meta name="keywords" content="perfume stores Mumbai, fragrance refill stations, Arabian perfumes, 5ml decants, Mumbai perfume shops">
    <meta name="author" content="FragranceLink">
    
    <title><?php echo SITE_NAME; ?> | <?php echo SITE_TAGLINE; ?></title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="assets/images/favicon.ico">
    <link rel="apple-touch-icon" sizes="180x180" href="assets/images/apple-touch-icon.png">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600;700;800&family=Playfair+Display:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Main CSS -->
    <link href="assets/css/style.css" rel="stylesheet">
    
    <!-- AOS Animations -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <!-- Toast Notifications CSS -->
    <style>
        .toast-container {
            z-index: 9999;
        }
        
        .toast {
            background: rgba(10, 15, 30, 0.95);
            border: 1px solid rgba(201, 168, 122, 0.3);
            backdrop-filter: blur(10px);
        }
        
        .toast-body {
            color: var(--ivory);
        }
    </style>
</head>
<body>
    <!-- Toast Container -->
    <div id="toastContainer" class="toast-container position-fixed top-0 end-0 p-3"></div>
    
    <!-- Premium Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark luxury-navbar">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-gem me-2"></i>FragranceLink
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($page == 'home') ? 'active' : ''; ?>" href="index.php?page=home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($page == 'decants') ? 'active' : ''; ?>" href="index.php?page=decants">Decants</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($page == 'finder') ? 'active' : ''; ?>" href="index.php?page=finder">Store Finder</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($page == 'refill') ? 'active' : ''; ?>" href="index.php?page=refill">Refill Stations</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($page == 'brands') ? 'active' : ''; ?>" href="index.php?page=brands">Brands</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($page == 'about') ? 'active' : ''; ?>" href="index.php?page=about">About</a>
                    </li>
                    
                    <?php if (isLoggedIn()): ?>
                        <li class="nav-item position-relative mx-3">
                            <a class="nav-link" href="index.php?page=cart">
                                <i class="fas fa-shopping-cart fa-lg"></i>
                                <span class="cart-badge"><?php echo $cart_count; ?></span>
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-user-circle me-2"></i><?php echo $_SESSION['username']; ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                                <li><a class="dropdown-item" href="index.php?page=profile"><i class="fas fa-user me-2"></i>Profile</a></li>
                                <li><a class="dropdown-item" href="index.php?page=orders"><i class="fas fa-receipt me-2"></i>Orders</a></li>
                                <?php if (isset($_SESSION['is_admin']) && $_SESSION['is_admin']): ?>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="admin/dashboard.php"><i class="fas fa-cog me-2"></i>Admin Panel</a></li>
                                <?php endif; ?>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="index.php?page=logout"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link <?php echo ($page == 'login') ? 'active' : ''; ?>" href="index.php?page=login">
                                <i class="fas fa-sign-in-alt me-2"></i>Login
                            </a>
                        </li>
                        <li class="nav-item ms-2">
                            <a class="btn luxury-btn" href="index.php?page=register">Register</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    
    <!-- Display Success/Error Messages -->
    <?php if(isset($_SESSION['success'])): ?>
        <div class="container mt-4">
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                <?php 
                echo $_SESSION['success']; 
                unset($_SESSION['success']);
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    <?php endif; ?>
    
    <?php if(isset($_SESSION['error'])): ?>
        <div class="container mt-4">
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                <?php 
                echo $_SESSION['error']; 
                unset($_SESSION['error']);
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    <?php endif; ?>
    
    <main class="container py-5">