class AuthManager {
    constructor() {
        this.isAuthenticated = false;
        this.user = null;
        this.csrfToken = null;
        
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('logout') === 'true') {
            console.log('🚪 LOGOUT DETECTED - Clearing all auth data');
            this.performLogout();
        }
        
        this.init();
    }

    init() {
        this.generateCSRFToken();
        this.setupEventListeners();
        this.checkExistingAuth();
        console.log('🔐 Auth Manager initialized');
    }

    generateCSRFToken() {
        this.csrfToken = this.generateRandomToken(32);
        const csrfField = document.getElementById('csrfToken');
        if (csrfField) {
            csrfField.value = this.csrfToken;
        }
        console.log('🛡️ CSRF Token generated');
    }

    generateRandomToken(length) {
        const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
        let result = '';
        for (let i = 0; i < length; i++) {
            result += chars.charAt(Math.floor(Math.random() * chars.length));
        }
        return result;
    }

    setupEventListeners() {
        const loginForm = document.getElementById('loginForm');
        if (loginForm) {
            loginForm.addEventListener('submit', (e) => {
                e.preventDefault();
                this.handleLogin();
            });
        }

        const registerForm = document.getElementById('registerForm');
        if (registerForm) {
            registerForm.addEventListener('submit', (e) => {
                e.preventDefault();
                this.handleRegister();
            });
        }

        this.setupPasswordToggle();
        this.setupRealTimeValidation();
        this.setupLogoutHandlers();
    }

    setupPasswordToggle() {
        const toggleButtons = document.querySelectorAll('.password-toggle');
        toggleButtons.forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                this.togglePasswordVisibility(btn);
            });
        });
    }

    togglePasswordVisibility(toggleButton) {
        const toggleIcon = toggleButton.querySelector('i');
        const inputId = toggleButton.previousElementSibling?.id;
        const passwordInput = inputId ? document.getElementById(inputId) : null;
        
        if (!passwordInput) {
            const parent = toggleButton.closest('.input-group');
            const input = parent ? parent.querySelector('input[type="password"], input[type="text"]') : null;
            if (input) {
                const show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                if (toggleIcon) {
                    toggleIcon.classList.toggle('fa-eye', !show);
                    toggleIcon.classList.toggle('fa-eye-slash', show);
                }
                toggleButton.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
            }
        } else {
            const show = passwordInput.type === 'password';
            passwordInput.type = show ? 'text' : 'password';
            if (toggleIcon) {
                toggleIcon.classList.toggle('fa-eye', !show);
                toggleIcon.classList.toggle('fa-eye-slash', show);
            }
            toggleButton.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
        }
    }

    setupRealTimeValidation() {
        const emailInput = document.getElementById('email');
        const passwordInput = document.getElementById('password');
        const fullNameInput = document.getElementById('fullName');
        const phoneInput = document.getElementById('phone');
        const confirmPasswordInput = document.getElementById('confirmPassword');

        if (emailInput) {
            emailInput.addEventListener('blur', () => this.validateEmail());
            emailInput.addEventListener('input', () => {
                if (emailInput.classList.contains('error')) {
                    this.validateEmail();
                }
            });
        }

        if (passwordInput) {
            passwordInput.addEventListener('blur', () => this.validatePassword());
            passwordInput.addEventListener('input', () => {
                this.updatePasswordStrength();
                if (passwordInput.classList.contains('error')) {
                    this.validatePassword();
                }
            });
        }

        if (fullNameInput) {
            fullNameInput.addEventListener('blur', () => this.validateFullName());
            fullNameInput.addEventListener('input', () => {
                if (fullNameInput.classList.contains('error')) {
                    this.validateFullName();
                }
            });
        }

        if (phoneInput) {
            phoneInput.addEventListener('blur', () => this.validatePhone());
            phoneInput.addEventListener('input', () => {
                if (phoneInput.classList.contains('error')) {
                    this.validatePhone();
                }
            });
        }

        if (confirmPasswordInput) {
            confirmPasswordInput.addEventListener('blur', () => this.validateConfirmPassword());
            confirmPasswordInput.addEventListener('input', () => {
                if (confirmPasswordInput.classList.contains('error')) {
                    this.validateConfirmPassword();
                }
            });
        }
    }

    validateEmail() {
        const emailInput = document.getElementById('email');
        const errorElement = document.getElementById('emailError');
        const email = emailInput.value.trim();

        if (!email) {
            this.showFieldError(emailInput, errorElement, 'Email address is required');
            return false;
        }

        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
            this.showFieldError(emailInput, errorElement, 'Please enter a valid email address');
            return false;
        }

        this.clearFieldError(emailInput, errorElement);
        return true;
    }

    validatePassword() {
        const passwordInput = document.getElementById('password');
        const errorElement = document.getElementById('passwordError');
        const password = passwordInput.value;

        if (!password) {
            this.showFieldError(passwordInput, errorElement, 'Password is required');
            return false;
        }

        if (password.length < 6) {
            this.showFieldError(passwordInput, errorElement, 'Password must be at least 6 characters');
            return false;
        }

        this.clearFieldError(passwordInput, errorElement);
        return true;
    }

    validateFullName() {
        const input = document.getElementById('fullName');
        const errorElement = document.getElementById('fullNameError');
        const name = input.value.trim();

        if (!name) {
            this.showFieldError(input, errorElement, 'Full name is required');
            return false;
        }

        if (name.length < 3) {
            this.showFieldError(input, errorElement, 'Full name must be at least 3 characters');
            return false;
        }

        this.clearFieldError(input, errorElement);
        return true;
    }

    validatePhone() {
        const input = document.getElementById('phone');
        const errorElement = document.getElementById('phoneError');
        const phone = input.value.trim();

        if (!phone) {
            this.showFieldError(input, errorElement, 'Phone number is required');
            return false;
        }

        const phoneRegex = /^[\d\s\-\+\(\)]+$/;
        if (!phoneRegex.test(phone) || phone.replace(/\D/g, '').length < 10) {
            this.showFieldError(input, errorElement, 'Please enter a valid phone number');
            return false;
        }

        this.clearFieldError(input, errorElement);
        return true;
    }

    validateConfirmPassword() {
        const passwordInput = document.getElementById('password');
        const confirmInput = document.getElementById('confirmPassword');
        const errorElement = document.getElementById('confirmPasswordError');

        if (!confirmInput.value) {
            this.showFieldError(confirmInput, errorElement, 'Please confirm your password');
            return false;
        }

        if (passwordInput.value !== confirmInput.value) {
            this.showFieldError(confirmInput, errorElement, 'Passwords do not match');
            return false;
        }

        this.clearFieldError(confirmInput, errorElement);
        return true;
    }

    validateTerms() {
        const checkbox = document.getElementById('agreeTerms');
        const errorElement = document.getElementById('termsError');

        if (!checkbox.checked) {
            if (errorElement) {
                errorElement.textContent = 'You must agree to the terms and conditions';
                errorElement.classList.add('show');
            }
            return false;
        }

        if (errorElement) {
            errorElement.classList.remove('show');
            errorElement.textContent = '';
        }
        return true;
    }

    updatePasswordStrength() {
        const passwordInput = document.getElementById('password');
        if (!passwordInput) return;

        const password = passwordInput.value;
        const strengthBar = document.getElementById('strengthBar');
        const strengthText = document.getElementById('strengthText');

        if (password.length === 0) {
            if (strengthBar) strengthBar.className = 'strength-bar';
            if (strengthText) strengthText.textContent = '';
            return;
        }

        let score = 0;
        if (password.length >= 8) score += 2;
        else if (password.length >= 6) score += 1;
        if (/[A-Z]/.test(password)) score += 1;
        if (/[0-9]/.test(password)) score += 1;
        if (/[^A-Za-z0-9]/.test(password)) score += 1;

        if (strengthBar) {
            strengthBar.className = 'strength-bar';
            if (score < 2) {
                strengthBar.classList.add('strength-weak');
                if (strengthText) {
                    strengthText.className = 'strength-text strength-weak-text';
                    strengthText.textContent = 'Weak password';
                }
            } else if (score < 4) {
                strengthBar.classList.add('strength-medium');
                if (strengthText) {
                    strengthText.className = 'strength-text strength-medium-text';
                    strengthText.textContent = 'Medium password';
                }
            } else {
                strengthBar.classList.add('strength-strong');
                if (strengthText) {
                    strengthText.className = 'strength-text strength-strong-text';
                    strengthText.textContent = 'Strong password';
                }
            }
        }

        this.updateRequirements(password);
    }

    updateRequirements(password) {
        const reqLength = document.getElementById('reqLength');
        const reqUppercase = document.getElementById('reqUppercase');
        const reqNumber = document.getElementById('reqNumber');

        if (reqLength) {
            this.updateRequirementItem(reqLength, password.length >= 8);
        }
        if (reqUppercase) {
            this.updateRequirementItem(reqUppercase, /[A-Z]/.test(password));
        }
        if (reqNumber) {
            this.updateRequirementItem(reqNumber, /[0-9]/.test(password));
        }
    }

    updateRequirementItem(element, isValid) {
        element.classList.remove('valid', 'invalid');
        element.classList.add(isValid ? 'valid' : 'invalid');

        const icon = element.querySelector('.requirement-icon i');
        if (icon) {
            icon.className = isValid ? 'fas fa-check-circle' : 'fas fa-circle';
        }
    }

    showFieldError(input, errorElement, message) {
        input.classList.add('error');
        input.classList.remove('success');
        if (errorElement) {
            errorElement.textContent = message;
            errorElement.classList.add('show');
        }
    }

    clearFieldError(input, errorElement) {
        input.classList.remove('error');
        input.classList.add('success');
        if (errorElement) {
            errorElement.classList.remove('show');
            errorElement.textContent = '';
        }
    }

    setupLogoutHandlers() {
        document.addEventListener('click', (e) => {
            const logoutLink = e.target.closest('.logout, [href*="logout"]');
            if (logoutLink) {
                e.preventDefault();
                this.handleLogout();
            }
        });
    }

    async handleLogin() {
        if (!this.validateEmail() || !this.validatePassword()) {
            this.showNotification('Please fix the errors in the form', 'error');
            this.shakeForm('loginForm');
            return;
        }

        try {
            const loginBtn = document.getElementById('loginBtn');
            this.setLoadingState(loginBtn, true);

            const email = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value;
            const rememberMe = document.getElementById('rememberMe')?.checked || false;

            console.log('🔐 Attempting login for:', email);

            const response = await fetch('../../api/auth/login.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-Token': this.csrfToken
                },
                body: JSON.stringify({
                    email: email,
                    password: password,
                    remember_me: rememberMe,
                    csrf_token: this.csrfToken
                })
            });

            const data = await response.json();
            console.log('📦 API Response:', data);

            if (data.success && data.user) {
                await this.handleSuccessfulLogin(data);
            } else {
                throw new Error(data.message || 'Login failed. Please check your credentials.');
            }

        } catch (error) {
            console.error('❌ Login error:', error);
            this.handleLoginError(error.message);
            this.setLoadingState(document.getElementById('loginBtn'), false);
        }
    }

    async handleSuccessfulLogin(responseData) {
        const user = responseData.user;

        this.user = user;
        this.isAuthenticated = true;

        const sessionData = {
            user: user,
            timestamp: Date.now(),
            expires: responseData.remember_me ? Date.now() + (30 * 24 * 60 * 60 * 1000) : Date.now() + (2 * 60 * 60 * 1000)
        };

        localStorage.setItem('auth_session', JSON.stringify(sessionData));
        sessionStorage.setItem('current_user', JSON.stringify(user));

        if (responseData.token) {
            localStorage.setItem('auth_token', responseData.token);
        }

        console.log('✅ Login successful:', user);

        this.showNotification(`Welcome back, ${user.full_name || user.first_name || 'User'}!`, 'success');

        setTimeout(() => {
            this.redirectAfterLogin(user.role, responseData.redirect_to);
        }, 1500);
    }

    handleLoginError(errorMessage) {
        const errorDiv = document.getElementById('formError');
        if (errorDiv) {
            errorDiv.textContent = errorMessage;
            errorDiv.classList.add('show');
        }

        this.showNotification(errorMessage, 'error');
        this.shakeForm('loginForm');

        console.warn('🔐 Security: Failed login attempt', {
            email: document.getElementById('email').value,
            timestamp: new Date().toISOString()
        });
    }

    async handleRegister() {
        const allValid = 
            this.validateFullName() &&
            this.validateEmail() &&
            this.validatePhone() &&
            this.validatePassword() &&
            this.validateConfirmPassword() &&
            this.validateTerms();

        if (!allValid) {
            this.showNotification('Please fix the errors in the form', 'error');
            this.shakeForm('registerForm');
            return;
        }

        try {
            const registerBtn = document.getElementById('registerBtn');
            this.setLoadingState(registerBtn, true);

            const formData = {
                full_name: document.getElementById('fullName').value.trim(),
                email: document.getElementById('email').value.trim(),
                phone: document.getElementById('phone').value.trim(),
                password: document.getElementById('password').value,
                confirm_password: document.getElementById('confirmPassword').value,
                agree_terms: document.getElementById('agreeTerms').checked,
                agree_marketing: document.getElementById('agreeMarketing')?.checked || false,
                csrf_token: this.csrfToken
            };

            console.log('📝 Attempting registration for:', formData.email);

            const response = await fetch('../../api/auth/register.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-Token': this.csrfToken
                },
                body: JSON.stringify(formData)
            });

            const data = await response.json();
            console.log('📦 API Response:', data);

            if (data.success && data.user) {
                await this.handleSuccessfulRegistration(data);
            } else {
                throw new Error(data.message || 'Registration failed. Please try again.');
            }

        } catch (error) {
            console.error('❌ Registration error:', error);
            this.handleRegistrationError(error.message);
            this.setLoadingState(document.getElementById('registerBtn'), false);
        }
    }

    async handleSuccessfulRegistration(responseData) {
        const user = responseData.user;

        this.user = user;
        this.isAuthenticated = true;

        const sessionData = {
            user: user,
            timestamp: Date.now(),
            expires: Date.now() + (2 * 60 * 60 * 1000)
        };

        localStorage.setItem('auth_session', JSON.stringify(sessionData));
        sessionStorage.setItem('current_user', JSON.stringify(user));

        if (responseData.token) {
            localStorage.setItem('auth_token', responseData.token);
        }

        console.log('✅ Registration successful:', user);

        this.showNotification('Account created successfully!', 'success');

        setTimeout(() => {
            this.redirectAfterLogin(user.role, responseData.redirect_to);
        }, 1500);
    }

    handleRegistrationError(errorMessage) {
        const errorDiv = document.getElementById('formError');
        if (errorDiv) {
            errorDiv.textContent = errorMessage;
            errorDiv.classList.add('show');
        }

        this.showNotification(errorMessage, 'error');
        this.shakeForm('registerForm');

        console.warn('📝 Security: Failed registration attempt', {
            email: document.getElementById('email').value,
            timestamp: new Date().toISOString()
        });
    }

    redirectAfterLogin(role, redirectPath = null) {
        if (redirectPath) {
            window.location.href = redirectPath;
            return;
        }

        const returnUrl = new URLSearchParams(window.location.search).get('returnUrl');
        if (returnUrl) {
            window.location.href = returnUrl;
            return;
        }

        const redirectPaths = {
            'customer': '../customer/dashboard.php',
            'admin': '../admin/dashboard.php',
            'sales': '../sales/dashboard.php',
            'manager': '../manager/dashboard.php'
        };

        const finalPath = redirectPaths[role] || '../public/homepage.php';
        window.location.href = finalPath;
    }

    async handleLogout() {
        try {
            console.log('🚪 Initiating logout...');

            const response = await fetch('../../api/auth/logout.php', {
                method: 'POST',
                credentials: 'include',
                headers: {
                    'Content-Type': 'application/json',
                }
            });

            const data = await response.json();

            if (data.success) {
                this.performLogout();
                this.showNotification('Logged out successfully', 'success');

                setTimeout(() => {
                    window.location.href = '../auth/login.php';
                }, 1000);
            } else {
                throw new Error(data.message || 'Logout failed');
            }

        } catch (error) {
            console.error('❌ Logout error:', error);
            this.performLogout();
            this.showNotification('Logged out successfully', 'success');
            setTimeout(() => {
                window.location.href = '../auth/login.php';
            }, 1000);
        }
    }

    performLogout() {
        localStorage.removeItem('auth_session');
        localStorage.removeItem('current_user');
        localStorage.removeItem('auth_token');
        sessionStorage.clear();

        this.clearAllCookies();

        this.isAuthenticated = false;
        this.user = null;

        console.log('✅ Client-side logout completed');
    }

    clearAllCookies() {
        const cookies = document.cookie.split(';');
        for (let cookie of cookies) {
            const eqPos = cookie.indexOf('=');
            const name = eqPos > -1 ? cookie.substr(0, eqPos).trim() : cookie.trim();
            if (name.includes('auth') || name.includes('session') || name.includes('token')) {
                document.cookie = `${name}=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;`;
            }
        }
    }

    showNotification(message, type = 'info') {
        const existingNotifications = document.querySelectorAll('.auth-notification');
        existingNotifications.forEach(notification => notification.remove());

        const notification = document.createElement('div');
        notification.className = `auth-notification auth-notification-${type}`;
        notification.setAttribute('role', 'alert');
        notification.setAttribute('aria-live', 'polite');

        const icons = {
            success: '<i class="fa-solid fa-circle-check"></i>',
            error: '<i class="fa-solid fa-circle-xmark"></i>',
            warning: '<i class="fa-solid fa-triangle-exclamation"></i>',
            info: '<i class="fa-solid fa-circle-info"></i>'
        };

        notification.innerHTML = `
            <span class="notification-icon">${icons[type] || icons.info}</span>
            <span class="notification-message">${message}</span>
            <button class="notification-close" aria-label="Close notification">×</button>
        `;

        notification.style.cssText = `
            position: fixed;
            top: 80px;
            right: 20px;
            padding: 12px 16px;
            border-radius: var(--radius-lg);
            color: white;
            z-index: 10000;
            animation: slideInRight 0.3s ease-out;
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: var(--font-weight-medium);
            box-shadow: var(--shadow-lg);
            max-width: 400px;
        `;

        const backgrounds = {
            success: 'var(--success)',
            error: 'var(--error)',
            warning: 'var(--warning)',
            info: 'var(--primary-500)'
        };
        notification.style.background = backgrounds[type] || backgrounds.info;

        notification.querySelector('.notification-close').addEventListener('click', () => {
            notification.remove();
        });

        document.body.appendChild(notification);

        setTimeout(() => {
            if (notification.parentNode) {
                notification.style.animation = 'slideOutRight 0.3s ease-in';
                setTimeout(() => notification.remove(), 300);
            }
        }, 5000);
    }

    setLoadingState(buttonEl, isLoading) {
        if (!buttonEl) return;
        const btnText = buttonEl.querySelector('.btn-text');
        const btnLoading = buttonEl.querySelector('.btn-loading');

        if (isLoading) {
            buttonEl.setAttribute('disabled', 'true');
            if (btnText) btnText.style.opacity = '0';
            if (btnLoading) btnLoading.style.display = 'flex';
        } else {
            buttonEl.removeAttribute('disabled');
            if (btnText) btnText.style.opacity = '';
            if (btnLoading) btnLoading.style.display = 'none';
        }
    }

    shakeForm(formId) {
        const form = document.getElementById(formId);
        if (!form) return;
        form.classList.add('shake');
        setTimeout(() => form.classList.remove('shake'), 600);
    }

    getCurrentUser() {
        return this.user;
    }

    isUserAuthenticated() {
        return this.isAuthenticated;
    }

    checkExistingAuth() {
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('logout') === 'true') {
            console.log('🚪 Logout in progress - skipping auth restoration');
            return;
        }

        try {
            const session = localStorage.getItem('auth_session');
            if (session) {
                const parsed = JSON.parse(session);
                if (parsed && parsed.user) {
                    this.user = parsed.user;
                    if (!parsed.expires || Date.now() < parsed.expires) {
                        this.isAuthenticated = true;
                    } else {
                        this.isAuthenticated = false;
                        localStorage.removeItem('auth_session');
                    }
                }
            }
        } catch (err) {
            console.warn('Error while checking existing auth:', err);
            this.isAuthenticated = false;
        }
    }

    hasRole(role) {
        return this.isAuthenticated && this.user && this.user.role === role;
    }

    async requireAuth(allowedRoles = []) {
        if (!this.isAuthenticated) {
            try {
                const response = await fetch('../../api/auth/session.php', {
                    credentials: 'include'
                });
                const data = await response.json();

                if (data.authenticated) {
                    this.isAuthenticated = true;
                    this.user = data.user;

                    if (allowedRoles.length > 0 && !allowedRoles.includes(data.user.role)) {
                        window.location.href = '../public/access-denied.php';
                        return false;
                    }
                    return true;
                } else {
                    window.location.href = '../auth/login.php';
                    return false;
                }
            } catch (error) {
                console.error('Auth check failed:', error);
                window.location.href = '../auth/login.php';
                return false;
            }
        }

        if (allowedRoles.length > 0 && this.user && !allowedRoles.includes(this.user.role)) {
            window.location.href = '../public/access-denied.php';
            return false;
        }

        return true;
    }
}

document.addEventListener('DOMContentLoaded', () => {
    window.authManager = new AuthManager();
});

window.AuthManager = AuthManager;

if (!document.querySelector('#auth-notification-styles')) {
    const style = document.createElement('style');
    style.id = 'auth-notification-styles';
    style.textContent = `
        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(100%);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        @keyframes slideOutRight {
            from {
                opacity: 1;
                transform: translateX(0);
            }
            to {
                opacity: 0;
                transform: translateX(100%);
            }
        }
        
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }
        
        .shake {
            animation: shake 0.5s ease-in-out;
        }
        
        .notification-close {
            background: none;
            border: none;
            color: inherit;
            font-size: 1.125rem;
            cursor: pointer;
            padding: 0;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-left: auto;
            opacity: 0.8;
            transition: opacity 0.2s;
        }
        
        .notification-close:hover {
            opacity: 1;
        }
        
        .form-input.error {
            border-color: var(--error);
            background-color: rgba(239, 68, 68, 0.05);
        }
        
        .form-input.success {
            border-color: var(--success);
        }
        
        .error-message.show {
            display: block;
            color: var(--error);
            font-size: 0.875rem;
            margin-top: 4px;
        }
        
        .password-requirements {
            display: none;
            margin-top: 8px;
        }
        
        .requirement-item.valid {
            color: var(--success);
        }
        
        .requirement-item.invalid {
            color: var(--error);
        }
    `;
    document.head.appendChild(style);
}

console.log('🔐 auth-manager.js loaded successfully');
