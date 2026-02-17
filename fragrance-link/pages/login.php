<?php 
include 'includes/header.php';

// Redirect if already logged in
if (isLoggedIn()) {
    redirect("index.php?page=profile");
}

// Handle login
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = sanitize($_POST['email']);
    $password = sanitize($_POST['password']);
    
    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $sql);
    
    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        
        if (password_verify($password, $user['password'])) {
            // Set session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['is_admin'] = $user['is_admin'];
            $_SESSION['profile_image'] = $user['profile_image'];
            
            // Update last login (you can add this field to users table)
            $update_sql = "UPDATE users SET last_login = NOW() WHERE id = {$user['id']}";
            mysqli_query($conn, $update_sql);
            
            // Redirect based on role
            if ($user['is_admin']) {
                redirect("admin/dashboard.php");
            } else {
                $_SESSION['success'] = "Welcome back, " . $user['full_name'] . "!";
                redirect("index.php?page=profile");
            }
        } else {
            $_SESSION['error'] = "Invalid password";
        }
    } else {
        $_SESSION['error'] = "No account found with this email";
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="luxury-form">
            <h2 class="text-center mb-4">Welcome <span class="text-rose-gold">Back</span></h2>
            <p class="text-center text-muted mb-5">Sign in to your FragranceLink account</p>
            
            <?php if(isset($_SESSION['error'])): ?>
            <div class="alert alert-danger" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i><?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
            </div>
            <?php endif; ?>
            
            <?php if(isset($_SESSION['success'])): ?>
            <div class="alert alert-success" role="alert">
                <i class="fas fa-check-circle me-2"></i><?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
            </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="mb-4">
                    <label class="form-label">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-end-0">
                            <i class="fas fa-envelope text-rose-gold"></i>
                        </span>
                        <input type="email" class="form-control border-start-0" name="email" 
                               placeholder="your@email.com" required>
                    </div>
                </div>
                
                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-end-0">
                            <i class="fas fa-lock text-rose-gold"></i>
                        </span>
                        <input type="password" class="form-control border-start-0" name="password" 
                               placeholder="••••••••" required id="passwordInput">
                        <button class="btn btn-outline-rose-gold border-start-0" type="button" 
                                id="togglePassword">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <div class="text-end mt-2">
                        <a href="index.php?page=forgot-password" class="text-rose-gold small">
                            Forgot Password?
                        </a>
                    </div>
                </div>
                
                <div class="mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="rememberMe" name="remember">
                        <label class="form-check-label" for="rememberMe">
                            Remember me for 30 days
                        </label>
                    </div>
                </div>
                
                <button type="submit" class="btn luxury-btn w-100 btn-lg mb-4">
                    <i class="fas fa-sign-in-alt me-2"></i>Sign In
                </button>
                
                <div class="text-center mb-4">
                    <small class="text-muted">Or continue with</small>
                </div>
                
                <div class="row mb-4">
                    <div class="col-6">
                        <button type="button" class="btn btn-outline-rose-gold w-100">
                            <i class="fab fa-google me-2"></i>Google
                        </button>
                    </div>
                    <div class="col-6">
                        <button type="button" class="btn btn-outline-rose-gold w-100">
                            <i class="fab fa-facebook-f me-2"></i>Facebook
                        </button>
                    </div>
                </div>
                
                <div class="text-center">
                    <p class="mb-0">
                        Don't have an account? 
                        <a href="index.php?page=register" class="text-rose-gold">Create Account</a>
                    </p>
                </div>
            </form>
        </div>
        
        <!-- Benefits of Account -->
        <div class="luxury-form mt-4">
            <h5 class="text-center mb-3">Benefits of Having an Account</h5>
            <div class="row">
                <div class="col-6 mb-3">
                    <div class="text-center">
                        <i class="fas fa-shopping-cart text-rose-gold mb-2"></i>
                        <small class="d-block">Track Orders</small>
                    </div>
                </div>
                <div class="col-6 mb-3">
                    <div class="text-center">
                        <i class="fas fa-heart text-rose-gold mb-2"></i>
                        <small class="d-block">Wishlist</small>
                    </div>
                </div>
                <div class="col-6 mb-3">
                    <div class="text-center">
                        <i class="fas fa-tags text-rose-gold mb-2"></i>
                        <small class="d-block">Exclusive Offers</small>
                    </div>
                </div>
                <div class="col-6 mb-3">
                    <div class="text-center">
                        <i class="fas fa-history text-rose-gold mb-2"></i>
                        <small class="d-block">Order History</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Toggle password visibility
document.getElementById('togglePassword').addEventListener('click', function() {
    const passwordInput = document.getElementById('passwordInput');
    const icon = this.querySelector('i');
    
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        passwordInput.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
});

// Form validation
document.querySelector('form').addEventListener('submit', function(e) {
    const email = this.querySelector('[name="email"]').value;
    const password = this.querySelector('[name="password"]').value;
    
    if (!email || !password) {
        e.preventDefault();
        alert('Please fill in all fields');
        return false;
    }
    
    // Simple email validation
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        e.preventDefault();
        alert('Please enter a valid email address');
        return false;
    }
});
</script>

<?php include 'includes/footer.php'; ?>