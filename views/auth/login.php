<?php
require_once '../../app/helpers/auth.php';
guestOnly();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In - Aunt Joy's Kitchen</title>
    <link rel="stylesheet" href="../../public/assets/css/public-style.css">
    <link rel="stylesheet" href="../../public/assets/css/auth-files.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
</head>

<body class="auth-page">
    <!-- Minimal header for auth pages -->
    <div id="auth-header-container"></div>

    <main class="auth-main">
        <div class="auth-container">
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
                        <h1>Welcome Back!</h1>
                        <p>Sign in to your account to continue enjoying our delicious meals and manage your orders.</p>
                    </div>
                    <div class="brand-features">
                        <div class="feature">
                            <div class="feature-icon">
                                <i class="fas fa-truck-fast"></i>
                            </div>
                            <div class="feature-text">
                                <strong>Fast Delivery</strong>
                                <span>25-35 minutes</span>
                            </div>
                        </div>
                        <div class="feature">
                            <div class="feature-icon">
                                <i class="fas fa-leaf"></i>
                            </div>
                            <div class="feature-text">
                                <strong>Fresh Meals</strong>
                                <span>Prepared daily</span>
                            </div>
                        </div>
                        <div class="feature">
                            <div class="feature-icon">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                            <div class="feature-text">
                                <strong>Secure</strong>
                                <span>Your data is protected</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side - Login Form -->
            <div class="auth-form-section">
                <div class="auth-form-container">
                    <!-- Form Header -->
                    <div class="form-header">
                        <h2>Sign In</h2>
                        <p>Use your email and password to access your account</p>
                    </div>

                    <!-- Login Form -->
                    <form class="auth-form" id="loginForm" novalidate>
                        <!-- CSRF Token -->
                        <input type="hidden" id="csrfToken" name="csrf_token">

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
                                    class="form-input"
                                    autofocus>
                            </div>
                            <div class="error-message" id="emailError"></div>
                        </div>

                        <!-- Password Field -->
                        <div class="form-group">
                            <div class="password-header">
                                <label for="password" class="form-label">
                                    Password
                                    <span class="required">*</span>
                                </label>
                                <a href="forgot-password.html" class="forgot-password-link">
                                    Forgot password?
                                </a>
                            </div>
                            <div class="input-group">
                                <span class="input-icon">
                                    <i class="fas fa-lock"></i>
                                </span>
                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    class="form-input"
                                    placeholder="Enter your password"
                                    required
                                    autocomplete="current-password">
                                <button type="button" class="password-toggle" id="passwordToggle" aria-label="Show password">
                                    <i class="fas fa-eye" id="passwordToggleIcon"></i>
                                </button>
                            </div>
                            <div class="error-message" id="passwordError"></div>
                        </div>

                        <!-- Remember Me -->
                        <div class="form-options">
                            <label class="checkbox-label">
                                <input type="checkbox" id="rememberMe" name="remember_me">
                                <span class="checkmark"></span>
                                Remember this device
                            </label>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="btn btn-primary btn-large btn-full" id="loginBtn">
                            <span class="btn-text">
                                <i class="fas fa-sign-in-alt"></i> Sign In
                            </span>
                            <div class="btn-loading" style="display: none;">
                                <div class="spinner"></div>
                                <span>Signing In...</span>
                            </div>
                        </button>

                        <!-- Error Alert -->
                        <div class="alert alert-error" id="formError" style="display: none;"></div>
                    </form>

                    <!-- Divider -->
                    <div class="auth-divider">
                        <span>New to Aunt Joy's?</span>
                    </div>

                    <!-- Sign Up Link -->
                    <div class="auth-switch">
                        <p>Don't have an account? <a href="register.php" class="auth-link">Sign up</a></p>
                    </div>

                    <!-- Security & Privacy -->
                    <div class="security-privacy">
                        <p class="privacy-text">
                            By continuing, you agree to our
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