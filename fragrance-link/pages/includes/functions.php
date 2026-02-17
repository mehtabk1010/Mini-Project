<?php
require_once 'config.php';

// Get featured decants
function getFeaturedDecants($limit = 4) {
    global $conn;
    $sql = "SELECT * FROM decants WHERE featured = TRUE AND stock > 0 ORDER BY rating DESC LIMIT $limit";
    $result = mysqli_query($conn, $sql);
    $decants = [];
    while($row = mysqli_fetch_assoc($result)) {
        $decants[] = $row;
    }
    return $decants;
}

// Get all stores by area
function getStoresByArea($area = null) {
    global $conn;
    $sql = "SELECT * FROM stores WHERE verified = TRUE";
    if ($area) {
        $sql .= " AND area LIKE '%$area%'";
    }
    $sql .= " ORDER BY rating DESC";
    $result = mysqli_query($conn, $sql);
    $stores = [];
    while($row = mysqli_fetch_assoc($result)) {
        $stores[] = $row;
    }
    return $stores;
}

// Get cart count
function getCartCount($user_id) {
    global $conn;
    $sql = "SELECT SUM(quantity) as total FROM cart WHERE user_id = $user_id";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    return $row['total'] ? $row['total'] : 0;
}

// Get user orders
function getUserOrders($user_id) {
    global $conn;
    $sql = "SELECT * FROM orders WHERE user_id = $user_id ORDER BY created_at DESC";
    $result = mysqli_query($conn, $sql);
    $orders = [];
    while($row = mysqli_fetch_assoc($result)) {
        $orders[] = $row;
    }
    return $orders;
}

// Get brands
function getAllBrands() {
    global $conn;
    $sql = "SELECT * FROM brands ORDER BY name ASC";
    $result = mysqli_query($conn, $sql);
    $brands = [];
    while($row = mysqli_fetch_assoc($result)) {
        $brands[] = $row;
    }
    return $brands;
}

// Get store areas
function getStoreAreas() {
    global $conn;
    $sql = "SELECT DISTINCT area FROM stores WHERE verified = TRUE ORDER BY area ASC";
    $result = mysqli_query($conn, $sql);
    $areas = [];
    while($row = mysqli_fetch_assoc($result)) {
        $areas[] = $row['area'];
    }
    return $areas;
}
?>