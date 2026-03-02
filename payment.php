<?php
/**
 * EduSolve AI - Payment API
 * Handles payment processing and plan upgrades
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit();
}

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/auth.php';

// Check if user is logged in
if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Please login to upgrade your plan']);
    exit();
}

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

// Validate CSRF token
if (!isset($input['csrf_token']) || !validateCSRFToken($input['csrf_token'])) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Invalid CSRF token']);
    exit();
}

// Validate input
if (!isset($input['plan']) || empty($input['plan'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Plan is required']);
    exit();
}

$plan = sanitizeInput($input['plan']);

// Validate plan
if (!in_array($plan, ['basic', 'pro'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid plan selected']);
    exit();
}

// Get current user
$user = getCurrentUser();

// Check if user already has the selected plan
if ($user['plan'] === $plan) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'You are already on the ' . ucfirst($plan) . ' plan']);
    exit();
}

// Get plan price
$price = ($plan === 'pro') ? PLAN_PRO_PRICE : PLAN_BASIC_PRICE;

// Simulate payment processing
// In production, this would integrate with Stripe or other payment gateway
$transactionId = 'TXN_' . strtoupper(bin2hex(random_bytes(16)));

// Create payment record
$sql = "INSERT INTO payments (user_id, plan, amount, currency, payment_status, transaction_id) 
        VALUES (?, ?, ?, 'USD', 'pending', ?)";
        
$result = executeQuery($sql, [$_SESSION['user_id'], $plan, $price, $transactionId]);

if (!$result) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Failed to create payment record']);
    exit();
}

$paymentId = getLastInsertId();

// Simulate successful payment (in production, this would be after payment gateway confirmation)
// For demo purposes, we'll auto-approve the payment
$updateSql = "UPDATE payments SET payment_status = 'completed' WHERE id = ?";
executeQuery($updateSql, [$paymentId]);

// Update user plan
updateUserPlan($_SESSION['user_id'], $plan);

// Refresh user data
$user = getCurrentUser();

// Return success response
http_response_code(200);
echo json_encode([
    'success' => true,
    'message' => 'Payment successful! Your plan has been upgraded to ' . ucfirst($plan),
    'transaction_id' => $transactionId,
    'new_plan' => $plan,
    'tokens_limit' => $user['tokens_limit'],
    'redirect_url' => APP_URL . '/public/payment_success.php?transaction_id=' . $transactionId
]);
