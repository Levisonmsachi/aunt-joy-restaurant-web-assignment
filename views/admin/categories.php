<?php
session_start();
require_once '../../app/helpers/auth.php';
requireRole('admin');
require_once '../../app/config/database.php';

$database = new Database();
$conn = $database->connect();
$user_name = $_SESSION['user_name'] ?? 'Admin';
$categories = [];
$total_categories = 0;

try {
    if ($conn) {
        $query = "SELECT COUNT(*) as total FROM categories";
        $stmt = $conn->prepare($query);
        $stmt->execute();
        $total_categories = $stmt->fetch()['total'] ?? 0;

        $query = "SELECT c.id, c.name, c.description, COUNT(m.id) as meal_count FROM categories c 
                  LEFT JOIN meals m ON c.id = m.category_id GROUP BY c.id ORDER BY c.name";
        $stmt = $conn->prepare($query);
        $stmt->execute();
        $categories = $stmt->fetchAll();
    }
} catch (PDOException $e) {
    error_log('Categories Query Error: ' . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $name = $_POST['name'] ?? '';
    $description = $_POST['description'] ?? '';

    if ($action === 'add' && !empty($name)) {
        try {
            $query = "INSERT INTO categories (name, description) VALUES (:name, :description)";
            $stmt = $conn->prepare($query);
            $stmt->execute([':name' => $name, ':description' => $description]);
            header('Location: categories.php');
            exit;
        } catch (PDOException $e) {
            error_log('Add Category Error: ' . $e->getMessage());
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Categories - Admin</title>
    <link rel="stylesheet" href="../../public/assets/css/public-style.css">
    <link rel="stylesheet" href="../../public/assets/css/admin-dashboard.css">
    <link rel="stylesheet" href="../../public/assets/css/admin-meals.css">
    <link rel="stylesheet" href="../../public/assets/css/cateee.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="admin-body">
    <div class="admin-layout">
        <?php include '../partials/admin-sidebar.php'; ?>
        <main class="admin-main">
            <header class="admin-header">
                <h1>Category Management</h1>
                <p>Welcome back, <?php echo htmlspecialchars($user_name); ?>!</p>
            </header>
            <div class="admin-content">
                <div class="stats-grid">
                    <div class="stat-card">
                        <h3>Total Categories</h3>
                        <p class="stat-number"><?php echo $total_categories; ?></p>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header">
                        <h2>Add New Category</h2>
                    </div>
                    <form method="POST" class="form-inline">
                        <input type="hidden" name="action" value="add">
                        <input type="text" name="name" required placeholder="Category name" style="flex: 1;">
                        <input type="text" name="description" placeholder="Description" style="flex: 1;">
                        <button type="submit" class="btn-primary"><i class="fas fa-plus"></i> Add</button>
                    </form>
                </div>
                <div class="card">
                    <div class="card-header">
                        <h2>All Categories</h2>
                    </div>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Description</th>
                                    <th>Meals</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($categories as $cat): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($cat['name']); ?></td>
                                        <td><?php echo htmlspecialchars($cat['description']); ?></td>
                                        <td><?php echo $cat['meal_count']; ?></td>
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
</body>

</html>