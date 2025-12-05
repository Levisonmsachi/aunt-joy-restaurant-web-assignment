<?php
session_start();
require_once '../../app/helpers/auth.php';

requireRole('admin');

require_once '../../app/config/database.php';
$database = new Database();
$conn = $database->connect();

$user_name = $_SESSION['user_name'] ?? 'Admin';
$stats = [
    'total_meals' => 0,
    'total_categories' => 0,
    'total_users' => 0,
    'total_orders' => 0,
    'total_revenue' => 0
];

try {
    if ($conn) {
        $queries = [
            'total_meals' => "SELECT COUNT(*) as count FROM meals",
            'total_categories' => "SELECT COUNT(*) as count FROM categories",
            'total_users' => "SELECT COUNT(*) as count FROM users WHERE role = 'customer'",
            'total_orders' => "SELECT COUNT(*) as count FROM orders",
            'total_revenue' => "SELECT COALESCE(SUM(total_amount), 0) as total FROM orders WHERE status IN ('completed', 'delivered')"
        ];

        foreach ($queries as $key => $query) {
            $stmt = $conn->prepare($query);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            $stats[$key] = $result['count'] ?? $result['total'] ?? 0;
        }
    }
} catch (Exception $e) {
    error_log('Dashboard Error: ' . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Aunt Joy's Kitchen</title>
    <link rel="stylesheet" href="../../public/assets/css/public-style.css">
    <!-- IMPORTANT: Change this to match the new CSS file name -->
    <link rel="stylesheet" href="../../public/assets/css/admin-dashboard.css">
    <link rel="stylesheet" href="../../public/assets/css/admin-sidebar.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap">
</head>

<body class="adm-body">
    <!-- Animated Background Particles -->
    <div class="adm-particles-container" id="admParticles"></div>

    <div class="adm-layout" id="admLayout">
        <?php include '../partials/admin-sidebar.php'; ?>

        <main class="adm-main">
            <!-- Sticky Header - UPDATED CLASSES -->
            <header class="adm-header">
                <div class="adm-header__left">
                    <h1 class="adm-header__title">Dashboard Overview</h1>
                    <p class="adm-header__subtitle">
                        Welcome back,
                        <span class="adm-header__user"><?php echo htmlspecialchars($user_name); ?></span>
                        <span class="adm-header__badge"><i class="fas fa-crown"></i> Administrator</span>
                    </p>
                </div>
                <div class="adm-header__right">
                    <div class="adm-header__date" id="admCurrentDate">
                        <i class="fas fa-calendar-alt adm-header__date-icon"></i>
                        <span id="admDateText"></span>
                    </div>
                </div>
            </header>

            <!-- Content -->
            <div class="adm-content">
                <!-- Stats Grid -->
                <div class="adm-stats-grid">
                    <div class="adm-stat-card">
                        <div class="adm-stat-card__content">
                            <div class="adm-stat-card__icon-wrapper">
                                <i class="fas fa-utensils adm-stat-card__icon"></i>
                            </div>
                            <div class="adm-stat-card__info">
                                <div class="adm-stat-card__title">
                                    <i class="fas fa-utensils"></i> Total Meals
                                </div>
                                <div class="adm-stat-card__number"><?php echo number_format($stats['total_meals']); ?></div>
                                <div class="adm-stat-card__trend adm-stat-card__trend--up">
                                    <i class="fas fa-arrow-up"></i>
                                    <span>12% this month</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="adm-stat-card">
                        <div class="adm-stat-card__content">
                            <div class="adm-stat-card__icon-wrapper">
                                <i class="fas fa-layer-group adm-stat-card__icon"></i>
                            </div>
                            <div class="adm-stat-card__info">
                                <div class="adm-stat-card__title">
                                    <i class="fas fa-layer-group"></i> Categories
                                </div>
                                <div class="adm-stat-card__number"><?php echo number_format($stats['total_categories']); ?></div>
                                <div class="adm-stat-card__trend adm-stat-card__trend--up">
                                    <i class="fas fa-arrow-up"></i>
                                    <span>5% this month</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="adm-stat-card">
                        <div class="adm-stat-card__content">
                            <div class="adm-stat-card__icon-wrapper">
                                <i class="fas fa-users adm-stat-card__icon"></i>
                            </div>
                            <div class="adm-stat-card__info">
                                <div class="adm-stat-card__title">
                                    <i class="fas fa-users"></i> Total Users
                                </div>
                                <div class="adm-stat-card__number"><?php echo number_format($stats['total_users']); ?></div>
                                <div class="adm-stat-card__trend adm-stat-card__trend--up">
                                    <i class="fas fa-arrow-up"></i>
                                    <span>8% this month</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="adm-stat-card">
                        <div class="adm-stat-card__content">
                            <div class="adm-stat-card__icon-wrapper">
                                <i class="fas fa-receipt adm-stat-card__icon"></i>
                            </div>
                            <div class="adm-stat-card__info">
                                <div class="adm-stat-card__title">
                                    <i class="fas fa-receipt"></i> Total Orders
                                </div>
                                <div class="adm-stat-card__number"><?php echo number_format($stats['total_orders']); ?></div>
                                <div class="adm-stat-card__trend adm-stat-card__trend--up">
                                    <i class="fas fa-arrow-up"></i>
                                    <span>15% this month</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="adm-stat-card">
                        <div class="adm-stat-card__content">
                            <div class="adm-stat-card__icon-wrapper">
                                <i class="fas fa-money-bill-wave adm-stat-card__icon"></i>
                            </div>
                            <div class="adm-stat-card__info">
                                <div class="adm-stat-card__title">
                                    <i class="fas fa-money-bill-wave"></i> Total Revenue
                                </div>
                                <div class="adm-stat-card__number">MK<?php echo number_format($stats['total_revenue'], 2); ?></div>
                                <div class="adm-stat-card__trend adm-stat-card__trend--up">
                                    <i class="fas fa-arrow-up"></i>
                                    <span>22% this month</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Dashboard Charts -->
                <div class="adm-charts-grid">
                    <div class="adm-chart-container adm-chart-container--revenue">
                        <div class="adm-chart-container__header">
                            <h2 class="adm-chart-container__title">
                                <i class="fas fa-chart-line"></i> Revenue Overview
                            </h2>
                            <div class="adm-chart-container__actions">
                                <button class="adm-chart-container__btn adm-chart-container__btn--active" data-period="week">Week</button>
                                <button class="adm-chart-container__btn" data-period="month">Month</button>
                                <button class="adm-chart-container__btn" data-period="year">Year</button>
                            </div>
                        </div>
                        <div class="adm-chart-container__visual">
                            <div class="adm-chart-info">
                                <div class="adm-chart-info__value">MK <?php echo number_format($stats['total_revenue'], 2); ?></div>
                                <div class="adm-chart-info__label">TOTAL REVENUE</div>
                            </div>
                        </div>
                    </div>

                    <div class="adm-chart-container adm-chart-container--sales">
                        <div class="adm-chart-container__header">
                            <h2 class="adm-chart-container__title">
                                <i class="fas fa-chart-pie"></i> Sales Distribution
                            </h2>
                            <div class="adm-chart-container__actions">
                                <button class="adm-chart-container__btn adm-chart-container__btn--active" data-type="categories">Categories</button>
                                <button class="adm-chart-container__btn" data-type="meals">Meals</button>
                            </div>
                        </div>
                        <div class="adm-chart-container__visual">
                            <div class="adm-chart-info">
                                <div class="adm-chart-info__value"><?php echo number_format($stats['total_orders']); ?></div>
                                <div class="adm-chart-info__label">TOTAL ORDERS</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <section class="adm-quick-actions">
                    <h2 class="adm-quick-actions__title">
                        <i class="fas fa-bolt"></i> Quick Actions
                    </h2>
                    <div class="adm-quick-actions__grid">
                        <a href="meals.php" class="adm-action-card">
                            <div class="adm-action-card__icon">
                                <i class="fas fa-utensils"></i>
                            </div>
                            <div class="adm-action-card__text">
                                <span class="adm-action-card__title">Manage Meals</span>
                                <div class="adm-action-card__description">Add, edit or remove meals</div>
                            </div>
                        </a>

                        <a href="categories.php" class="adm-action-card">
                            <div class="adm-action-card__icon">
                                <i class="fas fa-layer-group"></i>
                            </div>
                            <div class="adm-action-card__text">
                                <span class="adm-action-card__title">Manage Categories</span>
                                <div class="adm-action-card__description">Organize meal categories</div>
                            </div>
                        </a>

                        <a href="users.php" class="adm-action-card">
                            <div class="adm-action-card__icon">
                                <i class="fas fa-users"></i>
                            </div>
                            <div class="adm-action-card__text">
                                <span class="adm-action-card__title">Manage Users</span>
                                <div class="adm-action-card__description">View and manage users</div>
                            </div>
                        </a>

                        <a href="add-meal.php" class="adm-action-card">
                            <div class="adm-action-card__icon">
                                <i class="fas fa-plus"></i>
                            </div>
                            <div class="adm-action-card__text">
                                <span class="adm-action-card__title">Add New Meal</span>
                                <div class="adm-action-card__description">Create new meal items</div>
                            </div>
                        </a>
                    </div>
                </section>

                <!-- Recent Activity -->
                <section class="adm-recent-activity">
                    <div class="adm-recent-activity__header">
                        <h2 class="adm-recent-activity__title">
                            <i class="fas fa-history"></i> Recent Activity
                        </h2>
                        <a href="orders.php" class="adm-btn adm-btn--outline">
                            <i class="fas fa-eye"></i> View All
                        </a>
                    </div>
                    <div class="adm-recent-activity__list" id="admActivityList">
                        <!-- Activity items will be loaded via JavaScript -->
                    </div>
                </section>
            </div>
        </main>

        <!-- Floating Action Button -->
        <div class="adm-floating-action">
            <button class="adm-fab-btn" id="admFabBtn" title="Add New Item">
                <i class="fas fa-plus"></i>
            </button>
        </div>
    </div>

    <!-- Updated JavaScript - Removed AOS since we have built-in animations -->
    <script>
        // Admin Dashboard Functionality
        class AdminDashboard {
            constructor() {
                this.layout = document.getElementById('admLayout');
                this.fabBtn = document.getElementById('admFabBtn');
                this.dateText = document.getElementById('admDateText');
                this.chartBtns = document.querySelectorAll('.adm-chart-container__btn');
                this.activityList = document.getElementById('admActivityList');

                this.init();
            }

            init() {
                this.setupEventListeners();
                this.createParticles();
                this.updateDateTime();
                this.loadActivityData();
                this.setupChartButtons();
                this.setupKeyboardShortcuts();
                this.setupResponsiveLayout();

                // Update time every minute
                setInterval(() => this.updateDateTime(), 60000);
            }

            setupEventListeners() {
                // Floating Action Button
                if (this.fabBtn) {
                    this.fabBtn.addEventListener('click', () => this.handleFabClick());
                }

                // Chart buttons
                this.chartBtns.forEach(btn => {
                    btn.addEventListener('click', (e) => this.handleChartButtonClick(e, btn));
                });

                // Stat card hover effects
                const statCards = document.querySelectorAll('.adm-stat-card');
                statCards.forEach(card => {
                    card.addEventListener('mouseenter', () => this.animateStatCard(card, true));
                    card.addEventListener('mouseleave', () => this.animateStatCard(card, false));
                });

                // Action card hover effects
                const actionCards = document.querySelectorAll('.adm-action-card');
                actionCards.forEach(card => {
                    card.addEventListener('mouseenter', () => this.animateActionCard(card, true));
                    card.addEventListener('mouseleave', () => this.animateActionCard(card, false));
                });

                // Window resize
                window.addEventListener('resize', () => this.handleResize());
            }

            createParticles() {
                const container = document.getElementById('admParticles');
                if (!container) return;

                const particleCount = 20;

                for (let i = 0; i < particleCount; i++) {
                    const particle = document.createElement('div');
                    particle.classList.add('adm-particle');

                    // Random size between 2px and 8px
                    const size = Math.random() * 6 + 2;
                    particle.style.width = `${size}px`;
                    particle.style.height = `${size}px`;

                    // Random position
                    particle.style.left = `${Math.random() * 100}%`;
                    particle.style.top = `${Math.random() * 100}%`;

                    // Random color from primary palette
                    const colors = ['#ff9800', '#ffb300', '#ffc107', '#ffd54f', '#fff176'];
                    particle.style.background = colors[Math.floor(Math.random() * colors.length)];

                    // Random animation delay
                    particle.style.animationDelay = `${Math.random() * 20}s`;

                    // Random opacity
                    particle.style.opacity = `${Math.random() * 0.3 + 0.1}`;

                    container.appendChild(particle);
                }
            }

            updateDateTime() {
                if (!this.dateText) return;

                const options = {
                    weekday: 'long',
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: true
                };
                const today = new Date();
                this.dateText.textContent = today.toLocaleDateString('en-US', options);
            }

            handleFabClick() {
                // Create ripple effect
                this.createRippleEffect(this.fabBtn);

                // Redirect to add meal page
                setTimeout(() => {
                    window.location.href = 'add-meal.php';
                }, 300);
            }

            createRippleEffect(element) {
                const ripple = document.createElement('span');
                const rect = element.getBoundingClientRect();
                const size = Math.max(rect.width, rect.height);
                const x = event.clientX - rect.left - size / 2;
                const y = event.clientY - rect.top - size / 2;

                ripple.style.cssText = `
                    position: absolute;
                    border-radius: 50%;
                    background: rgba(255, 255, 255, 0.3);
                    transform: scale(0);
                    animation: adm-ripple 0.6s ease;
                    width: ${size}px;
                    height: ${size}px;
                    top: ${y}px;
                    left: ${x}px;
                    pointer-events: none;
                    z-index: 1;
                `;

                element.appendChild(ripple);

                // Remove ripple after animation
                setTimeout(() => ripple.remove(), 600);
            }

            animateStatCard(card, isHovering) {
                if (isHovering) {
                    card.style.transform = 'translateY(-12px) scale(1.02)';
                    card.style.boxShadow = 'var(--shadow-2xl)';
                } else {
                    card.style.transform = 'translateY(0) scale(1)';
                    card.style.boxShadow = 'var(--shadow-xl)';
                }
            }

            animateActionCard(card, isHovering) {
                if (isHovering) {
                    card.style.transform = 'translateY(-8px) scale(1.03)';
                } else {
                    card.style.transform = 'translateY(0) scale(1)';
                }
            }

            handleChartButtonClick(e, button) {
                e.preventDefault();

                // Remove active class from all buttons in the same container
                const container = button.closest('.adm-chart-container__actions');
                container.querySelectorAll('.adm-chart-container__btn').forEach(btn => {
                    btn.classList.remove('adm-chart-container__btn--active');
                });

                // Add active class to clicked button
                button.classList.add('adm-chart-container__btn--active');

                // Get chart data
                const period = button.dataset.period || button.dataset.type;
                const chartVisual = button.closest('.adm-chart-container').querySelector('.adm-chart-container__visual');

                // Show loading animation
                this.showChartLoading(chartVisual);

                // Simulate data fetching
                setTimeout(() => {
                    this.updateChartData(chartVisual, period);
                }, 800);
            }

            showChartLoading(chartVisual) {
                const chartInfo = chartVisual.querySelector('.adm-chart-info');
                if (chartInfo) {
                    chartInfo.style.opacity = '0.5';
                    chartInfo.style.transform = 'scale(0.95)';
                }
            }

            updateChartData(chartVisual, period) {
                const chartInfo = chartVisual.querySelector('.adm-chart-info');
                if (chartInfo) {
                    chartInfo.style.opacity = '1';
                    chartInfo.style.transform = 'scale(1)';

                    // Simulate data update
                    const valueElement = chartInfo.querySelector('.adm-chart-info__value');
                    const labelElement = chartInfo.querySelector('.adm-chart-info__label');

                    if (valueElement && labelElement) {
                        // Add update animation
                        valueElement.style.transform = 'scale(0.9)';
                        valueElement.style.opacity = '0.7';

                        setTimeout(() => {
                            valueElement.style.transform = 'scale(1)';
                            valueElement.style.opacity = '1';

                            // Update text based on period
                            if (period === 'week') {
                                labelElement.textContent = 'WEEKLY OVERVIEW';
                            } else if (period === 'month') {
                                labelElement.textContent = 'MONTHLY OVERVIEW';
                            } else if (period === 'year') {
                                labelElement.textContent = 'YEARLY OVERVIEW';
                            } else if (period === 'categories') {
                                labelElement.textContent = 'BY CATEGORIES';
                            } else if (period === 'meals') {
                                labelElement.textContent = 'BY MEALS';
                            }
                        }, 200);
                    }
                }
            }

            loadActivityData() {
                if (!this.activityList) return;

                const activities = [{
                        icon: 'adm-activity-item__icon--success',
                        iconClass: 'fas fa-check-circle',
                        title: 'New order completed',
                        time: '2 minutes ago',
                        amount: 'MK 45,000'
                    },
                    {
                        icon: 'adm-activity-item__icon--warning',
                        iconClass: 'fas fa-exclamation-circle',
                        title: 'Low stock alert',
                        time: '15 minutes ago',
                        amount: '5 items'
                    },
                    {
                        icon: 'adm-activity-item__icon--info',
                        iconClass: 'fas fa-info-circle',
                        title: 'New user registered',
                        time: '30 minutes ago',
                        amount: 'Customer'
                    },
                    {
                        icon: 'adm-activity-item__icon--primary',
                        iconClass: 'fas fa-utensils',
                        title: 'New meal added',
                        time: '1 hour ago',
                        amount: 'Chicken Special'
                    },
                    {
                        icon: 'adm-activity-item__icon--success',
                        iconClass: 'fas fa-shopping-cart',
                        title: 'Order processed',
                        time: '2 hours ago',
                        amount: 'MK 32,500'
                    }
                ];

                activities.forEach((activity, index) => {
                    setTimeout(() => {
                        const activityItem = document.createElement('div');
                        activityItem.className = 'adm-activity-item';
                        activityItem.innerHTML = `
                            <div class="adm-activity-item__icon ${activity.icon}">
                                <i class="${activity.iconClass}"></i>
                            </div>
                            <div class="adm-activity-item__content">
                                <div class="adm-activity-item__title">${activity.title}</div>
                                <div class="adm-activity-item__time">${activity.time}</div>
                            </div>
                            <div class="adm-activity-item__amount">${activity.amount}</div>
                        `;

                        this.activityList.appendChild(activityItem);
                    }, index * 100);
                });
            }

            setupKeyboardShortcuts() {
                document.addEventListener('keydown', (e) => {
                    // Ctrl/Cmd + N to add new meal
                    if ((e.ctrlKey || e.metaKey) && e.key === 'n') {
                        e.preventDefault();
                        window.location.href = 'add-meal.php';
                    }

                    // Escape to close modals
                    if (e.key === 'Escape') {
                        this.closeAllModals();
                    }
                });
            }

            closeAllModals() {
                // Close any open modals
                const modals = document.querySelectorAll('.adm-modal--visible');
                modals.forEach(modal => {
                    modal.classList.remove('adm-modal--visible');
                });
            }

            setupResponsiveLayout() {
                // Handle responsive layout changes
                this.handleResize();
            }

            handleResize() {
                // Adjust layout based on screen size
                if (window.innerWidth <= 768) {
                    this.layout.classList.add('adm-layout--mobile');
                } else {
                    this.layout.classList.remove('adm-layout--mobile');
                }
            }
        }

        // Initialize dashboard when DOM is loaded
        document.addEventListener('DOMContentLoaded', () => {
            const adminDashboard = new AdminDashboard();

            // Add missing animation keyframes
            const style = document.createElement('style');
            style.textContent = `
                @keyframes adm-ripple {
                    to {
                        transform: scale(4);
                        opacity: 0;
                    }
                }
                
                /* Ensure animations work properly */
                .adm-stat-card,
                .adm-chart-container,
                .adm-action-card,
                .adm-recent-activity {
                    animation-fill-mode: backwards;
                }
                
                /* Ensure particle animations work */
                .adm-particle {
                    animation: adm-particle-float 20s infinite linear;
                }
            `;
            document.head.appendChild(style);

            // Listen for sidebar toggle events
            document.addEventListener('admSidebarToggle', (e) => {
                if (e.detail.collapsed) {
                    adminDashboard.layout.classList.add('adm-layout--sidebar-collapsed');
                } else {
                    adminDashboard.layout.classList.remove('adm-layout--sidebar-collapsed');
                }
            });
        });
    </script>
</body>

</html>