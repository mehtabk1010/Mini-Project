<?php
// setup_checkout.php
$servername = "localhost";
$username = "root";
$password = "";

// Create connection
$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "<h2>FragranceLink Checkout System Setup</h2>";

// Select database
$conn->select_db("fragrancelink");

// 1. Orders Table
$sql = "CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_number VARCHAR(50) UNIQUE NOT NULL,
    user_id INT,
    customer_name VARCHAR(100) NOT NULL,
    customer_email VARCHAR(100) NOT NULL,
    customer_phone VARCHAR(15) NOT NULL,
    customer_address TEXT NOT NULL,
    customer_pincode VARCHAR(10) NOT NULL,
    customer_city VARCHAR(50) DEFAULT 'Mumbai',
    customer_area VARCHAR(50),
    
    subtotal DECIMAL(10, 2) NOT NULL,
    shipping DECIMAL(10, 2) NOT NULL DEFAULT 99.00,
    total_amount DECIMAL(10, 2) NOT NULL,
    
    payment_method VARCHAR(20) NOT NULL DEFAULT 'card',
    payment_status ENUM('pending', 'paid', 'failed') DEFAULT 'pending',
    order_status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
)";

if ($conn->query($sql) === TRUE) {
    echo "✅ Orders table created successfully<br>";
} else {
    echo "❌ Error creating orders table: " . $conn->error . "<br>";
}

// 2. Order Items Table
$sql = "CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_name VARCHAR(255) NOT NULL,
    brand VARCHAR(100),
    size_ml INT DEFAULT 5,
    price DECIMAL(10, 2) NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    total_price DECIMAL(10, 2) NOT NULL,
    
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
)";

if ($conn->query($sql) === TRUE) {
    echo "✅ Order items table created successfully<br>";
} else {
    echo "❌ Error creating order_items table: " . $conn->error . "<br>";
}

echo "<h3 style='color: green;'>Checkout System Setup Complete!</h3>";
echo "<p><strong>Tables Created:</strong></p>";
echo "<ul>";
echo "<li>orders (stores all order information)</li>";
echo "<li>order_items (stores individual items in orders)</li>";
echo "</ul>";
echo "<p><a href='checkout.php'>Go to Checkout Page</a></p>";

$conn->close();
?>