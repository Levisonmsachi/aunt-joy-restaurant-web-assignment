<!-- Admin Sidebar -->
<aside class="adm-sidebar">
    <!-- Sidebar Header -->
    <div class="adm-sidebar__header">
        <a href="../admin/dashboard.php" class="adm-sidebar__logo">
            <div class="adm-sidebar__logo-icon">
                <i class="fas fa-crown"></i>
            </div>
            <div class="adm-sidebar__logo-text">
                <span class="adm-sidebar__logo-title">Admin Panel</span>
                <span class="adm-sidebar__logo-subtitle">Aunt Joy's Kitchen</span>
            </div>
        </a>
        <button class="adm-sidebar__toggle" aria-label="Toggle sidebar">
            <i class="fas fa-chevron-left adm-sidebar__toggle-icon"></i>
        </button>
    </div>

    <!-- Sidebar Navigation -->
    <nav class="adm-sidebar__nav">
        <div class="adm-sidebar__section">
            <h3 class="adm-sidebar__section-title">Dashboard</h3>
            <div class="adm-sidebar__links">
                <a href="../admin/dashboard.php" class="adm-sidebar__link" data-page="dashboard">
                    <div class="adm-sidebar__link-icon">
                        <i class="fas fa-home"></i>
                    </div>
                    <span class="adm-sidebar__link-text">Dashboard</span>
                </a>
            </div>
        </div>

        <div class="adm-sidebar__section">
            <h3 class="adm-sidebar__section-title">Content Management</h3>
            <div class="adm-sidebar__links">
                <a href="../admin/meals.php" class="adm-sidebar__link" data-page="meals">
                    <div class="adm-sidebar__link-icon">
                        <i class="fas fa-utensils"></i>
                    </div>
                    <span class="adm-sidebar__link-text">Meals</span>
                </a>
                <a href="../admin/categories.php" class="adm-sidebar__link" data-page="categories">
                    <div class="adm-sidebar__link-icon">
                        <i class="fas fa-layer-group"></i>
                    </div>
                    <span class="adm-sidebar__link-text">Categories</span>
                </a>
                <a href="../admin/add-meal.php" class="adm-sidebar__link" data-page="add-meal">
                    <div class="adm-sidebar__link-icon">
                        <i class="fas fa-plus-circle"></i>
                    </div>
                    <span class="adm-sidebar__link-text">Add Meal</span>
                </a>
                <a href="../admin/orders.php" class="adm-sidebar__link" data-page="orders">
                    <div class="adm-sidebar__link-icon">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <span class="adm-sidebar__link-text">Orders</span>
                </a>
            </div>
        </div>

        <div class="adm-sidebar__section">
            <h3 class="adm-sidebar__section-title">User Management</h3>
            <div class="adm-sidebar__links">
                <a href="../admin/users.php" class="adm-sidebar__link" data-page="users">
                    <div class="adm-sidebar__link-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <span class="adm-sidebar__link-text">Users</span>
                </a>
                <a href="../admin/add-user.php" class="adm-sidebar__link" data-page="add-user">
                    <div class="adm-sidebar__link-icon">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <span class="adm-sidebar__link-text">Add User</span>
                </a>
                <a href="../admin/roles.php" class="adm-sidebar__link" data-page="roles">
                    <div class="adm-sidebar__link-icon">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <span class="adm-sidebar__link-text">Roles & Permissions</span>
                </a>
            </div>
        </div>

        <div class="adm-sidebar__section">
            <h3 class="adm-sidebar__section-title">Analytics & Tools</h3>
            <div class="adm-sidebar__links">
                <a href="../admin/analytics.php" class="adm-sidebar__link" data-page="analytics">
                    <div class="adm-sidebar__link-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <span class="adm-sidebar__link-text">Analytics</span>
                </a>
                <a href="../admin/reports.php" class="adm-sidebar__link" data-page="reports">
                    <div class="adm-sidebar__link-icon">
                        <i class="fas fa-chart-bar"></i>
                    </div>
                    <span class="adm-sidebar__link-text">Reports</span>
                </a>
                <a href="../admin/toggle-availability.php" class="adm-sidebar__link" data-page="availability">
                    <div class="adm-sidebar__link-icon">
                        <i class="fas fa-toggle-on"></i>
                    </div>
                    <span class="adm-sidebar__link-text">Toggle Availability</span>
                </a>
                <a href="../admin/settings.php" class="adm-sidebar__link" data-page="settings">
                    <div class="adm-sidebar__link-icon">
                        <i class="fas fa-cog"></i>
                    </div>
                    <span class="adm-sidebar__link-text">Settings</span>
                </a>
            </div>
        </div>
    </nav>

    <!-- Sidebar Footer -->
    <div class="adm-sidebar__footer">
        <!-- User Profile -->
        <div class="adm-sidebar__user-profile">
            <div class="adm-sidebar__user-avatar">
                <?php
                $user_name = $_SESSION['user_name'] ?? 'Admin';
                echo strtoupper(substr($user_name, 0, 2));
                ?>
            </div>
            <div class="adm-sidebar__user-info">
                <div class="adm-sidebar__user-name"><?php echo htmlspecialchars($user_name); ?></div>
                <div class="adm-sidebar__user-role">Administrator</div>
            </div>
            <div class="adm-sidebar__user-status"></div>
        </div>

        <!-- Logout Button -->
        <button class="adm-sidebar__logout-btn" id="admSidebarLogout">
            <i class="fas fa-sign-out-alt adm-sidebar__logout-icon"></i>
            <span class="adm-sidebar__logout-text">Logout</span>
        </button>
    </div>
</aside>

<!-- Include CSS -->
<link rel="stylesheet" href="../../public/assets/css/admin-sidebar.css">

<!-- Include JavaScript -->
<script src="../../public/assets/js/admin-sidebar.js"></script>

<!-- Fallback for JavaScript if disabled -->
<noscript>
    <style>
        .adm-sidebar {
            width: 280px !important;
        }

        .adm-sidebar--collapsed {
            width: 280px !important;
        }

        .adm-sidebar__toggle {
            display: none !important;
        }

        .adm-sidebar__link:hover .adm-sidebar__tooltip {
            display: none !important;
        }
    </style>
</noscript>