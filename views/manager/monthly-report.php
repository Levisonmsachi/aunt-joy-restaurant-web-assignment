<?php
session_start();
require_once '../../app/helpers/auth.php';
requireRole('manager');
require_once '../../app/config/database.php';

$database = new Database();
$conn = $database->connect();

$user_name = $_SESSION['user_name'] ?? 'Manager';
$monthly_data = [];
$current_month_stats = [];

try {
    if ($conn) {
        $query = "SELECT 
                    DATE_FORMAT(created_at, '%Y-%m-%d') as date,
                    COUNT(*) as order_count,
                    SUM(total_amount) as daily_revenue
                  FROM orders 
                  WHERE MONTH(created_at) = MONTH(NOW()) 
                  AND YEAR(created_at) = YEAR(NOW())
                  GROUP BY DATE(created_at)
                  ORDER BY date DESC";
        $stmt = $conn->prepare($query);
        $stmt->execute();
        $monthly_data = $stmt->fetchAll();

        $query = "SELECT 
                    COUNT(*) as total_orders,
                    SUM(total_amount) as total_revenue,
                    AVG(total_amount) as avg_order_value
                  FROM orders
                  WHERE MONTH(created_at) = MONTH(NOW()) 
                  AND YEAR(created_at) = YEAR(NOW())";
        $stmt = $conn->prepare($query);
        $stmt->execute();
        $current_month_stats = $stmt->fetch(PDO::FETCH_ASSOC) ?? [];
    }
} catch (PDOException $e) {
    error_log('Monthly Report Query Error: ' . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monthly Report - Manager</title>
    <link rel="stylesheet" href="../../public/assets/css/public-style.css">
    <link rel="stylesheet" href="../../public/assets/css/manager-dashboard.css">
    <link rel="stylesheet" href="../../public/assets/css/manager-monthly-report.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="manager-body">
    <div class="manager-layout">
        <?php include '../partials/manager-sidebar.php'; ?>
        <main class="manager-main">
            <header class="manager-header">
                <div class="header-left">
                    <h1 class="page-title">Monthly Report</h1>
                    <p class="page-subtitle">Welcome back, <?php echo htmlspecialchars($user_name); ?>!</p>
                </div>
            </header>
            <div class="manager-content">
                <div class="stats-grid">
                    <div class="stat-card" style="border-left: 4px solid #0ea5e9;">
                        <div class="stat-icon"><i class="fas fa-shopping-bag"></i></div>
                        <div class="stat-info">
                            <h3>Total Orders</h3>
                            <p class="stat-number"><?php echo $current_month_stats['total_orders'] ?? 0; ?></p>
                        </div>
                    </div>
                    <div class="stat-card" style="border-left: 4px solid #10b981;">
                        <div class="stat-icon"><i class="fas fa-money-bill-wave"></i></div>
                        <div class="stat-info">
                            <h3>Total Revenue</h3>
                            <p class="stat-number">MK<?php echo number_format($current_month_stats['total_revenue'] ?? 0, 2); ?></p>
                        </div>
                    </div>
                    <div class="stat-card" style="border-left: 4px solid #f59e0b;">
                        <div class="stat-icon"><i class="fas fa-chart-line"></i></div>
                        <div class="stat-info">
                            <h3>Avg Order Value</h3>
                            <p class="stat-number">MK<?php echo number_format($current_month_stats['avg_order_value'] ?? 0, 2); ?></p>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h2>Daily Breakdown</h2>
                    </div>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Orders</th>
                                    <th>Revenue (MK)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($monthly_data as $day): ?>
                                    <tr>
                                        <td><?php echo date('M d, Y', strtotime($day['date'])); ?></td>
                                        <td><?php echo $day['order_count']; ?></td>
                                        <td>MK <?php echo number_format($day['daily_revenue'], 2); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (empty($monthly_data)): ?>
                                    <tr>
                                        <td colspan="3" style="text-align: center; color: #9ca3af;">No data available</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
    <script src="../../public/assets/js/private-header.js"></script>
    <script src="../../public/assets/js/manager-monthly-report.js"></script>
</body>
</html>
