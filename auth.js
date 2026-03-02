/**
 * EduSolve AI - Authentication JavaScript
 * Login and Signup functionality
 */

document.addEventListener('DOMContentLoaded', function() {
    // Initialize auth forms
    initLoginForm();
    initSignupForm();
});

/**
 * Login Form Handler
 */
function initLoginForm() {
    const loginForm = document.getElementById('loginForm');
    
    if (loginForm) {
        loginForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            // Get form data
            const formData = new FormData(loginForm);
            const data = {
                email: formData.get('email'),
                password: formData.get('password'),
                csrf_token: formData.get('csrf_token')
            };
            
            // Validate
            if (!validateLoginData(data)) {
                return;
            }
            
            // Submit form normally (to PHP handler)
            loginForm.submit();
        });
    }
}

/**
 * Signup Form Handler
 */
function initSignupForm() {
    const signupForm = document.getElementById('signupForm');
    
    if (signupForm) {
        signupForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            // Get form data
            const formData = new FormData(signupForm);
            const data = {
                name: formData.get('name'),
                email: formData.get('email'),
                password: formData.get('password'),
                confirm_password: formData.get('confirm_password'),
                csrf_token: formData.get('csrf_token')
            };
            
            // Validate
            if (!validateSignupData(data)) {
                return;
            }
            
            // Submit form normally (to PHP handler)
            signupForm.submit();
        });
    }
}

/**
 * Validate Login Data
 */
function validateLoginData(data) {
    let isValid = true;
    
    // Email validation
    if (!data.email) {
        showFieldError(document.getElementById('email'), 'Email is required');
        isValid = false;
    } else if (!isValidEmail(data.email)) {
        showFieldError(document.getElementById('email'), 'Please enter a valid email');
        isValid = false;
    }
    
    // Password validation
    if (!data.password) {
        showFieldError(document.getElementById('password'), 'Password is required');
        isValid = false;
    }
    
    return isValid;
}

/**
 * Validate Signup Data
 */
function validateSignupData(data) {
    let isValid = true;
    
    // Name validation
    if (!data.name) {
        showFieldError(document.getElementById('name'), 'Name is required');
        isValid = false;
    } else if (data.name.length < 2) {
        showFieldError(document.getElementById('name'), 'Name must be at least 2 characters');
        isValid = false;
    }
    
    // Email validation
    if (!data.email) {
        showFieldError(document.getElementById('email'), 'Email is required');
        isValid = false;
    } else if (!isValidEmail(data.email)) {
        showFieldError(document.getElementById('email'), 'Please enter a valid email');
        isValid = false;
    }
    
    // Password validation
    if (!data.password) {
        showFieldError(document.getElementById('password'), 'Password is required');
        isValid = false;
    } else if (!isValidPassword(data.password)) {
        showFieldError(document.getElementById('password'), 'Password must be at least 8 characters with uppercase, lowercase, and number');
        isValid = false;
    }
    
    // Confirm password
    if (!data.confirm_password) {
        showFieldError(document.getElementById('confirm_password'), 'Please confirm your password');
        isValid = false;
    } else if (data.password !== data.confirm_password) {
        showFieldError(document.getElementById('confirm_password'), 'Passwords do not match');
        isValid = false;
    }
    
    return isValid;
}

/**
 * Validate Email
 */
function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

/**
 * Validate Password
 */
function isValidPassword(password) {
    // At least 8 characters, uppercase, lowercase, and number
    const passwordRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/;
    return passwordRegex.test(password);
}

/**
 * Show Field Error
 */
function showFieldError(field, message) {
    if (!field) return;
    
    // Remove existing error
    removeFieldError(field);
    
    // Add error class
    field.classList.add('error');
    
    // Create error message
    const errorDiv = document.createElement('div');
    errorDiv.className = 'field-error';
    errorDiv.textContent = message;
    
    field.parentNode.appendChild(errorDiv);
}

/**
 * Remove Field Error
 */
function removeFieldError(field) {
    if (!field) return;
    
    field.classList.remove('error');
    
    const existingError = field.parentNode.querySelector('.field-error');
    if (existingError) {
        existingError.remove();
    }
}

/**
 * Password Strength Indicator
 */
function checkPasswordStrength(password) {
    let strength = 0;
    const feedback = [];
    
    if (password.length >= 8) {
        strength++;
    } else {
        feedback.push('At least 8 characters');
    }
    
    if (/[A-Z]/.test(password)) {
        strength++;
    } else {
        feedback.push('Uppercase letter');
    }
    
    if (/[a-z]/.test(password)) {
        strength++;
    } else {
        feedback.push('Lowercase letter');
    }
    
    if (/[0-9]/.test(password)) {
        strength++;
    } else {
        feedback.push('Number');
    }
    
    if (/[^A-Za-z0-9]/.test(password)) {
        strength++;
    }
    
    return { strength, feedback };
}

/**
 * Update Password Strength Indicator
 */
function updatePasswordStrength(password) {
    const indicator = document.getElementById('passwordStrength');
    if (!indicator) return;
    
    const { strength, feedback } = checkPasswordStrength(password);
    
    // Update UI based on strength
    const strengthLabels = ['Very Weak', 'Weak', 'Fair', 'Good', 'Strong', 'Very Strong'];
    const strengthColors = ['#ef4444', '#f97316', '#eab308', '#84cc16', '#22c55e', '#10b981'];
    
    indicator.textContent = strength > 0 ? strengthLabels[strength - 1] : '';
    indicator.style.color = strength > 0 ? strengthColors[strength - 1] : '';
    
    // Add strength bar
    const strengthBar = document.getElementById('strengthBar');
    if (strengthBar) {
        strengthBar.style.width = `${(strength / 6) * 100}%`;
        strengthBar.style.backgroundColor = strength > 0 ? strengthColors[strength - 1] : '';
    }
}

// Export functions
window.isValidEmail = isValidEmail;
window.isValidPassword = isValidPassword;
window.checkPasswordStrength = checkPasswordStrength;
window.updatePasswordStrength = updatePasswordStrength;
