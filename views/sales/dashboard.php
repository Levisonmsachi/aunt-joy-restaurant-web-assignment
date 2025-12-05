<?php
session_start();
require_once '../../app/helpers/auth.php';

requireRole('sales');

require_once '../../app/config/database.php';
$database = new Database();
$conn = $database->connect();

$user_name = $_SESSION['user_name'] ?? 'Sales';
$stats = ['today_orders' => 0, 'today_revenue' => 0, 'pending' => 0, 'processing' => 0];

try {
    if ($conn) {
        $queries = [
            'today_orders' => "SELECT COUNT(*) as count FROM orders WHERE DATE(created_at)=DATE(NOW())",
            'today_revenue' => "SELECT COALESCE(SUM(total_amount), 0) as total FROM orders WHERE DATE(created_at)=DATE(NOW())",
            'pending' => "SELECT COUNT(*) as count FROM orders WHERE status='pending'",
            'processing' => "SELECT COUNT(*) as count FROM orders WHERE status='processing'"
        ];

        foreach ($queries as $key => $query) {
            $stmt = $conn->prepare($query);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            $stats[$key] = $result['count'] ?? $result['total'] ?? 0;
        }
    }
} catch (Exception $e) {
    error_log('Sales Dashboard Error: ' . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Dashboard - Aunt Joy's Kitchen</title>
    <link rel="stylesheet" href="../../public/assets/css/public-style.css">
    <link rel="stylesheet" href="../../public/assets/css/sales-dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="sales-body">
    <div class="sales-layout">
        <?php include '../partials/sales-sidebar.php'; ?>
        <main class="sales-main">
            <header class="sales-header">
                <div class="header-left">
                    <h1 class="page-title">Sales Dashboard</h1>
                    <p class="page-subtitle">Welcome back, <?php echo htmlspecialchars($user_name); ?>!</p>
                </div>
            </header>
            <div class="sales-content">
                <div class="stats-grid">
                    <div class="stat-card" style="border-left: 4px solid #10b981;">
                        <div class="stat-icon"><i class="fas fa-shopping-bag"></i></div>
                        <div class="stat-info"><h3>Today's Orders</h3><p class="stat-number"><?php echo $stats['today_orders']; ?></p></div>
                    </div>
                    <div class="stat-card" style="border-left: 4px solid #f59e0b;">
                        <div class="stat-icon"><i class="fas fa-money-bill-wave"></i></div>
                        <div class="stat-info"><h3>Today's Revenue</h3><p class="stat-number">MK<?php echo number_format($stats['today_revenue'], 2); ?></p></div>
                    </div>
                    <div class="stat-card" style="border-left: 4px solid #ef4444;">
                        <div class="stat-icon"><i class="fas fa-hourglass-half"></i></div>
                        <div class="stat-info"><h3>Pending Orders</h3><p class="stat-number"><?php echo $stats['pending']; ?></p></div>
                    </div>
                    <div class="stat-card" style="border-left: 4px solid #8b5cf6;">
                        <div class="stat-icon"><i class="fas fa-sync-alt"></i></div>
                        <div class="stat-info"><h3>Processing</h3><p class="stat-number"><?php echo $stats['processing']; ?></p></div>
                    </div>
                </div>
                <section class="quick-actions">
                    <h2>Quick Actions</h2>
                    <div class="actions-grid">
                        <a href="orders.php" class="action-btn"><i class="fas fa-receipt"></i><span>All Orders</span></a>
                        <a href="order-details.php" class="action-btn"><i class="fas fa-list-ul"></i><span>Order Details</span></a>
                        <a href="update-status.php" class="action-btn"><i class="fas fa-sync-alt"></i><span>Update Status</span></a>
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
            const logoutBtn = document.getElementById('salesLogout');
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