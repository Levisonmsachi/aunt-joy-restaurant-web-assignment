<?php
require_once '../../app/helpers/auth.php';
guestOnly();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account - Aunt Joy's Kitchen</title>
    <link rel="stylesheet" href="../../public/assets/css/public-style.css">
    <link rel="stylesheet" href="../../public/assets/css/auth-files.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="auth-page">
    <!-- Minimal header for auth pages -->
    <div id="auth-header-container"></div>

    <main class="auth-main">
        <div class="auth-container auth-container-register">
            <!-- Left Side - Branding -->
            <div class="auth-branding">
                <div class="brand-content">
                    <a href="../public/homepage.php" class="brand-logo">
                        <div class="logo-icon">
                            <i class="fas fa-utensils"></i>
                        </div>
                        <span class="logo-text">Aunt Joy's Kitchen</span>
                    </a>
                    <div class="brand-message">
                        <h1>Join Us Today!</h1>
                        <p>Create an account to start ordering delicious meals from Aunt Joy's Kitchen with fast delivery and secure payments.</p>
                    </div>
                    <div class="brand-features">
                        <div class="feature">
                            <div class="feature-icon">
                                <i class="fas fa-user-plus"></i>
                            </div>
                            <div class="feature-text">
                                <strong>Easy Setup</strong>
                                <span>Create your account in seconds</span>
                            </div>
                        </div>
                        <div class="feature">
                            <div class="feature-icon">
                                <i class="fas fa-bullseye"></i>
                            </div>
                            <div class="feature-text">
                                <strong>Personalized</strong>
                                <span>Save your preferences</span>
                            </div>
                        </div>
                        <div class="feature">
                            <div class="feature-icon">
                                <i class="fas fa-crown"></i>
                            </div>
                            <div class="feature-text">
                                <strong>Exclusive</strong>
                                <span>Access special offers</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side - Register Form -->
            <div class="auth-form-section">
                <div class="auth-form-container">
                    <!-- Form Header -->
                    <div class="form-header">
                        <h2>Create Account</h2>
                        <p>Join Aunt Joy's family and enjoy delicious meals today</p>
                    </div>

                    <!-- Register Form -->
                    <form class="auth-form register-form" id="registerForm" novalidate>
                        <!-- CSRF Token -->
                        <input type="hidden" id="csrfToken" name="csrf_token">

                        <!-- Full Name Field -->
                        <div class="form-group">
                            <label for="fullName" class="form-label">
                                Full Name
                                <span class="required">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-icon">
                                    <i class="fas fa-user"></i>
                                </span>
                                <input
                                    type="text"
                                    id="fullName"
                                    name="full_name"
                                    required
                                    placeholder="Enter your full name"
                                    class="form-input"
                                    autofocus>
                            </div>
                            <div class="error-message" id="fullNameError"></div>
                        </div>

                        <!-- Email Field -->
                        <div class="form-group">
                            <label for="email" class="form-label">
                                Email Address
                                <span class="required">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-icon">
                                    <i class="fas fa-envelope"></i>
                                </span>
                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    required
                                    autocomplete="email"
                                    placeholder="Enter your email address"
                                    class="form-input">
                            </div>
                            <div class="error-message" id="emailError"></div>
                        </div>

                        <!-- Phone Number Field -->
                        <div class="form-group">
                            <label for="phone" class="form-label">
                                Phone Number
                                <span class="required">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-icon">
                                    <i class="fas fa-mobile-alt"></i>
                                </span>
                                <input
                                    type="tel"
                                    id="phone"
                                    name="phone"
                                    required
                                    placeholder="Enter your phone number"
                                    class="form-input">
                            </div>
                            <div class="error-message" id="phoneError"></div>
                        </div>

                        <!-- Password Field -->
                        <div class="form-group">
                            <label for="password" class="form-label">
                                Password
                                <span class="required">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-icon">
                                    <i class="fas fa-lock"></i>
                                </span>
                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    class="form-input"
                                    placeholder="Create a strong password"
                                    required
                                    autocomplete="new-password">
                                <button type="button" class="password-toggle" id="passwordToggle" aria-label="Show password">
                                    <i class="fas fa-eye" id="passwordToggleIcon"></i>
                                </button>
                            </div>
                            <!-- Password Strength Indicator -->
                            <div class="password-strength">
                                <div class="strength-bar" id="strengthBar"></div>
                            </div>
                            <div class="strength-text" id="strengthText"></div>
                            <div class="password-requirements">
                                <div class="requirement-item" id="reqLength">
                                    <span class="requirement-icon">
                                        <i class="fas fa-circle"></i>
                                    </span>
                                    <span>At least 8 characters</span>
                                </div>
                                <div class="requirement-item" id="reqUppercase">
                                    <span class="requirement-icon">
                                        <i class="fas fa-circle"></i>
                                    </span>
                                    <span>One uppercase letter</span>
                                </div>
                                <div class="requirement-item" id="reqNumber">
                                    <span class="requirement-icon">
                                        <i class="fas fa-circle"></i>
                                    </span>
                                    <span>One number</span>
                                </div>
                            </div>
                            <div class="error-message" id="passwordError"></div>
                        </div>

                        <!-- Confirm Password Field -->
                        <div class="form-group">
                            <label for="confirmPassword" class="form-label">
                                Confirm Password
                                <span class="required">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-icon">
                                    <i class="fas fa-lock"></i>
                                </span>
                                <input
                                    type="password"
                                    id="confirmPassword"
                                    name="confirm_password"
                                    class="form-input"
                                    placeholder="Confirm your password"
                                    required
                                    autocomplete="new-password">
                                <button type="button" class="password-toggle" id="confirmPasswordToggle" aria-label="Show password">
                                    <i class="fas fa-eye" id="confirmPasswordToggleIcon"></i>
                                </button>
                            </div>
                            <div class="error-message" id="confirmPasswordError"></div>
                        </div>

                        <!-- Terms Acceptance -->
                        <div class="form-options">
                            <label class="checkbox-label">
                                <input type="checkbox" id="agreeTerms" name="agree_terms" required>
                                <span class="checkmark"></span>
                                <span>I agree to the <a href="../legal/terms.html" class="terms-link">Terms of Service</a> and <a href="../legal/privacy.html" class="terms-link">Privacy Policy</a></span>
                            </label>
                            <div class="error-message" id="termsError"></div>
                        </div>

                        <!-- Marketing Consent -->
                        <div class="form-options">
                            <label class="checkbox-label checkbox-optional">
                                <input type="checkbox" id="agreeMarketing" name="agree_marketing">
                                <span class="checkmark"></span>
                                <span>Send me special offers and updates</span>
                            </label>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="btn btn-primary btn-large btn-full" id="registerBtn">
                            <span class="btn-text">
                                <i class="fas fa-user-plus"></i> Create Account
                            </span>
                            <div class="btn-loading" style="display: none;">
                                <div class="spinner"></div>
                                <span>Creating Account...</span>
                            </div>
                        </button>

                        <!-- Error Alert -->
                        <div class="alert alert-error" id="formError" style="display: none;"></div>
                    </form>

                    <!-- Divider -->
                    <div class="auth-divider">
                        <span>Already have an account?</span>
                    </div>

                    <!-- Sign In Link -->
                    <div class="auth-switch">
                        <p>Have an account? <a href="login.php" class="auth-link">Sign in</a></p>
                    </div>

                    <!-- Security & Privacy -->
                    <div class="security-privacy">
                        <p class="privacy-text">
                            By creating an account, you agree to our
                            <a href="../legal/terms.html" class="privacy-link">Terms of Service</a>
                            and acknowledge our
                            <a href="../legal/privacy.html" class="privacy-link">Privacy Policy</a>.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Security Badge -->
    <div class="security-badge">
        <div class="badge-content">
            <span class="badge-icon">
                <i class="fas fa-lock"></i>
            </span>
            <span>Secure Connection</span>
        </div>
    </div>

    <!-- JavaScript Files -->
    <script src="../../public/assets/js/auth-manager.js"></script>

    <!-- Load Auth Header -->
    <script>
        document.addEventListener('DOMContentLoaded', async function() {
            try {
                const response = await fetch('../partials/header.php');
                const html = await response.text();
                document.getElementById('auth-header-container').innerHTML = html;
                
                const script = document.createElement('script');
                script.src = '../../public/assets/js/public-header.js';
                document.body.appendChild(script);
            } catch (error) {
                console.error('Error loading auth header:', error);
            }
        });
    </script>
</body>

</html>
