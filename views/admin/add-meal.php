<?php
session_start();
require_once '../../app/helpers/auth.php';
requireRole('admin');
require_once '../../app/config/database.php';

$database = new Database();
$conn = $database->connect();
$user_name = $_SESSION['user_name'] ?? 'Admin';
$categories = [];
$success = $error = '';

try {
    if ($conn) {
        $query = "SELECT id, name FROM categories ORDER BY name";
        $stmt = $conn->prepare($query);
        $stmt->execute();
        $categories = $stmt->fetchAll();
    }
} catch (PDOException $e) {
    error_log('Categories Query Error: ' . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $description = $_POST['description'] ?? '';
    $price = $_POST['price'] ?? 0;
    $category_id = $_POST['category_id'] ?? null;
    $preparation_time = $_POST['preparation_time'] ?? 0;

    if (empty($name) || empty($price) || empty($category_id)) {
        $error = 'Name, price, and category are required';
    } else {
        try {
            $query = "INSERT INTO meals (name, description, price, category_id, preparation_time, is_available) 
                      VALUES (:name, :description, :price, :category_id, :preparation_time, 1)";
            $stmt = $conn->prepare($query);
            $result = $stmt->execute([
                ':name' => $name,
                ':description' => $description,
                ':price' => floatval($price),
                ':category_id' => $category_id,
                ':preparation_time' => intval($preparation_time)
            ]);

            if ($result) {
                $success = 'Meal created successfully!';
                header('Refresh: 2; url=meals.php');
            } else {
                $error = 'Failed to create meal';
            }
        } catch (PDOException $e) {
            $error = 'Error creating meal';
            error_log('Add Meal Error: ' . $e->getMessage());
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Meal - Admin</title>
    <link rel="stylesheet" href="../../public/assets/css/public-style.css">
    <link rel="stylesheet" href="../../public/assets/css/admin-dashboard.css">
    <link rel="stylesheet" href="../../public/assets/css/admin-add-user.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="admin-body">
    <div class="admin-layout">
        <?php include '../partials/admin-sidebar.php'; ?>
        <main class="admin-main">
            <header class="admin-header">
                <h1>Add New Meal</h1>
                <p>Welcome back, <?php echo htmlspecialchars($user_name); ?>!</p>
            </header>
            <div class="admin-content">
                <div class="form-card">
                    <?php if ($success): ?><div class="alert alert-success"><?php echo $success; ?></div><?php endif; ?>
                    <?php if ($error): ?><div class="alert alert-error"><?php echo $error; ?></div><?php endif; ?>
                    <form method="POST" class="form">
                        <div class="form-group">
                            <label>Meal Name *</label>
                            <input type="text" name="name" required placeholder="Enter meal name">
                        </div>
                        <div class="form-group">
                            <label>Description</label>
                            <textarea name="description" placeholder="Enter meal description"></textarea>
                        </div>
                        <div class="form-group">
                            <label>Category *</label>
                            <select name="category_id" required>
                                <option value="">Select a category</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Price *</label>
                            <input type="number" name="price" required step="0.01" placeholder="Enter price">
                        </div>
                        <div class="form-group">
                            <label>Preparation Time (minutes)</label>
                            <input type="number" name="preparation_time" step="1" placeholder="Enter preparation time">
                        </div>
                        <div class="form-actions">
                            <button type="submit" class="btn-primary"><i class="fas fa-save"></i> Create Meal</button>
                            <a href="meals.php" class="btn-secondary"><i class="fas fa-times"></i> Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
    <script src="../../public/assets/js/private-header.js"></script>
</body>
</html>