<?php
// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "fragrancelink";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Start session
session_start();

// Check if user is logged in
$isLoggedIn = isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true;
$userId = $isLoggedIn ? $_SESSION['id'] : null;

// Initialize variables
$successMessage = '';
$errorMessage = '';
$orderNumber = '';
$showOrderConfirmation = false;
$orderDetails = null;

// Handle order submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['place_order'])) {
    // Get form data
    $fullName = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $pincode = trim($_POST['pincode']);
    $city = trim($_POST['city']);
    $area = trim($_POST['area']);
    $paymentMethod = $_POST['payment_method'];
    
    // Calculate totals from cart
    $subtotal = 0;
    $cartItems = [];
    if (isset($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $item) {
            $subtotal += $item['price'] * $item['quantity'];
            $cartItems[] = $item;
        }
    }
    $shipping = $subtotal > 0 ? 99 : 0;
    $total = $subtotal + $shipping;
    
    // Generate unique order number
    $prefix = 'FL';
    $date = date('Ymd');
    $random = str_pad(mt_rand(0, 999999), 6, '0', STR_PAD_LEFT);
    $orderNumber = $prefix . $date . $random;
    
    // Start transaction
    $conn->begin_transaction();
    
    try {
        // Insert order
        $sql = "INSERT INTO orders (user_id, order_number, full_name, email, phone, address, 
                pincode, city, area, payment_method, subtotal, shipping, total) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("isssssssssddd", $userId, $orderNumber, $fullName, $email, $phone, 
                         $address, $pincode, $city, $area, $paymentMethod, $subtotal, $shipping, $total);
        
        if (!$stmt->execute()) {
            throw new Exception("Error creating order: " . $stmt->error);
        }
        
        $orderId = $stmt->insert_id;
        $stmt->close();
        
        // Insert order items
        if (isset($_SESSION['cart'])) {
            $itemSql = "INSERT INTO order_items (order_id, product_name, brand, quantity, price, total_price) 
                       VALUES (?, ?, ?, ?, ?, ?)";
            $itemStmt = $conn->prepare($itemSql);
            
            foreach ($_SESSION['cart'] as $item) {
                $itemTotal = $item['price'] * $item['quantity'];
                $itemStmt->bind_param("issidd", $orderId, $item['name'], $item['brand'], 
                                     $item['quantity'], $item['price'], $itemTotal);
                
                if (!$itemStmt->execute()) {
                    throw new Exception("Error adding order items: " . $itemStmt->error);
                }
            }
            $itemStmt->close();
        }
        
        // Commit transaction
        $conn->commit();
        
        // Store order details for confirmation page
        $orderDetails = [
            'order_number' => $orderNumber,
            'full_name' => $fullName,
            'email' => $email,
            'phone' => $phone,
            'address' => $address,
            'pincode' => $pincode,
            'city' => $city,
            'area' => $area,
            'payment_method' => $paymentMethod,
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'total' => $total,
            'cart_items' => $cartItems,
            'delivery_days' => '2-3 business days'
        ];
        
        // Set flag to show confirmation
        $showOrderConfirmation = true;
        
        // Clear cart
        unset($_SESSION['cart']);
        
    } catch (Exception $e) {
        // Rollback transaction on error
        $conn->rollback();
        $errorMessage = "Error processing order: " . $e->getMessage();
    }
}

// Calculate cart count
$cartCount = 0;
$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
foreach ($cart as $item) {
    $cartCount += $item['quantity'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $showOrderConfirmation ? 'Order Confirmation' : 'Checkout'; ?> | FragranceLink</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Premium Color Palette */
        :root {
            --midnight: #0C1B33;
            --deep-plum: #2D1B69;
            --dusty-rose: #B76E79;
            --warm-sand: #D7C9AA;
            --ivory: #F8F5F0;
            --slate: #6C757D;
            --charcoal: #2A2A2A;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--ivory);
            color: var(--charcoal);
            min-height: 100vh;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Cormorant Garamond', serif;
            font-weight: 600;
        }
        
        /* Navigation */
        .navbar {
            background: linear-gradient(135deg, var(--midnight) 0%, var(--deep-plum) 100%) !important;
            padding: 1.2rem 0;
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
            border-bottom: 1px solid rgba(183, 110, 121, 0.1);
        }
        
        .navbar-brand {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2rem;
            font-weight: 700;
            color: var(--ivory) !important;
        }
        
        .navbar-brand span {
            color: var(--dusty-rose);
        }
        
        .nav-link {
            color: var(--ivory) !important;
            font-weight: 500;
            margin: 0 1rem;
            transition: all 0.3s ease;
        }
        
        .nav-link:hover, .nav-link.active {
            color: var(--dusty-rose) !important;
        }
        
        .nav-btn {
            background: linear-gradient(135deg, var(--dusty-rose) 0%, var(--deep-plum) 100%);
            color: var(--ivory) !important;
            padding: 10px 28px !important;
            border-radius: 30px;
            font-weight: 600;
            margin-left: 1.5rem;
            border: none;
            transition: all 0.3s ease;
        }
        
        .nav-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(183, 110, 121, 0.4);
        }
        
        .cart-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: var(--dusty-rose);
            color: var(--ivory);
            border-radius: 50%;
            width: 18px;
            height: 18px;
            font-size: 0.7rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        /* Order Confirmation Page */
        .confirmation-container {
            padding: 140px 0 50px;
            min-height: 100vh;
        }
        
        .confirmation-card {
            background: white;
            border: 2px solid rgba(183, 110, 121, 0.2);
            border-radius: 20px;
            padding: 40px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            text-align: center;
        }
        
        .success-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--dusty-rose) 0%, var(--deep-plum) 100%);
            color: var(--ivory);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            margin: 0 auto 30px;
        }
        
        .order-number {
            font-size: 2rem;
            font-weight: 700;
            color: var(--midnight);
            margin: 20px 0;
            background: rgba(183, 110, 121, 0.1);
            padding: 10px 20px;
            border-radius: 12px;
            display: inline-block;
        }
        
        .delivery-info {
            background: rgba(12, 27, 51, 0.05);
            border-radius: 15px;
            padding: 20px;
            margin: 30px 0;
        }
        
        .info-box {
            background: white;
            border: 2px solid rgba(183, 110, 121, 0.1);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .info-label {
            font-weight: 600;
            color: var(--midnight);
            margin-bottom: 5px;
        }
        
        .info-value {
            color: var(--charcoal);
            font-size: 1.1rem;
        }
        
        .btn-continue {
            background: linear-gradient(135deg, var(--dusty-rose) 0%, var(--deep-plum) 100%);
            color: var(--ivory);
            padding: 14px 40px;
            border-radius: 12px;
            font-weight: 700;
            border: none;
            transition: all 0.3s;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 20px;
        }
        
        .btn-continue:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(183, 110, 121, 0.3);
        }
        
        .checkout-container {
            padding: 140px 0 50px;
            min-height: 100vh;
        }
        
        .checkout-card {
            background: white;
            border: 2px solid rgba(183, 110, 121, 0.2);
            border-radius: 20px;
            padding: 40px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        }
        
        .checkout-step {
            display: flex;
            align-items: center;
            margin-bottom: 40px;
        }
        
        .step-number {
            width: 50px;
            height: 50px;
            background: var(--midnight);
            color: var(--ivory);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            margin-right: 20px;
            font-size: 1.2rem;
        }
        
        .step-number.active {
            background: linear-gradient(135deg, var(--dusty-rose) 0%, var(--deep-plum) 100%);
            color: var(--ivory);
        }
        
        .form-label {
            font-weight: 600;
            color: var(--midnight);
            margin-bottom: 10px;
        }
        
        .form-control, .form-select {
            border: 2px solid rgba(183, 110, 121, 0.3);
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 25px;
            background: white;
            transition: all 0.3s;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--dusty-rose);
            box-shadow: 0 0 0 0.25rem rgba(183, 110, 121, 0.25);
        }
        
        .order-summary {
            background: white;
            border-radius: 15px;
            padding: 30px;
            border: 2px solid rgba(183, 110, 121, 0.2);
        }
        
        .order-item {
            display: flex;
            justify-content: space-between;
            padding: 15px 0;
            border-bottom: 1px solid rgba(183, 110, 121, 0.3);
        }
        
        .btn-checkout {
            background: linear-gradient(135deg, var(--dusty-rose) 0%, var(--deep-plum) 100%);
            color: var(--ivory);
            padding: 16px;
            border-radius: 12px;
            font-weight: 700;
            width: 100%;
            border: none;
            transition: all 0.3s;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 20px;
        }
        
        .btn-checkout:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(183, 110, 121, 0.3);
        }
        
        .payment-method {
            border: 2px solid rgba(183, 110, 121, 0.3);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 15px;
            cursor: pointer;
            transition: all 0.3s;
            background: white;
        }
        
        .payment-method:hover, .payment-method.active {
            border-color: var(--dusty-rose);
            background: rgba(183, 110, 121, 0.1);
        }
        
        .payment-icon {
            font-size: 1.8rem;
            margin-right: 15px;
            color: var(--dusty-rose);
        }
        
        /* Cart Items */
        .cart-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 0;
            border-bottom: 1px solid rgba(183, 110, 121, 0.3);
        }
        
        .cart-item-img {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, var(--dusty-rose) 0%, var(--deep-plum) 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--ivory);
            font-size: 1.5rem;
        }
        
        .quantity-control {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .quantity-btn {
            width: 35px;
            height: 35px;
            border: 2px solid rgba(183, 110, 121, 0.3);
            background: white;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: var(--midnight);
            transition: all 0.3s;
        }
        
        .quantity-btn:hover {
            background: var(--dusty-rose);
            color: white;
            border-color: var(--dusty-rose);
        }
        
        /* Footer */
        .footer {
            background: linear-gradient(135deg, var(--midnight) 0%, var(--deep-plum) 100%);
            color: var(--ivory);
            padding: 70px 0 30px;
            margin-top: auto;
        }
        
        .footer h5 {
            color: var(--dusty-rose);
            margin-bottom: 1.8rem;
        }
        
        .footer-links a {
            color: #ccc;
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .footer-links a:hover {
            color: var(--dusty-rose);
        }
    </style>
</head>
<body>
    <div style="display: flex; flex-direction: column; min-height: 100vh;">
        <!-- Navigation -->
        <nav class="navbar navbar-expand-lg navbar-dark">
            <div class="container">
                <a class="navbar-brand" href="index.html">Fragrance<span>Link</span></a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="index.html">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="decants.php">5ml Decants</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="finder.html">Store Finder</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="refill-guide.html">Refill Guide</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="brands.html">Brands</a>
                        </li>
                        <li class="nav-item position-relative">
                            <a class="nav-link active" href="checkout.php">
                                <i class="fas fa-shopping-cart"></i>
                                <span class="cart-badge" id="cartCount"><?php echo $cartCount; ?></span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <?php if ($isLoggedIn): ?>
                                <a class="nav-link nav-btn" href="logout.php">
                                    <i class="fas fa-sign-out-alt me-2"></i>Logout
                                </a>
                            <?php else: ?>
                                <a class="nav-link nav-btn" href="login.php">
                                    <i class="fas fa-user me-2"></i>Login
                                </a>
                            <?php endif; ?>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <?php if ($showOrderConfirmation && $orderDetails): ?>
        <!-- Order Confirmation Page -->
        <div class="confirmation-container">
            <div class="container">
                <div class="confirmation-card">
                    <div class="success-icon">
                        <i class="fas fa-check"></i>
                    </div>
                    
                    <h1>Order Confirmed!</h1>
                    <p class="lead">Thank you for your purchase. Your order has been placed successfully.</p>
                    
                    <div class="order-number">
                        Order ID: #<?php echo $orderDetails['order_number']; ?>
                    </div>
                    
                    <div class="delivery-info">
                        <h4><i class="fas fa-shipping-fast me-2"></i>Delivery in <?php echo $orderDetails['delivery_days']; ?></h4>
                        <p class="text-muted">You will receive an email with tracking details soon.</p>
                    </div>
                    
                    <div class="row text-start">
                        <div class="col-md-6">
                            <div class="info-box">
                                <h5 class="mb-3">Shipping Information</h5>
                                <p class="info-label">Full Name</p>
                                <p class="info-value"><?php echo htmlspecialchars($orderDetails['full_name']); ?></p>
                                
                                <p class="info-label">Email Address</p>
                                <p class="info-value"><?php echo htmlspecialchars($orderDetails['email']); ?></p>
                                
                                <p class="info-label">Phone Number</p>
                                <p class="info-value"><?php echo htmlspecialchars($orderDetails['phone']); ?></p>
                                
                                <p class="info-label">Full Address</p>
                                <p class="info-value"><?php echo htmlspecialchars($orderDetails['address']); ?>, 
                                                      <?php echo htmlspecialchars($orderDetails['area']); ?>, 
                                                      <?php echo htmlspecialchars($orderDetails['city']); ?> - 
                                                      <?php echo htmlspecialchars($orderDetails['pincode']); ?></p>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="info-box">
                                <h5 class="mb-3">Order Summary</h5>
                                
                                <?php if (!empty($orderDetails['cart_items'])): ?>
                                    <?php foreach ($orderDetails['cart_items'] as $item): ?>
                                        <div class="d-flex justify-content-between mb-2">
                                            <span><?php echo htmlspecialchars($item['brand'] . ' ' . $item['name']); ?> × <?php echo $item['quantity']; ?></span>
                                            <span>₹<?php echo number_format($item['price'] * $item['quantity'], 2); ?></span>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                                
                                <hr>
                                
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Subtotal</span>
                                    <span>₹<?php echo number_format($orderDetails['subtotal'], 2); ?></span>
                                </div>
                                
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Shipping</span>
                                    <span>₹<?php echo number_format($orderDetails['shipping'], 2); ?></span>
                                </div>
                                
                                <div class="d-flex justify-content-between fw-bold fs-5">
                                    <span>Total</span>
                                    <span>₹<?php echo number_format($orderDetails['total'], 2); ?></span>
                                </div>
                                
                                <hr>
                                
                                <div class="mt-3">
                                    <p class="info-label">Payment Method</p>
                                    <p class="info-value">
                                        <?php 
                                        $paymentMethods = [
                                            'card' => 'Credit/Debit Card',
                                            'upi' => 'UPI',
                                            'cod' => 'Cash on Delivery'
                                        ];
                                        echo $paymentMethods[$orderDetails['payment_method']] ?? 'Credit/Debit Card';
                                        ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <a href="decants.php" class="btn btn-continue">
                        <i class="fas fa-shopping-bag me-2"></i>Continue Shopping
                    </a>
                    
                    <p class="text-center text-muted small mt-4">
                        Need help? <a href="#" class="text-decoration-none" style="color: var(--dusty-rose);">Contact our support team</a>
                    </p>
                </div>
            </div>
        </div>
        
        <?php else: ?>
        <!-- Original Checkout Page -->
        <div class="checkout-container">
            <div class="container">
                <?php if ($errorMessage): ?>
                <div class="alert alert-danger"><?php echo $errorMessage; ?></div>
                <?php endif; ?>
                
                <div class="row">
                    <!-- Left Column - Form -->
                    <div class="col-lg-8">
                        <!-- Shipping Information -->
                        <div class="checkout-card">
                            <div class="checkout-step">
                                <div class="step-number active">1</div>
                                <div>
                                    <h4 class="mb-1">Shipping Information</h4>
                                    <p class="text-muted mb-0">Enter your delivery details</p>
                                </div>
                            </div>
                            
                            <form id="checkoutForm" method="POST" action="">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Full Name</label>
                                            <input type="text" name="full_name" class="form-control" 
                                                   value="<?php echo $isLoggedIn ? $_SESSION['first_name'] . ' ' . $_SESSION['last_name'] : ''; ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Phone Number</label>
                                            <input type="tel" name="phone" class="form-control" required>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Email Address</label>
                                    <input type="email" name="email" class="form-control" 
                                           value="<?php echo $isLoggedIn ? $_SESSION['email'] : ''; ?>" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Full Address</label>
                                    <textarea name="address" class="form-control" rows="3" required></textarea>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Pincode</label>
                                            <input type="text" name="pincode" class="form-control" maxlength="6" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">City</label>
                                            <input type="text" name="city" class="form-control" value="Mumbai" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Area</label>
                                            <select name="area" class="form-select" required>
                                                <option value="">Select Area</option>
                                                <option>Navi Mumbai</option>
                                                <option>Panvel</option>
                                                <option>Kamothe</option>
                                                <option>Kharghar</option>
                                                <option>Vashi</option>
                                                <option>Thane</option>
                                                <option>Andheri</option>
                                                <option>Bandra</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                        </div>
                        
                        <!-- Payment Method -->
                        <div class="checkout-card">
                            <div class="checkout-step">
                                <div class="step-number">2</div>
                                <div>
                                    <h4 class="mb-1">Payment Method</h4>
                                    <p class="text-muted mb-0">Choose how you want to pay</p>
                                </div>
                            </div>
                            
                            <div class="payment-method active" onclick="selectPayment('card')">
                                <div class="d-flex align-items-center">
                                    <div class="payment-icon">
                                        <i class="far fa-credit-card"></i>
                                    </div>
                                    <div>
                                        <h5 class="mb-1">Credit/Debit Card</h5>
                                        <p class="text-muted mb-0">Pay securely with your card</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="payment-method" onclick="selectPayment('upi')">
                                <div class="d-flex align-items-center">
                                    <div class="payment-icon">
                                        <i class="fas fa-mobile-alt"></i>
                                    </div>
                                    <div>
                                        <h5 class="mb-1">UPI</h5>
                                        <p class="text-muted mb-0">Pay using UPI apps</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="payment-method" onclick="selectPayment('cod')">
                                <div class="d-flex align-items-center">
                                    <div class="payment-icon">
                                        <i class="fas fa-money-bill-wave"></i>
                                    </div>
                                    <div>
                                        <h5 class="mb-1">Cash on Delivery</h5>
                                        <p class="text-muted mb-0">Pay when you receive</p>
                                    </div>
                                </div>
                            </div>
                            
                            <input type="hidden" id="selectedPayment" name="payment_method" value="card">
                        </div>
                    </div>
                    
                    <!-- Right Column - Order Summary -->
                    <div class="col-lg-4">
                        <div class="checkout-card">
                            <h4 class="mb-4">Order Summary</h4>
                            
                            <div class="order-summary mb-4">
                                <div id="orderItems">
                                    <?php
                                    $subtotal = 0;
                                    if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0):
                                        foreach ($_SESSION['cart'] as $item):
                                            $itemTotal = $item['price'] * $item['quantity'];
                                            $subtotal += $itemTotal;
                                    ?>
                                    <div class="cart-item">
                                        <div class="d-flex align-items-center">
                                            <div class="cart-item-img me-3">
                                                <i class="fas fa-vial"></i>
                                            </div>
                                            <div>
                                                <h6 class="mb-1"><?php echo htmlspecialchars($item['brand'] . ' ' . $item['name']); ?></h6>
                                                <small class="text-muted">5ml Decant</small>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <div class="quantity-control me-4">
                                                <span style="font-weight: 600; min-width: 30px; text-align: center;"><?php echo $item['quantity']; ?></span>
                                            </div>
                                            <div style="font-weight: 600;">₹<?php echo number_format($itemTotal, 2); ?></div>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                    <?php else: ?>
                                    <p class="text-center text-muted">Your cart is empty</p>
                                    <?php endif; ?>
                                    
                                    <?php if ($subtotal > 0): ?>
                                    <div class="order-item">
                                        <span>Subtotal</span>
                                        <span id="subtotal">₹<?php echo number_format($subtotal, 2); ?></span>
                                    </div>
                                    <div class="order-item">
                                        <span>Shipping</span>
                                        <span id="shipping">₹99</span>
                                    </div>
                                    <div class="order-item fw-bold" style="font-size: 1.2rem;">
                                        <span>Total</span>
                                        <span id="total">₹<?php echo number_format($subtotal + 99, 2); ?></span>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <?php if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): ?>
                            <button type="submit" name="place_order" class="btn btn-checkout mb-3">
                                <i class="fas fa-lock me-2"></i>Place Order
                            </button>
                            <?php else: ?>
                            <button type="button" class="btn btn-checkout mb-3" disabled>
                                <i class="fas fa-shopping-cart me-2"></i>Cart is Empty
                            </button>
                            <?php endif; ?>
                            
                            <p class="text-center text-muted small">
                                By placing your order, you agree to our 
                                <a href="#" class="text-decoration-none" style="color: var(--dusty-rose);">Terms & Conditions</a>
                            </p>
                            
                            <div class="text-center mt-4">
                                <a href="decants.php" class="text-decoration-none fw-bold" style="color: var(--midnight);">
                                    <i class="fas fa-arrow-left me-2"></i>Continue Shopping
                                </a>
                            </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Footer -->
        <footer class="footer mt-auto">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4 mb-4">
                        <h5>FragranceLink</h5>
                        <p class="text-light opacity-75">Find perfume stores and refill stations across Mumbai. Try 5ml decants before buying.</p>
                    </div>
                    <div class="col-lg-2 col-6 mb-4">
                        <h5>Quick Links</h5>
                        <ul class="footer-links list-unstyled">
                            <li><a href="index.html">Home</a></li>
                            <li><a href="decants.php">5ml Decants</a></li>
                            <li><a href="finder.html">Store Finder</a></li>
                            <li><a href="refill-guide.html">Refill Guide</a></li>
                            <li><a href="brands.html">Brands</a></li>
                        </ul>
                    </div>
                    <div class="col-lg-3 col-6 mb-4">
                        <h5>Mumbai Areas</h5>
                        <ul class="footer-links list-unstyled">
                            <li><a href="finder.html?area=navi-mumbai">Navi Mumbai</a></li>
                            <li><a href="finder.html?area=panvel">Panvel</a></li>
                            <li><a href="finder.html?area=kamothe">Kamothe</a></li>
                            <li><a href="finder.html?area=vashi">Vashi</a></li>
                            <li><a href="finder.html?area=thane">Thane</a></li>
                        </ul>
                    </div>
                    <div class="col-lg-3 mb-4">
                        <h5>Contact</h5>
                        <ul class="footer-links list-unstyled">
                            <li><i class="fas fa-envelope me-2"></i> info@fragrancelink.com</li>
                            <li><i class="fas fa-phone me-2"></i> +91 98765 43210</li>
                            <li><i class="fas fa-map-marker-alt me-2"></i> Mumbai, India</li>
                        </ul>
                    </div>
                </div>
                <hr class="bg-light opacity-25">
                <div class="row">
                    <div class="col-md-6">
                        <p class="mb-0">&copy; <?php echo date('Y'); ?> FragranceLink. All rights reserved.</p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <a href="#" class="text-light opacity-75 me-3">Privacy Policy</a>
                        <a href="#" class="text-light opacity-75">Terms</a>
                    </div>
                </div>
            </div>
        </footer>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JavaScript -->
    <script>
        // Select payment method
        function selectPayment(method) {
            // Remove active class from all
            document.querySelectorAll('.payment-method').forEach(el => {
                el.classList.remove('active');
            });
            
            // Add active class to selected
            event.currentTarget.classList.add('active');
            document.getElementById('selectedPayment').value = method;
        }
        
        // Form validation
        document.getElementById('checkoutForm')?.addEventListener('submit', function(e) {
            const cart = <?php echo isset($_SESSION['cart']) && count($_SESSION['cart']) > 0 ? 'true' : 'false'; ?>;
            
            if (!cart) {
                e.preventDefault();
                alert('Your cart is empty!');
                return;
            }
            
            // Show loading state
            const submitBtn = this.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Processing...';
                submitBtn.disabled = true;
            }
        });
    </script>
</body>
</html>
<?php $conn->close(); ?>