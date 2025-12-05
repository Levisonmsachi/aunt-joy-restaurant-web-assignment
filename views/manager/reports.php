<?php
session_start();
require_once '../../app/helpers/auth.php';
requireRole('manager');
require_once '../../app/config/database.php';

$database = new Database();
$conn = $database->connect();
$user_name = $_SESSION['user_name'] ?? 'Manager';
$reports = [];
$monthly_stats = [];

try {
    if ($conn) {
        $query = "SELECT DATE(created_at) as date, COUNT(*) as orders, SUM(total_amount) as revenue 
                  FROM orders WHERE MONTH(created_at) = MONTH(NOW()) AND YEAR(created_at) = YEAR(NOW())
                  GROUP BY DATE(created_at) ORDER BY date DESC";
        $stmt = $conn->prepare($query);
        $stmt->execute();
        $reports = $stmt->fetchAll();

        $query = "SELECT DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as orders, SUM(total_amount) as revenue 
                  FROM orders GROUP BY DATE_FORMAT(created_at, '%Y-%m') ORDER BY month DESC LIMIT 12";
        $stmt = $conn->prepare($query);
        $stmt->execute();
        $monthly_stats = $stmt->fetchAll();
    }
} catch (PDOException $e) {
    error_log('Reports Query Error: ' . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - Manager</title>
    <link rel="stylesheet" href="../../public/assets/css/public-style.css">
    <link rel="stylesheet" href="../../public/assets/css/manager-dashboard.css">
    <link rel="stylesheet" href="../../public/assets/css/manager-reports.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="manager-body">
    <div class="manager-layout">
        <?php include '../partials/manager-sidebar.php'; ?>
        <main class="manager-main">
            <header class="manager-header">
                <h1>Reports & Analytics</h1>
                <p>Welcome back, <?php echo htmlspecialchars($user_name); ?>!</p>
            </header>
            <div class="manager-content">
                <div class="card">
                    <div class="card-header">
                        <h2>Today's Orders</h2>
                    </div>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr><th>Date</th><th>Orders</th><th>Revenue (MK)</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach ($reports as $report): ?>
                                    <tr>
                                        <td><?php echo date('M d, Y', strtotime($report['date'])); ?></td>
                                        <td><?php echo $report['orders']; ?></td>
                                        <td>MK <?php echo number_format($report['revenue'], 2); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header">
                        <h2>Monthly Trends</h2>
                    </div>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr><th>Month</th><th>Orders</th><th>Revenue (MK)</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach ($monthly_stats as $stat): ?>
                                    <tr>
                                        <td><?php echo date('M Y', strtotime($stat['month'] . '-01')); ?></td>
                                        <td><?php echo $stat['orders']; ?></td>
                                        <td>MK <?php echo number_format($stat['revenue'], 2); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
    <script src="../../public/assets/js/private-header.js"></script>
    <script src="../../public/assets/js/manager-reports.js"></script>
</body>
</html>