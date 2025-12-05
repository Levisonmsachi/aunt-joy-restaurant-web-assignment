<?php
session_start();
require_once '../../app/helpers/auth.php';
requireRole('admin');
require_once '../../app/config/database.php';

$database = new Database();
$conn = $database->connect();
$user_name = $_SESSION['user_name'] ?? 'Admin';
$meals = [];
$total_meals = 0;

try {
    if ($conn) {
        $query = "SELECT COUNT(*) as total FROM meals";
        $stmt = $conn->prepare($query);
        $stmt->execute();
        $total_meals = $stmt->fetch()['total'] ?? 0;

        $query = "SELECT m.id, m.name, m.description, m.price, m.image_url, m.is_available, m.is_featured, c.name as category_name, m.created_at 
                  FROM meals m 
                  LEFT JOIN categories c ON m.category_id = c.id 
                  ORDER BY m.created_at DESC";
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
    <title>Manage Meals - Aunt Joy's Kitchen</title>
    <link rel="stylesheet" href="../../public/assets/css/public-style.css">
    <link rel="stylesheet" href="../../public/assets/css/admin-dashboard.css">
    <link rel="stylesheet" href="../../public/assets/css/admin-meals.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap">
    <link rel="stylesheet" href="../../public/assets/css/admin-sidebar.css">
</head>

<body class="adm-mls-body">
    <!-- Animated Background Particles -->
    <div class="adm-mls-particles" id="admMlsParticles"></div>

    <div class="adm-mls-layout">
        <?php include '../partials/admin-sidebar.php'; ?>

        <main class="adm-mls-main">
            <!-- Sticky Header -->
            <header class="adm-mls-header">
                <div class="adm-mls-header__left">
                    <h1 class="adm-mls-header__title">Meal Management</h1>
                    <p class="adm-mls-header__subtitle">
                        Welcome back,
                        <span class="adm-mls-header__user"><?php echo htmlspecialchars($user_name); ?></span>
                        <span class="adm-mls-header__badge"><i class="fas fa-crown"></i> Administrator</span>
                    </p>
                </div>
                <div class="adm-mls-header__right">
                    <div class="adm-mls-header__date">
                        <i class="fas fa-calendar-alt"></i>
                        <span id="admMlsDate"></span>
                    </div>
                    <a href="add-meal.php" class="adm-mls-btn adm-mls-btn--primary">
                        <i class="fas fa-plus-circle"></i>
                        <span>Add New Meal</span>
                    </a>
                </div>
            </header>

            <!-- Main Content -->
            <div class="adm-mls-content">
                <!-- Stats Grid -->
                <div class="adm-mls-stats-grid">
                    <div class="adm-mls-stat-card">
                        <div class="adm-mls-stat-card__content">
                            <div class="adm-mls-stat-card__icon-wrapper">
                                <i class="fas fa-utensils adm-mls-stat-card__icon"></i>
                            </div>
                            <div class="adm-mls-stat-card__info">
                                <div class="adm-mls-stat-card__title">
                                    <i class="fas fa-utensils"></i> Total Meals
                                </div>
                                <div class="adm-mls-stat-card__number"><?php echo number_format($total_meals); ?></div>
                                <div class="adm-mls-stat-card__trend adm-mls-stat-card__trend--up">
                                    <i class="fas fa-arrow-up"></i>
                                    <span>Active today</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Main Card -->
                <div class="adm-mls-card">
                    <div class="adm-mls-card__header">
                        <h2 class="adm-mls-card__title">
                            <i class="fas fa-list"></i>
                            All Meals
                        </h2>
                        <div class="adm-mls-card__actions">
                            <!-- Search and filters will be added by JavaScript -->
                        </div>
                    </div>

                    <div class="adm-mls-table-responsive">
                        <table class="adm-mls-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Meal Details</th>
                                    <th>Category</th>
                                    <th>Price</th>
                                    <th>Status</th>
                                    <th>Featured</th>
                                    <th>Created</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($meals as $index => $meal): ?>
                                    <tr>
                                        <td class="adm-mls-table__number"><?php echo $index + 1; ?></td>
                                        <td class="adm-mls-table__name">
                                            <?php if (!empty($meal['image_url'])): ?>
                                                <img src="<?php echo htmlspecialchars($meal['image_url']); ?>"
                                                    alt="<?php echo htmlspecialchars($meal['name']); ?>"
                                                    class="adm-mls-table__image">
                                            <?php endif; ?>
                                            <div class="adm-mls-table__name-info">
                                                <div class="adm-mls-table__name-text"><?php echo htmlspecialchars($meal['name']); ?></div>
                                                <div class="adm-mls-table__description"><?php echo htmlspecialchars(substr($meal['description'], 0, 60)) . '...'; ?></div>
                                            </div>
                                        </td>
                                        <td class="adm-mls-table__category">
                                            <span class="adm-mls-table__category-badge"><?php echo htmlspecialchars($meal['category_name']); ?></span>
                                        </td>
                                        <td class="adm-mls-table__price">MK <?php echo number_format($meal['price'], 2); ?></td>
                                        <td>
                                            <span class="adm-mls-badge <?php echo $meal['is_available'] ? 'adm-mls-badge--active' : 'adm-mls-badge--inactive'; ?>">
                                                <?php echo $meal['is_available'] ? 'Available' : 'Unavailable'; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="adm-mls-badge <?php echo $meal['is_featured'] ? 'adm-mls-badge--featured' : 'adm-mls-badge--inactive'; ?>">
                                                <?php echo $meal['is_featured'] ? 'Featured' : 'Regular'; ?>
                                            </span>
                                        </td>
                                        <td class="adm-mls-table__date"><?php echo date('M d, Y', strtotime($meal['created_at'])); ?></td>
                                        <td>
                                            <div class="adm-mls-actions">
                                                <a href="edit-meal.php?id=<?php echo $meal['id']; ?>"
                                                    class="adm-mls-btn adm-mls-btn--sm adm-mls-btn--edit"
                                                    title="Edit Meal">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <button class="adm-mls-btn adm-mls-btn--sm adm-mls-btn--delete"
                                                    data-id="<?php echo $meal['id']; ?>"
                                                    title="Delete Meal">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                                <button class="adm-mls-btn adm-mls-btn--sm adm-mls-btn--view"
                                                    title="View Details"
                                                    onclick="viewMealDetails(<?php echo $meal['id']; ?>)">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>

                        <?php if (empty($meals)): ?>
                            <div class="adm-mls-empty-state">
                                <div class="adm-mls-empty-state__icon">
                                    <i class="fas fa-utensils"></i>
                                </div>
                                <h3 class="adm-mls-empty-state__title">No Meals Found</h3>
                                <p class="adm-mls-empty-state__description">Get started by adding your first meal to the menu.</p>
                                <a href="add-meal.php" class="adm-mls-btn adm-mls-btn--primary">
                                    <i class="fas fa-plus"></i>
                                    Add Your First Meal
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Modal Structure -->
    <div class="adm-mls-modal" id="admMlsModal">
        <div class="adm-mls-modal__content" id="admMlsModalContent">
            <!-- Modal content will be inserted here by JavaScript -->
        </div>
    </div>

    <!-- Loading Overlay -->
    <div class="adm-mls-loading" id="admMlsLoading">
        <div class="adm-mls-loading__content">
            <div class="adm-mls-loading__spinner"></div>
            <div class="adm-mls-loading__text">Loading...</div>
        </div>
    </div>

    <script src="../../public/assets/js/admin-dashboard.js"></script>
    <script src="../../public/assets/js/admin-meals.js"></script>
</body>

</html>