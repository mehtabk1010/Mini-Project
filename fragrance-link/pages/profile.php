<?php 
include 'includes/header.php';

if (!isLoggedIn()) {
    $_SESSION['error'] = "Please login to view profile";
    redirect("index.php?page=login");
}

$user_id = $_SESSION['user_id'];

// Get user data
$sql = "SELECT * FROM users WHERE id = $user_id";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = sanitize($_POST['full_name']);
    $phone = sanitize($_POST['phone']);
    $address = sanitize($_POST['address']);
    $city = sanitize($_POST['city']);
    
    // Handle profile image upload
    $profile_image = $user['profile_image'];
    
    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] == 0) {
        $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        $file_type = $_FILES['profile_image']['type'];
        
        if (in_array($file_type, $allowed_types)) {
            $file_name = time() . '_' . basename($_FILES['profile_image']['name']);
            $target_path = "assets/images/profiles/" . $file_name;
            
            if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $target_path)) {
                // Delete old image if not default
                if ($profile_image != 'default.jpg' && file_exists("assets/images/profiles/" . $profile_image)) {
                    unlink("assets/images/profiles/" . $profile_image);
                }
                $profile_image = $file_name;
            }
        }
    }
    
    // Update user
    $update_sql = "UPDATE users SET 
                  full_name = '$full_name',
                  phone = '$phone',
                  address = '$address',
                  city = '$city',
                  profile_image = '$profile_image'
                  WHERE id = $user_id";
    
    if (mysqli_query($conn, $update_sql)) {
        // Update session
        $_SESSION['full_name'] = $full_name;
        $_SESSION['profile_image'] = $profile_image;
        
        $_SESSION['success'] = "Profile updated successfully";
        redirect("index.php?page=profile");
    } else {
        $_SESSION['error'] = "Failed to update profile";
    }
}

// Get user stats
$orders_sql = "SELECT COUNT(*) as total_orders, 
                      SUM(total_amount) as total_spent 
               FROM orders 
               WHERE user_id = $user_id AND status != 'cancelled'";
$orders_result = mysqli_query($conn, $orders_sql);
$stats = mysqli_fetch_assoc($orders_result);

$cart_count = getCartCount($user_id);
?>

<div class="row mb-5">
    <div class="col-md-12">
        <h1 class="text-center mb-4">My <span class="text-rose-gold">Profile</span></h1>
        <p class="text-center mb-5">Manage your account and preferences</p>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <!-- Profile Card -->
        <div class="profile-section text-center mb-4">
            <div class="mb-4">
                <img src="assets/images/profiles/<?php echo $user['profile_image']; ?>" 
                     alt="<?php echo $user['full_name']; ?>" 
                     class="profile-avatar"
                     onerror="this.src='assets/images/profiles/default.jpg'">
                <h4 class="mt-3"><?php echo $user['full_name']; ?></h4>
                <p class="text-muted"><?php echo $user['email']; ?></p>
                <p class="text-muted">
                    <i class="fas fa-map-marker-alt me-1"></i>
                    <?php echo $user['city'] ?: 'Mumbai'; ?>
                </p>
            </div>
            
            <!-- Quick Stats -->
            <div class="row">
                <div class="col-6 mb-3">
                    <div class="stat-card">
                        <div class="stat-number"><?php echo $stats['total_orders'] ?: 0; ?></div>
                        <small>Orders</small>
                    </div>
                </div>
                <div class="col-6 mb-3">
                    <div class="stat-card">
                        <div class="stat-number">₹<?php echo number_format($stats['total_spent'] ?: 0); ?></div>
                        <small>Total Spent</small>
                    </div>
                </div>
            </div>
            
            <!-- Quick Actions -->
            <div class="mt-4">
                <a href="index.php?page=orders" class="btn luxury-btn w-100 mb-3">
                    <i class="fas fa-receipt me-2"></i>My Orders
                </a>
                <a href="index.php?page=cart" class="btn btn-outline-rose-gold w-100 mb-3">
                    <i class="fas fa-shopping-cart me-2"></i>Cart (<?php echo $cart_count; ?>)
                </a>
                <a href="index.php?page=logout" class="btn btn-outline-danger w-100"
                   onclick="return confirm('Are you sure you want to logout?')">
                    <i class="fas fa-sign-out-alt me-2"></i>Logout
                </a>
            </div>
        </div>
        
        <!-- Account Security -->
        <div class="profile-section">
            <h5 class="mb-4"><i class="fas fa-shield-alt me-2"></i>Account Security</h5>
            
            <div class="mb-3">
                <small class="text-muted d-block mb-2">Account Created</small>
                <p class="mb-0"><?php echo date('F j, Y', strtotime($user['created_at'])); ?></p>
            </div>
            
            <div class="mb-3">
                <small class="text-muted d-block mb-2">Last Login</small>
                <p class="mb-0"><?php echo date('F j, Y, h:i A'); ?></p>
            </div>
            
            <button class="btn btn-outline-rose-gold w-100" data-bs-toggle="modal" data-bs-target="#changePasswordModal">
                <i class="fas fa-key me-2"></i>Change Password
            </button>
        </div>
    </div>
    
    <div class="col-md-8">
        <!-- Profile Edit Form -->
        <div class="profile-section">
            <h4 class="mb-4"><i class="fas fa-user-edit me-2"></i>Edit Profile</h4>
            
            <form method="POST" action="" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" class="form-control" name="full_name" 
                               value="<?php echo $user['full_name']; ?>" required>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" class="form-control" value="<?php echo $user['email']; ?>" readonly>
                        <small class="text-muted">Email cannot be changed</small>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Phone Number</label>
                        <input type="tel" class="form-control" name="phone" 
                               value="<?php echo $user['phone']; ?>" required>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">City</label>
                        <select class="form-select" name="city">
                            <option value="Mumbai" <?php echo ($user['city'] == 'Mumbai') ? 'selected' : ''; ?>>Mumbai</option>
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
                    <label class="form-label">Address</label>
                    <textarea class="form-control" name="address" rows="3" required><?php echo $user['address']; ?></textarea>
                </div>
                
                <div class="mb-4">
                    <label class="form-label">Profile Picture</label>
                    <input type="file" class="form-control" name="profile_image" accept="image/*">
                    <small class="text-muted">Max 2MB. JPG, PNG, GIF allowed.</small>
                </div>
                
                <div class="d-flex justify-content-between">
                    <button type="submit" class="btn luxury-btn">
                        <i class="fas fa-save me-2"></i>Update Profile
                    </button>
                    
                    <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteAccountModal">
                        <i class="fas fa-trash me-2"></i>Delete Account
                    </button>
                </div>
            </form>
        </div>
        
        <!-- Recent Orders -->
        <div class="profile-section mt-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="mb-0"><i class="fas fa-history me-2"></i>Recent Orders</h5>
                <a href="index.php?page=orders" class="text-rose-gold">View All</a>
            </div>
            
            <?php
            $recent_orders_sql = "SELECT * FROM orders 
                                 WHERE user_id = $user_id 
                                 ORDER BY created_at DESC 
                                 LIMIT 3";
            $recent_orders_result = mysqli_query($conn, $recent_orders_sql);
            
            if (mysqli_num_rows($recent_orders_result) > 0):
            ?>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Date</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($order = mysqli_fetch_assoc($recent_orders_result)): ?>
                        <tr>
                            <td><?php echo $order['order_number']; ?></td>
                            <td><?php echo date('d M', strtotime($order['created_at'])); ?></td>
                            <td>₹<?php echo number_format($order['total_amount'], 2); ?></td>
                            <td>
                                <span class="order-status status-<?php echo $order['status']; ?>">
                                    <?php echo ucfirst($order['status']); ?>
                                </span>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="text-center py-4">
                <i class="fas fa-box-open fa-2x text-muted mb-3"></i>
                <p class="text-muted mb-0">No orders yet</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Change Password Modal -->
<div class="modal fade" id="changePasswordModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content luxury-modal">
            <div class="modal-header">
                <h5 class="modal-title">Change Password</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="passwordForm">
                    <div class="mb-3">
                        <label class="form-label">Current Password</label>
                        <input type="password" class="form-control" name="current_password" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">New Password</label>
                        <input type="password" class="form-control" name="new_password" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Confirm New Password</label>
                        <input type="password" class="form-control" name="confirm_password" required>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-rose-gold" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" form="passwordForm" class="btn luxury-btn">Update Password</button>
            </div>
        </div>
    </div>
</div>

<!-- Delete Account Modal -->
<div class="modal fade" id="deleteAccountModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content luxury-modal">
            <div class="modal-header">
                <h5 class="modal-title text-danger">Delete Account</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="text-center">
                    <i class="fas fa-exclamation-triangle fa-3x text-danger mb-3"></i>
                    <h5 class="mb-3">Are you sure?</h5>
                    <p class="text-muted">
                        This action cannot be undone. All your data including orders, cart items, and profile information will be permanently deleted.
                    </p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-rose-gold" data-bs-dismiss="modal">Cancel</button>
                <form method="POST" action="delete_account.php" class="d-inline">
                    <input type="hidden" name="user_id" value="<?php echo $user_id; ?>">
                    <button type="submit" class="btn btn-danger">Delete Account</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Password form validation
document.getElementById('passwordForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const newPassword = formData.get('new_password');
    const confirmPassword = formData.get('confirm_password');
    
    if (newPassword !== confirmPassword) {
        alert('Passwords do not match!');
        return;
    }
    
    if (newPassword.length < 6) {
        alert('Password must be at least 6 characters long!');
        return;
    }
    
    // AJAX call to change password
    fetch('change_password.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Password changed successfully!');
            $('#changePasswordModal').modal('hide');
            this.reset();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        alert('An error occurred. Please try again.');
    });
});
</script>

<?php include 'includes/footer.php'; ?>