<?php
/**
 * EduSolve AI - Signup Page
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/auth.php';

// Check if user is logged in
if (isLoggedIn()) {
    redirect(APP_URL . '/public/dashboard.php');
}

$pageTitle = 'Sign Up - EduSolve AI';
$error = '';
$success = '';

// Get plan from URL if specified
$selectedPlan = $_GET['plan'] ?? 'basic';
if (!in_array($selectedPlan, ['basic', 'pro'])) {
    $selectedPlan = 'basic';
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate CSRF token
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        $error = 'Invalid security token. Please try again.';
    } else {
        $name = sanitizeInput($_POST['name'] ?? '');
        $email = sanitizeInput($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        
        // Validate passwords match
        if ($password !== $confirmPassword) {
            $error = 'Passwords do not match.';
        } else {
            $result = registerUser($name, $email, $password);
            
            if ($result['success']) {
                // Auto-login after registration
                $loginResult = loginUser($email, $password);
                if ($loginResult['success']) {
                    $success = 'Registration successful! Redirecting...';
                    redirect(APP_URL . '/public/dashboard.php');
                } else {
                    $success = 'Registration successful! Please login.';
                    redirect(APP_URL . '/public/login.php');
                }
            } else {
                $error = $result['message'];
            }
        }
    }
}

// Get flash message
$flash = getFlashMessage();
if ($flash) {
    if ($flash['type'] === 'success') {
        $success = $flash['message'];
    } else {
        $error = $flash['message'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <link rel="stylesheet" href="<?php echo APP_URL; ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?php echo APP_URL; ?>/assets/css/animations.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="auth-page">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <a href="<?php echo APP_URL; ?>/public/index.php" class="auth-logo">
                    <i class="fas fa-graduation-cap"></i>
                    <span>EduSolve AI</span>
                </a>
                <h1>Create Account</h1>
                <p>Start your learning journey today</p>
            </div>
            
            <?php if ($error): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <?php echo htmlspecialchars($error); ?>
            </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <?php echo htmlspecialchars($success); ?>
            </div>
            <?php endif; ?>
            
            <form method="POST" action="" class="auth-form" id="signupForm">
                <?php echo csrfTokenField(); ?>
                
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <div class="input-wrapper">
                        <i class="fas fa-user"></i>
                        <input type="text" id="name" name="name" required 
                               placeholder="Enter your full name" autocomplete="name">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <div class="input-wrapper">
                        <i class="fas fa-envelope"></i>
                        <input type="email" id="email" name="email" required 
                               placeholder="Enter your email" autocomplete="email">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-wrapper">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="password" name="password" required 
                               placeholder="Create a password" autocomplete="new-password">
                        <button type="button" class="toggle-password" onclick="togglePassword('password')">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <small class="form-hint">At least 8 characters with uppercase, lowercase, and number</small>
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">Confirm Password</label>
                    <div class="input-wrapper">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="confirm_password" name="confirm_password" required 
                               placeholder="Confirm your password" autocomplete="new-password">
                        <button type="button" class="toggle-password" onclick="togglePassword('confirm_password')">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary btn-full">
                    <i class="fas fa-user-plus"></i>
                    Create Account
                </button>
            </form>
            
            <div class="auth-footer">
                <p>Already have an account? <a href="<?php echo APP_URL; ?>/public/login.php">Login</a></p>
            </div>
            
            <div class="auth-back">
                <a href="<?php echo APP_URL; ?>/public/index.php">
                    <i class="fas fa-arrow-left"></i>
                    Back to Home
                </a>
            </div>
        </div>
        
        <div class="auth-visual">
            <div class="auth-visual-content">
                <div class="visual-feature">
                    <i class="fas fa-rocket"></i>
                    <h3>Get Started Free</h3>
                    <p>Join thousands of students learning with AI</p>
                </div>
                <div class="visual-feature">
                    <i class="fas fa-gift"></i>
                    <h3><?php echo $selectedPlan === 'pro' ? 'Pro Plan' : 'Basic Plan'; ?></h3>
                    <p><?php echo $selectedPlan === 'pro' ? '$20/month with 5,000 tokens' : '$10/month with 1,000 tokens'; ?></p>
                </div>
                <div class="visual-feature">
                    <i class="fas fa-shield-alt"></i>
                    <h3>Secure & Private</h3>
                    <p>Your data is always protected</p>
                </div>
            </div>
        </div>
    </div>
    
    <script src="<?php echo APP_URL; ?>/assets/js/main.js"></script>
    <script src="<?php echo APP_URL; ?>/assets/js/auth.js"></script>
</body>
</html>
