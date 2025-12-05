<?php
session_start();
require_once '../../app/helpers/auth.php';
requireRole('sales');
require_once '../../app/config/database.php';

$database = new Database();
$conn = $database->connect();

$user_name = $_SESSION['user_name'] ?? 'Sales';
$order_id = $_GET['id'] ?? null;
$order = null;
$order_items = [];
$all_orders = [];

try {
    if ($conn) {
        $query = "SELECT o.id, u.full_name, u.email, u.phone, o.total_amount, 
                         o.status, o.delivery_address, o.created_at
                  FROM orders o 
                  JOIN users u ON o.user_id = u.id
                  ORDER BY o.created_at DESC
                  LIMIT 50";
        $stmt = $conn->prepare($query);
        $stmt->execute();
        $all_orders = $stmt->fetchAll();

        if ($order_id) {
            $query = "SELECT o.id, u.full_name, u.email, u.phone, o.total_amount, 
                             o.status, o.delivery_address, o.created_at
                      FROM orders o 
                      JOIN users u ON o.user_id = u.id
                      WHERE o.id = :id";
            $stmt = $conn->prepare($query);
            $stmt->execute([':id' => $order_id]);
            $order = $stmt->fetch();

            if ($order) {
                $query = "SELECT oi.id, oi.meal_id, m.name, m.price, oi.quantity, oi.price as item_price
                          FROM order_items oi
                          JOIN meals m ON oi.meal_id = m.id
                          WHERE oi.order_id = :order_id";
                $stmt = $conn->prepare($query);
                $stmt->execute([':order_id' => $order_id]);
                $order_items = $stmt->fetchAll();
            }
        }
    }
} catch (PDOException $e) {
    error_log('Order Details Query Error: ' . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details - Sales</title>
    <link rel="stylesheet" href="../../public/assets/css/public-style.css">
    <link rel="stylesheet" href="../../public/assets/css/sales-dashboard.css">
    <link rel="stylesheet" href="../../public/assets/css/sales-order-details.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="sales-body">
    <div class="sales-layout">
        <?php include '../partials/sales-sidebar.php'; ?>
        <main class="sales-main">
            <header class="sales-header">
                <div class="header-left">
                    <h1 class="page-title">Order Details</h1>
                    <p class="page-subtitle">Welcome back, <?php echo htmlspecialchars($user_name); ?>!</p>
                </div>
            </header>
            <div class="sales-content">
                <div class="row">
                    <div class="col-main">
                        <?php if ($order): ?>
                            <div class="card">
                                <div class="card-header">
                                    <h2>Order #<?php echo $order['id']; ?></h2>
                                    <span class="badge badge-<?php echo $order['status']; ?>"><?php echo ucfirst($order['status']); ?></span>
                                </div>
                                <div class="card-body">
                                    <div class="order-info-grid">
                                        <div class="info-item">
                                            <label>Customer Name</label>
                                            <p><?php echo htmlspecialchars($order['full_name']); ?></p>
                                        </div>
                                        <div class="info-item">
                                            <label>Email</label>
                                            <p><?php echo htmlspecialchars($order['email']); ?></p>
                                        </div>
                                        <div class="info-item">
                                            <label>Phone</label>
                                            <p><?php echo htmlspecialchars($order['phone']); ?></p>
                                        </div>
                                        <div class="info-item">
                                            <label>Order Date</label>
                                            <p><?php echo date('M d, Y H:i A', strtotime($order['created_at'])); ?></p>
                                        </div>
                                    </div>

                                    <div class="delivery-address">
                                        <label>Delivery Address</label>
                                        <p><?php echo htmlspecialchars($order['delivery_address']); ?></p>
                                    </div>
                                </div>
                            </div>

                            <div class="card">
                                <div class="card-header">
                                    <h2>Items</h2>
                                </div>
                                <div class="table-responsive">
                                    <table class="items-table">
                                        <thead>
                                            <tr>
                                                <th>Meal Name</th>
                                                <th>Unit Price</th>
                                                <th>Quantity</th>
                                                <th>Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($order_items as $item): ?>
                                                <tr>
                                                    <td><?php echo htmlspecialchars($item['name']); ?></td>
                                                    <td>MK <?php echo number_format($item['price'], 2); ?></td>
                                                    <td><?php echo $item['quantity']; ?></td>
                                                    <td>MK <?php echo number_format($item['item_price'], 2); ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                            <tr class="total-row">
                                                <td colspan="3">Total Amount</td>
                                                <td><strong>MK <?php echo number_format($order['total_amount'], 2); ?></strong></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="card">
                                <div class="card-body">
                                    <p style="text-align: center; color: #9ca3af;">Select an order to view details</p>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="col-sidebar">
                        <div class="card">
                            <div class="card-header">
                                <h2>Recent Orders</h2>
                            </div>
                            <div class="orders-list">
                                <?php foreach ($all_orders as $o): ?>
                                    <a href="?id=<?php echo $o['id']; ?>" class="order-link <?php echo ($order && $o['id'] == $order['id']) ? 'active' : ''; ?>">
                                        <div class="order-preview">
                                            <div class="order-number">#<?php echo $o['id']; ?></div>
                                            <div class="order-customer"><?php echo htmlspecialchars(substr($o['full_name'], 0, 20)); ?></div>
                                            <div class="order-amount">MK <?php echo number_format($o['total_amount'], 2); ?></div>
                                            <span class="mini-badge badge-<?php echo $o['status']; ?>"><?php echo ucfirst($o['status']); ?></span>
                                        </div>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
    <script src="../../public/assets/js/private-header.js"></script>
    <script src="../../public/assets/js/sales-order-details.js"></script>
</body>
</html>
