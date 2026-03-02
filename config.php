<?php
/**
 * EduSolve AI - Configuration File
 * Loads environment variables and sets up application constants
 */

// Load environment variables from .env file
function loadEnv($path) {
    if (!file_exists($path)) {
        return;
    }
    
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) {
            continue;
        }
        
        if (strpos($line, '=') !== false) {
            list($key, $value) = explode('=', $line, 2);
            $key = trim($key);
            $value = trim($value);
            
            if (!array_key_exists($key, $_ENV)) {
                $_ENV[$key] = $value;
            }
        }
    }
}

// Load .env file
loadEnv(__DIR__ . '/../.env');

// Database Configuration
define('DB_HOST', $_ENV['DB_HOST'] ?? 'localhost');
define('DB_NAME', $_ENV['DB_NAME'] ?? 'edusolve_ai');
define('DB_USER', $_ENV['DB_USER'] ?? 'root');
define('DB_PASS', $_ENV['DB_PASS'] ?? '');

// Application Configuration
define('APP_NAME', $_ENV['APP_NAME'] ?? 'EduSolve AI');
define('APP_URL', $_ENV['APP_URL'] ?? 'http://localhost:8000');
define('APP_ENV', $_ENV['APP_ENV'] ?? 'development');

// OpenAI Configuration
define('OPENAI_API_KEY', $_ENV['OPENAI_API_KEY'] ?? '');

// Security Configuration
define('SESSION_SECRET', $_ENV['SESSION_SECRET'] ?? bin2hex(random_bytes(32)));
define('CSRF_TOKEN_SECRET', $_ENV['CSRF_TOKEN_SECRET'] ?? bin2hex(random_bytes(32)));

// Stripe Configuration
define('STRIPE_SECRET_KEY', $_ENV['STRIPE_SECRET_KEY'] ?? '');
define('STRIPE_PUBLISHABLE_KEY', $_ENV['STRIPE_PUBLISHABLE_KEY'] ?? '');

// Plan Pricing
define('PLAN_BASIC_PRICE', 10);
define('PLAN_PRO_PRICE', 20);
define('PLAN_BASIC_TOKENS', 1000);
define('PLAN_PRO_TOKENS', 5000);

// Error Reporting
if (APP_ENV === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Timezone
date_default_timezone_set('UTC');

// Start session if not started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
