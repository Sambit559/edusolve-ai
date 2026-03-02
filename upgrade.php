<?php
/**
 * EduSolve AI - Plan Upgrade Page
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/auth.php';

// Require login
requireLogin();

$pageTitle = 'Upgrade Plan - EduSolve AI';
$user = getCurrentUser();
$error = '';
$success = '';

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
        <!-- Header -->
        <header class="dashboard-header">
            <div class="header-left">
                <h1>Upgrade Your Plan</h1>
                <p>Unlock more features and tokens</p>
            </div>
        </header>

        <!-- Alerts -->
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

        <!-- Current Plan Info -->
        <div class="current-plan-card">
            <div class="current-plan-info">
                <span class="label">Current Plan</span>
                <span class="plan-name"><?php echo ucfirst($user['plan']); ?></span>
            </div>
            <div class="current-plan-info">
                <span class="label">Tokens Used</span>
                <span class="plan-value"><?php echo $user['tokens_used']; ?> / <?php echo $user['tokens_limit']; ?></span>
            </div>
            <div class="current-plan-info">
                <span class="label">Remaining</span>
                <span class="plan-value"><?php echo max(0, $user['tokens_limit'] - $user['tokens_used']); ?></span>
            </div>
        </div>

        <!-- Pricing Section -->
        <section class="upgrade-pricing">
            <div class="pricing-grid">
                <!-- Basic Plan -->
                <div class="pricing-card <?php echo $user['plan'] === 'basic' ? 'current' : ''; ?>">
                    <?php if ($user['plan'] === 'basic'): ?>
                    <div class="current-badge">Current Plan</div>
                    <?php endif; ?>
                    <div class="pricing-header">
                        <h3>Basic</h3>
                        <div class="price">
                            <span class="currency">$</span>
                            <span class="amount">10</span>
                            <span class="period">/month</span>
                        </div>
                        <p>Perfect for casual learners</p>
                    </div>
                    <ul class="pricing-features">
                        <li><i class="fas fa-check"></i> 1,000 tokens/month</li>
                        <li><i class="fas fa-check"></i> Basic Q&A</li>
                        <li><i class="fas fa-check"></i> Question History</li>
                        <li><i class="fas fa-check"></i> Email Support</li>
                        <li class="disabled"><i class="fas fa-times"></i> Step-by-step explanations</li>
                        <li class="disabled"><i class="fas fa-times"></i> Viva questions</li>
                    </ul>
                    <?php if ($user['plan'] === 'basic'): ?>
                    <button class="btn btn-outline btn-full" disabled>
                        <i class="fas fa-check"></i> Current Plan
                    </button>
                    <?php else: ?>
                    <button class="btn btn-outline btn-full" onclick="selectPlan('basic')">
                        <i class="fas fa-arrow-down"></i> Downgrade
                    </button>
                    <?php endif; ?>
                </div>

                <!-- Pro Plan -->
                <div class="pricing-card popular <?php echo $user['plan'] === 'pro' ? 'current' : ''; ?>">
                    <?php if ($user['plan'] === 'pro'): ?>
                    <div class="current-badge">Current Plan</div>
                    <?php endif; ?>
                    <div class="popular-badge">Most Popular</div>
                    <div class="pricing-header">
                        <h3>Pro</h3>
                        <div class="price">
                            <span class="currency">$</span>
                            <span class="amount">20</span>
                            <span class="period">/month</span>
                        </div>
                        <p>For serious students</p>
                    </div>
                    <ul class="pricing-features">
                        <li><i class="fas fa-check"></i> 5,000 tokens/month</li>
                        <li><i class="fas fa-check"></i> Advanced Q&A</li>
                        <li><i class="fas fa-check"></i> Question History</li>
                        <li><i class="fas fa-check"></i> Priority Support</li>
                        <li><i class="fas fa-check"></i> Step-by-step explanations</li>
                        <li><i class="fas fa-check"></i> Viva questions</li>
                    </ul>
                    <?php if ($user['plan'] === 'pro'): ?>
                    <button class="btn btn-primary btn-full" disabled>
                        <i class="fas fa-check"></i> Current Plan
                    </button>
                    <?php else: ?>
                    <button class="btn btn-primary btn-full" onclick="selectPlan('pro')">
                        <i class="fas fa-rocket"></i> Upgrade Now
                    </button>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <!-- Payment Simulation Notice -->
        <div class="payment-notice">
            <i class="fas fa-info-circle"></i>
            <p>This is a demo payment system. No real payment will be processed. Clicking "Upgrade Now" will simulate a successful payment.</p>
        </div>
    </main>

    <!-- Payment Modal -->
    <div class="modal" id="paymentModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Confirm Upgrade</h3>
                <button class="modal-close" onclick="closePaymentModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="payment-details" id="paymentDetails">
                    <p>Plan: <strong id="modalPlanName"></strong></p>
                    <p>Price: <strong id="modalPlanPrice"></strong>/month</p>
                </div>
                <div class="payment-form">
                    <div class="form-group">
                        <label>Card Number</label>
                        <input type="text" placeholder="4242 4242 4242 4242" disabled>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Expiry</label>
                            <input type="text" placeholder="12/25" disabled>
                        </div>
                        <div class="form-group">
                            <label>CVC</label>
                            <input type="text" placeholder="123" disabled>
                        </div>
                    </div>
                    <p class="demo-notice"><i class="fas fa-info"></i> Demo mode - no real payment</p>
                    <button class="btn btn-primary btn-full" onclick="processPayment()">
                        <i class="fas fa-lock"></i> Pay & Upgrade
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Loading Overlay -->
    <div class="loading-overlay" id="loadingOverlay">
        <div class="loader"></div>
        <p>Processing payment...</p>
    </div>

    <script src="<?php echo APP_URL; ?>/assets/js/main.js"></script>
    <script>
        // Payment modal functions
        const csrfToken = '<?php echo generateCSRFToken(); ?>';
        let selectedPlan = '';

        function selectPlan(plan) {
            selectedPlan = plan;
            document.getElementById('modalPlanName').textContent = plan === 'pro' ? 'Pro' : 'Basic';
            document.getElementById('modalPlanPrice').textContent = plan === 'pro' ? '$20' : '$10';
            document.getElementById('paymentModal').classList.add('active');
        }

        function closePaymentModal() {
            document.getElementById('paymentModal').classList.remove('active');
        }

        async function processPayment() {
            document.getElementById('loadingOverlay').classList.add('active');
            
            try {
                const response = await fetch('<?php echo APP_URL; ?>/api/payment.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        plan: selectedPlan,
                        csrf_token: csrfToken
                    })
                });
                
                const data = await response.json();
                
                document.getElementById('loadingOverlay').classList.remove('active');
                
                if (data.success) {
                    alert('Payment successful! Your plan has been upgraded.');
                    window.location.href = '<?php echo APP_URL; ?>/public/dashboard.php';
                } else {
                    alert('Payment failed: ' + data.message);
                }
            } catch (error) {
                document.getElementById('loadingOverlay').classList.remove('active');
                alert('An error occurred. Please try again.');
            }
        }
    </script>
</body>
</html>
