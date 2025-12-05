/**
 * Profile Page Interactivity
 * Levvie-Livvie Design System
 */

document.addEventListener('DOMContentLoaded', function() {
    initProfilePage();
});

function initProfilePage() {
    // Initialize password toggle visibility
    initPasswordToggle();
    
    // Initialize password strength indicator
    initPasswordStrength();
    
    // Initialize form validation
    initFormValidation();
    
    // Initialize alert close functionality
    initAlertClose();
    
    // Initialize smooth animations
    initAnimations();
}

function initPasswordToggle() {
    const toggleButtons = document.querySelectorAll('.toggle-password');
    
    toggleButtons.forEach(button => {
        button.addEventListener('click', function() {
            const input = this.parentElement.querySelector('input');
            const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
            input.setAttribute('type', type);
            
            // Toggle icon
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });
    });
}

function initPasswordStrength() {
    const passwordInput = document.getElementById('new_password');
    const confirmInput = document.getElementById('confirm_password');
    const strengthBar = document.getElementById('passwordStrength');
    const strengthText = document.getElementById('passwordStrengthText');
    
    if (!passwordInput) return;
    
    passwordInput.addEventListener('input', function() {
        const password = this.value;
        const strength = calculatePasswordStrength(password);
        
        // Update strength bar
        strengthBar.className = 'strength-fill';
        strengthBar.classList.add(strength.class);
        strengthBar.style.width = strength.width;
        
        // Update text
        strengthText.textContent = strength.text;
        strengthText.style.color = strength.color;
        
        // Validate password match
        if (confirmInput.value) {
            validatePasswordMatch();
        }
    });
    
    if (confirmInput) {
        confirmInput.addEventListener('input', validatePasswordMatch);
    }
    
    function calculatePasswordStrength(password) {
        if (!password) {
            return {
                class: '',
                width: '0%',
                text: 'Password strength',
                color: 'var(--neutral-600)'
            };
        }
        
        let score = 0;
        
        // Length check
        if (password.length >= 8) score++;
        if (password.length >= 12) score++;
        
        // Complexity checks
        if (/[A-Z]/.test(password)) score++;
        if (/[a-z]/.test(password)) score++;
        if (/[0-9]/.test(password)) score++;
        if (/[^A-Za-z0-9]/.test(password)) score++;
        
        // Determine strength level
        if (score <= 2) {
            return {
                class: 'weak',
                width: '33%',
                text: 'Weak password',
                color: 'var(--error)'
            };
        } else if (score <= 4) {
            return {
                class: 'medium',
                width: '66%',
                text: 'Medium strength',
                color: 'var(--warning)'
            };
        } else {
            return {
                class: 'strong',
                width: '100%',
                text: 'Strong password',
                color: 'var(--success)'
            };
        }
    }
    
    function validatePasswordMatch() {
        const password = passwordInput.value;
        const confirm = confirmInput.value;
        
        if (!confirm) return;
        
        if (password !== confirm) {
            confirmInput.style.borderColor = 'var(--error)';
            confirmInput.style.boxShadow = '0 0 0 4px rgba(244, 67, 54, 0.1)';
        } else {
            confirmInput.style.borderColor = 'var(--success)';
            confirmInput.style.boxShadow = '0 0 0 4px rgba(76, 175, 80, 0.1)';
        }
    }
}

function initFormValidation() {
    const profileForm = document.getElementById('profileForm');
    const passwordForm = document.getElementById('passwordForm');
    
    if (profileForm) {
        profileForm.addEventListener('submit', function(e) {
            if (!validateProfileForm()) {
                e.preventDefault();
            }
        });
    }
    
    if (passwordForm) {
        passwordForm.addEventListener('submit', function(e) {
            if (!validatePasswordForm()) {
                e.preventDefault();
            }
        });
    }
    
    function validateProfileForm() {
        const nameInput = document.getElementById('name');
        const phoneInput = document.getElementById('phone');
        
        let isValid = true;
        
        // Validate name
        if (!nameInput.value.trim()) {
            showFieldError(nameInput, 'Name is required');
            isValid = false;
        } else {
            clearFieldError(nameInput);
        }
        
        // Validate phone (if provided)
        if (phoneInput.value && !/^[\d\s\-\+\(\)]{10,20}$/.test(phoneInput.value)) {
            showFieldError(phoneInput, 'Please enter a valid phone number');
            isValid = false;
        } else {
            clearFieldError(phoneInput);
        }
        
        return isValid;
    }
    
    function validatePasswordForm() {
        const currentPassword = document.getElementById('current_password');
        const newPassword = document.getElementById('new_password');
        const confirmPassword = document.getElementById('confirm_password');
        
        let isValid = true;
        
        // Validate current password
        if (!currentPassword.value) {
            showFieldError(currentPassword, 'Current password is required');
            isValid = false;
        } else {
            clearFieldError(currentPassword);
        }
        
        // Validate new password
        if (!newPassword.value) {
            showFieldError(newPassword, 'New password is required');
            isValid = false;
        } else if (newPassword.value.length < 8) {
            showFieldError(newPassword, 'Password must be at least 8 characters');
            isValid = false;
        } else {
            clearFieldError(newPassword);
        }
        
        // Validate password match
        if (newPassword.value !== confirmPassword.value) {
            showFieldError(confirmPassword, 'Passwords do not match');
            isValid = false;
        } else {
            clearFieldError(confirmPassword);
        }
        
        return isValid;
    }
    
    function showFieldError(input, message) {
        const formGroup = input.closest('.form-group');
        let errorElement = formGroup.querySelector('.field-error');
        
        if (!errorElement) {
            errorElement = document.createElement('div');
            errorElement.className = 'field-error';
            formGroup.appendChild(errorElement);
        }
        
        errorElement.textContent = message;
        errorElement.style.color = 'var(--error)';
        errorElement.style.fontSize = '0.8125rem';
        errorElement.style.marginTop = 'var(--space-2)';
        
        input.style.borderColor = 'var(--error)';
        input.style.boxShadow = '0 0 0 4px rgba(244, 67, 54, 0.1)';
    }
    
    function clearFieldError(input) {
        const formGroup = input.closest('.form-group');
        const errorElement = formGroup.querySelector('.field-error');
        
        if (errorElement) {
            errorElement.remove();
        }
        
        input.style.borderColor = '';
        input.style.boxShadow = '';
    }
}

function initAlertClose() {
    const closeButtons = document.querySelectorAll('.alert-close');
    
    closeButtons.forEach(button => {
        button.addEventListener('click', function() {
            const alert = this.closest('.alert-container');
            if (alert) {
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-20px)';
                
                setTimeout(() => {
                    alert.remove();
                }, 300);
            }
        });
    });
    
    // Auto-hide alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert-container');
    alerts.forEach(alert => {
        setTimeout(() => {
            if (alert.parentNode) {
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-20px)';
                
                setTimeout(() => {
                    if (alert.parentNode) {
                        alert.remove();
                    }
                }, 300);
            }
        }, 5000);
    });
}

function initAnimations() {
    // Add scroll animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);
    
    // Observe all cards
    document.querySelectorAll('.card-elevated').forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = 'opacity 0.6s ease-out, transform 0.6s ease-out';
        observer.observe(card);
    });
}

// Helper function for AJAX updates (optional)
async function updateProfile(formData) {
    try {
        const response = await fetch('../../api/profile/update.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(formData)
        });
        
        const result = await response.json();
        
        if (result.success) {
            showSuccessMessage(result.message || 'Profile updated successfully!');
            return true;
        } else {
            showErrorMessage(result.message || 'Failed to update profile');
            return false;
        }
    } catch (error) {
        showErrorMessage('Network error. Please try again.');
        return false;
    }
}

function showSuccessMessage(message) {
    // Create success alert
    const alertContainer = document.querySelector('.alert-container') || createAlertContainer();
    const alert = createAlert('success', message);
    alertContainer.appendChild(alert);
}

function showErrorMessage(message) {
    // Create error alert
    const alertContainer = document.querySelector('.alert-container') || createAlertContainer();
    const alert = createAlert('error', message);
    alertContainer.appendChild(alert);
}

function createAlertContainer() {
    const container = document.createElement('div');
    container.className = 'alert-container';
    document.body.prepend(container);
    return container;
}

function createAlert(type, message) {
    const alert = document.createElement('div');
    alert.className = `alert alert-${type}`;
    alert.innerHTML = `
        <i class="fas fa-${type === 'success' ? 'check' : 'exclamation'}-circle"></i>
        ${message}
        <button class="alert-close">&times;</button>
    `;
    
    // Add close functionality
    const closeBtn = alert.querySelector('.alert-close');
    closeBtn.addEventListener('click', () => alert.remove());
    
    // Auto-remove after 5 seconds
    setTimeout(() => {
        if (alert.parentNode) {
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-20px)';
            setTimeout(() => alert.remove(), 300);
        }
    }, 5000);
    
    return alert;
}