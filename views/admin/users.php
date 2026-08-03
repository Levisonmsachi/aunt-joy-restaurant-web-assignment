<?php
session_start();
require_once '../../app/helpers/auth.php';
requireRole('admin');
require_once '../../app/config/database.php';

$database = new Database();
$conn = $database->connect();
$user_name = $_SESSION['user_name'] ?? 'Admin';
$users = [];
$stats = ['total' => 0, 'customers' => 0, 'staff' => 0];

try {
    if ($conn) {
        $query = "SELECT COUNT(*) as total FROM users";
        $stmt = $conn->prepare($query);
        $stmt->execute();
        $stats['total'] = $stmt->fetch()['total'] ?? 0;

        $query = "SELECT COUNT(*) as total FROM users WHERE role = 'customer'";
        $stmt = $conn->prepare($query);
        $stmt->execute();
        $stats['customers'] = $stmt->fetch()['total'] ?? 0;

        $query = "SELECT COUNT(*) as total FROM users WHERE role IN ('admin','manager','sales')";
        $stmt = $conn->prepare($query);
        $stmt->execute();
        $stats['staff'] = $stmt->fetch()['total'] ?? 0;

        $query = "SELECT id, full_name, email, phone, role, is_active, created_at FROM users ORDER BY created_at DESC";
        $stmt = $conn->prepare($query);
        $stmt->execute();
        $users = $stmt->fetchAll();
    }
} catch (PDOException $e) {
    error_log('Users Query Error: ' . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - Admin Dashboard</title>
    <link rel="stylesheet" href="../../public/assets/css/public-style.css">
    <link rel="stylesheet" href="../../public/assets/css/admin-dashboard.css">
    <link rel="stylesheet" href="../../public/assets/css/admin-users.css">
    <link rel="stylesheet" href="../../public/assets/css/user.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="admin-body">
    <div class="admin-layout">
        <?php include '../partials/admin-sidebar.php'; ?>
        <main class="admin-main">
            <header class="admin-header">
                <div class="header-left">
                    <h1>User Management</h1>
                    <p>Welcome back, <?php echo htmlspecialchars($user_name); ?>!</p>
                </div>
                <div class="header-right">
                    <a href="add-user.php" class="btn-primary"><i class="fas fa-user-plus"></i> Add User</a>
                </div>
            </header>
            <div class="admin-content">
                <div class="stats-grid">
                    <div class="stat-card">
                        <h3>Total Users</h3>
                        <p class="stat-number"><?php echo $stats['total']; ?></p>
                    </div>
                    <div class="stat-card">
                        <h3>Customers</h3>
                        <p class="stat-number"><?php echo $stats['customers']; ?></p>
                    </div>
                    <div class="stat-card">
                        <h3>Staff</h3>
                        <p class="stat-number"><?php echo $stats['staff']; ?></p>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header">
                        <h2>All Users</h2>
                    </div>
                    <!-- Replace this section in users.php -->
<div class="table-responsive">
    <table class="data-table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Role</th>
                <th>Status</th>
                <th>Joined</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($users)): ?>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                        <td><?php echo htmlspecialchars($user['phone']); ?></td>
                        <td>
                            <span class="badge badge-<?php echo strtolower($user['role']); ?>">
                                <?php echo ucfirst($user['role']); ?>
                            </span>
                        </td>
                        <td>
                            <span class="badge <?php echo $user['is_active'] ? 'active' : 'inactive'; ?>">
                                <?php echo $user['is_active'] ? 'Active' : 'Inactive'; ?>
                            </span>
                        </td>
                        <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                        <td>
                            <a href="edit-user.php?id=<?php echo $user['id']; ?>" class="btn-sm" title="Edit User">
                                <i class="fas fa-edit"></i>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" class="text-center">No users found</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
    <script src="../../public/assets/js/private-header.js"></script>
    <script src="../../public/assets/js/admin-users.js"></script>
</body>

</html>