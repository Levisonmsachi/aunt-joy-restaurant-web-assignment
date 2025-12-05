<!-- This is just the header section - no <html>, <head>, <body> tags -->
<!-- It is a reusable header component -->

<header class="main-header">
    <div class="header-container">
        <!-- Logo Section -->
        <div class="logo-section">
            <a href="../public/homepage.php" class="logo">
                <svg class="logo-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M3 11H21V13H3V11Z" fill="currentColor" />
                    <path d="M3 7H21V9H3V7Z" fill="currentColor" />
                    <path d="M3 15H21V17H3V15Z" fill="currentColor" />
                    <path d="M2 5H4V19H2V5Z" fill="currentColor" />
                    <path d="M22 5H20V19H22V5Z" fill="currentColor" />
                    <path d="M8 2H10V6H8V2Z" fill="currentColor" />
                    <path d="M16 2H14V6H16V2Z" fill="currentColor" />
                </svg>
                <span class="logo-text">Aunt Joy's Kitchen</span>
            </a>
        </div>

        <!-- Navigation Menu -->
        <nav class="main-nav">
            <a href="../public/homepage.php" class="nav-link" data-page="home">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 2L2 7V22H22V7L12 2Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M9 22V12H15V22" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                <span class="nav-text">Home</span>
            </a>
            <a href="../public/menu.php" class="nav-link" data-page="menu">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M3 6H21" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                    <path d="M3 12H21" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                    <path d="M3 18H21" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                </svg>
                <span class="nav-text">Menu</span>
            </a>
            <a href="../public/about.php" class="nav-link" data-page="about">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="12" cy="8" r="4" stroke="currentColor" stroke-width="2" />
                    <path d="M6 20V18C6 15.7909 7.79086 14 10 14H14C16.2091 14 18 15.7909 18 18V20" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                </svg>
                <span class="nav-text">About Us</span>
            </a>
            <a href="../public/contact.php" class="nav-link" data-page="contact">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M22 16.92V19.92C22 20.52 21.53 21 20.94 21H3.06C2.47 21 2 20.52 2 19.92V16.92C2 16.32 2.47 15.84 3.06 15.84H20.94C21.53 15.84 22 16.32 22 16.92Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M4 15.84L12 10.84L20 15.84" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M12 10.84V21" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                <span class="nav-text">Contact</span>
            </a>
        </nav>

        <!-- Header Actions -->
        <div class="header-actions">
            <!-- Shopping Cart -->
            <div class="cart-widget">
                <button class="cart-btn" id="cartButton" aria-label="Shopping cart">
                    <svg class="cart-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M3 3H5L5.4 5M7 13H17L21 5H5.4M7 13L5.4 5M7 13L4.7 15.3C4.3 15.7 4.6 16.4 5.2 16.4H17M17 13V16.4M9 19C9 19.6 8.6 20 8 20C7.4 20 7 19.6 7 19C7 18.4 7.4 18 8 18C8.6 18 9 18.4 9 19ZM17 19C17 19.6 16.6 20 16 20C15.4 20 15 19.6 15 19C15 18.4 15.4 18 16 18C16.6 18 17 18.4 17 19Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <span class="cart-count" id="cartCount">0</span>
                </button>
            </div>

            <!-- Auth Section -->
            <div class="auth-section" id="authSection">
                <a href="../auth/login.php" class="login-btn">
                    <svg class="btn-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M15 3H19C19.5304 3 20.0391 3.21071 20.4142 3.58579C20.7893 3.96086 21 4.46957 21 5V19C21 19.5304 20.7893 20.0391 20.4142 20.4142C20.0391 20.7893 19.5304 21 19 21H15" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M10 17L15 12L10 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M15 12H3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <span class="btn-text">Login</span>
                </a>
                <a href="../auth/register.php" class="register-btn">
                    <svg class="btn-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 5V19M5 12H19" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <span class="btn-text">Register</span>
                </a>
            </div>

            <!-- Mobile Menu Button -->
            <button class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Toggle mobile menu">
                <span class="menu-bar"></span>
                <span class="menu-bar"></span>
                <span class="menu-bar"></span>
            </button>
        </div>

        <!-- Mobile Navigation Menu -->
        <nav class="mobile-nav" id="mobileNav">
            <a href="../public/homepage.php" class="mobile-nav-link" data-page="home">
                <svg class="mobile-nav-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 2L2 7V22H22V7L12 2Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M9 22V12H15V22" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                <span class="mobile-nav-text">Home</span>
            </a>

            <a href="../public/menu.php" class="mobile-nav-link" data-page="menu">
                <svg class="mobile-nav-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M3 6H21" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                    <path d="M3 12H21" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                    <path d="M3 18H21" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                </svg>
                <span class="mobile-nav-text">Menu</span>
            </a>

            <a href="../public/about.php" class="mobile-nav-link" data-page="about">
                <svg class="mobile-nav-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="12" cy="8" r="4" stroke="currentColor" stroke-width="2" />
                    <path d="M6 20V18C6 15.7909 7.79086 14 10 14H14C16.2091 14 18 15.7909 18 18V20" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                </svg>
                <span class="mobile-nav-text">About Us</span>
            </a>
            <a href="../public/contact.php" class="mobile-nav-link" data-page="contact">
                <svg class="mobile-nav-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M22 16.92V19.92C22 20.52 21.53 21 20.94 21H3.06C2.47 21 2 20.52 2 19.92V16.92C2 16.32 2.47 15.84 3.06 15.84H20.94C21.53 15.84 22 16.32 22 16.92Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M4 15.84L12 10.84L20 15.84" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M12 10.84V21" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                <span class="mobile-nav-text">Contact</span>
            </a>
            <div class="mobile-auth-section">
                <a href="../auth/login.php" class="mobile-login-btn">
                    <svg class="mobile-btn-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M15 3H19C19.5304 3 20.0391 3.21071 20.4142 3.58579C20.7893 3.96086 21 4.46957 21 5V19C21 19.5304 20.7893 20.0391 20.4142 20.4142C20.0391 20.7893 19.5304 21 19 21H15" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M10 17L15 12L10 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M15 12H3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <span class="mobile-btn-text">Login</span>
                </a>
                <a href="../auth/register.php" class="mobile-register-btn">
                    <svg class="mobile-btn-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 5V19M5 12H19" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <span class="mobile-btn-text">Register</span>
                </a>
            </div>
        </nav>
</header>

<script src="../../public/assets/js/public-header.js"></script>