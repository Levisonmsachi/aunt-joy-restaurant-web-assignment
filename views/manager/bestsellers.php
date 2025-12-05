<?php
session_start();
require_once '../../app/helpers/auth.php';
requireRole('manager');
require_once '../../app/config/database.php';

$database = new Database();
$conn = $database->connect();

$user_name = $_SESSION['user_name'] ?? 'Manager';
$bestsellers = [];

try {
    if ($conn) {
        $query = "SELECT 
                    m.id,
                    m.name,
                    c.name as category,
                    m.price,
                    COUNT(oi.id) as times_ordered,
                    SUM(oi.quantity) as total_quantity,
                    SUM(oi.quantity * oi.price) as total_revenue
                  FROM meals m
                  LEFT JOIN order_items oi ON m.id = oi.meal_id
                  LEFT JOIN categories c ON m.category_id = c.id
                  GROUP BY m.id, m.name, c.name, m.price
                  HAVING times_ordered > 0
                  ORDER BY times_ordered DESC
                  LIMIT 50";
        $stmt = $conn->prepare($query);
        $stmt->execute();
        $bestsellers = $stmt->fetchAll();
    }
} catch (PDOException $e) {
    error_log('Bestsellers Query Error: ' . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Best Sellers - Manager</title>
    <link rel="stylesheet" href="../../public/assets/css/public-style.css">
    <link rel="stylesheet" href="../../public/assets/css/manager-dashboard.css">
    <link rel="stylesheet" href="../../public/assets/css/manager-bestsellers.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="manager-body">
    <div class="manager-layout">
        <?php include '../partials/manager-sidebar.php'; ?>
        <main class="manager-main">
            <header class="manager-header">
                <div class="header-left">
                    <h1 class="page-title">Best Sellers</h1>
                    <p class="page-subtitle">Welcome back, <?php echo htmlspecialchars($user_name); ?>!</p>
                </div>
            </header>
            <div class="manager-content">
                <div class="card">
                    <div class="card-header">
                        <h2>Top Performing Meals</h2>
                    </div>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Rank</th>
                                    <th>Meal Name</th>
                                    <th>Category</th>
                                    <th>Price (MK)</th>
                                    <th>Times Ordered</th>
                                    <th>Quantity Sold</th>
                                    <th>Revenue (MK)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $rank = 1;
                                foreach ($bestsellers as $meal): 
                                ?>
                                    <tr>
                                        <td><strong>#<?php echo $rank++; ?></strong></td>
                                        <td><?php echo htmlspecialchars($meal['name']); ?></td>
                                        <td><?php echo htmlspecialchars($meal['category'] ?? 'Uncategorized'); ?></td>
                                        <td>MK <?php echo number_format($meal['price'], 2); ?></td>
                                        <td><span class="badge badge-info"><?php echo $meal['times_ordered']; ?></span></td>
                                        <td><?php echo $meal['total_quantity'] ?? 0; ?></td>
                                        <td>MK <?php echo number_format($meal['total_revenue'] ?? 0, 2); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (empty($bestsellers)): ?>
                                    <tr>
                                        <td colspan="7" style="text-align: center; color: #9ca3af;">No sales data available</td>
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
    <script src="../../public/assets/js/manager-bestsellers.js"></script>
</body>
</html>
