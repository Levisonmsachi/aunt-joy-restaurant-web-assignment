<?php
session_start();
require_once '../../app/helpers/auth.php';
requireRole('sales');
require_once '../../app/config/database.php';

$database = new Database();
$conn = $database->connect();

$user_name = $_SESSION['user_name'] ?? 'Sales';
$orders = [];
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = $_POST['order_id'] ?? '';
    $new_status = $_POST['status'] ?? '';
    
    if (empty($order_id) || empty($new_status)) {
        $error = 'Order ID and status are required';
    } else {
        try {
            if ($conn) {
                $query = "UPDATE orders SET status = :status WHERE id = :id";
                $stmt = $conn->prepare($query);
                $result = $stmt->execute([
                    ':status' => $new_status,
                    ':id' => $order_id
                ]);
                
                if ($result) {
                    $message = 'Order status updated successfully!';
                } else {
                    $error = 'Failed to update order status';
                }
            }
        } catch (PDOException $e) {
            $error = 'Database error: ' . $e->getMessage();
            error_log('Update Status Error: ' . $e->getMessage());
        }
    }
}

try {
    if ($conn) {
        $query = "SELECT o.id, u.full_name, o.total_amount, o.status, o.created_at
                  FROM orders o
                  JOIN users u ON o.user_id = u.id
                  ORDER BY o.created_at DESC
                  LIMIT 50";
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
    <title>Update Order Status - Sales</title>
    <link rel="stylesheet" href="../../public/assets/css/public-style.css">
    <link rel="stylesheet" href="../../public/assets/css/sales-dashboard.css">
    <link rel="stylesheet" href="../../public/assets/css/sales-update-status.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="sales-body">
    <div class="sales-layout">
        <?php include '../partials/sales-sidebar.php'; ?>
        <main class="sales-main">
            <header class="sales-header">
                <div class="header-left">
                    <h1 class="page-title">Update Order Status</h1>
                    <p class="page-subtitle">Welcome back, <?php echo htmlspecialchars($user_name); ?>!</p>
                </div>
            </header>
            <div class="sales-content">
                <?php if ($message): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
                <?php endif; ?>
                <?php if ($error): ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <div class="card">
                    <div class="card-header">
                        <h2>Update Order Status</h2>
                    </div>
                    <div class="card-body">
                        <form method="POST" class="status-form">
                            <div class="form-group">
                                <label>Select Order *</label>
                                <select name="order_id" required>
                                    <option value="">-- Choose an order --</option>
                                    <?php foreach ($orders as $order): ?>
                                        <option value="<?php echo $order['id']; ?>">
                                            #<?php echo $order['id']; ?> - <?php echo htmlspecialchars($order['full_name']); ?> 
                                            (<?php echo ucfirst($order['status']); ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>New Status *</label>
                                <select name="status" required>
                                    <option value="">-- Select Status --</option>
                                    <option value="pending">Pending</option>
                                    <option value="processing">Processing</option>
                                    <option value="completed">Completed</option>
                                    <option value="delivered">Delivered</option>
                                    <option value="cancelled">Cancelled</option>
                                </select>
                            </div>

                            <div class="form-actions">
                                <button type="submit" class="btn-primary">
                                    <i class="fas fa-save"></i> Update Status
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h2>All Orders</h2>
                    </div>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Customer</th>
                                    <th>Amount (MK)</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($orders as $order): ?>
                                    <tr>
                                        <td>#<?php echo $order['id']; ?></td>
                                        <td><?php echo htmlspecialchars($order['full_name']); ?></td>
                                        <td>MK <?php echo number_format($order['total_amount'], 2); ?></td>
                                        <td><span class="badge badge-<?php echo $order['status']; ?>"><?php echo ucfirst($order['status']); ?></span></td>
                                        <td><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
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
    <script src="../../public/assets/js/sales-update-status.js"></script>
</body>
</html>
