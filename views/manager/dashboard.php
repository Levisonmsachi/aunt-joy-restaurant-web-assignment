<?php
session_start();
require_once '../../app/helpers/auth.php';

requireRole('manager');

require_once '../../app/config/database.php';
$database = new Database();
$conn = $database->connect();

$user_name = $_SESSION['user_name'] ?? 'Manager';
$stats = ['total_orders' => 0, 'monthly_revenue' => 0, 'pending_orders' => 0, 'completed_orders' => 0];

try {
    if ($conn) {
        $queries = [
            'total_orders' => "SELECT COUNT(*) as count FROM orders",
            'monthly_revenue' => "SELECT COALESCE(SUM(total_amount), 0) as total FROM orders WHERE YEAR(created_at)=YEAR(NOW()) AND MONTH(created_at)=MONTH(NOW())",
            'pending_orders' => "SELECT COUNT(*) as count FROM orders WHERE status IN ('pending', 'processing')",
            'completed_orders' => "SELECT COUNT(*) as count FROM orders WHERE status IN ('completed', 'delivered')"
        ];

        foreach ($queries as $key => $query) {
            $stmt = $conn->prepare($query);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            $stats[$key] = $result['count'] ?? $result['total'] ?? 0;
        }
    }
} catch (Exception $e) {
    error_log('Manager Dashboard Error: ' . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manager Dashboard - Aunt Joy's Kitchen</title>
    <link rel="stylesheet" href="../../public/assets/css/public-style.css">
    <link rel="stylesheet" href="../../public/assets/css/manager-dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="manager-body">
    <div class="manager-layout">
        <?php include '../partials/manager-sidebar.php'; ?>
        <main class="manager-main">
            <header class="manager-header">
                <div class="header-left">
                    <h1 class="page-title">Reports Dashboard</h1>
                    <p class="page-subtitle">Welcome back, <?php echo htmlspecialchars($user_name); ?>!</p>
                </div>
            </header>
            <div class="manager-content">
                <div class="stats-grid">
                    <div class="stat-card" style="border-left: 4px solid #0ea5e9;">
                        <div class="stat-icon"><i class="fas fa-receipt"></i></div>
                        <div class="stat-info"><h3>Total Orders</h3><p class="stat-number"><?php echo $stats['total_orders']; ?></p></div>
                    </div>
                    <div class="stat-card" style="border-left: 4px solid #10b981;">
                        <div class="stat-icon"><i class="fas fa-money-bill-wave"></i></div>
                        <div class="stat-info"><h3>Monthly Revenue</h3><p class="stat-number">MK<?php echo number_format($stats['monthly_revenue'], 2); ?></p></div>
                    </div>
                    <div class="stat-card" style="border-left: 4px solid #f59e0b;">
                        <div class="stat-icon"><i class="fas fa-hourglass-half"></i></div>
                        <div class="stat-info"><h3>Pending Orders</h3><p class="stat-number"><?php echo $stats['pending_orders']; ?></p></div>
                    </div>
                    <div class="stat-card" style="border-left: 4px solid #8b5cf6;">
                        <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
                        <div class="stat-info"><h3>Completed Orders</h3><p class="stat-number"><?php echo $stats['completed_orders']; ?></p></div>
                    </div>
                </div>
                <section class="quick-actions">
                    <h2>Quick Access</h2>
                    <div class="actions-grid">
                        <a href="reports.php" class="action-btn"><i class="fas fa-file-alt"></i><span>View Reports</span></a>
                        <a href="monthly-report.php" class="action-btn"><i class="fas fa-calendar-alt"></i><span>Monthly Report</span></a>
                        <a href="bestsellers.php" class="action-btn"><i class="fas fa-star"></i><span>Best Sellers</span></a>
                        <a href="export-excel.php" class="action-btn"><i class="fas fa-file-excel"></i><span>Export Excel</span></a>
                    </div>
                </section>
            </div>
        </main>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const currentPage = window.location.pathname.split('/').pop().replace('.php', '');
            const navLinks = document.querySelectorAll('.sidebar-nav .nav-link');
            navLinks.forEach(link => {
                const href = link.getAttribute('href');
                const linkPage = href.split('/').pop().replace('.php', '');
                if (linkPage === currentPage) {
                    link.classList.add('active');
                }
            });
            const logoutBtn = document.getElementById('managerLogout');
            if (logoutBtn) {
                logoutBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    if (confirm('Are you sure you want to logout?')) {
                        window.location.href = '../../logout.php';
                    }
                });
            }
        });
    </script>
</body>
</html>