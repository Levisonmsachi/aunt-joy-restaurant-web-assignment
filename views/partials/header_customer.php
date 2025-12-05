<?php
require_once '../../app/helpers/auth.php';
customerOnly();

$user_name = getSessionData('user_name', 'Customer');
$user_id = getCurrentUserId();
?>

<header class="main-header customer-header">
    <div class="header-container">
        <div class="logo-section">
            <a href="../customer/dashboard.php" class="logo">
                <div class="logo-icon">
                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="M12 2L2 7L12 12L22 7L12 2Z" stroke="currentColor" stroke-width="2" />
                        <path d="M2 17L12 22L22 17" stroke="currentColor" stroke-width="2" />
                        <path d="M2 12L12 17L22 12" stroke="currentColor" stroke-width="2" />
                    </svg>
                </div>
                <span class="logo-text">Aunt Joy's Kitchen</span>
            </a>
        </div>

        <nav class="main-nav customer-nav">
            <a href="../customer/dashboard.php" class="nav-link" data-page="dashboard">
                <span class="nav-text">Dashboard</span>
            </a>
            <a href="../customer/menu.php" class="nav-link" data-page="menu">
                <span class="nav-text">Menu</span>
            </a>
            <a href="../customer/cart.php" class="nav-link" data-page="cart">
                <span class="nav-text">Cart</span>
                <span class="cart-badge" id="cartBadge">0</span>
            </a>
            <a href="../customer/order-history.php" class="nav-link" data-page="orders">
                <span class="nav-text">Orders</span>
            </a>
            <a href="../customer/profile.php" class="nav-link" data-page="profile">
                <span class="nav-text">Profile</span>
            </a>
            <a href="../customer/settings.php" class="nav-link" data-page="settings">
                <span class="nav-text">Settings</span>
            </a>
        </nav>

        <div class="header-actions">
            <button class="logout-btn" id="logoutBtn">Logout</button>
            <button class="mobile-menu-btn" id="mobileMenuBtn">
                <span class="menu-bar"></span>
                <span class="menu-bar"></span>
                <span class="menu-bar"></span>
            </button>
        </div>

        <nav class="mobile-nav" id="mobileNav">
            <a href="../customer/dashboard.php" class="mobile-nav-link" data-page="dashboard">Dashboard</a>
            <a href="../customer/menu.php" class="mobile-nav-link" data-page="menu">Menu</a>
            <a href="../customer/cart.php" class="mobile-nav-link" data-page="cart">Cart</a>
            <a href="../customer/order-history.php" class="mobile-nav-link" data-page="orders">Orders</a>
            <a href="../customer/profile.php" class="mobile-nav-link" data-page="profile">Profile</a>
            <a href="../customer/settings.php" class="mobile-nav-link" data-page="settings">Settings</a>
            <button class="mobile-logout-btn" id="mobileLogoutBtn">Logout</button>
        </nav>
    </div>
</header>