<?php
/**
 * EduSolve AI - Payment Success Page
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/auth.php';

// Require login
requireLogin();

$pageTitle = 'Payment Successful - EduSolve AI';
$user = getCurrentUser();
$transactionId = $_GET['transaction_id'] ?? '';

// Get flash message
$flash = getFlashMessage();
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
<body class="dashboard-page">
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <a href="<?php echo APP_URL; ?>/public/index.php" class="sidebar-logo">
                <i class="fas fa-graduation-cap"></i>
                <span>EduSolve AI</span>
            </a>
        </div>
        <nav class="sidebar-nav">
            <a href="<?php echo APP_URL; ?>/public/dashboard.php" class="nav-link">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
            <a href="<?php echo APP_URL; ?>/public/upgrade.php" class="nav-link active">
                <i class="fas fa-crown"></i>
                <span>Upgrade Plan</span>
            </a>
        </nav>
        <div class="sidebar-footer">
            <div class="user-info">
                <div class="user-avatar">
                    <?php echo strtoupper(substr($user['name'], 0, 1)); ?>
                </div>
                <div class="user-details">
                    <span class="user-name"><?php echo htmlspecialchars($user['name']); ?></span>
                    <span class="user-plan"><?php echo ucfirst($user['plan']); ?> Plan</span>
                </div>
            </div>
            <a href="<?php echo APP_URL; ?>/public/logout.php" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i>
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <div class="success-container">
            <div class="success-card">
                <div class="success-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h1>Payment Successful!</h1>
                <p class="success-message">Thank you for your payment. Your plan has been upgraded successfully.</p>
                
                <div class="payment-summary">
                    <div class="summary-row">
                        <span class="label">Plan</span>
                        <span class="value"><?php echo ucfirst($user['plan']); ?></span>
                    </div>
                    <div class="summary-row">
                        <span class="label">Tokens</span>
                        <span class="value"><?php echo $user['tokens_limit']; ?> / month</span>
                    </div>
                    <?php if ($transactionId): ?>
                    <div class="summary-row">
                        <span class="label">Transaction ID</span>
                        <span class="value"><?php echo htmlspecialchars($transactionId); ?></span>
                    </div>
                    <?php endif; ?>
                </div>
                
                <div class="success-actions">
                    <a href="<?php echo APP_URL; ?>/public/dashboard.php" class="btn btn-primary">
                        <i class="fas fa-rocket"></i>
                        Go to Dashboard
                    </a>
                    <a href="<?php echo APP_URL; ?>/public/upgrade.php" class="btn btn-outline">
                        <i class="fas fa-history"></i>
                        View Plan Details
                    </a>
                </div>
            </div>
        </div>
    </main>

    <script src="<?php echo APP_URL; ?>/assets/js/main.js"></script>
</body>
</html>
