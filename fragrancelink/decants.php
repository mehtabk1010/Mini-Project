<?php
// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "fragrancelink";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Start session
session_start();

// Check if user is logged in
$isLoggedIn = isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true;

// Image URLs for each product
$productImages = [
    1 => "SAP_SHAGAF-OUD.webp",
    2 => "rasasi_daarej_thumb_1_60d477c6-2419-4f51-8cb6-b1543001e819.webp",
    3 => "haramain.png",
    4 => "ajmal.png",
    5 => "midnight.png",
    6 => "2_7c2704d4-3219-4a29-a54e-8c1902fa93f7.webp",
    7 => "illusion.png",
    8 => "dehn.png"
];

// Initialize products array
$products = [];

// Try to get products from database
if (!$conn->connect_error) {
    $sql = "SELECT * FROM products";
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            // Add image URL to product
            $row['image_url'] = $productImages[$row['id']] ?? 'https://images.unsplash.com/photo-1541643600914-78b084683601?w=500&auto=format&fit=crop&q=60';
            $products[] = $row;
        }
    } else {
        // If no products in database, use fallback data with images
        $products = [
            [
                'id' => 1, 
                'brand' => 'Swiss Arabian', 
                'name' => 'Shaghaf Oud', 
                'price' => 1699, 
                'notes' => 'Oud,Saffron,Rose,Amber,Woody Notes', 
                'rating' => 4.8,
                'image_url' => $productImages[6]
            ],
            [
                'id' => 2, 
                'brand' => 'Rasasi', 
                'name' => 'Daarej', 
                'price' => 1499, 
                'notes' => 'Rose,Oud,Sandalwood,Patchouli,Vanilla', 
                'rating' => 4.7,
                'image_url' => $productImages[2]
            ],
            [
                'id' => 3, 
                'brand' => 'Al Haramain', 
                'name' => 'Amber Oud', 
                'price' => 1599, 
                'notes' => 'Amber,Oud,Citrus,Floral Notes,Musk', 
                'rating' => 4.9,
                'image_url' => $productImages[3]
            ],
            [
                'id' => 4, 
                'brand' => 'Ajmal', 
                'name' => 'Mukhallat Shams', 
                'price' => 1399, 
                'notes' => 'Saffron,Rose,Oud,Amber,Musk', 
                'rating' => 4.6,
                'image_url' => $productImages[4]
            ],
            [
                'id' => 5, 
                'brand' => 'Ard Al Zaafaran', 
                'name' => 'Midnight Oud', 
                'price' => 1199, 
                'notes' => 'Oud,Rose,Saffron,Amber,Vanilla', 
                'rating' => 4.5,
                'image_url' => $productImages[5]
            ],
            [
                'id' => 6, 
                'brand' => 'Lattafa', 
                'name' => 'Oud Mood', 
                'price' => 1299, 
                'notes' => 'Premium Oud,Saffron,Amber,Woody Notes,Musk', 
                'rating' => 4.8,
                'image_url' => $productImages[1]
            ],
            [
                'id' => 7, 
                'brand' => 'Nabeel', 
                'name' => 'Illusion', 
                'price' => 1099, 
                'notes' => 'Citrus,Woody Notes,Musk,Amber,Spices', 
                'rating' => 4.4,
                'image_url' => $productImages[7]
            ],
            [
                'id' => 8, 
                'brand' => 'Mukhallat', 
                'name' => 'Dehn Al Oud', 
                'price' => 1799, 
                'notes' => 'Pure Oud,Saffron,Rose,Amber,Musk', 
                'rating' => 4.9,
                'image_url' => $productImages[8]
            ]
        ];
    }
} else {
    // If database connection fails, use fallback data
    $products = [
        [
                'id' => 1, 
                'brand' => 'Swiss Arabian', 
                'name' => 'Shaghaf Oud', 
                'price' => 1699, 
                'notes' => 'Oud,Saffron,Rose,Amber,Woody Notes', 
                'rating' => 4.8,
                'image_url' => $productImages[6]
            ],
        [
            'id' => 2, 
            'brand' => 'Rasasi', 
            'name' => 'Daarej', 
            'price' => 1499, 
            'notes' => 'Rose,Oud,Sandalwood,Patchouli,Vanilla', 
            'rating' => 4.7,
            'image_url' => $productImages[2]
        ],
        [
            'id' => 3, 
            'brand' => 'Al Haramain', 
            'name' => 'Amber Oud', 
            'price' => 1599, 
            'notes' => 'Amber,Oud,Citrus,Floral Notes,Musk', 
            'rating' => 4.9,
            'image_url' => $productImages[3]
        ],
        [
            'id' => 4, 
            'brand' => 'Ajmal', 
            'name' => 'Mukhallat Shams', 
            'price' => 1399, 
            'notes' => 'Saffron,Rose,Oud,Amber,Musk', 
            'rating' => 4.6,
            'image_url' => $productImages[4]
        ],
        [
            'id' => 5, 
            'brand' => 'Ard Al Zaafaran', 
            'name' => 'Midnight Oud', 
            'price' => 1199, 
            'notes' => 'Oud,Rose,Saffron,Amber,Vanilla', 
            'rating' => 4.5,
            'image_url' => $productImages[5]
        ],
        [
                'id' => 6, 
                'brand' => 'Lattafa', 
                'name' => 'Oud Mood', 
                'price' => 1299, 
                'notes' => 'Premium Oud,Saffron,Amber,Woody Notes,Musk', 
                'rating' => 4.8,
                'image_url' => $productImages[1]
            ],
        [
            'id' => 7, 
            'brand' => 'Nabeel', 
            'name' => 'Illusion', 
            'price' => 1099, 
            'notes' => 'Citrus,Woody Notes,Musk,Amber,Spices', 
            'rating' => 4.4,
            'image_url' => $productImages[7]
        ],
        [
            'id' => 8, 
            'brand' => 'Mukhallat', 
            'name' => 'Dehn Al Oud', 
            'price' => 1799, 
            'notes' => 'Pure Oud,Saffron,Rose,Amber,Musk', 
            'rating' => 4.9,
            'image_url' => $productImages[8]
        ]
    ];
}

// Handle add to cart via POST
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    
    // Initialize cart in session if not exists
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    // Find the product
    $productToAdd = null;
    foreach ($products as $product) {
        if ($product['id'] == $product_id) {
            $productToAdd = $product;
            break;
        }
    }
    
    if ($productToAdd) {
        // Check if product already in cart
        $found = false;
        foreach ($_SESSION['cart'] as &$item) {
            if ($item['id'] == $product_id) {
                $item['quantity']++;
                $found = true;
                break;
            }
        }
        
        // If not found, add new item
        if (!$found) {
            $_SESSION['cart'][] = [
                'id' => $productToAdd['id'],
                'brand' => $productToAdd['brand'],
                'name' => $productToAdd['name'],
                'price' => $productToAdd['price'],
                'quantity' => 1,
                'image_url' => $productToAdd['image_url']
            ];
        }
    }
    
    // Redirect to prevent form resubmission
    header("Location: decants.php");
    exit();
}

// Calculate cart count
$cartCount = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cartCount += $item['quantity'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>5ml Arabian Decants | FragranceLink - Mumbai</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Animate on Scroll -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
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
        
        /* Decants Header */
        .decants-header {
            background: linear-gradient(rgba(12, 27, 51, 0.9), rgba(45, 27, 105, 0.9)), 
                        url('https://images.unsplash.com/photo-1544006593-1a0b9255782d?q=80&w=1920&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            color: var(--ivory);
            padding: 180px 0 100px;
            margin-top: 76px;
        }
        
        .decants-title {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
        }
        
        /* Decants Grid */
        .decants-container {
            padding: 100px 0;
        }
        
        .decant-card {
            background: white;
            border: 2px solid rgba(183, 110, 121, 0.2);
            border-radius: 20px;
            padding: 25px;
            transition: all 0.4s;
            height: 100%;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        }
        
        .decant-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            border-color: var(--dusty-rose);
        }
        
        .decant-badge {
            position: absolute;
            top: 20px;
            right: 20px;
            background: linear-gradient(135deg, var(--dusty-rose) 0%, var(--deep-plum) 100%);
            color: var(--ivory);
            padding: 8px 20px;
            border-radius: 20px;
            font-weight: 700;
            font-size: 0.9rem;
            z-index: 2;
        }
        
        .decant-image {
            width: 100%;
            height: 220px;
            border-radius: 15px;
            margin-bottom: 20px;
            overflow: hidden;
            position: relative;
            background: linear-gradient(135deg, var(--warm-sand) 0%, var(--dusty-rose) 100%);
        }
        
        .decant-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .decant-card:hover .decant-image img {
            transform: scale(1.05);
        }
        
        .size-indicator {
            display: inline-block;
            background: var(--midnight);
            color: var(--ivory);
            padding: 8px 20px;
            border-radius: 20px;
            font-weight: 600;
            margin-bottom: 15px;
            font-size: 0.9rem;
        }
        
        .brand-name {
            font-weight: 600;
            color: var(--midnight);
            margin-bottom: 5px;
            font-size: 1.2rem;
        }
        
        .fragrance-name {
            color: var(--slate);
            font-size: 1rem;
            margin-bottom: 15px;
            font-style: italic;
        }
        
        .notes-list {
            list-style: none;
            padding: 0;
            font-size: 0.85rem;
            color: var(--slate);
            margin-bottom: 20px;
            min-height: 80px;
        }
        
        .notes-list li {
            margin-bottom: 6px;
            display: flex;
            align-items: center;
        }
        
        .notes-list li:before {
            content: '•';
            color: var(--dusty-rose);
            font-weight: bold;
            margin-right: 8px;
        }
        
        .price {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--midnight);
            margin-bottom: 15px;
        }
        
        .btn-add-cart {
            background: linear-gradient(135deg, var(--dusty-rose) 0%, var(--deep-plum) 100%);
            color: var(--ivory);
            border: none;
            padding: 12px 30px;
            border-radius: 30px;
            font-weight: 600;
            width: 100%;
            transition: all 0.3s;
        }
        
        .btn-add-cart:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(183, 110, 121, 0.3);
        }
        
        /* Cart Notification */
        .cart-notification {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: linear-gradient(135deg, var(--dusty-rose) 0%, var(--deep-plum) 100%);
            color: var(--ivory);
            padding: 15px 25px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            display: none;
            z-index: 1000;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        /* Features */
        .decant-features {
            padding: 80px 0;
            background: white;
        }
        
        .feature-card {
            text-align: center;
            padding: 30px;
        }
        
        .feature-icon {
            font-size: 2.5rem;
            color: var(--dusty-rose);
            margin-bottom: 20px;
        }
        
        /* Rating Stars */
        .rating-stars {
            color: #FFD700;
            margin-bottom: 10px;
        }
        
        /* Footer */
        .footer {
            background: linear-gradient(135deg, var(--midnight) 0%, var(--deep-plum) 100%);
            color: var(--ivory);
            padding: 70px 0 30px;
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
        
        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .decant-image {
                height: 180px;
            }
            
            .decants-title {
                font-size: 2.5rem;
            }
        }
        
        @media (max-width: 576px) {
            .decant-image {
                height: 150px;
            }
            
            .decant-card {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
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
                        <a class="nav-link active" href="decants.php">5ml Decants</a>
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
                        <a class="nav-link" href="checkout.php">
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

    <!-- Decants Header -->
    <section class="decants-header">
        <div class="container">
            <div class="text-center">
                <h1 class="decants-title" data-aos="fade-up">Exclusive 5ml Arabian Decants</h1>
                <p class="lead mb-4" data-aos="fade-up" data-aos-delay="100">
                    Try premium Arabian fragrances before buying full bottles. All decants are exactly 5ml.
                    Mumbai delivery available.
                </p>
            </div>
            
            <div class="row mt-5">
                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <h5>Authentic Arabian</h5>
                        <p class="mb-0">100% genuine Middle Eastern fragrances</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-ruler"></i>
                        </div>
                        <h5>Exactly 5ml</h5>
                        <p class="mb-0">Precise measurement, no compromise</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="400">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-shipping-fast"></i>
                        </div>
                        <h5>Mumbai Delivery</h5>
                        <p class="mb-0">Fast delivery across Mumbai & Navi Mumbai</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Decants Grid -->
    <section class="decants-container">
        <div class="container">
            <div class="row g-4" id="decantsGrid">
                <?php foreach ($products as $product): 
                    $notes = explode(',', $product['notes']);
                ?>
                <div class="col-md-3 col-6" data-aos="fade-up">
                    <div class="decant-card">
                        <span class="decant-badge">5ML</span>
                        
                        <div class="decant-image">
                            <img src="<?php echo htmlspecialchars($product['image_url']); ?>" 
                                 alt="<?php echo htmlspecialchars($product['brand'] . ' ' . $product['name']); ?>"
                                 loading="lazy">
                        </div>
                        
                        <div class="text-center mb-3">
                            <div class="size-indicator">EXACTLY 5ML</div>
                            <div class="brand-name"><?php echo htmlspecialchars($product['brand']); ?></div>
                            <div class="fragrance-name"><?php echo htmlspecialchars($product['name']); ?></div>
                        </div>
                        
                        <ul class="notes-list">
                            <?php foreach ($notes as $note): ?>
                            <li><?php echo htmlspecialchars(trim($note)); ?></li>
                            <?php endforeach; ?>
                        </ul>
                        
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="price">₹<?php echo number_format($product['price'], 2); ?></div>
                            <div class="rating-stars">
                                <?php 
                                $fullStars = floor($product['rating']);
                                $emptyStars = 5 - $fullStars;
                                echo str_repeat('★', $fullStars) . str_repeat('☆', $emptyStars);
                                ?>
                                <small class="text-muted ms-1"><?php echo $product['rating']; ?></small>
                            </div>
                        </div>
                        
                        <form method="POST" action="">
                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                            <button type="submit" name="add_to_cart" class="btn btn-add-cart">
                                <i class="fas fa-shopping-cart me-2"></i>Add to Cart
                            </button>
                        </form>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Cart Notification -->
    <div class="cart-notification" id="cartNotification">
        <i class="fas fa-check-circle me-2"></i>
        <span id="notificationText">Item added to cart!</span>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <h5>FragranceLink</h5>
                    <p class="text-light opacity-75">
                        Find perfume stores and refill stations across Mumbai. Try 5ml decants before buying.
                    </p>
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

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Animate on Scroll -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <script>
        // Initialize AOS
        AOS.init({
            duration: 1000,
            once: true
        });

        // Show notification when item is added
        <?php if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_to_cart'])): ?>
        document.addEventListener('DOMContentLoaded', function() {
            const notification = document.createElement('div');
            notification.style.cssText = `
                position: fixed;
                bottom: 20px;
                right: 20px;
                background: linear-gradient(135deg, #B76E79 0%, #2D1B69 100%);
                color: #F8F5F0;
                padding: 15px 25px;
                border-radius: 10px;
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
                z-index: 1000;
                border: 1px solid rgba(255, 255, 255, 0.2);
                animation: slideIn 0.3s ease;
            `;
            notification.innerHTML = '<i class="fas fa-check-circle me-2"></i>Item added to cart!';
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.style.animation = 'slideOut 0.3s ease';
                setTimeout(() => notification.remove(), 300);
            }, 3000);
            
            // Add CSS animations
            const style = document.createElement('style');
            style.textContent = `
                @keyframes slideIn {
                    from { transform: translateX(100%); opacity: 0; }
                    to { transform: translateX(0); opacity: 1; }
                }
                @keyframes slideOut {
                    from { transform: translateX(0); opacity: 1; }
                    to { transform: translateX(100%); opacity: 0; }
                }
            `;
            document.head.appendChild(style);
        });
        <?php endif; ?>
    </script>
</body>
</html>
<?php if (isset($conn)) $conn->close(); ?>