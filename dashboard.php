<?php
/**
 * EduSolve AI - User Dashboard
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/openai.php';

// Require login
requireLogin();

$pageTitle = 'Dashboard - EduSolve AI';
$user = getCurrentUser();
$error = '';
$success = '';

// Get question history
$questions = getQuestionHistory($_SESSION['user_id'], 10);
$tokensRemaining = getRemainingTokens();

// Handle form submission for asking question
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ask_question'])) {
    // Validate CSRF token
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        $error = 'Invalid security token. Please try again.';
    } else {
        $subject = sanitizeInput($_POST['subject'] ?? '');
        $syllabus = sanitizeInput($_POST['syllabus'] ?? '');
        $question = sanitizeInput($_POST['question'] ?? '');
        
        if (empty($subject) || empty($syllabus) || empty($question)) {
            $error = 'All fields are required.';
        } else {
            // Make API call
            $result = getAIResponse($_SESSION['user_id'], $subject, $syllabus, $question);
            
            if ($result['success']) {
                $success = 'Question answered successfully!';
                // Refresh data
                $user = getCurrentUser();
                $questions = getQuestionHistory($_SESSION['user_id'], 10);
                $tokensRemaining = getRemainingTokens();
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
            <a href="<?php echo APP_URL; ?>/public/dashboard.php" class="nav-link active">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
            <a href="<?php echo APP_URL; ?>/public/upgrade.php" class="nav-link">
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
                <h1>Welcome back, <?php echo htmlspecialchars(explode(' ', $user['name'])[0]); ?>!</h1>
                <p>Ready to solve some doubts?</p>
            </div>
            <div class="header-right">
                <div class="tokens-display">
                    <i class="fas fa-coins"></i>
                    <span><?php echo $tokensRemaining; ?> tokens remaining</span>
                </div>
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

        <!-- Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-coins"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-label">Tokens Remaining</span>
                    <span class="stat-value"><?php echo $tokensRemaining; ?></span>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-question-circle"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-label">Questions Asked</span>
                    <span class="stat-value"><?php echo count($questions); ?></span>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-<?php echo $user['plan'] === 'pro' ? 'crown' : 'layer-group'; ?>"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-label">Current Plan</span>
                    <span class="stat-value"><?php echo ucfirst($user['plan']); ?></span>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-history"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-label">Total Used</span>
                    <span class="stat-value"><?php echo $user['tokens_used']; ?></span>
                </div>
            </div>
        </div>

        <div class="dashboard-grid">
            <!-- Ask Question Form -->
            <div class="dashboard-card ask-card">
                <div class="card-header">
                    <h2><i class="fas fa-plus-circle"></i> Ask a Question</h2>
                </div>
                <div class="card-body">
                    <form method="POST" action="" class="question-form" id="questionForm">
                        <?php echo csrfTokenField(); ?>
                        
                        <div class="form-group">
                            <label for="subject">Subject</label>
                            <div class="input-wrapper">
                                <i class="fas fa-book"></i>
                                <select id="subject" name="subject" required>
                                    <option value="">Select a subject</option>
                                    <option value="Mathematics">Mathematics</option>
                                    <option value="Physics">Physics</option>
                                    <option value="Chemistry">Chemistry</option>
                                    <option value="Biology">Biology</option>
                                    <option value="Computer Science">Computer Science</option>
                                    <option value="English">English</option>
                                    <option value="History">History</option>
                                    <option value="Geography">Geography</option>
                                    <option value="Economics">Economics</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="syllabus">Syllabus / Topic</label>
                            <div class="input-wrapper">
                                <i class="fas fa-list-alt"></i>
                                <textarea id="syllabus" name="syllabus" required 
                                          placeholder="Enter the syllabus or topics covered..." rows="3"></textarea>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="question">Your Question</label>
                            <div class="input-wrapper">
                                <i class="fas fa-question"></i>
                                <textarea id="question" name="question" required 
                                          placeholder="Type your question here..." rows="4"></textarea>
                            </div>
                        </div>
                        
                        <button type="submit" name="ask_question" class="btn btn-primary btn-full" id="submitBtn">
                            <i class="fas fa-paper-plane"></i>
                            Ask AI
                        </button>
                    </form>
                    
                    <!-- Loading State -->
                    <div class="loading-overlay" id="loadingOverlay">
                        <div class="loader"></div>
                        <p>AI is thinking...</p>
                    </div>
                </div>
            </div>

            <!-- AI Response -->
            <div class="dashboard-card response-card">
                <div class="card-header">
                    <h2><i class="fas fa-robot"></i> AI Response</h2>
                </div>
                <div class="card-body">
                    <div class="response-placeholder" id="responsePlaceholder">
                        <i class="fas fa-lightbulb"></i>
                        <p>Your AI response will appear here</p>
                    </div>
                    <div class="response-content" id="responseContent" style="display: none;">
                        <div class="response-text" id="responseText"></div>
                        <div class="response-meta">
                            <span class="meta-item" id="tokensUsed"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Question History -->
        <div class="dashboard-card history-card">
            <div class="card-header">
                <h2><i class="fas fa-history"></i> Recent Questions</h2>
            </div>
            <div class="card-body">
                <?php if (empty($questions)): ?>
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <p>No questions asked yet. Start by asking your first question!</p>
                </div>
                <?php else: ?>
                <div class="questions-list">
                    <?php foreach ($questions as $q): ?>
                    <div class="question-item">
                        <div class="question-header">
                            <span class="question-subject"><?php echo htmlspecialchars($q['subject']); ?></span>
                            <span class="question-date"><?php echo date('M d, Y H:i', strtotime($q['created_at'])); ?></span>
                        </div>
                        <div class="question-text">
                            <p><?php echo htmlspecialchars($q['question']); ?></p>
                        </div>
                        <div class="question-actions">
                            <button class="btn btn-sm btn-outline" onclick="viewResponse(<?php echo htmlspecialchars(json_encode($q['ai_response'])); ?>)">
                                <i class="fas fa-eye"></i> View Response
                            </button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <!-- Response Modal -->
    <div class="modal" id="responseModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>AI Response</h3>
                <button class="modal-close" onclick="closeModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body" id="modalResponseText"></div>
        </div>
    </div>

    <script src="<?php echo APP_URL; ?>/assets/js/main.js"></script>
    <script src="<?php echo APP_URL; ?>/assets/js/dashboard.js"></script>
</body>
</html>
