<?php
session_start();
require_once '../../app/helpers/auth.php';

requireRole('customer');

require_once '../../app/config/database.php';

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'] ?? '';
$order_id = $_SESSION['order_id'] ?? null;
$order_total = $_SESSION['order_total'] ?? 0;

// Initialize database connection
$database = new Database();
$conn = $database->connect();

// ============================================
// SAVE ORDER TO DATABASE (NEW CODE)
// ============================================
if (!$order_id && isset($_SESSION['checkout_data'])) {
    try {
        $conn->beginTransaction();

        // Get checkout data
        $checkout_data = $_SESSION['checkout_data'];
        $delivery_address = $checkout_data['delivery_address'] ?? '';
        $customer_phone = $checkout_data['phone'] ?? '';
        $special_notes = $checkout_data['notes'] ?? '';
        $payment_method = $checkout_data['payment_method'] ?? 'cash';

        // Get cart items from localStorage via session or database
        $cart_items = [];

        // Try to get from session first (from checkout)
        if (isset($_SESSION['cart_items'])) {
            $cart_items = $_SESSION['cart_items'];
        } else {
            // Get from database cart table
            $stmt = $conn->prepare("
                SELECT c.*, m.name, m.price, m.image_url, cat.name as category_name
                FROM cart c
                JOIN meals m ON c.meal_id = m.id
                LEFT JOIN categories cat ON m.category_id = cat.id
                WHERE c.user_id = ?
            ");
            $stmt->execute([$user_id]);
            $cart_items = $stmt->fetchAll();
        }

        // Calculate totals
        $subtotal = 0;
        foreach ($cart_items as $item) {
            $subtotal += ($item['price'] * $item['quantity']);
        }

        $delivery_fee = ($subtotal >= 2000) ? 0 : 2000;
        $tax = $subtotal * 0.1;
        $total = $subtotal + $delivery_fee + $tax;

        // Create order
        $stmt = $conn->prepare("
            INSERT INTO orders (
                user_id, 
                delivery_address, 
                customer_phone, 
                special_notes, 
                payment_method, 
                total_amount, 
                status
            ) VALUES (?, ?, ?, ?, ?, ?, 'confirmed')
        ");

        $stmt->execute([
            $user_id,
            $delivery_address,
            $customer_phone,
            $special_notes,
            $payment_method,
            $total
        ]);

        $order_id = $conn->lastInsertId();

        // Save order items
        foreach ($cart_items as $item) {
            $stmt = $conn->prepare("
                INSERT INTO order_items (
                    order_id, 
                    meal_id, 
                    quantity, 
                    unit_price
                ) VALUES (?, ?, ?, ?)
            ");

            $stmt->execute([
                $order_id,
                $item['meal_id'],
                $item['quantity'],
                $item['price']
            ]);
        }

        // Clear cart from database
        $stmt = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
        $stmt->execute([$user_id]);

        // Clear localStorage cart via JavaScript session
        $_SESSION['clear_cart'] = true;

        // Clear checkout data
        unset($_SESSION['checkout_data']);
        unset($_SESSION['cart_items']);

        $conn->commit();

        // Set session variables for display
        $_SESSION['order_id'] = $order_id;
        $_SESSION['order_total'] = $total;

        // Redirect to refresh with order ID
        header("Location: order-success.php");
        exit;
    } catch (Exception $e) {
        if ($conn->inTransaction()) {
            $conn->rollBack();
        }
        error_log('Order save error: ' . $e->getMessage());
        // Show error but continue to display page
        $error = "There was an error processing your order. Please contact support.";
    }
}
// ============================================

// Fetch order details from database for display
$order_details = null;
$order_items = [];
$subtotal = 0;
$delivery_fee = 0;
$tax = 0;

if ($order_id) {
    try {
        // Get order details
        $stmt = $conn->prepare("
            SELECT 
                o.*,
                u.full_name,
                u.email,
                u.phone,
                COUNT(oi.id) as item_count
            FROM orders o
            JOIN users u ON o.user_id = u.id
            LEFT JOIN order_items oi ON o.id = oi.order_id
            WHERE o.id = ? AND o.user_id = ?
            GROUP BY o.id
        ");

        $stmt->execute([$order_id, $user_id]);
        $order_details = $stmt->fetch();

        if (!$order_details) {
            // Order not found or doesn't belong to user
            header('Location: order-history.php');
            exit;
        }

        // Get order items
        $stmt = $conn->prepare("
            SELECT 
                oi.*,
                m.name as meal_name,
                m.image_url,
                c.name as category_name
            FROM order_items oi
            JOIN meals m ON oi.meal_id = m.id
            LEFT JOIN categories c ON m.category_id = c.id
            WHERE oi.order_id = ?
        ");

        $stmt->execute([$order_id]);
        $order_items = $stmt->fetchAll();

        // Calculate totals if not set
        if ($order_total == 0 && !empty($order_items)) {
            foreach ($order_items as $item) {
                $subtotal += ($item['unit_price'] * $item['quantity']);
            }
            $delivery_fee = ($subtotal >= 2000) ? 0 : 2000;
            $tax = $subtotal * 0.1;
            $order_total = $subtotal + $delivery_fee + $tax;
        } else {
            // Calculate breakdown for display
            $subtotal = $order_total / 1.1;
            $delivery_fee = ($subtotal >= 2000) ? 0 : 2000;
            $tax = $order_total - $subtotal - $delivery_fee;
        }
    } catch (PDOException $e) {
        error_log('Order details error: ' . $e->getMessage());
    }
}

// Show error if exists
if (isset($error)) {
    echo "<div class='error-message' style='padding: 20px; background: #ffebee; color: #c62828; border-radius: 5px; margin: 20px;'>
            <i class='fas fa-exclamation-circle'></i> $error
          </div>";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmed - Aunt Joy's Kitchen</title>
    <link rel="stylesheet" href="../../public/assets/css/public-style.css">
    <link rel="stylesheet" href="../../public/assets/css/private-customer-header.css">
    <link rel="stylesheet" href="../../public/assets/css/private-customer-order-success.css">
    <link rel="stylesheet" href="../../public/assets/css/responsive.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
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

    <main class="order-success-page">
        <!-- Background Elements -->
        <div class="success-background">
            <div class="bg-gradient-success"></div>
            <div class="floating-particles">
                <div class="particle particle-1"></div>
                <div class="particle particle-2"></div>
                <div class="particle particle-3"></div>
                <div class="particle particle-4"></div>
                <div class="particle particle-5"></div>
            </div>
            <div class="confetti-container">
                <div class="confetti"></div>
                <div class="confetti"></div>
                <div class="confetti"></div>
                <div class="confetti"></div>
                <div class="confetti"></div>
            </div>
        </div>

        <!-- Success Content -->
        <section class="success-section">
            <div class="container">
                <!-- Celebration Header -->
                <div class="celebration-header animate__animated animate__fadeInDown">
                    <div class="celebration-icon">
                        <i class="fas fa-trophy"></i>
                    </div>
                    <h1 class="celebration-title">Order Successful!</h1>
                    <p class="celebration-subtitle">Your delicious meal is on its way to you</p>
                </div>

                <div class="success-grid">
                    <!-- Left Column - Success Card -->
                    <div class="success-left-column">
                        <div class="success-card glass-effect animate__animated animate__fadeInLeft">
                            <div class="success-card-header">
                                <div class="success-icon-circle">
                                    <i class="fas fa-check-circle"></i>
                                    <div class="success-ripple"></div>
                                </div>
                                <div class="success-text">
                                    <h2>Thank You, <?php echo htmlspecialchars($user_name); ?>!</h2>
                                    <p>Your order has been confirmed and is being prepared</p>
                                </div>
                            </div>

                            <div class="success-timeline">
                                <div class="timeline-step active">
                                    <div class="timeline-icon">
                                        <i class="fas fa-clipboard-check"></i>
                                    </div>
                                    <div class="timeline-content">
                                        <span class="timeline-label">Order Confirmed</span>
                                        <span class="timeline-time">Just now</span>
                                    </div>
                                </div>
                                <div class="timeline-step">
                                    <div class="timeline-icon">
                                        <i class="fas fa-utensils"></i>
                                    </div>
                                    <div class="timeline-content">
                                        <span class="timeline-label">Preparing Food</span>
                                        <span class="timeline-time">Estimated: 5 min</span>
                                    </div>
                                </div>
                                <div class="timeline-step">
                                    <div class="timeline-icon">
                                        <i class="fas fa-motorcycle"></i>
                                    </div>
                                    <div class="timeline-content">
                                        <span class="timeline-label">Out for Delivery</span>
                                        <span class="timeline-time">Estimated: 20 min</span>
                                    </div>
                                </div>
                                <div class="timeline-step">
                                    <div class="timeline-icon">
                                        <i class="fas fa-home"></i>
                                    </div>
                                    <div class="timeline-content">
                                        <span class="timeline-label">Delivered</span>
                                        <span class="timeline-time">Estimated: 30-45 min</span>
                                    </div>
                                </div>
                            </div>

                            <div class="success-actions">
                                <a href="order-history.php" class="btn-action btn-track">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <span>Track Order</span>
                                    <i class="fas fa-arrow-right action-arrow"></i>
                                </a>
                                <a href="menu.php" class="btn-action btn-order-again">
                                    <i class="fas fa-sync-alt"></i>
                                    <span>Order Again</span>
                                </a>
                                <a href="dashboard.php" class="btn-action btn-dashboard">
                                    <i class="fas fa-home"></i>
                                    <span>Dashboard</span>
                                </a>
                            </div>

                            <div class="success-notification">
                                <div class="notification-icon">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <div class="notification-text">
                                    <strong>Confirmation Sent</strong>
                                    <p>We've sent order details to your email</p>
                                </div>
                            </div>
                        </div>

                        <!-- Order Items Preview -->
                        <div class="order-items-preview glass-effect animate__animated animate__fadeInUp">
                            <div class="preview-header">
                                <h3><i class="fas fa-shopping-bag"></i> Your Order Items</h3>
                                <span class="preview-count"><?php echo count($order_items); ?> items</span>
                            </div>
                            <div class="preview-items">
                                <?php if (count($order_items) > 0): ?>
                                    <?php foreach ($order_items as $item): ?>
                                        <div class="preview-item">
                                            <?php if ($item['image_url']): ?>
                                                <img src="../../public/uploads/meals/<?php echo htmlspecialchars($item['image_url']); ?>"
                                                    alt="<?php echo htmlspecialchars($item['meal_name']); ?>"
                                                    class="preview-item-image"
                                                    onerror="this.onerror=null; this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                            <?php endif; ?>
                                            <div class="preview-item-placeholder" style="<?php echo $item['image_url'] ? 'display: none;' : ''; ?>">
                                                <i class="fas fa-utensils"></i>
                                            </div>
                                            <div class="preview-item-details">
                                                <h4><?php echo htmlspecialchars($item['meal_name']); ?></h4>
                                                <p class="preview-item-category"><?php echo htmlspecialchars($item['category_name'] ?? 'Main Course'); ?></p>
                                                <div class="preview-item-meta">
                                                    <span class="preview-item-qty">Qty: <?php echo $item['quantity']; ?></span>
                                                    <span class="preview-item-price">MK<?php echo number_format($item['unit_price'], 2); ?> each</span>
                                                </div>
                                            </div>
                                            <div class="preview-item-total">
                                                MK<?php echo number_format($item['quantity'] * $item['unit_price'], 2); ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div class="empty-items">
                                        <i class="fas fa-info-circle"></i>
                                        <p>No items found in this order</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <?php if ($order_id): ?>
                                <a href="order-history.php?order=<?php echo $order_id; ?>" class="btn-view-all">
                                    View All Items
                                    <i class="fas fa-arrow-right"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Right Column - Order Summary -->
                    <div class="success-right-column">
                        <!-- Order Summary Card -->
                        <div class="order-summary-card glass-effect animate__animated animate__fadeInRight">
                            <div class="summary-header">
                                <h2><i class="fas fa-receipt"></i> Order Summary</h2>
                                <div class="order-status-badge status-confirmed">
                                    <i class="fas fa-check-circle"></i>
                                    Confirmed
                                </div>
                            </div>

                            <div class="summary-body">
                                <!-- Order ID -->
                                <div class="order-id-display">
                                    <div class="order-id-label">
                                        <i class="fas fa-hashtag"></i>
                                        Order ID
                                    </div>
                                    <div class="order-id-value" id="orderId">
                                        <?php echo htmlspecialchars($order_details['order_number'] ?? '#' . $order_id); ?>
                                    </div>
                                </div>

                                <!-- Order Details -->
                                <div class="summary-details">
                                    <div class="detail-row">
                                        <div class="detail-label">
                                            <i class="far fa-calendar"></i>
                                            Order Date
                                        </div>
                                        <div class="detail-value">
                                            <?php echo date('F j, Y g:i A'); ?>
                                        </div>
                                    </div>
                                    <div class="detail-row">
                                        <div class="detail-label">
                                            <i class="far fa-clock"></i>
                                            Estimated Delivery
                                        </div>
                                        <div class="detail-value">
                                            <span class="delivery-time">30-45 minutes</span>
                                            <span class="delivery-badge">Express</span>
                                        </div>
                                    </div>
                                    <?php if (!empty($order_details['delivery_address'])): ?>
                                        <div class="detail-row">
                                            <div class="detail-label">
                                                <i class="fas fa-map-marker-alt"></i>
                                                Delivery Address
                                            </div>
                                            <div class="detail-value">
                                                <?php echo htmlspecialchars($order_details['delivery_address']); ?>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                    <?php if (!empty($order_details['payment_method'])): ?>
                                        <div class="detail-row">
                                            <div class="detail-label">
                                                <i class="fas fa-credit-card"></i>
                                                Payment Method
                                            </div>
                                            <div class="detail-value">
                                                <span class="payment-method-badge">
                                                    <?php
                                                    $method = $order_details['payment_method'] ?? 'cash';
                                                    echo ucfirst(str_replace('_', ' ', $method));
                                                    ?>
                                                </span>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                    <?php if (!empty($order_details['customer_phone'])): ?>
                                        <div class="detail-row">
                                            <div class="detail-label">
                                                <i class="fas fa-phone"></i>
                                                Contact Phone
                                            </div>
                                            <div class="detail-value">
                                                <?php echo htmlspecialchars($order_details['customer_phone']); ?>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <!-- Price Breakdown -->
                                <div class="price-breakdown">
                                    <div class="price-row">
                                        <span class="price-label">Subtotal</span>
                                        <span class="price-value" id="subtotal">
                                            MK<?php echo number_format($subtotal, 2); ?>
                                        </span>
                                    </div>
                                    <div class="price-row">
                                        <span class="price-label">Delivery Fee</span>
                                        <span class="price-value" id="delivery">
                                            MK<?php echo number_format($delivery_fee, 2); ?>
                                        </span>
                                    </div>
                                    <div class="price-row">
                                        <span class="price-label">Tax (10%)</span>
                                        <span class="price-value" id="tax">
                                            MK<?php echo number_format($tax, 2); ?>
                                        </span>
                                    </div>
                                    <div class="price-divider"></div>
                                    <div class="price-total">
                                        <span class="total-label">Total Amount</span>
                                        <span class="total-value" id="totalAmount">
                                            MK<?php echo number_format($order_total, 2); ?>
                                        </span>
                                    </div>
                                </div>

                                <!-- Order Support -->
                                <div class="order-support">
                                    <div class="support-header">
                                        <i class="fas fa-headset"></i>
                                        <h4>Need Help?</h4>
                                    </div>
                                    <div class="support-content">
                                        <p>Contact our support team for any questions about your order</p>
                                        <div class="support-contacts">
                                            <a href="tel:+265123456789" class="support-contact">
                                                <i class="fas fa-phone"></i>
                                                +265 123 456 789
                                            </a>
                                            <a href="mailto:support@auntjoys.com" class="support-contact">
                                                <i class="fas fa-envelope"></i>
                                                support@auntjoys.com
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Share & Download -->
                        <div class="share-card glass-effect animate__animated animate__fadeInUp">
                            <div class="share-header">
                                <h3><i class="fas fa-share-alt"></i> Share Your Order</h3>
                            </div>
                            <div class="share-buttons">
                                <button class="share-btn whatsapp" onclick="shareOrder('whatsapp')">
                                    <i class="fab fa-whatsapp"></i>
                                    WhatsApp
                                </button>
                                <button class="share-btn facebook" onclick="shareOrder('facebook')">
                                    <i class="fab fa-facebook"></i>
                                    Facebook
                                </button>
                                <button class="share-btn download" onclick="downloadReceipt()">
                                    <i class="fas fa-download"></i>
                                    Download
                                </button>
                            </div>
                        </div>

                        <!-- Next Order Suggestion -->
                        <div class="suggestion-card glass-effect animate__animated animate__fadeInUp">
                            <div class="suggestion-header">
                                <h3><i class="fas fa-gift"></i> Next Time, Try These!</h3>
                            </div>
                            <div class="suggestion-content">
                                <p>Customers who ordered this also enjoyed:</p>
                                <div class="suggestion-items">
                                    <div class="suggestion-item">
                                        <i class="fas fa-star suggestion-icon"></i>
                                        <span class="suggestion-text">Malawi Donuts</span>
                                    </div>
                                    <div class="suggestion-item">
                                        <i class="fas fa-star suggestion-icon"></i>
                                        <span class="suggestion-text">Fresh Mango Shake</span>
                                    </div>
                                    <div class="suggestion-item">
                                        <i class="fas fa-star suggestion-icon"></i>
                                        <span class="suggestion-text">Grilled Salmon</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Next Steps -->
                <div class="next-steps animate__animated animate__fadeInUp">
                    <h3 class="steps-title"><i class="fas fa-directions"></i> What's Next?</h3>
                    <div class="steps-grid">
                        <div class="step-card">
                            <div class="step-icon">
                                <i class="fas fa-truck"></i>
                            </div>
                            <h4>Track Delivery</h4>
                            <p>Real-time tracking available in your order history</p>
                            <a href="order-history.php" class="step-link">
                                Track Now
                                <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                        <div class="step-card">
                            <div class="step-icon">
                                <i class="fas fa-star"></i>
                            </div>
                            <h4>Rate Your Meal</h4>
                            <p>Share your experience after receiving your order</p>
                            <a href="reviews.php" class="step-link">
                                Leave Review
                                <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                        <div class="step-card">
                            <div class="step-icon">
                                <i class="fas fa-percentage"></i>
                            </div>
                            <h4>Earn Rewards</h4>
                            <p>Join our loyalty program for exclusive discounts</p>
                            <a href="rewards.php" class="step-link">
                                Learn More
                                <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer Container -->
    <div id="footer-container"></div>

    <!-- Success Animation Overlay -->
    <div class="success-animation-overlay">
        <div class="fireworks">
            <div class="firework"></div>
            <div class="firework"></div>
            <div class="firework"></div>
        </div>
    </div>

    <!-- JavaScript Files -->
    <script src="../../public/assets/js/private-customer-order-success.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Load components
            loadComponent('../partials/header_customer.php', 'header-container');
            loadComponent('../partials/footer.php', 'footer-container');

            // Initialize success page with real order data
            initSuccessPage();

            // Clear localStorage cart if order was successfully saved
            <?php if (isset($_SESSION['clear_cart'])): ?>
                try {
                    localStorage.removeItem('cart');
                    console.log('Cart cleared from localStorage');
                } catch (e) {
                    console.error('Error clearing localStorage cart:', e);
                }
            <?php
                unset($_SESSION['clear_cart']);
            endif; ?>

            // Hide loader after page loads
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
    </script>
</body>

</html>