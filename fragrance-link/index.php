<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

// Routing
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

$allowed_pages = [
    'home', 'decants', 'finder', 'refill', 'brands', 
    'about', 'contact', 'login', 'register', 'profile',
    'cart', 'checkout', 'orders', 'query-submit', 'logout'
];

if (in_array($page, $allowed_pages)) {
    include "pages/$page.php";
} else {
    include "pages/home.php";
}
?>