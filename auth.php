<?php
/**
 * EduSolve AI - Authentication File
 * Handles user authentication and authorization
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';

/**
 * Check if user is logged in
 * @return bool
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Get current user
 * @return array|false
 */
function getCurrentUser() {
    if (!isLoggedIn()) {
        return false;
    }
    
    if (!isset($_SESSION['user_data'])) {
        $user = fetchOne("SELECT * FROM users WHERE id = ?", [$_SESSION['user_id']]);
        if ($user) {
            $_SESSION['user_data'] = $user;
        }
        return $user;
    }
    
    return $_SESSION['user_data'];
}

/**
 * Get user by ID
 * @param int $userId
 * @return array|false
 */
function getUserById($userId) {
    return fetchOne("SELECT * FROM users WHERE id = ?", [$userId]);
}

/**
 * Get user by email
 * @param string $email
 * @return array|false
 */
function getUserByEmail($email) {
    return fetchOne("SELECT * FROM users WHERE email = ?", [$email]);
}

/**
 * Register new user
 * @param string $name
 * @param string $email
 * @param string $password
 * @return array ['success' => bool, 'message' => string, 'user_id' => int|null]
 */
function registerUser($name, $email, $password) {
    // Validate input
    if (empty($name) || empty($email) || empty($password)) {
        return ['success' => false, 'message' => 'All fields are required.'];
    }
    
    if (!validateEmail($email)) {
        return ['success' => false, 'message' => 'Invalid email format.'];
    }
    
    if (!validatePassword($password)) {
        return ['success' => false, 'message' => 'Password must be at least 8 characters with uppercase, lowercase, and number.'];
    }
    
    // Check if email already exists
    $existingUser = getUserByEmail($email);
    if ($existingUser) {
        return ['success' => false, 'message' => 'Email already registered.'];
    }
    
    // Hash password
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
    
    // Insert user
    $sql = "INSERT INTO users (name, email, password, plan, tokens_used, tokens_limit) VALUES (?, ?, ?, 'basic', 0, 1000)";
    $result = executeQuery($sql, [$name, $email, $hashedPassword]);
    
    if ($result) {
        $userId = getLastInsertId();
        return ['success' => true, 'message' => 'Registration successful!', 'user_id' => $userId];
    }
    
    return ['success' => false, 'message' => 'Registration failed. Please try again.'];
}

/**
 * Login user
 * @param string $email
 * @param string $password
 * @return array ['success' => bool, 'message' => string]
 */
function loginUser($email, $password) {
    // Validate input
    if (empty($email) || empty($password)) {
        return ['success' => false, 'message' => 'Email and password are required.'];
    }
    
    // Get user by email
    $user = getUserByEmail($email);
    
    if (!$user) {
        return ['success' => false, 'message' => 'Invalid email or password.'];
    }
    
    // Verify password
    if (!password_verify($password, $user['password'])) {
        return ['success' => false, 'message' => 'Invalid email or password.'];
    }
    
    // Set session
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_data'] = $user;
    $_SESSION['logged_in'] = true;
    $_SESSION['login_time'] = time();
    
    // Update last login (optional)
    // executeQuery("UPDATE users SET last_login = NOW() WHERE id = ?", [$user['id']]);
    
    return ['success' => true, 'message' => 'Login successful!'];
}

/**
 * Logout user
 */
function logoutUser() {
    // Destroy session
    session_unset();
    session_destroy();
    
    // Start new session for flash message
    session_start();
    setFlashMessage('You have been logged out successfully.', 'success');
}

/**
 * Check if user has pro plan
 * @return bool
 */
function isProUser() {
    $user = getCurrentUser();
    return $user && $user['plan'] === 'pro';
}

/**
 * Check if user can use AI (has tokens remaining)
 * @return bool
 */
function canUseAI() {
    $user = getCurrentUser();
    if (!$user) {
        return false;
    }
    return $user['tokens_used'] < $user['tokens_limit'];
}

/**
 * Get remaining tokens
 * @return int
 */
function getRemainingTokens() {
    $user = getCurrentUser();
    if (!$user) {
        return 0;
    }
    return max(0, $user['tokens_limit'] - $user['tokens_used']);
}

/**
 * Update user tokens
 * @param int $userId
 * @param int $tokens
 */
function updateUserTokens($userId, $tokens) {
    executeQuery("UPDATE users SET tokens_used = tokens_used + ? WHERE id = ?", [$tokens, $userId]);
    
    // Refresh user data in session
    if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $userId) {
        unset($_SESSION['user_data']);
    }
}

/**
 * Update user plan
 * @param int $userId
 * @param string $plan
 * @return bool
 */
function updateUserPlan($userId, $plan) {
    $tokensLimit = ($plan === 'pro') ? PLAN_PRO_TOKENS : PLAN_BASIC_TOKENS;
    $result = executeQuery("UPDATE users SET plan = ?, tokens_limit = ? WHERE id = ?", [$plan, $tokensLimit, $userId]);
    
    // Refresh user data in session
    if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $userId) {
        unset($_SESSION['user_data']);
    }
    
    return $result !== false;
}

/**
 * Require login
 */
function requireLogin() {
    if (!isLoggedIn()) {
        setFlashMessage('Please login to access this page.', 'warning');
        redirect(APP_URL . '/public/login.php');
    }
}

/**
 * Require pro plan
 */
function requirePro() {
    requireLogin();
    
    if (!isProUser()) {
        setFlashMessage('This feature is available for Pro plan users only.', 'warning');
        redirect(APP_URL . '/public/upgrade.php');
    }
}
