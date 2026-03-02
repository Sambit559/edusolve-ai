<?php
/**
 * EduSolve AI - Landing Page
 * Syllabus Aware Doubt Resolver
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/auth.php';

// Check if user is logged in
if (isLoggedIn()) {
    redirect(APP_URL . '/public/dashboard.php');
}

$pageTitle = 'EduSolve AI - Smart Syllabus-Aware Doubt Resolution';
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
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <div class="nav-brand">
                <i class="fas fa-graduation-cap"></i>
                <span>EduSolve AI</span>
            </div>
            <div class="nav-links">
                <a href="#features">Features</a>
                <a href="#pricing">Pricing</a>
                <a href="#testimonials">Testimonials</a>
            </div>
            <div class="nav-auth">
                <a href="<?php echo APP_URL; ?>/public/login.php" class="btn btn-outline">Login</a>
                <a href="<?php echo APP_URL; ?>/public/signup.php" class="btn btn-primary">Get Started</a>
            </div>
            <button class="mobile-menu-btn" onclick="toggleMobileMenu()">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </nav>

    <!-- Mobile Menu -->
    <div class="mobile-menu" id="mobileMenu">
        <a href="#features">Features</a>
        <a href="#pricing">Pricing</a>
        <a href="#testimonials">Testimonials</a>
        <a href="<?php echo APP_URL; ?>/public/login.php" class="btn btn-outline">Login</a>
        <a href="<?php echo APP_URL; ?>/public/signup.php" class="btn btn-primary">Get Started</a>
    </div>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-bg"></div>
        <div class="container">
            <div class="hero-content">
                <div class="hero-badge">
                    <i class="fas fa-star"></i>
                    <span>AI-Powered Learning</span>
                </div>
                <h1>Instant Answers to Your <span class="gradient-text">Academic Doubts</span></h1>
                <p class="hero-subtitle">Get syllabus-aware AI responses that help you ace your exams. Step-by-step explanations, viva questions, and exam-ready answers.</p>
                <div class="hero-cta">
                    <a href="<?php echo APP_URL; ?>/public/signup.php" class="btn btn-primary btn-lg">
                        <i class="fas fa-rocket"></i>
                        Start Free Trial
                    </a>
                    <a href="#features" class="btn btn-outline btn-lg">
                        <i class="fas fa-play"></i>
                        Learn More
                    </a>
                </div>
                <div class="hero-stats">
                    <div class="stat">
                        <span class="stat-number">10K+</span>
                        <span class="stat-label">Questions Solved</span>
                    </div>
                    <div class="stat">
                        <span class="stat-number">500+</span>
                        <span class="stat-label">Active Students</span>
                    </div>
                    <div class="stat">
                        <span class="stat-number">98%</span>
                        <span class="stat-label">Satisfaction Rate</span>
                    </div>
                </div>
            </div>
            <div class="hero-visual">
                <div class="hero-card">
                    <div class="hero-card-header">
                        <span class="dot red"></span>
                        <span class="dot yellow"></span>
                        <span class="dot green"></span>
                    </div>
                    <div class="hero-card-body">
                        <div class="ai-avatar">
                            <i class="fas fa-robot"></i>
                        </div>
                        <div class="ai-message">
                            <p>I'd be happy to help! Please share your syllabus and question.</p>
                        </div>
                        <div class="user-question">
                            <p><strong>Subject:</strong> Computer Science</p>
                            <p><strong>Q:</strong> Explain the concept of Binary Trees with examples.</p>
                        </div>
                        <div class="ai-response">
                            <p><strong>Answer:</strong></p>
                            <p>A binary tree is a hierarchical data structure...</p>
                            <div class="response-tags">
                                <span class="tag">Step-by-step</span>
                                <span class="tag">Viva Questions</span>
                                <span class="tag">Exam Ready</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features" id="features">
        <div class="container">
            <div class="section-header">
                <span class="section-badge">Features</span>
                <h2>Why Choose EduSolve AI?</h2>
                <p>Powerful features designed to enhance your learning experience</p>
            </div>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-book-open"></i>
                    </div>
                    <h3>Syllabus-Aware</h3>
                    <p>Our AI understands your specific syllabus and provides answers that are relevant to your curriculum.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <h3>Exam Ready</h3>
                    <p>Get structured answers formatted for exams, including key points and important definitions.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-question-circle"></i>
                    </div>
                    <h3>Viva Questions</h3>
                    <p>Pro users get bonus viva questions to prepare for oral examinations and interviews.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-history"></i>
                    </div>
                    <h3>Question History</h3>
                    <p>Access all your previously asked questions and AI responses anytime for revision.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-bolt"></i>
                    </div>
                    <h3>Instant Answers</h3>
                    <p>Get quick responses to your doubts within seconds. No more waiting for tutor replies.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3>Secure & Private</h3>
                    <p>Your data is encrypted and secure. We never share your questions or personal information.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing Section -->
    <section class="pricing" id="pricing">
        <div class="container">
            <div class="section-header">
                <span class="section-badge">Pricing</span>
                <h2>Choose Your Plan</h2>
                <p>Flexible plans to suit your learning needs</p>
            </div>
            <div class="pricing-grid">
                <div class="pricing-card">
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
                    <a href="<?php echo APP_URL; ?>/public/signup.php?plan=basic" class="btn btn-outline btn-full">Get Basic</a>
                </div>
                <div class="pricing-card popular">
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
                    <a href="<?php echo APP_URL; ?>/public/signup.php?plan=pro" class="btn btn-primary btn-full">Get Pro</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials" id="testimonials">
        <div class="container">
            <div class="section-header">
                <span class="section-badge">Testimonials</span>
                <h2>What Students Say</h2>
                <p>Join thousands of satisfied learners</p>
            </div>
            <div class="testimonials-grid">
                <div class="testimonial-card">
                    <div class="testimonial-header">
                        <div class="testimonial-avatar">
                            <i class="fas fa-user"></i>
                        </div>
                        <div>
                            <h4>Sarah Johnson</h4>
                            <p>Computer Science Student</p>
                        </div>
                    </div>
                    <p class="testimonial-text">"EduSolve AI has been a game-changer for my studies. The syllabus-aware responses help me focus on what's important for exams."</p>
                    <div class="testimonial-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                </div>
                <div class="testimonial-card">
                    <div class="testimonial-header">
                        <div class="testimonial-avatar">
                            <i class="fas fa-user"></i>
                        </div>
                        <div>
                            <h4>Michael Chen</h4>
                            <p>Engineering Student</p>
                        </div>
                    </div>
                    <p class="testimonial-text">"The viva questions feature is amazing! It helps me prepare for oral exams. Highly recommend the Pro plan."</p>
                    <div class="testimonial-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                </div>
                <div class="testimonial-card">
                    <div class="testimonial-header">
                        <div class="testimonial-avatar">
                            <i class="fas fa-user"></i>
                        </div>
                        <div>
                            <h4>Emily Davis</h4>
                            <p>Medical Student</p>
                        </div>
                    </div>
                    <p class="testimonial-text">"Quick, accurate answers whenever I need them. The step-by-step explanations make complex topics easy to understand."</p>
                    <div class="testimonial-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta">
        <div class="container">
            <div class="cta-content">
                <h2>Ready to Ace Your Exams?</h2>
                <p>Join thousands of students who are already benefiting from AI-powered learning.</p>
                <a href="<?php echo APP_URL; ?>/public/signup.php" class="btn btn-primary btn-lg">
                    <i class="fas fa-user-plus"></i>
                    Sign Up Free
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <h3><i class="fas fa-graduation-cap"></i> EduSolve AI</h3>
                    <p>Your personal AI tutor for academic excellence.</p>
                    <div class="footer-social">
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>
                <div class="footer-links">
                    <h4>Product</h4>
                    <a href="#features">Features</a>
                    <a href="#pricing">Pricing</a>
                    <a href="#">API</a>
                </div>
                <div class="footer-links">
                    <h4>Company</h4>
                    <a href="#">About</a>
                    <a href="#">Blog</a>
                    <a href="#">Careers</a>
                </div>
                <div class="footer-links">
                    <h4>Support</h4>
                    <a href="#">Help Center</a>
                    <a href="#">Contact</a>
                    <a href="#">Privacy</a>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> EduSolve AI. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="<?php echo APP_URL; ?>/assets/js/main.js"></script>
</body>
</html>
