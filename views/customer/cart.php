<?php
session_start();
require_once '../../app/helpers/auth.php';

requireRole('customer');

require_once '../../app/config/database.php';

$database = new Database();
$conn = $database->connect();

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'] ?? 'Customer';
$random_meals = [];

try {
    $cart_count = 0;
    if ($conn) {
        try {
            $query = "SELECT SUM(quantity) as total FROM cart WHERE user_id = :user_id";
            $stmt = $conn->prepare($query);
            $stmt->execute([':user_id' => $user_id]);
            $row = $stmt->fetch();
            if ($row) {
                $cart_count = $row['total'] ?? 0;
            }

            $query = "SELECT m.id, m.name, m.description, m.price, m.image_url, m.preparation_time, 
                             c.name as category_name
                      FROM meals m
                      LEFT JOIN categories c ON m.category_id = c.id
                      WHERE m.is_available = 1
                      ORDER BY RAND()
                      LIMIT 4";
            $stmt = $conn->prepare($query);
            $stmt->execute();
            $random_meals = $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log('Cart Query Error: ' . $e->getMessage());
        }
    }
} catch (Exception $e) {
    error_log('Cart Error: ' . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - Aunt Joy's Kitchen</title>
    <link rel="stylesheet" href="../../public/assets/css/public-style.css">
    <link rel="stylesheet" href="../../public/assets/css/private-customer-header.css">
    <link rel="stylesheet" href="../../public/assets/css/private-customer-cart-enhanced.css">
    <link rel="stylesheet" href="../../public/assets/css/responsive.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
</head>

<body>
    <!-- Page Loader -->
    <div class="page-loader">
        <div class="loader-spinner">
            <div class="spinner-ring"></div>
            <div class="spinner-dot"></div>
        </div>
    </div>

    <div id="header-container"></div>

    <main class="cart-page-enhanced">
        <!-- Hero Section -->
        <section class="cart-hero-section">
            <div class="cart-hero-background">
                <div class="bg-gradient-cart"></div>
                <div class="floating-shapes">
                    <div class="shape shape-1"></div>
                    <div class="shape shape-2"></div>
                    <div class="shape shape-3"></div>
                </div>
            </div>

            <div class="container">
                <div class="cart-hero-content">
                    <div class="cart-hero-text">
                        <div class="cart-breadcrumb">
                            <a href="dashboard.php" class="breadcrumb-link">
                                <i class="fas fa-home"></i>
                                Dashboard
                            </a>
                            <span class="breadcrumb-separator">/</span>
                            <a href="menu.php" class="breadcrumb-link">
                                <i class="fas fa-utensils"></i>
                                Menu
                            </a>
                            <span class="breadcrumb-separator">/</span>
                            <span class="breadcrumb-current">
                                <i class="fas fa-shopping-cart"></i>
                                Shopping Cart
                            </span>
                        </div>
                        <h1 class="cart-title animate__animated animate__fadeInUp">
                            Your Shopping Cart
                            <span class="cart-badge animate__animated animate__bounceIn animate__delay-1s">
                                <i class="fas fa-shopping-basket"></i>
                                <span id="cart-count-badge"><?php echo $cart_count; ?></span> items
                            </span>
                        </h1>
                        <p class="cart-subtitle animate__animated animate__fadeInUp animate__delay-2s">
                            Hi <?php echo htmlspecialchars($user_name); ?>, review your delicious selections before checkout
                        </p>
                        <div class="cart-progress animate__animated animate__fadeInUp animate__delay-3s">
                            <div class="progress-steps">
                                <div class="step active">
                                    <div class="step-circle">
                                        <span>1</span>
                                    </div>
                                    <span class="step-label">Cart</span>
                                </div>
                                <div class="step-line"></div>
                                <div class="step">
                                    <div class="step-circle">
                                        <span>2</span>
                                    </div>
                                    <span class="step-label">Checkout</span>
                                </div>
                                <div class="step-line"></div>
                                <div class="step">
                                    <div class="step-circle">
                                        <span>3</span>
                                    </div>
                                    <span class="step-label">Payment</span>
                                </div>
                                <div class="step-line"></div>
                                <div class="step">
                                    <div class="step-circle">
                                        <span>4</span>
                                    </div>
                                    <span class="step-label">Complete</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="cart-hero-visual">
                        <div class="cart-visual-icon animate__animated animate__bounceIn">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <div class="cart-visual-rings">
                            <div class="ring ring-1"></div>
                            <div class="ring ring-2"></div>
                            <div class="ring ring-3"></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Main Cart Section -->
        <section class="cart-main-section">
            <div class="container">
                <div class="cart-grid-enhanced">
                    <!-- Left Column - Cart Items -->
                    <div class="cart-left-column">
                        <!-- Cart Header -->
                        <div class="cart-header-card">
                            <div class="cart-header-content">
                                <h2>
                                    <i class="fas fa-shopping-basket"></i>
                                    Order Items
                                </h2>
                                <div class="cart-stats">
                                    <span class="cart-stat">
                                        <i class="fas fa-box"></i>
                                        <span id="item-count">0</span> items
                                    </span>
                                    <span class="cart-stat">
                                        <i class="fas fa-clock"></i>
                                        Estimated: <span id="prep-time">0</span> min
                                    </span>
                                    <span class="cart-stat">
                                        <i class="fas fa-truck"></i>
                                        Free delivery over MK2000
                                    </span>
                                </div>
                            </div>
                            <button class="btn-clear-cart" id="clearCartBtn">
                                <i class="fas fa-trash-alt"></i>
                                Clear Cart
                            </button>
                        </div>

                        <!-- Cart Items Container -->
                        <div class="cart-items-container-enhanced" id="cartItemsDisplay">
                            <!-- Cart items will be loaded here -->
                            <div class="cart-loading-state">
                                <div class="loading-spinner"></div>
                                <p>Loading your delicious items...</p>
                            </div>
                        </div>

                        <!-- Promotional Banner -->
                        <div class="cart-promo-banner">
                            <div class="promo-content">
                                <div class="promo-icon">
                                    <i class="fas fa-gift"></i>
                                </div>
                                <div class="promo-text">
                                    <h3>Free Delivery!</h3>
                                    <p>Add <span class="promo-highlight">MK2000</span> more to your cart for free delivery</p>
                                </div>
                                <div class="promo-progress">
                                    <div class="progress-track">
                                        <div class="progress-fill" id="delivery-progress"></div>
                                    </div>
                                    <span class="promo-amount" id="delivery-amount">MK0 / MK2000</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column - Order Summary -->
                    <div class="cart-right-column">
                        <!-- Order Summary Card -->
                        <div class="order-summary-card glass-effect">
                            <div class="summary-header">
                                <h2>
                                    <i class="fas fa-receipt"></i>
                                    Order Summary
                                </h2>
                                <button class="btn-refresh-summary" id="refreshSummary">
                                    <i class="fas fa-redo"></i>
                                </button>
                            </div>

                            <div class="summary-content">
                                <!-- Summary Items -->
                                <div class="summary-section">
                                    <h3>Order Details</h3>
                                    <div class="summary-item">
                                        <span class="item-label">Subtotal</span>
                                        <span class="item-value" id="subtotal">MK0.00</span>
                                    </div>
                                    <div class="summary-item">
                                        <span class="item-label">Delivery Fee</span>
                                        <span class="item-value" id="delivery">MK2000.00</span>
                                    </div>
                                    <div class="summary-item">
                                        <span class="item-label">Tax (10%)</span>
                                        <span class="item-value" id="tax">MK0.00</span>
                                    </div>
                                    <div class="summary-item discount">
                                        <span class="item-label">
                                            <i class="fas fa-tag"></i>
                                            Discount
                                        </span>
                                        <span class="item-value" id="discount">-MK0.00</span>
                                    </div>
                                </div>

                                <!-- Total -->
                                <div class="summary-total">
                                    <div class="total-row">
                                        <span class="total-label">Total Amount</span>
                                        <span class="total-value" id="total">MK2000.00</span>
                                    </div>
                                    <p class="total-note">Including all taxes and delivery charges</p>
                                </div>

                                <!-- Action Buttons -->
                                <div class="summary-actions">
                                    <button class="btn-checkout" id="checkoutBtn">
                                        <i class="fas fa-lock"></i>
                                        Proceed to Checkout
                                        <span class="checkout-arrow">
                                            <i class="fas fa-arrow-right"></i>
                                        </span>
                                    </button>

                                    <a href="menu.php" class="btn-continue-shopping">
                                        <i class="fas fa-plus-circle"></i>
                                        Continue Shopping
                                    </a>

                                    <button class="btn-apply-coupon" id="applyCouponBtn">
                                        <i class="fas fa-percentage"></i>
                                        Apply Coupon Code
                                    </button>
                                </div>

                                <!-- Payment Methods -->
                                <div class="payment-methods">
                                    <h4>Accepted Payment Methods</h4>
                                    <div class="payment-icons">
                                        <div class="payment-icon">
                                            <i class="fab fa-cc-visa"></i>
                                        </div>
                                        <div class="payment-icon">
                                            <i class="fab fa-cc-mastercard"></i>
                                        </div>
                                        <div class="payment-icon">
                                            <i class="fas fa-mobile-alt"></i>
                                        </div>
                                        <div class="payment-icon">
                                            <i class="fas fa-university"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Security Badge -->
                        <div class="security-badge">
                            <div class="security-content">
                                <div class="security-icon">
                                    <i class="fas fa-shield-alt"></i>
                                </div>
                                <div class="security-text">
                                    <h4>Secure Checkout</h4>
                                    <p>Your payment information is encrypted and secure</p>
                                </div>
                            </div>
                        </div>

                        <!-- Customer Support -->
                        <div class="support-card">
                            <div class="support-content">
                                <div class="support-icon">
                                    <i class="fas fa-headset"></i>
                                </div>
                                <div class="support-text">
                                    <h4>Need Help?</h4>
                                    <p>Contact our support team 24/7</p>
                                    <a href="tel:+265123456789" class="support-link">
                                        <i class="fas fa-phone"></i>
                                        +265 123 456 789
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recommendations Section -->
                <section class="cart-recommendations" style="margin-bottom: 60px; padding-bottom: 40px;">
                    <div class="recommendations-header">
                        <h2>
                            <i class="fas fa-star"></i>
                            You Might Also Like
                        </h2>
                        <p class="recommendations-subtitle">Popular items that pair well with your order</p>
                    </div>

                    <div class="recommendations-grid" id="recommendedItems">
                        <!-- Recommendations will be loaded here -->
                        <div class="recommendation-skeleton"></div>
                        <div class="recommendation-skeleton"></div>
                        <div class="recommendation-skeleton"></div>
                        <div class="recommendation-skeleton"></div>
                    </div>
                </section>
            </div>
        </section>
    </main>

    <!-- Notification Container -->
    <div id="notification-container"></div>

    <!-- Delete Item Confirmation Modal -->
    <div class="coupon-modal" id="deleteItemModal">
        <div class="modal-overlay"></div>
        <div class="modal-content">
            <div class="modal-header">
                <h3>
                    <i class="fas fa-trash-alt"></i>
                    Remove Item?
                </h3>
                <button class="modal-close" id="closeDeleteItemModal">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <p style="text-align: center; font-size: 16px; margin: 20px 0;">
                    Are you sure you want to remove <strong id="deleteItemName">this item</strong> from your cart?
                </p>
            </div>
            <div class="modal-footer">
                <button class="btn-cancel" id="cancelDeleteItem">
                    No, Keep Item
                </button>
                <button class="btn-apply" id="confirmDeleteItem" style="background-color: #dc3545;">
                    <i class="fas fa-check"></i>
                    Yes, Remove Item
                </button>
            </div>
        </div>
    </div>

    <!-- Clear Cart Confirmation Modal -->
    <div class="coupon-modal" id="clearCartModal">
        <div class="modal-overlay"></div>
        <div class="modal-content">
            <div class="modal-header">
                <h3>
                    <i class="fas fa-trash-alt"></i>
                    Clear Your Cart?
                </h3>
                <button class="modal-close" id="closeClearCartModal">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <p style="text-align: center; font-size: 16px; margin: 20px 0;">
                    Are you sure you want to clear all items from your cart? This action cannot be undone.
                </p>
            </div>
            <div class="modal-footer">
                <button class="btn-cancel" id="cancelClearCart">
                    No, Keep Cart
                </button>
                <button class="btn-apply" id="confirmClearCart" style="background-color: #dc3545;">
                    <i class="fas fa-check"></i>
                    Yes, Clear Cart
                </button>
            </div>
        </div>
    </div>

    <!-- Coupon Modal -->
    <div class="coupon-modal" id="couponModal">
        <div class="modal-overlay"></div>
        <div class="modal-content">
            <div class="modal-header">
                <h3>
                    <i class="fas fa-tag"></i>
                    Apply Coupon Code
                </h3>
                <button class="modal-close" id="closeCouponModal">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="coupon-form">
                    <div class="form-group">
                        <label for="couponCode">
                            <i class="fas fa-percentage"></i>
                            Enter Coupon Code
                        </label>
                        <input type="text" id="couponCode" placeholder="e.g., JOY20" class="coupon-input">
                    </div>
                    <div class="coupon-suggestions">
                        <p class="suggestion-title">Available Coupons:</p>
                        <div class="suggestion-list">
                            <button class="suggestion-btn" data-code="JOY20">
                                <span class="suggestion-code">JOY20</span>
                                <span class="suggestion-desc">20% off on first order</span>
                            </button>
                            <button class="suggestion-btn" data-code="FREE50">
                                <span class="suggestion-code">FREE50</span>
                                <span class="suggestion-desc">Free delivery on orders over MK2000</span>
                            </button>
                            <button class="suggestion-btn" data-code="WEEKEND25">
                                <span class="suggestion-code">WEEKEND25</span>
                                <span class="suggestion-desc">25% off on weekends</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn-cancel" id="cancelCoupon">
                    Cancel
                </button>
                <button class="btn-apply" id="applyCoupon">
                    <i class="fas fa-check"></i>
                    Apply Coupon
                </button>
            </div>
        </div>
    </div>

    <div id="footer-container"></div>

    <!-- JavaScript Files -->
    <script src="../../public/assets/js/api.js"></script>
    <script src="../../public/assets/js/footer.js"></script>
    <script src="../../public/assets/js/private-customer-cart.js"></script>

    <script>
        // Initialize page
        document.addEventListener('DOMContentLoaded', function() {
            // Load components
            loadComponent('../partials/header_customer.php', 'header-container');
            loadComponent('../partials/footer.php', 'footer-container');

            // Initialize cart
            initializeCart();

            // Load recommendations
            loadRecommendations();

            // Hide loader
            setTimeout(() => {
                document.querySelector('.page-loader').style.opacity = '0';
                setTimeout(() => {
                    document.querySelector('.page-loader').style.display = 'none';
                }, 300);
            }, 800);
        });

        async function loadComponent(componentPath, targetElementId) {
            try {
                const response = await fetch(componentPath);
                const html = await response.text();
                document.getElementById(targetElementId).innerHTML = html;

                if (componentPath.includes('header')) {
                    const script = document.createElement('script');
                    script.src = '../../public/assets/js/private-header.js';
                    document.body.appendChild(script);
                }
            } catch (error) {
                console.error('Error loading component:', error);
            }
        }

        function initializeCart() {
            const cartManager = new CartManager();
            cartManager.init();
        }

        function loadRecommendations() {
            const meals = <?php echo json_encode($random_meals); ?>;
            if (meals && meals.length > 0) {
                renderRecommendations(meals);
            }
        }

        function renderRecommendations(meals) {
            const container = document.getElementById('recommendedItems');
            if (!container) return;

            container.innerHTML = meals.map((meal, index) => `
                <div class="recommendation-card animate__animated animate__fadeInUp" style="animation-delay: ${index * 0.1}s">
                    <div class="recommendation-image">
                        ${meal.image_url ? 
                            `<img src="../../public/uploads/meals/${meal.image_url}" alt="${meal.name}" loading="lazy">` : 
                            `<div class="recommendation-placeholder">
                                <i class="fas fa-utensils"></i>
                            </div>`
                        }
                        <span class="recommendation-badge">Popular</span>
                    </div>
                    <div class="recommendation-content">
                        <h3 class="recommendation-title">${meal.name}</h3>
                        <p class="recommendation-description">${meal.description ? meal.description.substring(0, 60) : 'Fresh and delicious'}...</p>
                        <div class="recommendation-footer">
                            <span class="recommendation-price">MK${parseFloat(meal.price).toFixed(2)}</span>
                            <button class="btn-add-to-cart" 
                                    data-meal-id="${meal.id}"
                                    data-meal-name="${meal.name}"
                                    data-meal-price="${meal.price}">
                                <i class="fas fa-plus"></i>
                                Add
                            </button>
                        </div>
                    </div>
                </div>
            `).join('');

            // Add event listeners to add-to-cart buttons
            document.querySelectorAll('.btn-add-to-cart').forEach(button => {
                button.addEventListener('click', function() {
                    const mealId = this.getAttribute('data-meal-id');
                    const mealName = this.getAttribute('data-meal-name');
                    const mealPrice = this.getAttribute('data-meal-price');

                    const cartManager = window.cartManager || new CartManager();
                    cartManager.addToCart(mealId, mealName, mealPrice);

                    // Visual feedback
                    this.classList.add('added');
                    this.innerHTML = '<i class="fas fa-check"></i> Added!';
                    setTimeout(() => {
                        this.classList.remove('added');
                        this.innerHTML = '<i class="fas fa-plus"></i> Add';
                    }, 2000);
                });
            });
        }
    </script>
</body>

</html>