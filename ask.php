<?php
/**
 * EduSolve AI - Ask Question API
 * Handles AI-powered question answering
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
require_once __DIR__ . '/../includes/openai.php';

// Check if user is logged in
if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Please login to ask questions']);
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
if (!isset($input['subject']) || empty(trim($input['subject']))) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Subject is required']);
    exit();
}

if (!isset($input['syllabus']) || empty(trim($input['syllabus']))) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Syllabus is required']);
    exit();
}

if (!isset($input['question']) || empty(trim($input['question']))) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Question is required']);
    exit();
}

// Sanitize inputs
$subject = sanitizeInput(trim($input['subject']));
$syllabus = sanitizeInput(trim($input['syllabus']));
$question = sanitizeInput(trim($input['question']));

// Get current user
$user = getCurrentUser();

// Check token limits
if (!canUseAI()) {
    http_response_code(403);
    echo json_encode([
        'success' => false, 
        'message' => 'You have reached your token limit. Please upgrade your plan.',
        'tokens_remaining' => 0
    ]);
    exit();
}

// Get AI response
$result = getAIResponse($_SESSION['user_id'], $subject, $syllabus, $question);

// Refresh user data
$user = getCurrentUser();
$tokensRemaining = getRemainingTokens();

if ($result['success']) {
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'response' => $result['response'],
        'tokens_used' => $result['tokens_used'],
        'tokens_remaining' => $tokensRemaining,
        'message' => $result['message']
    ]);
} else {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'tokens_remaining' => $tokensRemaining,
        'message' => $result['message']
    ]);
}
