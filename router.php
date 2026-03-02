<?php
/**
 * EduSolve AI - PHP Built-in Server Router
 * Routes all requests to the public directory
 */

// Get the request URI
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Serve static files directly if they exist
$file = __DIR__ . '/public' . $uri;

// Check if it's a static file (CSS, JS, images, etc.)
if ($uri !== '/' && file_exists($file) && !is_dir($file)) {
    // Determine content type
    $ext = pathinfo($file, PATHINFO_EXTENSION);
    $mimeTypes = [
        'css' => 'text/css',
        'js' => 'application/javascript',
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png' => 'image/png',
        'gif' => 'image/gif',
        'svg' => 'image/svg+xml',
        'ico' => 'image/x-icon',
        'woff' => 'font/woff',
        'woff2' => 'font/woff2',
        'ttf' => 'font/ttf',
        'eot' => 'application/vnd.ms-fontobject',
    ];
    
    if (isset($mimeTypes[$ext])) {
        header('Content-Type: ' . $mimeTypes[$ext]);
    }
    
    readfile($file);
    exit;
}

// Default routing - serve public/index.php for all other requests
// Remove query string from URI
$uri = strtok($uri, '?');

// Route to appropriate PHP file in public directory
$publicFiles = [
    '/' => '/public/index.php',
    '/login' => '/public/login.php',
    '/signup' => '/public/signup.php',
    '/dashboard' => '/public/dashboard.php',
    '/logout' => '/public/logout.php',
    '/upgrade' => '/public/upgrade.php',
    '/payment-success' => '/public/payment_success.php',
    '/payment_success' => '/public/payment_success.php',
];

// API Routes
$apiFiles = [
    '/api/ask' => '/api/ask.php',
    '/api/payment' => '/api/payment.php',
];

// Check if it's a known public route
if (isset($publicFiles[$uri])) {
    $file = __DIR__ . $publicFiles[$uri];
    if (file_exists($file)) {
        require $file;
        exit;
    }
}

// Check if it's an API route
if (isset($apiFiles[$uri])) {
    $file = __DIR__ . $apiFiles[$uri];
    if (file_exists($file)) {
        require $file;
        exit;
    }
}

// Check if requesting a specific file in public directory
if (strpos($uri, '/public/') === 0) {
    $file = __DIR__ . $uri;
    if (file_exists($file)) {
        require $file;
        exit;
    }
}

// Check if requesting a specific API file
if (strpos($uri, '/api/') === 0) {
    $file = __DIR__ . $uri;
    if (file_exists($file)) {
        require $file;
        exit;
    }
}

// Default: serve index.php
require __DIR__ . '/public/index.php';
