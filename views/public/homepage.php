<?php
// Include database connection
require_once '../../app/config/database.php';

$database = new Database();
$conn = $database->connect();

$featured_meals = [];

try {
    if ($conn) {
        try {
            $query = "SELECT m.id, m.name, m.description, m.price, m.image_url, m.preparation_time, 
                             c.name as category_name
                      FROM meals m
                      LEFT JOIN categories c ON m.category_id = c.id
                      WHERE m.is_available = 1
                      ORDER BY RAND()
                      LIMIT 6";
            $stmt = $conn->prepare($query);
            $stmt->execute();
            $featured_meals = $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log('Homepage Query Error: ' . $e->getMessage());
        }
    }
} catch (Exception $e) {
    error_log('Homepage Error: ' . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aunt Joy's Kitchen - Delicious Meals Delivered in Mzuzu</title>
    <link rel="stylesheet" href="../../public/assets/css/public-style.css">
    <link rel="stylesheet" href="../../public/assets/css/public-homepage.css">
    <link rel="stylesheet" href="../../public/assets/css/responsive.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <!-- Header will be loaded here dynamically -->
    <div id="header-container"></div>

    <!-- Main Content -->
    <main class="homepage">
        <!-- Hero Section -->
        <section class="hero-section">
            <div class="hero-container">
                <div class="hero-content">
                    <h1 class="hero-title">Taste the Joy in Every Bite</h1>
                    <p class="hero-subtitle">Fresh, delicious meals prepared with love and delivered straight to your doorstep in Mzuzu</p>
                    <div class="hero-actions">
                        <a href="menu.php" class="btn btn-primary">Browse Menu</a>
                        <a href="#featured" class="btn btn-secondary">See Popular Items</a>
                    </div>
                    <div class="hero-stats">
                        <div class="stat">
                            <span class="stat-number">500+</span>
                            <span class="stat-label">Happy Customers</span>
                        </div>
                        <div class="stat">
                            <span class="stat-number">45min</span>
                            <span class="stat-label">Avg Delivery</span>
                        </div>
                        <div class="stat">
                            <span class="stat-number">4.9★</span>
                            <span class="stat-label">Rating</span>
                        </div>
                    </div>
                </div>
                <div class="hero-image">
                    <div class="food-showcase">
                        <div class="food-item food-1"></div>
                        <div class="food-item food-2"></div>
                        <div class="food-item food-3"></div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section class="features-section">
            <div class="container">
                <h2 class="section-title">Why Choose Aunt Joy's?</h2>
                <div class="features-grid">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-truck-fast"></i>
                        </div>
                        <h3>Fast Delivery</h3>
                        <p>Quick delivery across Mzuzu within 45 minutes</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-leaf"></i>
                        </div>
                        <h3>Fresh Ingredients</h3>
                        <p>Locally sourced, fresh ingredients in every meal</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-credit-card"></i>
                        </div>
                        <h3>Easy Ordering</h3>
                        <p>Simple online ordering with secure payments</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-award"></i>
                        </div>
                        <h3>Quality Guaranteed</h3>
                        <p>Consistent quality and authentic flavors</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Featured Meals Section -->
        <section id="featured" class="featured-section">
            <div class="container">
                <div class="section-header">
                    <h2 class="section-title">Customer Favorites You'll Love</h2>
                    <p class="section-subtitle">Most popular dishes loved by our customers</p>
                </div>

                <!-- Meals Grid -->
                <?php if (count($featured_meals) > 0): ?>
                    <div class="meals-grid" id="featuredMeals">
                        <?php foreach ($featured_meals as $meal): ?>
                            <div class="meal-card scroll-in" data-meal-id="<?php echo $meal['id']; ?>">
                                <div class="meal-image">
                                    <?php if ($meal['image_url']): ?>
                                        <img src="../../public/uploads/meals/<?php echo htmlspecialchars($meal['image_url']); ?>"
                                            alt="<?php echo htmlspecialchars($meal['name']); ?>"
                                            loading="lazy">
                                    <?php else: ?>
                                        <div class="meal-placeholder">
                                            <i class="fas fa-utensils"></i>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="meal-content">
                                    <div class="meal-header">
                                        <h3 class="meal-title"><?php echo htmlspecialchars($meal['name']); ?></h3>
                                        <span class="meal-price">MK<?php echo number_format($meal['price'], 2); ?></span>
                                    </div>
                                    <p class="meal-description"><?php echo htmlspecialchars($meal['description']); ?></p>
                                    <div class="meal-details">
                                        <span class="meal-category"><?php echo htmlspecialchars($meal['category_name']); ?></span>
                                        <span class="meal-time">
                                            <i class="fas fa-clock"></i>
                                            <?php echo $meal['preparation_time']; ?>min
                                        </span>
                                    </div>
                                    <div class="meal-actions">
                                        <button class="btn btn-primary add-to-cart-btn" 
                                                data-meal-id="<?php echo $meal['id']; ?>"
                                                data-meal-name="<?php echo htmlspecialchars($meal['name']); ?>"
                                                data-meal-price="<?php echo $meal['price']; ?>"
                                                data-meal-category="<?php echo htmlspecialchars($meal['category_name']); ?>">
                                            <i class="fas fa-plus"></i>
                                            Add to Cart
                                        </button>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <!-- No Results Message -->
                    <div class="no-results" id="noResults">
                        <div class="no-results-icon">
                            <i class="fas fa-utensils"></i>
                        </div>
                        <h3>No meals available</h3>
                        <p>Check back later for our delicious offerings</p>
                    </div>
                <?php endif; ?>

                <div class="section-actions">
                    <a href="menu.php" class="btn btn-outline">
                        <i class="fas fa-utensils"></i>
                        View Full Menu
                    </a>
                </div>
            </div>
        </section>

        <!-- How It Works Section -->
        <section class="process-section">
            <div class="container">
                <h2 class="section-title">How It Works</h2>
                <div class="process-steps">
                    <div class="step">
                        <div class="step-number">1</div>
                        <h3>Browse Menu</h3>
                        <p>Explore our delicious categories and dishes</p>
                    </div>
                    <div class="step">
                        <div class="step-number">2</div>
                        <h3>Add to Cart</h3>
                        <p>Select your favorites and customize your order</p>
                    </div>
                    <div class="step">
                        <div class="step-number">3</div>
                        <h3>Checkout</h3>
                        <p>Enter delivery details and secure payment</p>
                    </div>
                    <div class="step">
                        <div class="step-number">4</div>
                        <h3>Enjoy Food</h3>
                        <p>Relax while we prepare and deliver your meal</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="cta-section">
            <div class="container">
                <div class="cta-content">
                    <h2>Ready to Taste the Joy?</h2>
                    <p>Browse our menu and discover your new favorite meal today</p>
                    <a href="menu.php" class="btn btn-primary btn-large">
                        <i class="fas fa-shopping-cart"></i>
                        Start Ordering
                    </a>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer will be loaded here dynamically -->
    <div id="footer-container"></div>

    <!-- JavaScript Files -->
    <script src="../../public/assets/js/api.js"></script>
    <script src="../../public/assets/js/main.js"></script>
    <script src="../../public/assets/js/menu.js"></script>
    <script src="../../public/assets/js/header.js"></script>
    <script src="../../public/assets/js/footer.js"></script>

    <!-- Load Components -->
    <script>
        // Load header and footer components
        async function loadComponent(componentPath, targetElementId) {
            try {
                const response = await fetch(componentPath);
                const html = await response.text();
                document.getElementById(targetElementId).innerHTML = html;

                // Load and initialize header script after loading
                if (componentPath.includes('header')) {
                    const script = document.createElement('script');
                    script.src = '../../public/assets/js/public-header.js';
                    document.body.appendChild(script);
                }
            } catch (error) {
                console.error('Error loading component:', error);
            }
        }

        // Load components when page is ready
        document.addEventListener('DOMContentLoaded', function() {
            loadComponent('../partials/header.php', 'header-container');
            loadComponent('../partials/footer.php', 'footer-container');

            // Setup add-to-cart listeners for featured meals
            setupAddToCartListeners();
        });

        // Setup add to cart listeners for featured meals
        function setupAddToCartListeners() {
            const addToCartButtons = document.querySelectorAll('#featuredMeals .add-to-cart-btn');

            addToCartButtons.forEach(button => {
                button.addEventListener('click', (e) => {
                    e.preventDefault();

                    const mealId = button.getAttribute('data-meal-id');
                    const mealName = button.getAttribute('data-meal-name');
                    const mealPrice = button.getAttribute('data-meal-price');
                    const mealCategory = button.getAttribute('data-meal-category');

                    addToCart(mealId, mealName, mealPrice, mealCategory, button);
                });
            });
        }

        // Add item to cart with animation (same as menu.js)
        function addToCart(mealId, mealName, mealPrice, category = 'main', button) {
            // Add success animation to button
            button.classList.add('added');
            button.innerHTML = '<i class="fas fa-check"></i> Added!';

            // Create success animation
            const successAnim = document.createElement('div');
            successAnim.className = 'add-to-cart-success';
            successAnim.innerHTML = '<i class="fas fa-check"></i> Added!';
            button.parentElement.appendChild(successAnim);

            // Remove animations after delay
            setTimeout(() => {
                button.classList.remove('added');
                button.innerHTML = '<i class="fas fa-plus"></i> Add to Cart';
                successAnim.remove();
            }, 2000);

            // Get current cart from localStorage
            let cart = JSON.parse(localStorage.getItem('cart') || '[]');

            // Use consistent data structure
            const cartItem = {
                id: mealId,
                name: mealName,
                price: parseFloat(mealPrice),
                quantity: 1,
                category: category,
                image: ''
            };

            // Check if item already in cart
            const existingItemIndex = cart.findIndex(item => item.id === mealId);

            if (existingItemIndex > -1) {
                // Update quantity
                cart[existingItemIndex].quantity += 1;
            } else {
                // Add new item
                cart.push(cartItem);
            }

            // Save back to localStorage
            localStorage.setItem('cart', JSON.stringify(cart));

            // Update cart count in header
            if (window.HeaderManager) {
                const totalItems = cart.reduce((sum, item) => sum + (item.quantity || 0), 0);
                window.HeaderManager.updateCartCount(totalItems);
            }

            // Show success message
            showSuccessMessage(`${mealName} added to cart!`);

            console.log('🛒 Item added to cart:', cartItem);
        }

        // Show success message
        function showSuccessMessage(message) {
            // Remove existing notifications
            const existingNotifications = document.querySelectorAll('.home-notification');
            existingNotifications.forEach(notification => notification.remove());

            const notification = document.createElement('div');
            notification.className = 'home-notification notification-success';

            notification.innerHTML = `
                <i class="notification-icon fas fa-check-circle"></i>
                <span class="notification-message">${message}</span>
            `;

            // Add styles
            notification.style.cssText = `
                position: fixed;
                top: 100px;
                right: 20px;
                padding: 12px 20px;
                border-radius: var(--radius-lg);
                color: white;
                z-index: 10000;
                animation: slideInRight 0.3s ease-out;
                display: flex;
                align-items: center;
                gap: 8px;
                font-weight: var(--font-weight-medium);
                box-shadow: var(--shadow-lg);
                max-width: 400px;
                backdrop-filter: blur(10px);
                background: var(--success);
            `;

            document.body.appendChild(notification);

            // Auto remove after 4 seconds
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.style.animation = 'slideOutRight 0.3s ease-in forwards';
                    setTimeout(() => {
                        if (notification.parentNode) {
                            notification.parentNode.removeChild(notification);
                        }
                    }, 300);
                }
            }, 4000);

            // Click to dismiss
            notification.addEventListener('click', () => {
                if (notification.parentNode) {
                    notification.parentNode.removeChild(notification);
                }
            });
        }
    </script>

    <!-- Adding CSS for featured meals section -->
    <style>
        /* Featured meals specific styles */
        .featured-section {
            padding: var(--space-20) 0;
            background: var(--neutral-50);
        }

        .section-header {
            text-align: center;
            margin-bottom: var(--space-12);
            animation: fadeInUp 0.8s ease-out;
        }

        .meals-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: var(--space-8);
            margin-bottom: var(--space-12);
        }

        /* Meal Card Styling */
        .meal-card {
            background: white;
            border-radius: var(--radius-xl);
            overflow: hidden;
            box-shadow: var(--shadow-md);
            transition: all var(--transition-normal);
            position: relative;
            opacity: 0;
            transform: translateY(30px);
            animation: mealCardAppear 0.6s ease-out forwards;
        }

        .meal-card.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .meal-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: var(--shadow-2xl);
        }

        .meal-image {
            width: 100%;
            height: 200px;
            background: linear-gradient(135deg, var(--primary-100), var(--accent-100));
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }

        .meal-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform var(--transition-normal);
        }

        .meal-card:hover .meal-image img {
            transform: scale(1.1);
        }

        .meal-placeholder {
            font-size: 3rem;
            color: var(--primary-500);
        }

        .meal-content {
            padding: var(--space-6);
        }

        .meal-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: var(--space-3);
            gap: var(--space-3);
        }

        .meal-title {
            font-size: 1.25rem;
            font-weight: var(--font-weight-semibold);
            color: var(--neutral-900);
            flex: 1;
            margin-bottom: 0;
            line-height: 1.4;
        }

        .meal-price {
            font-size: 1.125rem;
            font-weight: var(--font-weight-bold);
            color: var(--primary-600);
            white-space: nowrap;
        }

        .meal-description {
            color: var(--neutral-600);
            margin-bottom: var(--space-4);
            line-height: 1.5;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .meal-details {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: var(--space-4);
            font-size: 0.875rem;
            color: var(--neutral-500);
        }

        .meal-category {
            background: var(--neutral-100);
            padding: var(--space-1) var(--space-3);
            border-radius: var(--radius-md);
            font-weight: var(--font-weight-medium);
        }

        .meal-time {
            display: flex;
            align-items: center;
            gap: var(--space-2);
            color: var(--neutral-600);
        }

        .meal-actions {
            display: flex;
            gap: var(--space-3);
        }

        .add-to-cart-btn {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: var(--space-2);
            transition: all var(--transition-normal);
        }

        .add-to-cart-btn:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .add-to-cart-btn.added {
            background: var(--success);
            transform: scale(0.95);
        }

        /* Loading Animation */
        .loading-container {
            text-align: center;
            padding: var(--space-8) 0;
        }

        .loading-spinner {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: var(--space-4);
            margin-bottom: var(--space-8);
        }

        .spinner-circle {
            width: 60px;
            height: 60px;
            border: 4px solid var(--primary-100);
            border-top: 4px solid var(--primary-500);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        .loading-spinner p {
            color: var(--neutral-600);
            font-size: 1.125rem;
            font-weight: var(--font-weight-medium);
        }

        .meal-skeleton-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: var(--space-8);
        }

        .meal-skeleton {
            background: linear-gradient(90deg, var(--neutral-200) 25%, var(--neutral-300) 50%, var(--neutral-200) 75%);
            background-size: 200% 100%;
            animation: shimmer 2s infinite;
            border-radius: var(--radius-xl);
            height: 400px;
        }

        /* No Results */
        .no-results {
            text-align: center;
            padding: var(--space-12);
            color: var(--neutral-500);
            animation: fadeInUp 0.6s ease-out;
        }

        .no-results-icon {
            font-size: 4rem;
            color: var(--neutral-400);
            margin-bottom: var(--space-4);
        }

        .no-results h3 {
            font-size: 1.5rem;
            margin-bottom: var(--space-2);
            color: var(--neutral-700);
            font-weight: var(--font-weight-semibold);
        }

        .no-results p {
            margin-bottom: var(--space-6);
            font-size: 1.125rem;
        }

        /* Section Actions */
        .section-actions {
            text-align: center;
            animation: fadeInUp 0.6s ease-out 0.3s both;
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes mealCardAppear {
            from {
                opacity: 0;
                transform: translateY(30px) scale(0.9);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        @keyframes shimmer {
            0% {
                background-position: -200% 0;
            }

            100% {
                background-position: 200% 0;
            }
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(100%);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideOutRight {
            from {
                opacity: 1;
                transform: translateX(0);
            }

            to {
                opacity: 0;
                transform: translateX(100%);
            }
        }

        /* Success Animation */
        .add-to-cart-success {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: var(--success);
            color: white;
            padding: var(--space-2) var(--space-4);
            border-radius: var(--radius-lg);
            font-weight: var(--font-weight-semibold);
            z-index: 10;
            animation: bounce 0.6s ease-out;
        }

        @keyframes bounce {

            0%,
            20%,
            50%,
            80%,
            100% {
                transform: translate(-50%, -50%);
            }

            40% {
                transform: translate(-50%, -60%);
            }

            60% {
                transform: translate(-50%, -55%);
            }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .meals-grid {
                grid-template-columns: 1fr;
            }

            .meal-skeleton-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</body>

</html>