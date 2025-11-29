/**
 * Authentication JavaScript
 * Aunt Joy's Restaurant
 */

// Password strength checker
function checkPasswordStrength(password) {
    let strength = 0;
    
    if (password.length >= 8) strength++;
    if (password.match(/[a-z]/) && password.match(/[A-Z]/)) strength++;
    if (password.match(/[0-9]/)) strength++;
    if (password.match(/[^a-zA-Z0-9]/)) strength++;
    
    return strength;
}

// Update password strength indicator
function updatePasswordStrength(passwordInput, strengthBar) {
    passwordInput.addEventListener('input', (e) => {
        const password = e.target.value;
        const strength = checkPasswordStrength(password);
        
        strengthBar.className = 'password-strength-bar';
        
        if (strength <= 1) {
            strengthBar.classList.add('weak');
        } else if (strength <= 3) {
            strengthBar.classList.add('medium');
        } else {
            strengthBar.classList.add('strong');
        }
    });
}

// Email validation
function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

// Phone validation (Malawi format)
function validatePhone(phone) {
    const cleaned = phone.replace(/\s+/g, '');
    const re = /^(0|\+265)[0-9]{9}$/;
    return re.test(cleaned);
}

// Form validation
function validateAuthForm(formId) {
    const form = document.getElementById(formId);
    if (!form) return false;
    
    let isValid = true;
    
    // Check required fields
    const requiredFields = form.querySelectorAll('input[required], textarea[required], select[required]');
    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            field.classList.add('error');
            isValid = false;
        } else {
            field.classList.remove('error');
        }
    });
    
    // Validate email if present
    const emailField = form.querySelector('input[type="email"]');
    if (emailField && emailField.value && !validateEmail(emailField.value)) {
        emailField.classList.add('error');
        isValid = false;
    }
    
    // Validate phone if present
    const phoneField = form.querySelector('input[type="tel"]');
    if (phoneField && phoneField.value && !validatePhone(phoneField.value)) {
        phoneField.classList.add('error');
        isValid = false;
    }
    
    // Validate password match if confirm password exists
    const password = form.querySelector('input[name="password"]');
    const confirmPassword = form.querySelector('input[name="confirm_password"]');
    
    if (password && confirmPassword && password.value !== confirmPassword.value) {
        confirmPassword.classList.add('error');
        isValid = false;
    }
    
    return isValid;
}

// Clear error on input
document.addEventListener('input', (e) => {
    if (e.target.matches('input, textarea, select')) {
        e.target.classList.remove('error');
        const errorMsg = e.target.nextElementSibling;
        if (errorMsg && errorMsg.classList.contains('error-message')) {
            errorMsg.classList.remove('show');
        }
    }
});

// Show/Hide password toggle
function initPasswordToggle() {
    const passwordFields = document.querySelectorAll('input[type="password"]');
    
    passwordFields.forEach(field => {
        const wrapper = document.createElement('div');
        wrapper.style.position = 'relative';
        field.parentNode.insertBefore(wrapper, field);
        wrapper.appendChild(field);
        
        const toggle = document.createElement('button');
        toggle.type = 'button';
        toggle.innerHTML = '👁️';
        toggle.style.cssText = 'position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer;';
        
        toggle.addEventListener('click', () => {
            if (field.type === 'password') {
                field.type = 'text';
                toggle.innerHTML = '👁️‍🗨️';
            } else {
                field.type = 'password';
                toggle.innerHTML = '👁️';
            }
        });
        
        wrapper.appendChild(toggle);
    });
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', () => {
    // Initialize password strength checker if it exists
    const passwordInput = document.getElementById('password');
    const strengthBar = document.getElementById('strengthBar');
    
    if (passwordInput && strengthBar) {
        updatePasswordStrength(passwordInput, strengthBar);
    }
    
    // Uncomment to enable password toggle
    // initPasswordToggle();
});

// Export functions for use in other files
if (typeof module !== 'undefined' && module.exports) {
    module.exports = {
        validateEmail,
        validatePhone,
        validateAuthForm,
        checkPasswordStrength
    };
}