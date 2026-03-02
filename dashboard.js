/**
 * EduSolve AI - Dashboard JavaScript
 * Question asking and response handling
 */

// Get API URL from data attribute or use default
const API_URL = document.body.dataset.apiUrl || '/api';

document.addEventListener('DOMContentLoaded', function() {
    // Initialize dashboard
    initQuestionForm();
    initResponseDisplay();
    
    // Handle modal close buttons
    initModalHandlers();
});

/**
 * Initialize Modal Handlers
 */
function initModalHandlers() {
    // Close modal on outside click
    document.addEventListener('click', function(e) {
        const modal = document.getElementById('responseModal');
        if (modal && e.target === modal) {
            closeModal();
        }
        
        const paymentModal = document.getElementById('paymentModal');
        if (paymentModal && e.target === paymentModal) {
            closePaymentModal();
        }
    });
    
    // Close modal on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeModal();
            closePaymentModal();
        }
    });
}

/**
 * Question Form Handler
 */
function initQuestionForm() {
    const questionForm = document.getElementById('questionForm');
    const loadingOverlay = document.getElementById('loadingOverlay');
    
    if (questionForm) {
        questionForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            // Get form data
            const formData = new FormData(questionForm);
            const data = {
                subject: formData.get('subject'),
                syllabus: formData.get('syllabus'),
                question: formData.get('question'),
                csrf_token: formData.get('csrf_token')
            };
            
            // Validate
            if (!validateQuestionData(data)) {
                return;
            }
            
            // Show loading
            if (loadingOverlay) {
                loadingOverlay.classList.add('active');
            }
            
            // Disable submit button
            const submitBtn = document.getElementById('submitBtn');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
            }
            
            try {
                // Make API call
                const response = await fetch(API_URL + '/ask.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(data)
                });
                
                const result = await response.json();
                
                // Hide loading
                if (loadingOverlay) {
                    loadingOverlay.classList.remove('active');
                }
                
                // Re-enable submit button
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Ask AI';
                }
                
                if (result.success) {
                    // Display response
                    displayResponse(result.response, result.tokens_used, result.tokens_remaining);
                    
                    // Show success message
                    showAlert('Question answered successfully!', 'success');
                    
                    // Reload page to show new question in history
                    setTimeout(() => {
                        window.location.reload();
                    }, 2000);
                } else {
                    showAlert(result.message || 'Failed to get response', 'error');
                    
                    // Check if it's a token limit issue
                    if (result.tokens_remaining === 0) {
                        window.location.href = '/public/upgrade.php';
                    }
                }
            } catch (error) {
                console.error('Error:', error);
                
                // Hide loading
                if (loadingOverlay) {
                    loadingOverlay.classList.remove('active');
                }
                
                // Re-enable submit button
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Ask AI';
                }
                
                showAlert('An error occurred. Please try again.', 'error');
            }
        });
    }
}

/**
 * Validate Question Data
 */
function validateQuestionData(data) {
    let isValid = true;
    
    if (!data.subject) {
        showAlert('Please select a subject', 'error');
        isValid = false;
    }
    
    if (!data.syllabus || data.syllabus.trim().length < 10) {
        showAlert('Please provide more details about the syllabus/topic', 'error');
        isValid = false;
    }
    
    if (!data.question || data.question.trim().length < 5) {
        showAlert('Please enter your question', 'error');
        isValid = false;
    }
    
    return isValid;
}

/**
 * Display AI Response
 */
function initResponseDisplay() {
    // This can be used to initialize any response-related UI
}

/**
 * Display Response in the UI
 */
function displayResponse(response, tokensUsed, tokensRemaining) {
    const placeholder = document.getElementById('responsePlaceholder');
    const content = document.getElementById('responseContent');
    const textElement = document.getElementById('responseText');
    const tokensElement = document.getElementById('tokensUsed');
    
    if (placeholder) {
        placeholder.style.display = 'none';
    }
    
    if (content) {
        content.style.display = 'block';
    }
    
    if (textElement) {
        textElement.textContent = response;
    }
    
    if (tokensElement) {
        tokensElement.textContent = `Tokens used: ${tokensUsed} | Remaining: ${tokensRemaining}`;
    }
}

/**
 * View Response (for history items)
 */
function viewResponse(responseText) {
    const modal = document.getElementById('responseModal');
    const modalText = document.getElementById('modalResponseText');
    
    if (modal && modalText) {
        modalText.textContent = responseText;
        modal.classList.add('active');
    }
}

/**
 * Close Modal
 */
function closeModal() {
    const modal = document.getElementById('responseModal');
    if (modal) {
        modal.classList.remove('active');
    }
}

/**
 * Close Payment Modal
 */
function closePaymentModal() {
    const modal = document.getElementById('paymentModal');
    if (modal) {
        modal.classList.remove('active');
    }
}

// Export functions
window.viewResponse = viewResponse;
window.closeModal = closeModal;
window.closePaymentModal = closePaymentModal;
window.displayResponse = displayResponse;
