<?php 
include 'includes/header.php';

// Redirect if already logged in
if (isLoggedIn()) {
    redirect("index.php?page=profile");
}

// Handle registration
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = sanitize($_POST['username']);
    $email = sanitize($_POST['email']);
    $password = sanitize($_POST['password']);
    $confirm_password = sanitize($_POST['confirm_password']);
    $full_name = sanitize($_POST['full_name']);
    $phone = sanitize($_POST['phone']);
    
    // Validation
    $errors = [];
    
    // Check if email exists
    $check_email = "SELECT id FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $check_email);
    if (mysqli_num_rows($result) > 0) {
        $errors[] = "Email already registered";
    }
    
    // Check if username exists
    $check_username = "SELECT id FROM users WHERE username = '$username'";
    $result = mysqli_query($conn, $check_username);
    if (mysqli_num_rows($result) > 0) {
        $errors[] = "Username already taken";
    }
    
    // Password validation
    if (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters";
    }
    
    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match";
    }
    
    // Email validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }
    
    if (empty($errors)) {
        // Hash password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        // Insert user
        $sql = "INSERT INTO users (username, email, password, full_name, phone, created_at) 
                VALUES ('$username', '$email', '$hashed_password', '$full_name', '$phone', NOW())";
        
        if (mysqli_query($conn, $sql)) {
            $user_id = mysqli_insert_id($conn);
            
            // Auto login after registration
            $_SESSION['user_id'] = $user_id;
            $_SESSION['username'] = $username;
            $_SESSION['email'] = $email;
            $_SESSION['full_name'] = $full_name;
            $_SESSION['is_admin'] = false;
            $_SESSION['profile_image'] = 'default.jpg';
            
            $_SESSION['success'] = "Registration successful! Welcome to FragranceLink.";
            redirect("index.php?page=profile");
        } else {
            $_SESSION['error'] = "Registration failed. Please try again.";
        }
    } else {
        $_SESSION['error'] = implode("<br>", $errors);
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="luxury-form">
            <h2 class="text-center mb-4">Join <span class="text-rose-gold">FragranceLink</span></h2>
            <p class="text-center text-muted mb-5">Create your account to access premium features</p>
            
            <?php if(isset($_SESSION['error'])): ?>
            <div class="alert alert-danger" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
            </div>
            <?php endif; ?>
            
            <form method="POST" action="" id="registerForm">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Full Name *</label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-end-0">
                                <i class="fas fa-user text-rose-gold"></i>
                            </span>
                            <input type="text" class="form-control border-start-0" name="full_name" 
                                   placeholder="John Doe" required>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Username *</label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-end-0">
                                <i class="fas fa-at text-rose-gold"></i>
                            </span>
                            <input type="text" class="form-control border-start-0" name="username" 
                                   placeholder="johndoe" required>
                        </div>
                        <small class="text-muted">This will be your unique identifier</small>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email Address *</label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-end-0">
                                <i class="fas fa-envelope text-rose-gold"></i>
                            </span>
                            <input type="email" class="form-control border-start-0" name="email" 
                                   placeholder="your@email.com" required>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Phone Number *</label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-end-0">
                                <i class="fas fa-phone text-rose-gold"></i>
                            </span>
                            <input type="tel" class="form-control border-start-0" name="phone" 
                                   placeholder="9876543210" required pattern="[0-9]{10}">
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Password *</label>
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
                        <small class="text-muted">Minimum 6 characters</small>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Confirm Password *</label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-end-0">
                                <i class="fas fa-lock text-rose-gold"></i>
                            </span>
                            <input type="password" class="form-control border-start-0" name="confirm_password" 
                                   placeholder="••••••••" required id="confirmPasswordInput">
                            <button class="btn btn-outline-rose-gold border-start-0" type="button" 
                                    id="toggleConfirmPassword">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <div class="mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="terms" required>
                        <label class="form-check-label" for="terms">
                            I agree to the <a href="#" class="text-rose-gold">Terms & Conditions</a> and 
                            <a href="#" class="text-rose-gold">Privacy Policy</a>
                        </label>
                    </div>
                    
                    <div class="form-check mt-2">
                        <input class="form-check-input" type="checkbox" id="newsletter" name="newsletter" checked>
                        <label class="form-check-label" for="newsletter">
                            Subscribe to our newsletter for exclusive offers
                        </label>
                    </div>
                </div>
                
                <button type="submit" class="btn luxury-btn w-100 btn-lg mb-4">
                    <i class="fas fa-user-plus me-2"></i>Create Account
                </button>
                
                <div class="text-center">
                    <p class="mb-0">
                        Already have an account? 
                        <a href="index.php?page=login" class="text-rose-gold">Sign In</a>
                    </p>
                </div>
            </form>
        </div>
        
        <!-- Registration Benefits -->
        <div class="row mt-4">
            <div class="col-md-4 mb-3">
                <div class="text-center p-3 border rounded">
                    <i class="fas fa-gift fa-2x text-rose-gold mb-3"></i>
                    <h6>Welcome Bonus</h6>
                    <p class="small text-muted mb-0">Get 10% off on your first order</p>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="text-center p-3 border rounded">
                    <i class="fas fa-shipping-fast fa-2x text-rose-gold mb-3"></i>
                    <h6>Free Shipping</h6>
                    <p class="small text-muted mb-0">Free delivery on orders above ₹999</p>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="text-center p-3 border rounded">
                    <i class="fas fa-star fa-2x text-rose-gold mb-3"></i>
                    <h6>Loyalty Rewards</h6>
                    <p class="small text-muted mb-0">Earn points on every purchase</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Toggle password visibility
function togglePassword(inputId, buttonId) {
    const button = document.getElementById(buttonId);
    const input = document.getElementById(inputId);
    const icon = button.querySelector('i');
    
    button.addEventListener('click', function() {
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    });
}

togglePassword('passwordInput', 'togglePassword');
togglePassword('confirmPasswordInput', 'toggleConfirmPassword');

// Password strength checker
const passwordInput = document.getElementById('passwordInput');
const strengthBar = document.createElement('div');
strengthBar.className = 'password-strength mt-2';
passwordInput.parentNode.appendChild(strengthBar);

passwordInput.addEventListener('input', function() {
    const password = this.value;
    let strength = 0;
    let message = '';
    let color = '';
    
    if (password.length >= 6) strength++;
    if (password.match(/[a-z]/) && password.match(/[A-Z]/)) strength++;
    if (password.match(/\d/)) strength++;
    if (password.match(/[^a-zA-Z\d]/)) strength++;
    
    switch(strength) {
        case 0:
            message = 'Very Weak';
            color = '#dc3545';
            break;
        case 1:
            message = 'Weak';
            color = '#ff6b6b';
            break;
        case 2:
            message = 'Fair';
            color = '#ffc107';
            break;
        case 3:
            message = 'Good';
            color = '#28a745';
            break;
        case 4:
            message = 'Strong';
            color = '#20c997';
            break;
    }
    
    strengthBar.innerHTML = `
        <div class="d-flex justify-content-between align-items-center">
            <small>Password Strength: <strong style="color: ${color}">${message}</strong></small>
            <div class="d-flex">
                ${[1,2,3,4].map(i => `
                    <div style="width: 15px; height: 3px; background: ${i <= strength ? color : '#6c757d'}; margin-left: 2px;"></div>
                `).join('')}
            </div>
        </div>
    `;
});

// Form validation
document.getElementById('registerForm').addEventListener('submit', function(e) {
    const password = document.querySelector('[name="password"]').value;
    const confirmPassword = document.querySelector('[name="confirm_password"]').value;
    const terms = document.getElementById('terms');
    
    if (!terms.checked) {
        e.preventDefault();
        alert('Please accept the Terms & Conditions');
        return false;
    }
    
    if (password !== confirmPassword) {
        e.preventDefault();
        alert('Passwords do not match!');
        return false;
    }
    
    if (password.length < 6) {
        e.preventDefault();
        alert('Password must be at least 6 characters long!');
        return false;
    }
});
</script>

<?php include 'includes/footer.php'; ?>