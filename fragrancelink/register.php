<?php
// Start session at the VERY BEGINNING
session_start();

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

// Initialize variables
$first_name = $last_name = $email = $password = $confirm_password = "";
$first_name_err = $last_name_err = $email_err = $password_err = $confirm_password_err = "";
$registration_success = false;

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate first name
    if (empty(trim($_POST["first_name"]))) {
        $first_name_err = "Please enter your first name";
    } else {
        $first_name = trim($_POST["first_name"]);
    }
    
    // Validate last name
    if (empty(trim($_POST["last_name"]))) {
        $last_name_err = "Please enter your last name";
    } else {
        $last_name = trim($_POST["last_name"]);
    }
    
    // Validate email
    if (empty(trim($_POST["email"]))) {
        $email_err = "Please enter your email address";
    } else {
        $email = trim($_POST["email"]);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $email_err = "Please enter a valid email address";
        } else {
            // Check if email already exists
            $sql = "SELECT id FROM users WHERE email = ?";
            if ($stmt = $conn->prepare($sql)) {
                $stmt->bind_param("s", $param_email);
                $param_email = $email;
                if ($stmt->execute()) {
                    $stmt->store_result();
                    if ($stmt->num_rows > 0) {
                        $email_err = "This email is already registered";
                    }
                }
                $stmt->close();
            }
        }
    }
    
    // Validate password
    if (empty(trim($_POST["password"]))) {
        $password_err = "Please enter a password";
    } elseif (strlen(trim($_POST["password"])) < 6) {
        $password_err = "Password must have at least 6 characters";
    } else {
        $password = trim($_POST["password"]);
    }
    
    // Validate confirm password
    if (empty(trim($_POST["confirm_password"]))) {
        $confirm_password_err = "Please confirm password";
    } else {
        $confirm_password = trim($_POST["confirm_password"]);
        if (empty($password_err) && ($password != $confirm_password)) {
            $confirm_password_err = "Passwords do not match";
        }
    }
    
    // Check for errors before inserting
    if (empty($first_name_err) && empty($last_name_err) && empty($email_err) && 
        empty($password_err) && empty($confirm_password_err)) {
        
        // Insert without phone and gender first
        $sql = "INSERT INTO users (first_name, last_name, email, password) VALUES (?, ?, ?, ?)";
        
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("ssss", $param_first_name, $param_last_name, $param_email, $param_password);
            
            $param_first_name = $first_name;
            $param_last_name = $last_name;
            $param_email = $email;
            $param_password = password_hash($password, PASSWORD_DEFAULT);
            
            if ($stmt->execute()) {
                $_SESSION["registration_success"] = true;
                header("Location: login.php");
                exit();
            } else {
                echo "<div class='alert alert-danger'>Registration failed. Please try again.</div>";
            }
            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | FragranceLink</title>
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
            --success: #28a745;
            --error: #dc3545;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        html, body {
            height: 100%;
            overflow: hidden;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            height: 100vh;
            display: flex;
            align-items: center;
            background: linear-gradient(135deg, var(--midnight) 0%, var(--deep-plum) 100%);
        }
        
        /* Main Container - Split Layout */
        .main-container {
            display: flex;
            height: 100vh;
            width: 100%;
            overflow: hidden;
        }
        
        /* Left Side */
        .left-side {
            flex: 1;
            background: linear-gradient(135deg, var(--midnight) 0%, var(--deep-plum) 100%);
            color: var(--ivory);
            padding: 60px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            overflow-y: auto;
            max-height: 100vh;
        }
        
        .left-side::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 100px;
            height: 100%;
            background: linear-gradient(to right, transparent, rgba(0,0,0,0.7));
            z-index: 1;
        }
        
      /* Right Side */
.right-side {
    flex: 1;
    background-color: var(--ivory);
    color: var(--charcoal);
    padding: 40px; /* Reduced padding */
    display: flex;
    flex-direction: column;
    justify-content: flex-start; /* Changed from center to flex-start */
    overflow-y: auto;
    max-height: 100vh;
}
        
        .brand-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.8rem;
            font-weight: 700;
            margin-bottom: 1.2rem;
            line-height: 1.2;
        }
        
        .brand-title span {
            color: var(--dusty-rose);
        }
        
        .tagline {
            font-size: 1.2rem;
            margin-bottom: 2.5rem;
            color: rgba(248, 245, 240, 0.8);
            font-weight: 300;
            max-width: 500px;
        }
        
        .features-container {
            margin-top: 1.5rem;
        }
        
        .feature-item {
            display: flex;
            align-items: center;
            margin-bottom: 1.2rem;
            font-size: 1rem;
        }
        
        .feature-icon {
            color: var(--dusty-rose);
            font-size: 1.3rem;
            margin-right: 15px;
            min-width: 30px;
        }
        
        .section-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.6rem;
            margin-bottom: 1.2rem;
            color: var(--ivory);
        }
        
        .section-subtitle {
            color: rgba(248, 245, 240, 0.7);
            margin-bottom: 1.5rem;
            line-height: 1.6;
            max-width: 500px;
            font-size: 0.95rem;
        }
        
        /* Right Side Styling */
        .register-header {
            margin-bottom: 2rem;
        }
        
        .register-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--midnight);
        }
        
        .register-subtitle {
            color: var(--slate);
            font-size: 1rem;
        }
        
        .form-label {
            font-weight: 600;
            color: var(--midnight);
            margin-bottom: 8px;
            font-size: 0.9rem;
        }
        
        .form-control {
            border: 2px solid rgba(183, 110, 121, 0.3);
            padding: 12px 14px;
            border-radius: 10px;
            margin-bottom: 15px;
            transition: all 0.3s;
            font-size: 0.95rem;
            background-color: white;
        }
        
        .form-control:focus {
            border-color: var(--dusty-rose);
            box-shadow: 0 0 0 0.25rem rgba(183, 110, 121, 0.25);
        }
        
        .btn-register {
            background: linear-gradient(135deg, var(--dusty-rose) 0%, var(--deep-plum) 100%);
            color: var(--ivory);
            padding: 12px;
            border-radius: 10px;
            font-weight: 600;
            width: 100%;
            border: none;
            transition: all 0.3s;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 0.95rem;
            margin-top: 10px;
        }
        
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(183, 110, 121, 0.3);
        }
        
        .btn-login {
            background: transparent;
            color: var(--midnight);
            padding: 12px;
            border-radius: 10px;
            font-weight: 600;
            width: 100%;
            border: 2px solid var(--midnight);
            transition: all 0.3s;
            margin-bottom: 12px;
        }
        
        .btn-login:hover {
            background: linear-gradient(135deg, var(--dusty-rose) 0%, var(--deep-plum) 100%);
            color: var(--ivory);
            border-color: var(--dusty-rose);
            transform: translateY(-2px);
        }
        
        .form-check-input:checked {
            background-color: var(--midnight);
            border-color: var(--midnight);
        }
        
        .form-check-input:focus {
            border-color: var(--dusty-rose);
            box-shadow: 0 0 0 0.25rem rgba(183, 110, 121, 0.25);
        }
        
        .divider {
            display: flex;
            align-items: center;
            margin: 25px 0;
            color: #888;
        }
        
        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #ddd;
        }
        
        .divider span {
            padding: 0 15px;
            font-size: 0.9rem;
        }
        
        .browse-link {
            display: inline-flex;
            align-items: center;
            color: var(--midnight);
            text-decoration: none;
            font-weight: 600;
            padding: 8px 18px;
            border: 2px solid var(--midnight);
            border-radius: 10px;
            transition: all 0.3s;
            margin-top: 10px;
            font-size: 0.9rem;
        }
        
        .browse-link:hover {
            background: linear-gradient(135deg, var(--dusty-rose) 0%, var(--deep-plum) 100%);
            color: var(--ivory);
            transform: translateY(-2px);
        }
        
        /* Password strength meter */
        .password-strength {
            height: 5px;
            background: #eee;
            border-radius: 3px;
            margin-top: 5px;
            overflow: hidden;
        }
        
        .strength-meter {
            height: 100%;
            width: 0;
            border-radius: 3px;
            transition: all 0.3s;
        }
        
        .strength-weak {
            background: #ff4444;
            width: 33%;
        }
        
        .strength-medium {
            background: #ffbb33;
            width: 66%;
        }
        
        .strength-strong {
            background: #00C851;
            width: 100%;
        }
        
        .strength-text {
            font-size: 0.8rem;
            margin-top: 3px;
            text-align: right;
        }
        
        /* Alert Messages */
        .alert {
            border-radius: 10px;
            border: none;
            padding: 12px 15px;
            margin-bottom: 20px;
        }
        
        .alert-success {
            background: linear-gradient(135deg, var(--dusty-rose) 0%, var(--deep-plum) 100%);
            color: white;
        }
        
        .alert-danger {
            background: var(--error);
            color: white;
        }
        
        .invalid-feedback {
            color: var(--error);
            font-size: 0.85rem;
            margin-top: -10px;
            margin-bottom: 10px;
        }
        
        /* Scrollbar styling */
        .left-side::-webkit-scrollbar,
        .right-side::-webkit-scrollbar {
            width: 6px;
        }
        
        .left-side::-webkit-scrollbar-track,
        .right-side::-webkit-scrollbar-track {
            background: rgba(0,0,0,0.1);
        }
        
        .left-side::-webkit-scrollbar-thumb,
        .right-side::-webkit-scrollbar-thumb {
            background: rgba(183, 110, 121, 0.5);
            border-radius: 3px;
        }
        
        /* Responsive Design */
        @media (max-width: 1200px) {
            .left-side, .right-side {
                padding: 50px 30px;
            }
            
            .brand-title {
                font-size: 2.5rem;
            }
            
            .register-title {
                font-size: 1.8rem;
            }
        }
        
        @media (max-width: 992px) {
            .main-container {
                flex-direction: column;
                height: auto;
                overflow-y: auto;
            }
            
            .left-side, .right-side {
                padding: 40px 30px;
                min-height: 50vh;
                max-height: none;
            }
            
            .left-side::before {
                width: 100%;
                height: 100px;
                background: linear-gradient(to bottom, transparent, rgba(0,0,0,0.7));
                bottom: 0;
                top: auto;
                right: 0;
            }
            
            .brand-title {
                font-size: 2.2rem;
            }
        }
        
        @media (max-width: 768px) {
            .left-side, .right-side {
                padding: 35px 20px;
            }
            
            .brand-title {
                font-size: 2rem;
            }
            
            .register-title {
                font-size: 1.6rem;
            }
            
            .tagline {
                font-size: 1.1rem;
            }
        }
        
        @media (max-width: 576px) {
            .left-side, .right-side {
                padding: 30px 15px;
            }
            
            .brand-title {
                font-size: 1.8rem;
            }
            
            .register-title {
                font-size: 1.4rem;
            }
            
            .btn-register, .btn-login {
                padding: 10px;
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>
    <div class="main-container">
        <!-- Left Side -->
        <div class="left-side">
            <div class="content-wrapper">
                <h1 class="brand-title">Fragrance<span>Link</span></h1>
                <p class="tagline">Find perfume stores and refill stations across Mumbai. Try 5ml decants before buying.</p>
                
                <div class="features-container">
                    <h3 class="section-title">Why Join Us?</h3>
                    <p class="section-subtitle">Create an account to save your favorite stores, track orders, and get personalized recommendations.</p>
                    
                    <div class="feature-item">
                        <i class="fas fa-heart feature-icon"></i>
                        <span>Save favorite stores and perfumes</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-history feature-icon"></i>
                        <span>Track your order history</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-bell feature-icon"></i>
                        <span>Get personalized recommendations</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-tag feature-icon"></i>
                        <span>Exclusive member discounts</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Right Side -->
        <div class="right-side">
            <div class="register-header">
                <h2 class="register-title">Create Your Account</h2>
                <p class="register-subtitle">Join FragranceLink to unlock all features</p>
            </div>
            
            <?php
            // Display success message from session
            if (isset($_SESSION['registration_success'])) {
                echo '<div class="alert alert-success">Registration successful! You can now login.</div>';
                unset($_SESSION['registration_success']);
            }
            
            // Display error messages
            if (!empty($email_err) || !empty($password_err) || !empty($confirm_password_err)) {
                echo '<div class="alert alert-danger">Please fix the errors below</div>';
            }
            ?>
            
            <form id="registerForm" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">First Name *</label>
                            <input type="text" name="first_name" class="form-control <?php echo (!empty($first_name_err)) ? 'is-invalid' : ''; ?>" 
                                   value="<?php echo $first_name; ?>" placeholder="Enter your first name" required>
                            <?php if (!empty($first_name_err)): ?>
                                <div class="invalid-feedback"><?php echo $first_name_err; ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Last Name *</label>
                            <input type="text" name="last_name" class="form-control <?php echo (!empty($last_name_err)) ? 'is-invalid' : ''; ?>" 
                                   value="<?php echo $last_name; ?>" placeholder="Enter your last name" required>
                            <?php if (!empty($last_name_err)): ?>
                                <div class="invalid-feedback"><?php echo $last_name_err; ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Email Address *</label>
                    <input type="email" name="email" class="form-control <?php echo (!empty($email_err)) ? 'is-invalid' : ''; ?>" 
                           value="<?php echo $email; ?>" placeholder="your@email.com" required>
                    <?php if (!empty($email_err)): ?>
                        <div class="invalid-feedback"><?php echo $email_err; ?></div>
                    <?php endif; ?>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Password *</label>
                            <input type="password" name="password" id="password" class="form-control <?php echo (!empty($password_err)) ? 'is-invalid' : ''; ?>" 
                                   placeholder="At least 6 characters" required>
                            <div class="password-strength">
                                <div class="strength-meter" id="strengthMeter"></div>
                            </div>
                            <div class="strength-text" id="strengthText"></div>
                            <?php if (!empty($password_err)): ?>
                                <div class="invalid-feedback"><?php echo $password_err; ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Confirm Password *</label>
                            <input type="password" name="confirm_password" class="form-control <?php echo (!empty($confirm_password_err)) ? 'is-invalid' : ''; ?>" 
                                   placeholder="Re-enter your password" required>
                            <?php if (!empty($confirm_password_err)): ?>
                                <div class="invalid-feedback"><?php echo $confirm_password_err; ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="terms" name="terms" required>
                    <label class="form-check-label" for="terms">
                        I agree to the <a href="#" class="text-decoration-none" style="color: var(--dusty-rose);">Terms & Conditions</a> and <a href="#" class="text-decoration-none" style="color: var(--dusty-rose);">Privacy Policy</a> *
                    </label>
                </div>
                
                <button type="submit" class="btn btn-register">
                    <i class="fas fa-user-plus me-2"></i>Create Account
                </button>
                
                <div class="divider">
                    <span>Already have an account?</span>
                </div>
                
                <div class="text-center">
                    <a href="login.php" class="btn btn-login">
                        <i class="fas fa-sign-in-alt me-2"></i>Login to Existing Account
                    </a>
                    <p class="mb-3 mt-3" style="font-size: 0.9rem;">Or continue browsing without an account</p>
                    <a href="index.html" class="browse-link">
                        <i class="fas fa-arrow-left me-2"></i>Continue Browsing
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Password strength checker
        const passwordInput = document.getElementById('password');
        const strengthMeter = document.getElementById('strengthMeter');
        const strengthText = document.getElementById('strengthText');
        
        passwordInput.addEventListener('input', function() {
            const password = this.value;
            let strength = 0;
            let text = '';
            
            if (password.length === 0) {
                strength = 0;
                text = '';
                strengthMeter.className = 'strength-meter';
                strengthText.textContent = '';
                return;
            } else if (password.length < 6) {
                strength = 1;
                text = 'Too short';
            } else {
                // Check for lowercase, uppercase, numbers, and special characters
                const hasLower = /[a-z]/.test(password);
                const hasUpper = /[A-Z]/.test(password);
                const hasNumbers = /\d/.test(password);
                const hasSpecial = /[!@#$%^&*(),.?":{}|<>]/.test(password);
                
                let criteriaMet = 0;
                if (hasLower) criteriaMet++;
                if (hasUpper) criteriaMet++;
                if (hasNumbers) criteriaMet++;
                if (hasSpecial) criteriaMet++;
                
                if (criteriaMet === 1) {
                    strength = 2;
                    text = 'Weak';
                } else if (criteriaMet === 2) {
                    strength = 3;
                    text = 'Fair';
                } else if (criteriaMet === 3) {
                    strength = 4;
                    text = 'Good';
                } else if (criteriaMet === 4) {
                    strength = 5;
                    text = 'Strong';
                }
            }
            
            // Update strength meter
            strengthMeter.className = 'strength-meter';
            if (strength <= 2) {
                strengthMeter.classList.add('strength-weak');
                strengthText.style.color = '#ff4444';
            } else if (strength === 3) {
                strengthMeter.classList.add('strength-medium');
                strengthText.style.color = '#ffbb33';
            } else if (strength >= 4) {
                strengthMeter.classList.add('strength-strong');
                strengthText.style.color = '#00C851';
            }
            
            strengthText.textContent = text;
        });
        
        // Form validation
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const confirmPassword = document.querySelector('input[name="confirm_password"]').value;
            const terms = document.getElementById('terms').checked;
            
            // Check password match
            if (password !== confirmPassword) {
                e.preventDefault();
                showAlert('Passwords do not match', 'error');
                const confirmField = document.querySelector('input[name="confirm_password"]');
                confirmField.classList.add('is-invalid');
                return;
            }
            
            // Check password length
            if (password.length < 6) {
                e.preventDefault();
                showAlert('Password must be at least 6 characters long', 'error');
                return;
            }
            
            // Check terms agreement
            if (!terms) {
                e.preventDefault();
                showAlert('Please agree to the Terms & Conditions', 'error');
                return;
            }
            
            // Show loading state
            const registerBtn = this.querySelector('.btn-register');
            registerBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Creating Account...';
            registerBtn.disabled = true;
        });
        
        // Show alert function
        function showAlert(message, type) {
            const alertDiv = document.createElement('div');
            const bgColor = type === 'error' ? 'var(--error)' : 'linear-gradient(135deg, var(--dusty-rose) 0%, var(--deep-plum) 100%)';
            
            alertDiv.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                background: ${bgColor};
                color: white;
                padding: 12px 18px;
                border-radius: 10px;
                font-weight: 600;
                z-index: 1000;
                box-shadow: 0 5px 15px rgba(0,0,0,0.2);
                animation: slideIn 0.3s ease;
                max-width: 350px;
                font-size: 0.9rem;
            `;
            alertDiv.innerHTML = `
                <i class="fas ${type === 'error' ? 'fa-exclamation-circle' : 'fa-check-circle'} me-2"></i>
                ${message}
            `;
            
            document.body.appendChild(alertDiv);
            
            setTimeout(() => {
                alertDiv.style.animation = 'slideOut 0.3s ease';
                setTimeout(() => alertDiv.remove(), 300);
            }, 3000);
            
            // Add CSS animations if not already present
            if (!document.querySelector('#alertAnimations')) {
                const style = document.createElement('style');
                style.id = 'alertAnimations';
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
            }
        }
        
        // Real-time password match checking
        const confirmPasswordInput = document.querySelector('input[name="confirm_password"]');
        confirmPasswordInput.addEventListener('input', function() {
            const password = document.getElementById('password').value;
            const confirmPassword = this.value;
            
            if (confirmPassword.length > 0 && password !== confirmPassword) {
                this.classList.add('is-invalid');
            } else {
                this.classList.remove('is-invalid');
            }
        });
    </script>
</body>
</html>

<?php
$conn->close();
// Remove any other session_start() calls if they exist
?>