<?php
session_start();
require_once '../../app/helpers/auth.php';
requireRole('admin');
require_once '../../app/config/database.php';

$database = new Database();
$conn = $database->connect();

$user_name = $_SESSION['user_name'] ?? 'Admin';
$user_id = $_GET['id'] ?? null;
$user = null;
$success = $error = '';

if (!$user_id) {
    header('Location: users.php');
    exit;
}

try {
    if ($conn) {
        $query = "SELECT id, full_name, email, phone, role, is_active FROM users WHERE id = :id";
        $stmt = $conn->prepare($query);
        $stmt->execute([':id' => $user_id]);
        $user = $stmt->fetch();
        
        if (!$user) {
            header('Location: users.php');
            exit;
        }
    }
} catch (PDOException $e) {
    error_log('Get User Error: ' . $e->getMessage());
    header('Location: users.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = $_POST['full_name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $role = $_POST['role'] ?? 'customer';
    $is_active = isset($_POST['is_active']) ? 1 : 0;

    if (empty($full_name) || empty($email) || empty($phone)) {
        $error = 'All fields are required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email format';
    } else {
        try {
            $query = "UPDATE users SET full_name = :full_name, email = :email, phone = :phone, role = :role, is_active = :is_active WHERE id = :id";
            $stmt = $conn->prepare($query);
            $result = $stmt->execute([
                ':full_name' => $full_name,
                ':email' => $email,
                ':phone' => $phone,
                ':role' => $role,
                ':is_active' => $is_active,
                ':id' => $user_id
            ]);

            if ($result) {
                $success = 'User updated successfully!';
                $user['full_name'] = $full_name;
                $user['email'] = $email;
                $user['phone'] = $phone;
                $user['role'] = $role;
                $user['is_active'] = $is_active;
            } else {
                $error = 'Failed to update user';
            }
        } catch (PDOException $e) {
            $error = 'Email already exists or database error';
            error_log('Update User Error: ' . $e->getMessage());
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User - Admin</title>
    <link rel="stylesheet" href="../../public/assets/css/public-style.css">
    <link rel="stylesheet" href="../../public/assets/css/admin-dashboard.css">
    <link rel="stylesheet" href="../../public/assets/css/admin-edit-user.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="admin-body">
    <div class="admin-layout">
        <?php include '../partials/admin-sidebar.php'; ?>
        <main class="admin-main">
            <header class="admin-header">
                <h1 class="page-title">Edit User</h1>
                <p class="page-subtitle">Welcome back, <?php echo htmlspecialchars($user_name); ?>!</p>
            </header>
            <div class="admin-content">
                <div class="form-card">
                    <?php if ($success): ?>
                        <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
                    <?php endif; ?>
                    <?php if ($error): ?>
                        <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
                    <?php endif; ?>
                    <form method="POST" class="form">
                        <div class="form-group">
                            <label>Full Name *</label>
                            <input type="text" name="full_name" required placeholder="Enter full name" value="<?php echo htmlspecialchars($user['full_name']); ?>">
                        </div>
                        <div class="form-group">
                            <label>Email *</label>
                            <input type="email" name="email" required placeholder="Enter email" value="<?php echo htmlspecialchars($user['email']); ?>">
                        </div>
                        <div class="form-group">
                            <label>Phone *</label>
                            <input type="tel" name="phone" required placeholder="Enter phone number" value="<?php echo htmlspecialchars($user['phone']); ?>">
                        </div>
                        <div class="form-group">
                            <label>Role *</label>
                            <select name="role" required>
                                <option value="customer" <?php echo $user['role'] === 'customer' ? 'selected' : ''; ?>>Customer</option>
                                <option value="admin" <?php echo $user['role'] === 'admin' ? 'selected' : ''; ?>>Admin</option>
                                <option value="manager" <?php echo $user['role'] === 'manager' ? 'selected' : ''; ?>>Manager</option>
                                <option value="sales" <?php echo $user['role'] === 'sales' ? 'selected' : ''; ?>>Sales</option>
                            </select>
                        </div>
                        <div class="form-group checkbox">
                            <label class="checkbox-label">
                                <input type="checkbox" name="is_active" <?php echo $user['is_active'] ? 'checked' : ''; ?>>
                                <span>Active</span>
                            </label>
                        </div>
                        <div class="form-actions">
                            <button type="submit" class="btn-primary"><i class="fas fa-save"></i> Update User</button>
                            <a href="users.php" class="btn-secondary"><i class="fas fa-times"></i> Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
    <script src="../../public/assets/js/private-header.js"></script>
    <script src="../../public/assets/js/admin-edit-user.js"></script>
</body>
</html>
