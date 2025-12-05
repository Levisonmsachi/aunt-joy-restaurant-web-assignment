<?php
session_start();
require_once '../../app/helpers/auth.php';

requireRole('customer');

require_once '../../app/config/database.php';

$database = new Database();
$conn = $database->connect();

$user_id = $_SESSION['user_id'] ?? '';
$user_name = 'Customer';
$user_email = '';
$user_phone = '';

$total_orders = 0;
$pending_orders = 0;
$completed_orders = 0;
$total_spent = 0;
$member_since = date('Y');
$cart_count = 0;
$recommended_meals = [];

try {
    if ($conn) {
        try {
            $query = "SELECT full_name, email, phone FROM users WHERE id = :user_id";
            $stmt = $conn->prepare($query);
            $stmt->execute([':user_id' => $user_id]);
            $user_row = $stmt->fetch();
            if ($user_row) {
                $user_name = $user_row['full_name'];
                $user_email = $user_row['email'];
                $user_phone = $user_row['phone'];
            }

            $query = "SELECT COUNT(*) as total FROM orders WHERE user_id = :user_id";
            $stmt = $conn->prepare($query);
            $stmt->execute([':user_id' => $user_id]);
            $row = $stmt->fetch();
            if ($row) {
                $total_orders = $row['total'];
            }

            $query = "SELECT COUNT(*) as total FROM orders WHERE user_id = :user_id AND status IN ('pending', 'preparing', 'processing')";
            $stmt = $conn->prepare($query);
            $stmt->execute([':user_id' => $user_id]);
            $row = $stmt->fetch();
            if ($row) {
                $pending_orders = $row['total'];
            }

            $query = "SELECT COUNT(*) as total FROM orders WHERE user_id = :user_id AND status IN ('completed', 'delivered')";
            $stmt = $conn->prepare($query);
            $stmt->execute([':user_id' => $user_id]);
            $row = $stmt->fetch();
            if ($row) {
                $completed_orders = $row['total'];
            }

            $query = "SELECT SUM(total_amount) as total FROM orders WHERE user_id = :user_id AND status IN ('completed', 'delivered')";
            $stmt = $conn->prepare($query);
            $stmt->execute([':user_id' => $user_id]);
            $row = $stmt->fetch();
            if ($row) {
                $total_spent = $row['total'] ?? 0;
            }

            $query = "SELECT created_at FROM users WHERE id = :user_id";
            $stmt = $conn->prepare($query);
            $stmt->execute([':user_id' => $user_id]);
            $row = $stmt->fetch();
            if ($row) {
                $member_since = date('F Y', strtotime($row['created_at']));
            }

            $query = "SELECT SUM(quantity) as total FROM cart WHERE user_id = :user_id";
            $stmt = $conn->prepare($query);
            $stmt->execute([':user_id' => $user_id]);
            $row = $stmt->fetch();
            if ($row) {
                $cart_count = $row['total'] ?? 0;
            }

            $query = "SELECT m.id, m.name, m.description, m.price, m.image_url, m.preparation_time, 
                             c.name as category_name
                      FROM meals m
                      LEFT JOIN categories c ON m.category_id = c.id
                      WHERE m.is_available = 1
                      ORDER BY RAND()
                      LIMIT 4";
            $stmt = $conn->prepare($query);
            $stmt->execute();
            $recommended_meals = $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log('Dashboard Query Error: ' . $e->getMessage());
        }
    }
} catch (Exception $e) {
    error_log('Dashboard Error: ' . $e->getMessage());
}

// Get time of day for personalized greeting
$hour = date('H');
$time_greeting = 'Morning';
if ($hour >= 12 && $hour < 17) {
    $time_greeting = 'Afternoon';
} elseif ($hour >= 17 && $hour < 21) {
    $time_greeting = 'Evening';
} elseif ($hour >= 21 || $hour < 5) {
    $time_greeting = 'Night';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Aunt Joy's Kitchen</title>
    <link rel="stylesheet" href="../../public/assets/css/public-style.css">
    <link rel="stylesheet" href="../../public/assets/css/private-customer-header.css">
    <link rel="stylesheet" href="../../public/assets/css/private-customer-pages.css">
    <link rel="stylesheet" href="../../public/assets/css/customer.css">
    <link rel="stylesheet" href="../../public/assets/css/responsive.css">
    <link rel="stylesheet" href="../../public/assets/css/customer-dashboard.css">
    <link rel="stylesheet" href="../../public/assets/css/customer-dashboard-enhanced.css">
    <link rel="stylesheet" href="../../public/assets/css/customer-menu-enhanced.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
</head>

<body>
    <!-- Header will be loaded here dynamically -->
    <div id="header-container"></div>

    <!-- Main Content -->
    <main class="customer-dashboard-enhanced">
        <!-- Hero Section with Glass Morphism -->
        <section class="dashboard-hero-enhanced">
            <div class="hero-background">
                <div class="bg-gradient"></div>
                <div class="floating-shapes">
                    <div class="shape shape-1"></div>
                    <div class="shape shape-2"></div>
                    <div class="shape shape-3"></div>
                </div>
            </div>

            <div class="container">
                <div class="hero-content-enhanced">
                    <div class="hero-text">
                        <div class="greeting-badge">
                            <i class="fas fa-coffee"></i>
                            Good <?php echo $time_greeting; ?>!
                        </div>
                        <h1 class="hero-title-enhanced animate__animated animate__fadeInUp">
                            Welcome back, <span class="user-name-gradient"><?php echo htmlspecialchars($user_name); ?></span>! 👋
                        </h1>
                        <p class="hero-subtitle-enhanced animate__animated animate__fadeInUp animate__delay-1s">
                            Your food journey continues. Manage orders, track deliveries, and discover new favorites.
                        </p>
                        <div class="hero-stats-mini animate__animated animate__fadeInUp animate__delay-2s">
                            <div class="mini-stat">
                                <span class="mini-stat-value"><?php echo $total_orders; ?></span>
                                <span class="mini-stat-label">Total Orders</span>
                            </div>
                            <div class="mini-stat">
                                <span class="mini-stat-value"><?php echo $pending_orders; ?></span>
                                <span class="mini-stat-label">Active</span>
                            </div>
                            <div class="mini-stat" id="heroTotalSpent">
                                <span class="mini-stat-value">MK<?php echo number_format($total_spent, 2); ?></span>
                                <span class="mini-stat-label">Total Spent</span>
                            </div>
                        </div>
                    </div>
                    <div class="hero-visual">
                        <div class="welcome-visual">
                            <div class="visual-icon animate__animated animate__bounceIn animate__delay-2s">
                                <i class="fas fa-smile-wink"></i>
                            </div>
                            <div class="visual-rings">
                                <div class="ring ring-1"></div>
                                <div class="ring ring-2"></div>
                                <div class="ring ring-3"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Stats Grid with Cards -->
        <section class="dashboard-stats-enhanced">
            <div class="container">
                <div class="stats-header">
                    <h2><i class="fas fa-chart-line"></i> Overview Dashboard</h2>
                    <div class="stats-actions">
                        <span class="last-update">Updated just now</span>
                        <button class="btn-refresh-stats" id="refreshStats">
                            <i class="fas fa-redo"></i>
                        </button>
                    </div>
                </div>

                <div class="stats-grid-enhanced">
                    <div class="stat-card-enhanced stat-card-primary animate__animated animate__fadeInUp">
                        <div class="stat-card-inner">
                            <div class="stat-icon-wrapper">
                                <div class="stat-icon-circle">
                                    <i class="fas fa-shopping-bag"></i>
                                </div>
                                <div class="stat-trend up">
                                    <i class="fas fa-arrow-up"></i>
                                    12%
                                </div>
                            </div>
                            <div class="stat-content">
                                <span class="stat-number" id="totalOrders"><?php echo $total_orders; ?></span>
                                <span class="stat-label">Total Orders</span>
                                <div class="stat-progress">
                                    <div class="progress-bar" style="width: <?php echo min(($total_orders / 20) * 100, 100); ?>%"></div>
                                </div>
                                <span class="stat-hint">Goal: 20 orders</span>
                            </div>
                        </div>
                    </div>

                    <div class="stat-card-enhanced stat-card-warning animate__animated animate__fadeInUp animate__delay-1s">
                        <div class="stat-card-inner">
                            <div class="stat-icon-wrapper">
                                <div class="stat-icon-circle">
                                    <i class="fas fa-hourglass-half"></i>
                                </div>
                                <div class="stat-trend">
                                    <i class="fas fa-clock"></i>
                                    Processing
                                </div>
                            </div>
                            <div class="stat-content">
                                <span class="stat-number" id="pendingOrders"><?php echo $pending_orders; ?></span>
                                <span class="stat-label">Pending Orders</span>
                                <div class="stat-progress">
                                    <div class="progress-bar" style="width: <?php echo min(($pending_orders / 5) * 100, 100); ?>%"></div>
                                </div>
                                <span class="stat-hint"><?php echo $pending_orders > 0 ? 'In progress' : 'All clear'; ?></span>
                            </div>
                        </div>
                    </div>

                    <div class="stat-card-enhanced stat-card-success animate__animated animate__fadeInUp animate__delay-2s">
                        <div class="stat-card-inner">
                            <div class="stat-icon-wrapper">
                                <div class="stat-icon-circle">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                                <div class="stat-trend up">
                                    <i class="fas fa-check"></i>
                                    100%
                                </div>
                            </div>
                            <div class="stat-content">
                                <span class="stat-number" id="completedOrders"><?php echo $completed_orders; ?></span>
                                <span class="stat-label">Completed Orders</span>
                                <div class="stat-progress">
                                    <div class="progress-bar" style="width: <?php echo min(($completed_orders / 20) * 100, 100); ?>%"></div>
                                </div>
                                <span class="stat-hint">Successfully delivered</span>
                            </div>
                        </div>
                    </div>

                    <div class="stat-card-enhanced stat-card-info animate__animated animate__fadeInUp animate__delay-3s">
                        <div class="stat-card-inner">
                            <div class="stat-icon-wrapper">
                                <div class="stat-icon-circle">
                                    <i class="fas fa-money-bill-wave"></i>
                                </div>
                                <div class="stat-trend up">
                                    <i class="fas fa-arrow-up"></i>
                                    24%
                                </div>
                            </div>
                            <div class="stat-content">
                                <span class="stat-number" id="totalSpent">MK<?php echo number_format($total_spent, 2); ?></span>
                                <span class="stat-label">Total Spent</span>
                                <div class="stat-progress">
                                    <div class="progress-bar" style="width: <?php echo min(($total_spent / 1000) * 100, 100); ?>%"></div>
                                </div>
                                <span class="stat-hint">Average: MK<?php echo $total_orders > 0 ? number_format($total_spent / $total_orders, 2) : '0.00'; ?> per order</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Main Dashboard Content -->
        <div class="dashboard-content-enhanced">
            <div class="container">
                <div class="dashboard-grid-enhanced">
                    <!-- Left Column -->
                    <div class="dashboard-left">
                        <!-- Recent Orders Card -->
                        <section class="dashboard-card">
                            <div class="card-header">
                                <div class="card-title">
                                    <div class="card-icon">
                                        <i class="fas fa-history"></i>
                                    </div>
                                    <div>
                                        <h3>Recent Orders</h3>
                                        <p class="card-subtitle">Your latest food adventures</p>
                                    </div>
                                </div>
                                <a href="order-history.php" class="card-action">
                                    View All
                                    <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>

                            <div class="card-body">
                                <div class="orders-container-enhanced" id="recentOrders">
                                    <div class="orders-loading">
                                        <div class="loading-spinner"></div>
                                        <p>Loading your delicious orders...</p>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <!-- Recommendations Card - UPDATED WITH MENU STYLES -->
                        <section class="dashboard-card" id="recommended-for-you">
                            <div class="card-header">
                                <div class="card-title">
                                    <div class="card-icon">
                                        <i class="fas fa-star"></i>
                                    </div>
                                    <div>
                                        <h3>Recommended For You</h3>
                                        <p class="card-subtitle">Curated based on your taste</p>
                                    </div>
                                </div>
                                <a href="menu.php" class="card-action">
                                    <i class="fas fa-arrow-right"></i>
                                    View All
                                </a>
                            </div>

                            <div class="card-body">
                                <div class="recommendations-grid menu-style" id="recommendedMeals">
                                    <?php if (!empty($recommended_meals)): ?>
                                        <?php foreach ($recommended_meals as $meal): ?>
                                            <div class="meal-card-enhanced" data-category="<?php echo htmlspecialchars($meal['category_name'] ?? 'Uncategorized'); ?>">
                                                <div class="meal-image-container">
                                                    <div class="meal-image-enhanced">
                                                        <?php if (!empty($meal['image_url'])): ?>
                                                            <img src="../../public/uploads/meals/<?php echo htmlspecialchars($meal['image_url']); ?>"
                                                                alt="<?php echo htmlspecialchars($meal['name']); ?>"
                                                                loading="lazy">
                                                        <?php else: ?>
                                                            <div class="meal-placeholder-enhanced">
                                                                <i class="fas fa-utensils"></i>
                                                            </div>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div class="meal-overlay">
                                                        <?php if (rand(0, 10) > 7): ?>
                                                            <span class="meal-badge badge-popular">
                                                                <i class="fas fa-fire"></i>
                                                                Popular
                                                            </span>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                                <div class="meal-content-enhanced">
                                                    <div class="meal-header-enhanced">
                                                        <div class="meal-title-wrapper">
                                                            <h3 class="meal-title"><?php echo htmlspecialchars($meal['name']); ?></h3>
                                                            <div class="meal-category-badge">
                                                                <i class="fas fa-tag"></i>
                                                                <?php echo htmlspecialchars($meal['category_name'] ?? 'Uncategorized'); ?>
                                                            </div>
                                                        </div>
                                                        <span class="meal-price">MK<?php echo number_format($meal['price'], 2); ?></span>
                                                    </div>
                                                    <p class="meal-description"><?php echo htmlspecialchars($meal['description']); ?></p>
                                                    <div class="meal-footer">
                                                        <div class="meal-meta">
                                                            <span class="meal-time">
                                                                <i class="fas fa-clock"></i>
                                                                <?php echo $meal['preparation_time']; ?>min
                                                            </span>
                                                        </div>
                                                        <button class="add-to-cart-btn"
                                                            data-meal-id="<?php echo $meal['id']; ?>"
                                                            data-meal-name="<?php echo htmlspecialchars($meal['name']); ?>"
                                                            data-meal-price="<?php echo $meal['price']; ?>"
                                                            data-meal-image="<?php echo $meal['image_url']; ?>">
                                                            <i class="fas fa-plus"></i>
                                                            Add to Cart
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <div class="no-recommendations">
                                            <i class="fas fa-utensils"></i>
                                            <p>No meals available at the moment</p>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </section>
                    </div>

                    <!-- Right Column -->
                    <div class="dashboard-right">
                        <!-- Quick Actions Card -->
                        <section class="dashboard-card quick-actions-card">
                            <div class="card-header">
                                <div class="card-title">
                                    <div class="card-icon">
                                        <i class="fas fa-bolt"></i>
                                    </div>
                                    <div>
                                        <h3>Quick Actions</h3>
                                        <p class="card-subtitle">Get things done faster</p>
                                    </div>
                                </div>
                            </div>

                            <div class="card-body">
                                <div class="actions-grid-enhanced">
                                    <a href="../../views/customer/menu.php" class="action-card-enhanced">
                                        <div class="action-icon-wrapper">
                                            <div class="action-icon-circle">
                                                <i class="fas fa-utensils"></i>
                                            </div>
                                            <span class="action-badge new">New</span>
                                        </div>
                                        <div class="action-content">
                                            <h4>Order Food</h4>
                                            <p>Browse delicious menu</p>
                                        </div>
                                        <div class="action-arrow">
                                            <i class="fas fa-arrow-right"></i>
                                        </div>
                                    </a>

                                    <a href="cart.php" class="action-card-enhanced">
                                        <div class="action-icon-wrapper">
                                            <div class="action-icon-circle">
                                                <i class="fas fa-shopping-cart"></i>
                                            </div>
                                            <span class="action-badge count"><?php echo $cart_count; ?></span>
                                        </div>
                                        <div class="action-content">
                                            <h4>My Cart</h4>
                                            <p><?php echo $cart_count; ?> items waiting</p>
                                        </div>
                                        <div class="action-arrow">
                                            <i class="fas fa-arrow-right"></i>
                                        </div>
                                    </a>

                                    <a href="order-history.php" class="action-card-enhanced">
                                        <div class="action-icon-wrapper">
                                            <div class="action-icon-circle">
                                                <i class="fas fa-receipt"></i>
                                            </div>
                                        </div>
                                        <div class="action-content">
                                            <h4>Order History</h4>
                                            <p>View all past orders</p>
                                        </div>
                                        <div class="action-arrow">
                                            <i class="fas fa-arrow-right"></i>
                                        </div>
                                    </a>

                                    <a href="profile.php" class="action-card-enhanced">
                                        <div class="action-icon-wrapper">
                                            <div class="action-icon-circle">
                                                <i class="fas fa-user-cog"></i>
                                            </div>
                                        </div>
                                        <div class="action-content">
                                            <h4>My Profile</h4>
                                            <p>Manage account settings</p>
                                        </div>
                                        <div class="action-arrow">
                                            <i class="fas fa-arrow-right"></i>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </section>

                        <!-- Profile Card -->
                        <section class="dashboard-card profile-card">
                            <div class="card-header">
                                <div class="card-title">
                                    <div class="card-icon">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <div>
                                        <h3>Profile Overview</h3>
                                        <p class="card-subtitle">Your account details</p>
                                    </div>
                                </div>
                            </div>

                            <div class="card-body">
                                <div class="profile-overview">
                                    <div class="profile-header">
                                        <div class="avatar-large">
                                            <div class="avatar-placeholder">
                                                <?php echo strtoupper(substr($user_name, 0, 1)); ?>
                                            </div>
                                            <div class="avatar-status online"></div>
                                        </div>
                                        <div class="profile-badges">
                                            <span class="badge badge-loyalty">
                                                <i class="fas fa-crown"></i>
                                                Gold Member
                                            </span>
                                            <span class="badge badge-streak">
                                                <i class="fas fa-fire"></i>
                                                <?php echo min($total_orders, 30); ?> Day Streak
                                            </span>
                                        </div>
                                    </div>

                                    <div class="profile-details">
                                        <div class="profile-item">
                                            <div class="profile-label">
                                                <i class="fas fa-user-tag"></i>
                                                Full Name
                                            </div>
                                            <div class="profile-value"><?php echo htmlspecialchars($user_name); ?></div>
                                        </div>
                                        <div class="profile-item">
                                            <div class="profile-label">
                                                <i class="fas fa-envelope"></i>
                                                Email Address
                                            </div>
                                            <div class="profile-value"><?php echo htmlspecialchars($user_email); ?></div>
                                        </div>
                                        <div class="profile-item">
                                            <div class="profile-label">
                                                <i class="fas fa-phone"></i>
                                                Phone Number
                                            </div>
                                            <div class="profile-value"><?php echo htmlspecialchars($user_phone); ?></div>
                                        </div>
                                        <div class="profile-item">
                                            <div class="profile-label">
                                                <i class="fas fa-calendar-star"></i>
                                                Member Since
                                            </div>
                                            <div class="profile-value"><?php echo $member_since; ?></div>
                                        </div>
                                        <div class="profile-item">
                                            <div class="profile-label">
                                                <i class="fas fa-shield-alt"></i>
                                                Account Status
                                            </div>
                                            <div class="profile-value status-active">
                                                <i class="fas fa-check-circle"></i>
                                                Verified & Active
                                            </div>
                                        </div>
                                    </div>

                                    <a href="profile.php" class="btn-edit-profile">
                                        <i class="fas fa-edit"></i>
                                        Edit Profile Settings
                                    </a>
                                </div>
                            </div>
                        </section>
                    </div>
                </div>
            </div>
        </div>

        <!-- Promotional Banner -->
        <section class="dashboard-banner">
            <div class="container">
                <div class="banner-content">
                    <div class="banner-text">
                        <h2>Craving something delicious?</h2>
                        <p>Try our new seasonal specials with 20% off for loyal customers</p>
                    </div>
                    <div class="banner-actions">
                        <a href="menu.php" class="btn-banner-primary">
                            <i class="fas fa-utensils"></i>
                            Order Now
                        </a>
                        <a href="#recommended-for-you" class="btn-banner-secondary">
                            <i class="fas fa-percentage"></i>
                            View Specials
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Notification Container -->
    <div id="notification-container"></div>

    <!-- Footer will be loaded here dynamically -->
    <div id="footer-container"></div>

    <!-- JavaScript Files -->
    <script src="../../public/assets/js/api.js"></script>
    <script src="../../public/assets/js/main.js"></script>
    <script src="../../public/assets/js/customer.js"></script>
    <script src="../../public/assets/js/header.js"></script>
    <script src="../../public/assets/js/footer.js"></script>
    <script src="../../public/assets/js/dashboard-enhanced.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            loadComponent('../partials/header_customer.php', 'header-container');
            loadComponent('../partials/footer.php', 'footer-container');

            loadDashboardData();

            // Add smooth animations
            initializeDashboardAnimations();

            // Setup refresh buttons
            setupRefreshButtons();

            // Setup add to cart functionality for recommended meals
            setupDashboardAddToCartListeners();
        });

        function initializeDashboardAnimations() {
            // Add staggered animation to cards
            const cards = document.querySelectorAll('.dashboard-card, .stat-card-enhanced');
            cards.forEach((card, index) => {
                card.style.animationDelay = `${index * 0.1}s`;
                card.classList.add('animate__animated', 'animate__fadeInUp');
            });

            // Add hover effects to action cards
            const actionCards = document.querySelectorAll('.action-card-enhanced');
            actionCards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-4px)';
                    this.style.boxShadow = '0 12px 24px rgba(0, 0, 0, 0.15)';
                });

                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                    this.style.boxShadow = '';
                });
            });

            // Add animation to meal cards
            const mealCards = document.querySelectorAll('.meal-card-enhanced');
            mealCards.forEach((card, index) => {
                card.style.animationDelay = `${index * 0.1}s`;
                card.classList.add('animate__animated', 'animate__fadeInUp');
            });
        }

        function setupRefreshButtons() {
            const refreshStatsBtn = document.getElementById('refreshStats');
            const refreshRecsBtn = document.getElementById('refreshRecommendations');

            if (refreshStatsBtn) {
                refreshStatsBtn.addEventListener('click', function() {
                    this.classList.add('rotating');
                    loadDashboardData();
                    setTimeout(() => {
                        this.classList.remove('rotating');
                        showNotification('Stats Updated', 'Dashboard statistics refreshed successfully', 'success');
                    }, 1000);
                });
            }
        }

        async function loadComponent(componentPath, targetElementId) {
            try {
                const response = await fetch(componentPath);
                const html = await response.text();
                document.getElementById(targetElementId).innerHTML = html;

                if (componentPath.includes('header')) {
                    const script = document.createElement('script');
                    script.src = '../../public/assets/js/private-header.js';
                    document.body.appendChild(script);
                }
            } catch (error) {
                console.error('Error loading component:', error);
            }
        }

        async function loadDashboardData() {
            try {
                showLoadingState('recentOrders');

                const response = await fetch('../../api/orders/get.php');
                const data = await response.json();

                if (data.success && data.data) {
                    const orders = data.data;

                    // Update stats with animation
                    animateCounter('totalOrders', orders.length);
                    const pendingOrders = orders.filter(o => o.status === 'pending' || o.status === 'preparing').length;
                    animateCounter('pendingOrders', pendingOrders);
                    const completedOrders = orders.filter(o => o.status === 'completed' || o.status === 'delivered').length;
                    animateCounter('completedOrders', completedOrders);
                    const totalSpent = orders.reduce((sum, o) => sum + parseFloat(o.total_amount || 0), 0);

                    // Update both stats grid and hero section with the same value
                    animateMoneyCounter('totalSpent', totalSpent);
                    updateHeroTotalSpent(totalSpent);

                    renderRecentOrders(orders.slice(0, 5));
                } else {
                    renderRecentOrders([]);
                }
            } catch (error) {
                console.error('Error loading dashboard data:', error);
                renderRecentOrders([]);
                showNotification('Connection Error', 'Unable to load dashboard data. Please try again.', 'error');
            }
        }

        const animationIntervals = {};

        function animateCounter(elementId, targetValue) {
            const element = document.getElementById(elementId);
            if (!element) return;

            if (animationIntervals[elementId]) {
                clearInterval(animationIntervals[elementId]);
            }

            let current = parseInt(element.textContent.replace(/[^0-9]/g, '')) || 0;

            if (current === targetValue) {
                element.textContent = targetValue;
                return;
            }

            const increment = targetValue > current ? 1 : -1;
            const distance = Math.abs(targetValue - current);
            const duration = 1000;
            const stepTime = Math.max(10, Math.floor(duration / distance));

            const timer = setInterval(() => {
                current += increment;
                element.textContent = current;

                if (current === targetValue) {
                    clearInterval(timer);
                    delete animationIntervals[elementId];
                }
            }, stepTime);

            animationIntervals[elementId] = timer;
        }

        function animateMoneyCounter(elementId, targetValue) {
            const element = document.getElementById(elementId);
            if (!element) return;

            if (animationIntervals[elementId]) {
                clearInterval(animationIntervals[elementId]);
            }

            const current = parseFloat(element.textContent.replace(/[^0-9.]/g, '')) || 0;

            if (Math.abs(current - targetValue) < 0.01) {
                element.textContent = 'MK' + targetValue.toFixed(2);
                return;
            }

            const duration = 1000;
            const steps = 60;
            const increment = (targetValue - current) / steps;
            let step = 0;

            const timer = setInterval(() => {
                step++;
                const value = current + (increment * step);
                element.textContent = 'MK' + value.toFixed(2);

                if (step >= steps) {
                    element.textContent = 'MK' + targetValue.toFixed(2);
                    clearInterval(timer);
                    delete animationIntervals[elementId];
                }
            }, duration / steps);

            animationIntervals[elementId] = timer;
        }

        // NEW FUNCTION: Update hero section total spent
        function updateHeroTotalSpent(totalSpent) {
            const heroTotalElement = document.querySelector('#heroTotalSpent .mini-stat-value');
            if (heroTotalElement) {
                // Remove the MK prefix if present
                const currentText = heroTotalElement.textContent;
                const current = parseFloat(currentText.replace('MK', '').replace(/[^0-9.]/g, '')) || 0;

                // Animate the change
                animateMoneyCounterElement(heroTotalElement, totalSpent);
            }
        }

        // NEW FUNCTION: Animate money counter for hero section element
        function animateMoneyCounterElement(element, targetValue) {
            const current = parseFloat(element.textContent.replace('MK', '').replace(/[^0-9.]/g, '')) || 0;

            if (Math.abs(current - targetValue) < 0.01) {
                element.textContent = 'MK' + targetValue.toFixed(2);
                return;
            }

            const duration = 800; // Slightly faster animation for hero
            const steps = 40;
            const increment = (targetValue - current) / steps;
            let step = 0;

            const timer = setInterval(() => {
                step++;
                const value = current + (increment * step);
                element.textContent = 'MK' + value.toFixed(2);

                if (step >= steps) {
                    element.textContent = 'MK' + targetValue.toFixed(2);
                    clearInterval(timer);
                }
            }, duration / steps);
        }

        function renderRecentOrders(orders) {
            const container = document.getElementById('recentOrders');

            if (!orders || orders.length === 0) {
                container.innerHTML = `
                    <div class="empty-state-enhanced">
                        <div class="empty-icon">
                            <i class="fas fa-shopping-bag"></i>
                        </div>
                        <h3>No Orders Yet</h3>
                        <p>Start your delicious food journey with our amazing menu</p>
                        <a href="menu.php" class="btn btn-primary">
                            <i class="fas fa-utensils"></i>
                            Browse Menu
                        </a>
                    </div>
                `;
                return;
            }

            container.innerHTML = orders.map(order => `
                <div class="order-card-enhanced animate__animated animate__fadeIn">
                    <div class="order-header-enhanced">
                        <div class="order-info">
                            <h4 class="order-id">Order #${order.id}</h4>
                            <div class="order-meta">
                                <span class="order-date">
                                    <i class="fas fa-calendar"></i>
                                    ${new Date(order.created_at).toLocaleDateString('en-US', { 
                                        month: 'short', 
                                        day: 'numeric',
                                        year: 'numeric'
                                    })}
                                </span>
                                <span class="order-items">
                                    <i class="fas fa-box"></i>
                                    ${order.items_count || 0} items
                                </span>
                            </div>
                        </div>
                        <span class="order-status-badge status-${order.status}">
                            <i class="fas fa-${getStatusIcon(order.status)}"></i>
                            ${order.status.charAt(0).toUpperCase() + order.status.slice(1)}
                        </span>
                    </div>
                    <div class="order-body">
                        <div class="order-total">
                            <span class="total-label">Total Amount</span>
                            <span class="total-value">MK${parseFloat(order.total_amount || 0).toFixed(2)}</span>
                        </div>
                        <a href="order-history.php?id=${order.id}" class="order-action">
                            View Details
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            `).join('');

            // Add click animations to order cards
            const orderCards = container.querySelectorAll('.order-card-enhanced');
            orderCards.forEach(card => {
                card.addEventListener('click', function(e) {
                    if (!e.target.closest('.order-action')) {
                        this.style.transform = 'scale(0.98)';
                        setTimeout(() => {
                            this.style.transform = '';
                        }, 200);
                    }
                });
            });
        }

        function getStatusIcon(status) {
            const icons = {
                'pending': 'clock',
                'preparing': 'utensils',
                'processing': 'cogs',
                'completed': 'check-circle',
                'delivered': 'shipping-fast',
                'cancelled': 'times-circle'
            };
            return icons[status] || 'question-circle';
        }

        function showLoadingState(elementId) {
            const element = document.getElementById(elementId);
            if (element) {
                element.innerHTML = `
                    <div class="loading-state">
                        <div class="spinner"></div>
                        <p>Loading delicious data...</p>
                    </div>
                `;
            }
        }

        // Add to cart functionality for dashboard
        function setupDashboardAddToCartListeners() {
            const addToCartButtons = document.querySelectorAll('.add-to-cart-btn');

            addToCartButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();

                    const mealId = this.getAttribute('data-meal-id');
                    const mealName = this.getAttribute('data-meal-name');
                    const mealPrice = this.getAttribute('data-meal-price');
                    const mealImage = this.getAttribute('data-meal-image');

                    addToCartDashboard(mealId, mealName, mealPrice, mealImage, this);
                });
            });
        }

        async function addToCartDashboard(mealId, mealName, mealPrice, mealImage, button) {
            // Add ripple effect
            const ripple = document.createElement('span');
            ripple.className = 'ripple-effect';
            button.appendChild(ripple);

            // Update button state
            const originalHTML = button.innerHTML;
            button.innerHTML = '<i class="fas fa-check"></i> Added!';
            button.disabled = true;
            button.classList.add('added');

            setTimeout(() => {
                ripple.remove();
            }, 600);

            setTimeout(() => {
                button.innerHTML = originalHTML;
                button.disabled = false;
                button.classList.remove('added');
            }, 2000);

            try {
                // Add to cart via API
                const response = await fetch('../../backend/api/cart/add.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        meal_id: mealId,
                        quantity: 1
                    })
                });

                const data = await response.json();

                if (data.success) {
                    // Update cart count in UI
                    updateCartCountDashboard(data.total_items || 1);

                    // Show success notification
                    showNotification('Added to Cart!', `${mealName} has been added to your cart.`, 'success');
                } else {
                    showNotification('Oops!', data.message || 'Failed to add item to cart.', 'error');
                }
            } catch (error) {
                console.error('Error adding to cart:', error);
                // Fallback to localStorage
                addToLocalStorageDashboard(mealId, mealName, mealPrice, mealImage);
            }
        }

        function addToLocalStorageDashboard(mealId, mealName, mealPrice, mealImage) {
            let cart = JSON.parse(localStorage.getItem('cart') || '[]');

            const cartItem = {
                id: mealId,
                name: mealName,
                price: parseFloat(mealPrice),
                quantity: 1,
                image: mealImage
            };

            const existingItemIndex = cart.findIndex(item => item.id === mealId);

            if (existingItemIndex > -1) {
                cart[existingItemIndex].quantity += 1;
            } else {
                cart.push(cartItem);
            }

            localStorage.setItem('cart', JSON.stringify(cart));

            // Update cart count
            const totalItems = cart.reduce((sum, item) => sum + (item.quantity || 0), 0);
            updateCartCountDashboard(totalItems);

            showNotification('Added to Cart!', `${mealName} has been added to your cart.`, 'success');
        }

        function updateCartCountDashboard(count) {
            // Update cart badges in dashboard
            const cartBadges = document.querySelectorAll('.action-badge.count');
            cartBadges.forEach(badge => {
                badge.textContent = count;
            });

            // Update header cart count if HeaderManager exists
            if (window.HeaderManager) {
                window.HeaderManager.updateCartCount(count);
            }
        }

        function showNotification(title, message, type = 'info') {
            const notification = document.createElement('div');
            notification.className = `notification notification-${type}`;

            notification.innerHTML = `
                <div class="notification-content">
                    <i class="notification-icon fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle'}"></i>
                    <div class="notification-text">
                        <strong>${title}</strong>
                        <p>${message}</p>
                    </div>
                    <button class="notification-close">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            `;

            const container = document.getElementById('notification-container');
            if (!container) {
                // Create notification container if it doesn't exist
                const newContainer = document.createElement('div');
                newContainer.id = 'notification-container';
                newContainer.style.position = 'fixed';
                newContainer.style.top = '100px';
                newContainer.style.right = '20px';
                newContainer.style.zIndex = '10000';
                document.body.appendChild(newContainer);
                container = newContainer;
            }

            container.appendChild(notification);

            setTimeout(() => {
                notification.classList.add('show');
            }, 10);

            setTimeout(() => {
                notification.classList.remove('show');
                setTimeout(() => {
                    if (notification.parentNode) {
                        notification.parentNode.removeChild(notification);
                    }
                }, 300);
            }, 5000);

            const closeBtn = notification.querySelector('.notification-close');
            if (closeBtn) {
                closeBtn.addEventListener('click', () => {
                    notification.classList.remove('show');
                    setTimeout(() => {
                        if (notification.parentNode) {
                            notification.parentNode.removeChild(notification);
                        }
                    }, 300);
                });
            }
        }
    </script>
</body>

</html>