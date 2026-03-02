<?php
/**
 * EduSolve AI - OpenAI Integration File
 * Handles AI API calls with plan-based response formatting
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';

/**
 * Get AI response based on user plan
 * @param int $userId
 * @param string $subject
 * @param string $syllabus
 * @param string $question
 * @return array ['success' => bool, 'response' => string, 'tokens_used' => int, 'message' => string]
 */
function getAIResponse($userId, $subject, $syllabus, $question) {
    // Check if user can use AI
    if (!canUseAI()) {
        return [
            'success' => false,
            'response' => '',
            'tokens_used' => 0,
            'message' => 'You have reached your token limit. Please upgrade your plan.'
        ];
    }
    
    // Get user plan
    $user = getUserById($userId);
    $planType = $user['plan'] ?? 'basic';
    
    // Build system prompt based on plan
    $systemPrompt = buildSystemPrompt($planType);
    
    // Build user message with syllabus
    $userMessage = buildUserMessage($subject, $syllabus, $question);
    
    // Make API call
    $result = callOpenAIAPI($systemPrompt, $userMessage);
    
    if (!$result['success']) {
        return $result;
    }
    
    // Calculate tokens used (approximate)
    $tokensUsed = estimateTokens($systemPrompt . $userMessage . $result['response']);
    
    // Update user tokens
    updateUserTokens($userId, $tokensUsed);
    
    // Save question to database
    saveQuestion($userId, $subject, $syllabus, $question, $result['response'], $planType, $tokensUsed);
    
    // Track usage
    trackUsage($userId, $tokensUsed);
    
    return [
        'success' => true,
        'response' => $result['response'],
        'tokens_used' => $tokensUsed,
        'message' => 'Response generated successfully.'
    ];
}

/**
 * Build system prompt based on user plan
 * @param string $planType
 * @return string
 */
function buildSystemPrompt($planType) {
    $basePrompt = "You are a syllabus-aware AI tutor that answers questions strictly within the provided syllabus. ";
    
    if ($planType === 'pro') {
        $basePrompt .= "Provide detailed, step-by-step explanations. Include potential viva questions. Format answers in an exam-ready manner. Add a summary section at the end.";
    } else {
        $basePrompt .= "Provide short, structured answers only.";
    }
    
    $basePrompt .= " Always be accurate and educational.";
    
    return $basePrompt;
}

/**
 * Build user message with subject, syllabus, and question
 * @param string $subject
 * @param string $syllabus
 * @param string $question
 * @return string
 */
function buildUserMessage($subject, $syllabus, $question) {
    return "Subject: $subject\n\nSyllabus:\n$syllabus\n\nQuestion: $question";
}

/**
 * Call OpenAI API
 * @param string $systemPrompt
 * @param string $userMessage
 * @return array
 */
function callOpenAIAPI($systemPrompt, $userMessage) {
    $apiKey = OPENAI_API_KEY;
    
    if (empty($apiKey) || $apiKey === 'your_openai_api_key_here') {
        return [
            'success' => false,
            'response' => '',
            'tokens_used' => 0,
            'message' => 'OpenAI API key not configured. Please contact administrator.'
        ];
    }
    
    $url = 'https://api.openai.com/v1/chat/completions';
    
    $data = [
        'model' => 'gpt-4o-mini',
        'messages' => [
            [
                'role' => 'system',
                'content' => $systemPrompt
            ],
            [
                'role' => 'user',
                'content' => $userMessage
            ]
        ],
        'temperature' => 0.7,
        'max_tokens' => 2000
    ];
    
    $ch = curl_init($url);
    
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $apiKey
    ]);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    
    curl_close($ch);
    
    if ($error) {
        error_log("OpenAI API Error: " . $error);
        return [
            'success' => false,
            'response' => '',
            'tokens_used' => 0,
            'message' => 'Failed to connect to AI service. Please try again.'
        ];
    }
    
    if ($httpCode !== 200) {
        error_log("OpenAI API HTTP Error: " . $httpCode . " - " . $response);
        
        $errorData = json_decode($response, true);
        $errorMessage = $errorData['error']['message'] ?? 'Unknown error';
        
        return [
            'success' => false,
            'response' => '',
            'tokens_used' => 0,
            'message' => 'AI service error: ' . $errorMessage
        ];
    }
    
    $result = json_decode($response, true);
    
    if (!isset($result['choices'][0]['message']['content'])) {
        return [
            'success' => false,
            'response' => '',
            'tokens_used' => 0,
            'message' => 'Invalid response from AI service.'
        ];
    }
    
    return [
        'success' => true,
        'response' => $result['choices'][0]['message']['content'],
        'tokens_used' => 0, // Will be calculated separately
        'message' => 'Success'
    ];
}

/**
 * Estimate tokens used (approximate)
 * @param string $text
 * @return int
 */
function estimateTokens($text) {
    // Rough estimate: 1 token ≈ 4 characters
    return ceil(strlen($text) / 4);
}

/**
 * Save question to database
 * @param int $userId
 * @param string $subject
 * @param string $syllabus
 * @param string $question
 * @param string $aiResponse
 * @param string $planType
 * @param int $tokensUsed
 * @return int|false
 */
function saveQuestion($userId, $subject, $syllabus, $question, $aiResponse, $planType, $tokensUsed) {
    $sql = "INSERT INTO questions (user_id, subject, syllabus, question, ai_response, plan_type, tokens_used) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    
    $result = executeQuery($sql, [$userId, $subject, $syllabus, $question, $aiResponse, $planType, $tokensUsed]);
    
    if ($result) {
        return getLastInsertId();
    }
    
    return false;
}

/**
 * Track usage
 * @param int $userId
 * @param int $tokensUsed
 */
function trackUsage($userId, $tokensUsed) {
    $sql = "INSERT INTO usage_tracking (user_id, tokens_used) VALUES (?, ?)";
    executeQuery($sql, [$userId, $tokensUsed]);
}

/**
 * Get user question history
 * @param int $userId
 * @param int $limit
 * @return array
 */
function getQuestionHistory($userId, $limit = 10) {
    $sql = "SELECT * FROM questions WHERE user_id = ? ORDER BY created_at DESC LIMIT ?";
    return fetchAll($sql, [$userId, $limit]);
}

/**
 * Get all user questions
 * @param int $userId
 * @return array
 */
function getAllQuestions($userId) {
    $sql = "SELECT * FROM questions WHERE user_id = ? ORDER BY created_at DESC";
    return fetchAll($sql, [$userId]);
}
