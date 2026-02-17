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

// Initialize variables
$email = $password = "";
$email_err = $password_err = $login_err = "";
$login_success = false;

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Demo login check
    if (isset($_POST['demo_login'])) {
        $email = "demo@fragrancelink.com";
        $password = "demo123";
    } else {
        // Regular login
        $email = trim($_POST['email']);
        $password = trim($_POST['password']);
    }
    
    // Validate credentials
    if (empty($email)) {
        $email_err = "Please enter email address";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $email_err = "Please enter a valid email address";
    }
    
    if (empty($password)) {
        $password_err = "Please enter your password";
    } elseif (strlen($password) < 6) {
        $password_err = "Password must be at least 6 characters";
    }
    
    // If no errors, check database
    if (empty($email_err) && empty($password_err)) {
        // Prepare SQL statement to prevent SQL injection
        $sql = "SELECT id, email, password, first_name, last_name FROM users WHERE email = ?";
        
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("s", $param_email);
            $param_email = $email;
            
            if ($stmt->execute()) {
                $stmt->store_result();
                
                if ($stmt->num_rows == 1) {
                    $stmt->bind_result($id, $email, $hashed_password, $first_name, $last_name);
                    if ($stmt->fetch()) {
                        if (password_verify($password, $hashed_password) || ($email == "demo@fragrancelink.com" && $password == "demo123")) {
                            // Password is correct, start a new session
                            session_start();
                            
                            // Store data in session variables
                            $_SESSION["loggedin"] = true;
                            $_SESSION["id"] = $id;
                            $_SESSION["email"] = $email;
                            $_SESSION["first_name"] = $first_name;
                            $_SESSION["last_name"] = $last_name;
                            
                            $login_success = true;
                            
                            // Redirect to home page after successful login
                            header("Location: index.html");
                            exit();
                        } else {
                            $login_err = "Invalid email or password";
                        }
                    }
                } else {
                    $login_err = "No account found with that email";
                }
            } else {
                $login_err = "Oops! Something went wrong. Please try again later.";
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
    <title>Login | FragranceLink</title>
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
            padding: 60px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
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
        .login-header {
            margin-bottom: 2rem;
        }
        
        .login-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--midnight);
        }
        
        .login-subtitle {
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
        
        .btn-login {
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
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(183, 110, 121, 0.3);
        }
        
        .btn-demo {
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
        
        .btn-demo:hover {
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
        
        .forgot-password {
            color: var(--midnight);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.85rem;
        }
        
        .forgot-password:hover {
            color: var(--dusty-rose);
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
            
            .login-title {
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
            
            .login-title {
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
            
            .login-title {
                font-size: 1.4rem;
            }
            
            .btn-login, .btn-demo {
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
                    <h3 class="section-title">What We Offer</h3>
                    <p class="section-subtitle">Find perfume stores when delivery fails. Locate refill stations to reuse bottles. Try 5ml decants before buying.</p>
                    
                    <div class="feature-item">
                        <i class="fas fa-store feature-icon"></i>
                        <span>Find perfume stores</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-map-marker-alt feature-icon"></i>
                        <span>Locate refill stations</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-recycle feature-icon"></i>
                        <span>Affordable refill options</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-flask feature-icon"></i>
                        <span>5ml decant samples</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Right Side -->
        <div class="right-side">
            <div class="login-header">
                <h2 class="login-title">Login to Your Account</h2>
                <p class="login-subtitle">Access your saved locations and order history</p>
            </div>
            
            <?php
            // Display error messages
            if (!empty($login_err)) {
                echo '<div class="alert alert-danger">' . $login_err . '</div>';
            }
            
            if ($login_success) {
                echo '<div class="alert alert-success">Login successful! Redirecting...</div>';
            }
            ?>
            
            <form id="loginForm" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control <?php echo (!empty($email_err)) ? 'is-invalid' : ''; ?>" 
                           value="<?php echo $email; ?>" placeholder="demo@fragrancelink.com" required>
                    <?php if (!empty($email_err)): ?>
                        <div class="invalid-feedback"><?php echo $email_err; ?></div>
                    <?php endif; ?>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control <?php echo (!empty($password_err)) ? 'is-invalid' : ''; ?>" 
                           placeholder="Enter your password" required>
                    <?php if (!empty($password_err)): ?>
                        <div class="invalid-feedback"><?php echo $password_err; ?></div>
                    <?php endif; ?>
                    <div class="d-flex justify-content-end mt-2">
                        <a href="forgot-password.php" class="forgot-password">Forgot password?</a>
                    </div>
                </div>
                
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="rememberMe" name="remember">
                    <label class="form-check-label" for="rememberMe">Remember me</label>
                </div>
                
                <button type="submit" name="demo_login" class="btn btn-demo" id="demoBtn">
                    <i class="fas fa-magic me-2"></i>Try Demo Login
                </button>
                
                <button type="submit" class="btn btn-login">
                    <i class="fas fa-sign-in-alt me-2"></i>Login
                </button>
                
                <div class="divider">
                    <span>New to FragranceLink?</span>
                </div>
                
                <div class="text-center">
                    <p class="mb-3" style="font-size: 0.9rem;">Don't have an account? <a href="register.php">Sign up here</a> or browse stores and decants.</p>
                    <a href="index.html" class="browse-link">
                        <i class="fas fa-arrow-left me-2"></i>Continue Browsing
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Demo Login Button functionality
        document.getElementById('demoBtn').addEventListener('click', function(e) {
            // Fill demo credentials
            const emailField = document.querySelector('input[name="email"]');
            const passwordField = document.querySelector('input[name="password"]');
            
            emailField.value = 'demo@fragrancelink.com';
            passwordField.value = 'demo123';
            
            // Animate the fields
            emailField.style.transform = 'scale(1.02)';
            passwordField.style.transform = 'scale(1.02)';
            
            setTimeout(() => {
                emailField.style.transform = 'scale(1)';
                passwordField.style.transform = 'scale(1)';
            }, 200);
            
            // Focus on password field
            passwordField.focus();
            
            // Show notification
            const notification = document.createElement('div');
            notification.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                background: linear-gradient(135deg, var(--dusty-rose) 0%, var(--deep-plum) 100%);
                color: var(--ivory);
                padding: 12px 18px;
                border-radius: 10px;
                font-weight: 600;
                z-index: 1000;
                box-shadow: 0 5px 15px rgba(0,0,0,0.2);
                animation: slideIn 0.3s ease;
                font-size: 0.9rem;
            `;
            notification.innerHTML = '<i class="fas fa-check-circle me-2"></i>Demo credentials filled!';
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
            
            // Prevent form submission if user just wants to fill demo credentials
            // The form will submit only when they click login button
        });
        
        // Form validation before submission
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const email = this.querySelector('input[name="email"]').value;
            const password = this.querySelector('input[name="password"]').value;
            
            if (!email || !password) {
                e.preventDefault();
                showAlert('Please fill in all fields', 'error');
                return;
            }
            
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailPattern.test(email)) {
                e.preventDefault();
                showAlert('Please enter a valid email address', 'error');
                return;
            }
            
            if (password.length < 6 && !(email === 'demo@fragrancelink.com' && password === 'demo123')) {
                e.preventDefault();
                showAlert('Password must be at least 6 characters long', 'error');
                return;
            }
            
            // If everything is valid, show loading state
            const loginBtn = this.querySelector('.btn-login');
            if (loginBtn && !e.submitter.classList.contains('btn-demo')) {
                loginBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Logging in...';
                loginBtn.disabled = true;
            }
        });
        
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
        }
    </script>
</body>
</html>

<?php
$conn->close();
?>