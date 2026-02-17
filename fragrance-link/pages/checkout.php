<?php 
include 'includes/header.php';

if (!isLoggedIn()) {
    $_SESSION['error'] = "Please login to checkout";
    redirect("index.php?page=login");
}

$user_id = $_SESSION['user_id'];

// Get cart items for total
$sql = "SELECT c.*, d.price, d.name, d.stock 
        FROM cart c 
        JOIN decants d ON c.decant_id = d.id 
        WHERE c.user_id = $user_id";
$result = mysqli_query($conn, $sql);
$cart_items = [];
$subtotal = 0;

while($row = mysqli_fetch_assoc($result)) {
    $cart_items[] = $row;
    $subtotal += $row['price'] * $row['quantity'];
}

if (count($cart_items) == 0) {
    $_SESSION['error'] = "Your cart is empty";
    redirect("index.php?page=cart");
}

// Check stock availability
foreach($cart_items as $item) {
    if ($item['quantity'] > $item['stock']) {
        $_SESSION['error'] = "Insufficient stock for " . $item['name'];
        redirect("index.php?page=cart");
    }
}

// Get user details
$user_sql = "SELECT * FROM users WHERE id = $user_id";
$user_result = mysqli_query($conn, $user_sql);
$user = mysqli_fetch_assoc($user_result);

// Handle checkout
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $shipping_address = sanitize($_POST['shipping_address']);
    $payment_method = sanitize($_POST['payment_method']);
    $order_notes = sanitize($_POST['order_notes']);
    
    // Calculate total
    $tax = $subtotal * 0.18;
    $total_amount = $subtotal + $tax;
    
    // Generate order number
    $order_number = generateOrderNumber();
    
    // Start transaction
    mysqli_begin_transaction($conn);
    
    try {
        // Create order
        $order_sql = "INSERT INTO orders (order_number, user_id, total_amount, payment_method, shipping_address, order_notes) 
                      VALUES ('$order_number', $user_id, $total_amount, '$payment_method', '$shipping_address', '$order_notes')";
        mysqli_query($conn, $order_sql);
        $order_id = mysqli_insert_id($conn);
        
        // Create order items and update stock
        foreach($cart_items as $item) {
            $item_total = $item['price'] * $item['quantity'];
            
            $item_sql = "INSERT INTO order_items (order_id, decant_id, quantity, price) 
                         VALUES ($order_id, {$item['decant_id']}, {$item['quantity']}, {$item['price']})";
            mysqli_query($conn, $item_sql);
            
            // Update stock
            $update_stock = "UPDATE decants SET stock = stock - {$item['quantity']} WHERE id = {$item['decant_id']}";
            mysqli_query($conn, $update_stock);
        }
        
        // Clear cart
        $clear_cart = "DELETE FROM cart WHERE user_id = $user_id";
        mysqli_query($conn, $clear_cart);
        
        // Commit transaction
        mysqli_commit($conn);
        
        // Store order ID in session for confirmation page
        $_SESSION['order_id'] = $order_id;
        
        // Redirect to order confirmation
        redirect("index.php?page=orders&success=order_placed");
        
    } catch (Exception $e) {
        mysqli_rollback($conn);
        $_SESSION['error'] = "Order failed: " . $e->getMessage();
        redirect("index.php?page=checkout");
    }
}
?>

<div class="row mb-5">
    <div class="col-md-12">
        <h1 class="text-center mb-4">Checkout & <span class="text-rose-gold">Payment</span></h1>
        <p class="text-center mb-5">Complete your order with secure payment</p>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="luxury-form mb-4">
            <h4 class="mb-4"><i class="fas fa-shipping-fast me-2"></i>Shipping Address</h4>
            <form method="POST" action="">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" class="form-control" value="<?php echo $user['full_name']; ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Phone Number</label>
                        <input type="tel" class="form-control" value="<?php echo $user['phone']; ?>" required>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Shipping Address</label>
                    <textarea class="form-control" name="shipping_address" rows="3" required><?php echo $user['address'] ?: ''; ?></textarea>
                    <small class="text-muted">Enter complete address with landmark</small>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">City</label>
                        <input type="text" class="form-control" value="Mumbai" readonly>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Area</label>
                        <select class="form-select" name="area">
                            <option value="">Select Area</option>
                            <?php
                            $areas = getStoreAreas();
                            foreach($areas as $area):
                            ?>
                            <option value="<?php echo $area; ?>" <?php echo ($user['city'] == $area) ? 'selected' : ''; ?>>
                                <?php echo $area; ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Order Notes (Optional)</label>
                    <textarea class="form-control" name="order_notes" rows="2" placeholder="Special instructions, delivery preferences, etc."></textarea>
                </div>
        </div>
        
        <div class="luxury-form">
            <h4 class="mb-4"><i class="fas fa-credit-card me-2"></i>Payment Method</h4>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <div class="form-check payment-option">
                        <input class="form-check-input" type="radio" name="payment_method" value="cod" id="cod" checked>
                        <label class="form-check-label" for="cod">
                            <i class="fas fa-money-bill-wave fa-2x me-3 text-success"></i>
                            <div>
                                <strong>Cash on Delivery</strong>
                                <p class="mb-0 small text-muted">Pay when you receive your order</p>
                            </div>
                        </label>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="form-check payment-option">
                        <input class="form-check-input" type="radio" name="payment_method" value="card" id="card">
                        <label class="form-check-label" for="card">
                            <i class="fas fa-credit-card fa-2x me-3 text-primary"></i>
                            <div>
                                <strong>Credit/Debit Card</strong>
                                <p class="mb-0 small text-muted">Secure payment with Razorpay</p>
                            </div>
                        </label>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="form-check payment-option">
                        <input class="form-check-input" type="radio" name="payment_method" value="upi" id="upi">
                        <label class="form-check-label" for="upi">
                            <i class="fas fa-mobile-alt fa-2x me-3 text-info"></i>
                            <div>
                                <strong>UPI Payment</strong>
                                <p class="mb-0 small text-muted">Pay via Google Pay, PhonePe, etc.</p>
                            </div>
                        </label>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="form-check payment-option">
                        <input class="form-check-input" type="radio" name="payment_method" value="wallet" id="wallet">
                        <label class="form-check-label" for="wallet">
                            <i class="fas fa-wallet fa-2x me-3 text-warning"></i>
                            <div>
                                <strong>Wallet</strong>
                                <p class="mb-0 small text-muted">Pay with saved payment methods</p>
                            </div>
                        </label>
                    </div>
                </div>
            </div>
            
            <!-- Card Details (hidden by default) -->
            <div id="cardDetails" class="mt-4" style="display: none;">
                <h5 class="mb-3">Card Details</h5>
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Card Number</label>
                        <input type="text" class="form-control" placeholder="1234 5678 9012 3456">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Expiry Month</label>
                        <input type="text" class="form-control" placeholder="MM">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Expiry Year</label>
                        <input type="text" class="form-control" placeholder="YY">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">CVV</label>
                        <input type="text" class="form-control" placeholder="123">
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="luxury-form sticky-top" style="top: 100px;">
            <h4 class="mb-4">Order Summary</h4>
            
            <!-- Order Items -->
            <div class="mb-3">
                <?php foreach($cart_items as $item): ?>
                <div class="d-flex justify-content-between mb-2">
                    <div>
                        <small><?php echo $item['name']; ?></small>
                        <br>
                        <small class="text-muted">Qty: <?php echo $item['quantity']; ?></small>
                    </div>
                    <small>₹<?php echo $item['price'] * $item['quantity']; ?></small>
                </div>
                <?php endforeach; ?>
            </div>
            
            <hr>
            
            <div class="d-flex justify-content-between mb-2">
                <span>Subtotal:</span>
                <span>₹<?php echo number_format($subtotal, 2); ?></span>
            </div>
            
            <div class="d-flex justify-content-between mb-2">
                <span>Shipping:</span>
                <span class="text-success">FREE</span>
            </div>
            
            <div class="d-flex justify-content-between mb-2">
                <span>Tax (18% GST):</span>
                <span>₹<?php echo number_format($subtotal * 0.18, 2); ?></span>
            </div>
            
            <hr>
            
            <div class="d-flex justify-content-between mb-4">
                <strong>Total:</strong>
                <strong class="text-rose-gold">₹<?php echo number_format($subtotal * 1.18, 2); ?></strong>
            </div>
            
            <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" id="terms" required>
                <label class="form-check-label small" for="terms">
                    I agree to the <a href="#" class="text-rose-gold">Terms & Conditions</a> and 
                    <a href="#" class="text-rose-gold">Privacy Policy</a>
                </label>
            </div>
            
            <button type="submit" class="btn luxury-btn w-100 btn-lg">
                <i class="fas fa-lock me-2"></i>Place Order
            </button>
            
            <div class="text-center mt-3">
                <small class="text-muted">
                    <i class="fas fa-shield-alt me-1"></i>
                    256-bit SSL Secure Payment
                </small>
            </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Show/hide card details
    const paymentOptions = document.querySelectorAll('input[name="payment_method"]');
    const cardDetails = document.getElementById('cardDetails');
    
    paymentOptions.forEach(option => {
        option.addEventListener('change', function() {
            if (this.value === 'card') {
                cardDetails.style.display = 'block';
            } else {
                cardDetails.style.display = 'none';
            }
        });
    });
    
    // Form validation
    const form = document.querySelector('form');
    form.addEventListener('submit', function(e) {
        const terms = document.getElementById('terms');
        if (!terms.checked) {
            e.preventDefault();
            alert('Please accept the Terms & Conditions');
            return false;
        }
    });
});
</script>

<style>
.payment-option {
    border: 1px solid rgba(201, 168, 122, 0.2);
    border-radius: 10px;
    padding: 15px;
    transition: all 0.3s ease;
    cursor: pointer;
}

.payment-option:hover {
    border-color: var(--rose-gold);
    background: rgba(201, 168, 122, 0.05);
}

.payment-option .form-check-input {
    margin-top: 0.8rem;
}

.payment-option label {
    display: flex;
    align-items: center;
    width: 100%;
    cursor: pointer;
}

.sticky-top {
    position: -webkit-sticky;
    position: sticky;
}
</style>

<?php include 'includes/footer.php'; ?>