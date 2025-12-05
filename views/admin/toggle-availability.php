<?php
session_start();
require_once '../../app/helpers/auth.php';
requireRole('admin');
require_once '../../app/config/database.php';

$database = new Database();
$conn = $database->connect();

$user_name = $_SESSION['user_name'] ?? 'Admin';
$meals = [];
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $meal_id = $_POST['meal_id'] ?? '';
    
    if (empty($meal_id)) {
        $error = 'Meal ID is required';
    } else {
        try {
            if ($conn) {
                $query = "SELECT is_available FROM meals WHERE id = :id";
                $stmt = $conn->prepare($query);
                $stmt->execute([':id' => $meal_id]);
                $meal = $stmt->fetch();
                
                if ($meal) {
                    $new_status = $meal['is_available'] ? 0 : 1;
                    $query = "UPDATE meals SET is_available = :status WHERE id = :id";
                    $stmt = $conn->prepare($query);
                    $result = $stmt->execute([
                        ':status' => $new_status,
                        ':id' => $meal_id
                    ]);
                    
                    if ($result) {
                        $message = 'Meal availability toggled successfully!';
                    } else {
                        $error = 'Failed to update meal availability';
                    }
                } else {
                    $error = 'Meal not found';
                }
            }
        } catch (PDOException $e) {
            $error = 'Database error: ' . $e->getMessage();
            error_log('Toggle Availability Error: ' . $e->getMessage());
        }
    }
}

try {
    if ($conn) {
        $query = "SELECT m.id, m.name, c.name as category, m.price, m.is_available
                  FROM meals m
                  LEFT JOIN categories c ON m.category_id = c.id
                  ORDER BY m.name ASC";
        $stmt = $conn->prepare($query);
        $stmt->execute();
        $meals = $stmt->fetchAll();
    }
} catch (PDOException $e) {
    error_log('Meals Query Error: ' . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toggle Meal Availability - Admin</title>
    <link rel="stylesheet" href="../../public/assets/css/public-style.css">
    <link rel="stylesheet" href="../../public/assets/css/admin-dashboard.css">
    <link rel="stylesheet" href="../../public/assets/css/admin-toggle-availability.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="admin-body">
    <div class="admin-layout">
        <?php include '../partials/admin-sidebar.php'; ?>
        <main class="admin-main">
            <header class="admin-header">
                <div class="header-left">
                    <h1 class="page-title">Toggle Meal Availability</h1>
                    <p class="page-subtitle">Welcome back, <?php echo htmlspecialchars($user_name); ?>!</p>
                </div>
            </header>
            <div class="admin-content">
                <?php if ($message): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
                <?php endif; ?>
                <?php if ($error): ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <div class="card">
                    <div class="card-header">
                        <h2>Manage Meal Availability</h2>
                    </div>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Meal Name</th>
                                    <th>Category</th>
                                    <th>Price (MK)</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($meals as $meal): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($meal['name']); ?></td>
                                        <td><?php echo htmlspecialchars($meal['category'] ?? 'Uncategorized'); ?></td>
                                        <td>MK <?php echo number_format($meal['price'], 2); ?></td>
                                        <td>
                                            <span class="badge <?php echo $meal['is_available'] ? 'available' : 'unavailable'; ?>">
                                                <?php echo $meal['is_available'] ? 'Available' : 'Unavailable'; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="meal_id" value="<?php echo $meal['id']; ?>">
                                                <button type="submit" class="btn-toggle">
                                                    <i class="fas fa-<?php echo $meal['is_available'] ? 'toggle-on' : 'toggle-off'; ?>"></i>
                                                    Toggle
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (empty($meals)): ?>
                                    <tr>
                                        <td colspan="5" style="text-align: center; color: #9ca3af;">No meals found</td>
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
    <script src="../../public/assets/js/admin-toggle-availability.js"></script>
</body>
</html>
