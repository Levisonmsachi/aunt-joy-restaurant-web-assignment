<?php
session_start();
require_once '../../app/helpers/auth.php';
requireRole('sales');
require_once '../../app/config/database.php';

$database = new Database();
$conn = $database->connect();
$user_name = $_SESSION['user_name'] ?? 'Sales';
$orders = [];
$stats = ['total' => 0, 'pending' => 0, 'processing' => 0, 'completed' => 0];

try {
    if ($conn) {
        $query = "SELECT COUNT(*) as total FROM orders";
        $stmt = $conn->prepare($query);
        $stmt->execute();
        $stats['total'] = $stmt->fetch()['total'] ?? 0;

        $query = "SELECT COUNT(*) as total FROM orders WHERE status = 'pending'";
        $stmt = $conn->prepare($query);
        $stmt->execute();
        $stats['pending'] = $stmt->fetch()['total'] ?? 0;

        $query = "SELECT COUNT(*) as total FROM orders WHERE status = 'processing'";
        $stmt = $conn->prepare($query);
        $stmt->execute();
        $stats['processing'] = $stmt->fetch()['total'] ?? 0;

        $query = "SELECT COUNT(*) as total FROM orders WHERE status IN ('completed', 'delivered')";
        $stmt = $conn->prepare($query);
        $stmt->execute();
        $stats['completed'] = $stmt->fetch()['total'] ?? 0;

        $query = "SELECT o.id, u.full_name, o.total_amount, o.status, o.delivery_address, o.created_at 
                  FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC LIMIT 50";
        $stmt = $conn->prepare($query);
        $stmt->execute();
        $orders = $stmt->fetchAll();
    }
} catch (PDOException $e) {
    error_log('Orders Query Error: ' . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders Management - Sales</title>
    <link rel="stylesheet" href="../../public/assets/css/public-style.css">
    <link rel="stylesheet" href="../../public/assets/css/sales-dashboard.css">
    <link rel="stylesheet" href="../../public/assets/css/sales-orders.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="sales-body">
    <div class="sales-layout">
        <?php include '../partials/sales-sidebar.php'; ?>
        <main class="sales-main">
            <header class="sales-header">
                <h1>Orders Management</h1>
                <p>Welcome back, <?php echo htmlspecialchars($user_name); ?>!</p>
            </header>
            <div class="sales-content">
                <div class="stats-grid">
                    <div class="stat-card"><h3>Total Orders</h3><p class="stat-number"><?php echo $stats['total']; ?></p></div>
                    <div class="stat-card"><h3>Pending</h3><p class="stat-number"><?php echo $stats['pending']; ?></p></div>
                    <div class="stat-card"><h3>Processing</h3><p class="stat-number"><?php echo $stats['processing']; ?></p></div>
                    <div class="stat-card"><h3>Completed</h3><p class="stat-number"><?php echo $stats['completed']; ?></p></div>
                </div>
                <div class="card">
                    <div class="card-header">
                        <h2>Recent Orders</h2>
                    </div>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr><th>Order ID</th><th>Customer</th><th>Amount (MK)</th><th>Status</th><th>Date</th><th>Actions</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach ($orders as $order): ?>
                                    <tr>
                                        <td>#<?php echo $order['id']; ?></td>
                                        <td><?php echo htmlspecialchars($order['full_name']); ?></td>
                                        <td>MK <?php echo number_format($order['total_amount'], 2); ?></td>
                                        <td><span class="badge badge-<?php echo $order['status']; ?>"><?php echo ucfirst($order['status']); ?></span></td>
                                        <td><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                                        <td><a href="order-details.php?id=<?php echo $order['id']; ?>" class="btn-sm"><i class="fas fa-eye"></i></a></td>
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
    <script src="../../public/assets/js/sales-orders.js"></script>
</body>
</html>