<?php
session_start();
require_once '../../app/helpers/auth.php';
requireRole('admin');
require_once '../../app/config/database.php';

$database = new Database();
$conn = $database->connect();

$user_name = $_SESSION['user_name'] ?? 'Admin';
$meal_id = $_GET['id'] ?? null;
$meal = null;
$categories = [];
$success = $error = '';

if (!$meal_id) {
    header('Location: meals.php');
    exit;
}

try {
    if ($conn) {
        $query = "SELECT id, name, description, price, category_id, preparation_time, is_available, is_featured FROM meals WHERE id = :id";
        $stmt = $conn->prepare($query);
        $stmt->execute([':id' => $meal_id]);
        $meal = $stmt->fetch();
        
        if (!$meal) {
            header('Location: meals.php');
            exit;
        }

        $query = "SELECT id, name FROM categories ORDER BY name";
        $stmt = $conn->prepare($query);
        $stmt->execute();
        $categories = $stmt->fetchAll();
    }
} catch (PDOException $e) {
    error_log('Get Meal Error: ' . $e->getMessage());
    header('Location: meals.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $description = $_POST['description'] ?? '';
    $price = $_POST['price'] ?? 0;
    $category_id = $_POST['category_id'] ?? null;
    $preparation_time = $_POST['preparation_time'] ?? 0;
    $is_available = isset($_POST['is_available']) ? 1 : 0;
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;

    if (empty($name) || empty($price) || empty($category_id)) {
        $error = 'Name, price, and category are required';
    } else {
        try {
            $query = "UPDATE meals SET name = :name, description = :description, price = :price, 
                      category_id = :category_id, preparation_time = :preparation_time, 
                      is_available = :is_available, is_featured = :is_featured WHERE id = :id";
            $stmt = $conn->prepare($query);
            $result = $stmt->execute([
                ':name' => $name,
                ':description' => $description,
                ':price' => floatval($price),
                ':category_id' => $category_id,
                ':preparation_time' => intval($preparation_time),
                ':is_available' => $is_available,
                ':is_featured' => $is_featured,
                ':id' => $meal_id
            ]);

            if ($result) {
                $success = 'Meal updated successfully!';
                $meal['name'] = $name;
                $meal['description'] = $description;
                $meal['price'] = $price;
                $meal['category_id'] = $category_id;
                $meal['preparation_time'] = $preparation_time;
                $meal['is_available'] = $is_available;
                $meal['is_featured'] = $is_featured;
            } else {
                $error = 'Failed to update meal';
            }
        } catch (PDOException $e) {
            $error = 'Database error: ' . $e->getMessage();
            error_log('Update Meal Error: ' . $e->getMessage());
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Meal - Admin</title>
    <link rel="stylesheet" href="../../public/assets/css/public-style.css">
    <link rel="stylesheet" href="../../public/assets/css/admin-dashboard.css">
    <link rel="stylesheet" href="../../public/assets/css/admin-edit-meal.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="admin-body">
    <div class="admin-layout">
        <?php include '../partials/admin-sidebar.php'; ?>
        <main class="admin-main">
            <header class="admin-header">
                <h1 class="page-title">Edit Meal</h1>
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
                            <label>Meal Name *</label>
                            <input type="text" name="name" required placeholder="Enter meal name" value="<?php echo htmlspecialchars($meal['name']); ?>">
                        </div>
                        <div class="form-group">
                            <label>Description</label>
                            <textarea name="description" placeholder="Enter meal description"><?php echo htmlspecialchars($meal['description']); ?></textarea>
                        </div>
                        <div class="form-group">
                            <label>Category *</label>
                            <select name="category_id" required>
                                <option value="">Select a category</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo $cat['id']; ?>" <?php echo $meal['category_id'] == $cat['id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($cat['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Price *</label>
                            <input type="number" name="price" required step="0.01" placeholder="Enter price" value="<?php echo $meal['price']; ?>">
                        </div>
                        <div class="form-group">
                            <label>Preparation Time (minutes)</label>
                            <input type="number" name="preparation_time" step="1" placeholder="Enter preparation time" value="<?php echo $meal['preparation_time']; ?>">
                        </div>
                        <div class="form-group checkbox">
                            <label class="checkbox-label">
                                <input type="checkbox" name="is_available" <?php echo $meal['is_available'] ? 'checked' : ''; ?>>
                                <span>Available</span>
                            </label>
                        </div>
                        <div class="form-group checkbox">
                            <label class="checkbox-label">
                                <input type="checkbox" name="is_featured" <?php echo $meal['is_featured'] ? 'checked' : ''; ?>>
                                <span>Featured</span>
                            </label>
                        </div>
                        <div class="form-actions">
                            <button type="submit" class="btn-primary"><i class="fas fa-save"></i> Update Meal</button>
                            <a href="meals.php" class="btn-secondary"><i class="fas fa-times"></i> Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
    <script src="../../public/assets/js/private-header.js"></script>
    <script src="../../public/assets/js/admin-edit-meal.js"></script>
</body>
</html>
