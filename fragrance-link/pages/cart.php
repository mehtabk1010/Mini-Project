<?php 
include 'includes/header.php';

if (!isLoggedIn()) {
    $_SESSION['error'] = "Please login to view your cart";
    redirect("index.php?page=login");
}

$user_id = $_SESSION['user_id'];

// Handle cart actions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = sanitize($_POST['action']);
    $decant_id = isset($_POST['decant_id']) ? sanitize($_POST['decant_id']) : null;
    
    switch($action) {
        case 'update':
            $quantity = sanitize($_POST['quantity']);
            if ($quantity > 0) {
                $sql = "UPDATE cart SET quantity = $quantity WHERE user_id = $user_id AND decant_id = $decant_id";
            } else {
                $sql = "DELETE FROM cart WHERE user_id = $user_id AND decant_id = $decant_id";
            }
            mysqli_query($conn, $sql);
            break;
            
        case 'remove':
            $sql = "DELETE FROM cart WHERE user_id = $user_id AND decant_id = $decant_id";
            mysqli_query($conn, $sql);
            break;
            
        case 'clear':
            $sql = "DELETE FROM cart WHERE user_id = $user_id";
            mysqli_query($conn, $sql);
            break;
    }
    
    redirect("index.php?page=cart");
}

// Get cart items with decant details
$sql = "SELECT c.*, d.name, d.brand, d.price, d.image, d.stock 
        FROM cart c 
        JOIN decants d ON c.decant_id = d.id 
        WHERE c.user_id = $user_id";
$result = mysqli_query($conn, $sql);
$cart_items = [];
$total = 0;

while($row = mysqli_fetch_assoc($result)) {
    $cart_items[] = $row;
    $total += $row['price'] * $row['quantity'];
}
?>

<div class="row mb-5">
    <div class="col-md-12">
        <h1 class="text-center mb-4">Your <span class="text-rose-gold">Shopping Cart</span></h1>
        <p class="text-center mb-5">Review your selected decants before checkout</p>
    </div>
</div>

<?php if(count($cart_items) > 0): ?>
<div class="row">
    <div class="col-md-8">
        <div class="cart-table">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Total</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($cart_items as $item): ?>
                    <tr data-aos="fade-up">
                        <td>
                            <div class="d-flex align-items-center">
                                <img src="assets/images/decants/<?php echo $item['image']; ?>" 
                                     alt="<?php echo $item['name']; ?>" 
                                     style="width: 60px; height: 60px; object-fit: cover; border-radius: 10px; margin-right: 15px;">
                                <div>
                                    <h6 class="mb-1"><?php echo $item['name']; ?></h6>
                                    <small class="text-muted"><?php echo $item['brand']; ?></small>
                                </div>
                            </div>
                        </td>
                        <td>₹<?php echo $item['price']; ?></td>
                        <td>
                            <div class="quantity-control">
                                <form method="POST" class="d-flex align-items-center">
                                    <input type="hidden" name="decant_id" value="<?php echo $item['decant_id']; ?>">
                                    <input type="hidden" name="action" value="update">
                                    <button type="button" class="qty-btn minus" data-id="<?php echo $item['decant_id']; ?>">-</button>
                                    <input type="number" name="quantity" class="form-control qty-input text-center mx-2" 
                                           value="<?php echo $item['quantity']; ?>" min="1" max="<?php echo $item['stock']; ?>" 
                                           style="width: 60px;" data-id="<?php echo $item['decant_id']; ?>">
                                    <button type="button" class="qty-btn plus" data-id="<?php echo $item['decant_id']; ?>">+</button>
                                </form>
                            </div>
                        </td>
                        <td>₹<?php echo $item['price'] * $item['quantity']; ?></td>
                        <td>
                            <form method="POST" class="d-inline">
                                <input type="hidden" name="decant_id" value="<?php echo $item['decant_id']; ?>">
                                <input type="hidden" name="action" value="remove">
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <div class="p-3 border-top">
                <div class="d-flex justify-content-between">
                    <form method="POST">
                        <input type="hidden" name="action" value="clear">
                        <button type="submit" class="btn btn-outline-rose-gold" 
                                onclick="return confirm('Clear all items from cart?')">
                            <i class="fas fa-trash-alt me-2"></i>Clear Cart
                        </button>
                    </form>
                    <a href="index.php?page=decants" class="btn btn-outline-rose-gold">
                        <i class="fas fa-plus me-2"></i>Add More Items
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="luxury-form">
            <h4 class="mb-4">Order Summary</h4>
            
            <div class="d-flex justify-content-between mb-2">
                <span>Subtotal:</span>
                <span>₹<?php echo number_format($total, 2); ?></span>
            </div>
            
            <div class="d-flex justify-content-between mb-2">
                <span>Shipping:</span>
                <span class="text-success">FREE</span>
            </div>
            
            <div class="d-flex justify-content-between mb-2">
                <span>Tax (GST):</span>
                <span>₹<?php echo number_format($total * 0.18, 2); ?></span>
            </div>
            
            <hr>
            
            <div class="d-flex justify-content-between mb-4">
                <strong>Total:</strong>
                <strong class="text-rose-gold">₹<?php echo number_format($total * 1.18, 2); ?></strong>
            </div>
            
            <a href="index.php?page=checkout" class="btn luxury-btn w-100 btn-lg">
                <i class="fas fa-lock me-2"></i>Proceed to Checkout
            </a>
            
            <div class="text-center mt-3">
                <small class="text-muted">
                    <i class="fas fa-shield-alt me-1"></i>
                    Secure checkout · 100% Safe · SSL Encrypted
                </small>
            </div>
        </div>
        
        <!-- Saved for Later -->
        <div class="luxury-form mt-4">
            <h5 class="mb-3">Recently Viewed</h5>
            <?php
            $recent_sql = "SELECT * FROM decants ORDER BY RAND() LIMIT 2";
            $recent_result = mysqli_query($conn, $recent_sql);
            while($recent = mysqli_fetch_assoc($recent_result)):
            ?>
            <div class="d-flex align-items-center mb-3">
                <img src="assets/images/decants/<?php echo $recent['image']; ?>" 
                     alt="<?php echo $recent['name']; ?>" 
                     style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px; margin-right: 10px;">
                <div>
                    <h6 class="mb-1 small"><?php echo $recent['name']; ?></h6>
                    <div class="decant-price small">₹<?php echo $recent['price']; ?></div>
                </div>
                <a href="index.php?page=decants" class="ms-auto btn btn-sm btn-outline-rose-gold">
                    <i class="fas fa-plus"></i>
                </a>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</div>
<?php else: ?>
<div class="row">
    <div class="col-md-8 mx-auto text-center py-5">
        <i class="fas fa-shopping-cart fa-4x text-muted mb-4"></i>
        <h4 class="mb-3">Your cart is empty</h4>
        <p class="text-muted mb-4">Add some premium decants to get started</p>
        <a href="index.php?page=decants" class="btn luxury-btn btn-lg">
            <i class="fas fa-vial me-2"></i>Browse Decants
        </a>
    </div>
</div>
<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Quantity controls
    document.querySelectorAll('.qty-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const decantId = this.dataset.id;
            const input = document.querySelector(`.qty-input[data-id="${decantId}"]`);
            let value = parseInt(input.value);
            
            if (this.classList.contains('plus')) {
                value = Math.min(value + 1, parseInt(input.max));
            } else if (this.classList.contains('minus')) {
                value = Math.max(value - 1, 1);
            }
            
            input.value = value;
            
            // Submit form on change
            const form = input.closest('form');
            form.submit();
        });
    });
    
    // Input change
    document.querySelectorAll('.qty-input').forEach(input => {
        input.addEventListener('change', function() {
            const form = this.closest('form');
            form.submit();
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>