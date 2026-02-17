<?php 
include 'includes/header.php';

if (!isLoggedIn()) {
    $_SESSION['error'] = "Please login to view orders";
    redirect("index.php?page=login");
}

$user_id = $_SESSION['user_id'];

// Get user orders with items count
$sql = "SELECT o.*, COUNT(oi.id) as items_count 
        FROM orders o 
        LEFT JOIN order_items oi ON o.id = oi.order_id 
        WHERE o.user_id = $user_id 
        GROUP BY o.id 
        ORDER BY o.created_at DESC";
$result = mysqli_query($conn, $sql);
$orders = [];
while($row = mysqli_fetch_assoc($result)) {
    $orders[] = $row;
}

// Check for success message
$success = isset($_GET['success']) ? sanitize($_GET['success']) : null;
?>

<div class="row mb-5">
    <div class="col-md-12">
        <h1 class="text-center mb-4">Your <span class="text-rose-gold">Orders</span></h1>
        <p class="text-center mb-5">Track and manage all your orders in one place</p>
    </div>
</div>

<?php if($success == 'order_placed'): ?>
<div class="row mb-4">
    <div class="col-md-12">
        <div class="alert alert-success" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            <strong>Order placed successfully!</strong> Your order has been confirmed and will be processed soon.
        </div>
    </div>
</div>
<?php endif; ?>

<?php if(count($orders) > 0): ?>
<div class="row">
    <div class="col-md-12">
        <div class="table-responsive">
            <table class="table luxury-table">
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Date</th>
                        <th>Items</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Payment</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($orders as $order): 
                        // Get order items for modal
                        $items_sql = "SELECT oi.*, d.name, d.brand, d.image 
                                     FROM order_items oi 
                                     JOIN decants d ON oi.decant_id = d.id 
                                     WHERE oi.order_id = {$order['id']}";
                        $items_result = mysqli_query($conn, $items_sql);
                        $order_items = [];
                        while($item = mysqli_fetch_assoc($items_result)) {
                            $order_items[] = $item;
                        }
                    ?>
                    <tr data-aos="fade-up">
                        <td>
                            <strong><?php echo $order['order_number']; ?></strong>
                        </td>
                        <td>
                            <?php echo date('d M Y', strtotime($order['created_at'])); ?>
                        </td>
                        <td>
                            <?php echo $order['items_count']; ?> item(s)
                        </td>
                        <td>
                            <strong class="text-rose-gold">₹<?php echo number_format($order['total_amount'], 2); ?></strong>
                        </td>
                        <td>
                            <span class="order-status status-<?php echo $order['status']; ?>">
                                <?php echo ucfirst($order['status']); ?>
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-dark">
                                <?php echo strtoupper($order['payment_method']); ?>
                            </span>
                        </td>
                        <td>
                            <button type="button" class="btn btn-sm btn-outline-rose-gold view-order" 
                                    data-bs-toggle="modal" data-bs-target="#orderModal<?php echo $order['id']; ?>">
                                <i class="fas fa-eye"></i> View
                            </button>
                            
                            <?php if($order['status'] == 'pending'): ?>
                            <form method="POST" action="cancel_order.php" class="d-inline">
                                <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                <button type="submit" class="btn btn-sm btn-outline-danger" 
                                        onclick="return confirm('Cancel this order?')">
                                    <i class="fas fa-times"></i>
                                </button>
                            </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                    
                    <!-- Order Details Modal -->
                    <div class="modal fade" id="orderModal<?php echo $order['id']; ?>" tabindex="-1">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content luxury-modal">
                                <div class="modal-header">
                                    <h5 class="modal-title">Order Details: <?php echo $order['order_number']; ?></h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="row mb-4">
                                        <div class="col-md-6">
                                            <h6>Shipping Address</h6>
                                            <p class="mb-1"><?php echo nl2br($order['shipping_address']); ?></p>
                                            <small class="text-muted">Payment: <?php echo strtoupper($order['payment_method']); ?></small>
                                        </div>
                                        <div class="col-md-6">
                                            <h6>Order Timeline</h6>
                                            <div class="timeline">
                                                <div class="timeline-step <?php echo $order['status'] == 'pending' ? 'active' : 'completed'; ?>">
                                                    <div class="timeline-icon">1</div>
                                                    <div class="timeline-content">
                                                        <small>Order Placed</small>
                                                        <small><?php echo date('d M, h:i A', strtotime($order['created_at'])); ?></small>
                                                    </div>
                                                </div>
                                                <div class="timeline-step <?php echo $order['status'] == 'processing' ? 'active' : ($order['status'] == 'shipped' || $order['status'] == 'delivered' ? 'completed' : ''); ?>">
                                                    <div class="timeline-icon">2</div>
                                                    <div class="timeline-content">
                                                        <small>Processing</small>
                                                        <small>-</small>
                                                    </div>
                                                </div>
                                                <div class="timeline-step <?php echo $order['status'] == 'shipped' ? 'active' : ($order['status'] == 'delivered' ? 'completed' : ''); ?>">
                                                    <div class="timeline-icon">3</div>
                                                    <div class="timeline-content">
                                                        <small>Shipped</small>
                                                        <small>-</small>
                                                    </div>
                                                </div>
                                                <div class="timeline-step <?php echo $order['status'] == 'delivered' ? 'active' : ''; ?>">
                                                    <div class="timeline-icon">4</div>
                                                    <div class="timeline-content">
                                                        <small>Delivered</small>
                                                        <small>-</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Order Items -->
                                    <h6 class="mb-3">Order Items</h6>
                                    <div class="table-responsive">
                                        <table class="table">
                                            <thead>
                                                <tr>
                                                    <th>Product</th>
                                                    <th>Price</th>
                                                    <th>Quantity</th>
                                                    <th>Total</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach($order_items as $item): ?>
                                                <tr>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <img src="assets/images/decants/<?php echo $item['image']; ?>" 
                                                                 alt="<?php echo $item['name']; ?>" 
                                                                 style="width: 40px; height: 40px; object-fit: cover; border-radius: 5px; margin-right: 10px;">
                                                            <div>
                                                                <small class="d-block"><?php echo $item['name']; ?></small>
                                                                <small class="text-muted"><?php echo $item['brand']; ?></small>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>₹<?php echo $item['price']; ?></td>
                                                    <td><?php echo $item['quantity']; ?></td>
                                                    <td>₹<?php echo $item['price'] * $item['quantity']; ?></td>
                                                </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                    
                                    <!-- Order Summary -->
                                    <div class="row">
                                        <div class="col-md-6">
                                            <?php if($order['order_notes']): ?>
                                            <div class="alert alert-light">
                                                <strong>Order Notes:</strong>
                                                <p class="mb-0"><?php echo $order['order_notes']; ?></p>
                                            </div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="luxury-form">
                                                <h6>Order Summary</h6>
                                                <div class="d-flex justify-content-between mb-2">
                                                    <span>Subtotal:</span>
                                                    <span>₹<?php echo number_format($order['total_amount'] / 1.18, 2); ?></span>
                                                </div>
                                                <div class="d-flex justify-content-between mb-2">
                                                    <span>Tax (18%):</span>
                                                    <span>₹<?php echo number_format($order['total_amount'] - ($order['total_amount'] / 1.18), 2); ?></span>
                                                </div>
                                                <hr>
                                                <div class="d-flex justify-content-between">
                                                    <strong>Total:</strong>
                                                    <strong class="text-rose-gold">₹<?php echo number_format($order['total_amount'], 2); ?></strong>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-outline-rose-gold" data-bs-dismiss="modal">Close</button>
                                    <?php if($order['status'] == 'pending'): ?>
                                    <a href="index.php?page=checkout&reorder=<?php echo $order['id']; ?>" class="btn luxury-btn">
                                        <i class="fas fa-redo me-1"></i>Reorder
                                    </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php else: ?>
<div class="row">
    <div class="col-md-8 mx-auto text-center py-5">
        <i class="fas fa-box-open fa-4x text-muted mb-4"></i>
        <h4 class="mb-3">No orders yet</h4>
        <p class="text-muted mb-4">Start shopping for premium decants</p>
        <a href="index.php?page=decants" class="btn luxury-btn btn-lg">
            <i class="fas fa-shopping-bag me-2"></i>Shop Now
        </a>
    </div>
</div>
<?php endif; ?>

<style>
.luxury-table {
    background: rgba(255, 255, 255, 0.05);
    border-radius: 15px;
    overflow: hidden;
    border: 1px solid rgba(201, 168, 122, 0.1);
}

.luxury-table th {
    background: rgba(201, 168, 122, 0.1);
    color: var(--rose-gold);
    font-weight: 600;
    padding: 1.2rem;
    border: none;
}

.luxury-table td {
    padding: 1.2rem;
    vertical-align: middle;
    border-color: rgba(201, 168, 122, 0.1) !important;
}

.luxury-modal .modal-content {
    background: var(--midnight);
    border: 1px solid rgba(201, 168, 122, 0.2);
    color: var(--ivory);
}

.luxury-modal .modal-header {
    border-bottom: 1px solid rgba(201, 168, 122, 0.2);
}

.luxury-modal .modal-footer {
    border-top: 1px solid rgba(201, 168, 122, 0.2);
}

.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 15px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: rgba(201, 168, 122, 0.2);
}

.timeline-step {
    position: relative;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
}

.timeline-icon {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    background: rgba(201, 168, 122, 0.2);
    color: var(--ivory);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.8rem;
    position: absolute;
    left: -30px;
    z-index: 1;
}

.timeline-step.active .timeline-icon {
    background: var(--rose-gold);
    color: var(--midnight);
}

.timeline-step.completed .timeline-icon {
    background: var(--success);
    color: var(--ivory);
}

.timeline-content {
    margin-left: 15px;
}

.timeline-content small {
    display: block;
    line-height: 1.4;
}
</style>

<?php include 'includes/footer.php'; ?>