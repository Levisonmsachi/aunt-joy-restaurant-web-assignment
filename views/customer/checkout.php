<?php
session_start();
require_once '../../app/helpers/auth.php';

requireRole('customer');

require_once '../../app/config/database.php';

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'] ?? '';
$user_email = $_SESSION['user_email'] ?? '';
$user_phone = $_SESSION['user_phone'] ?? '';
$error = '';
$success = '';

// Initialize database connection
$database = new Database();
$conn = $database->connect();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    $customer_name = trim($_POST['customer_name']);
    $customer_email = trim($_POST['customer_email']);
    $customer_phone = trim($_POST['customer_phone']);
    $delivery_address = trim($_POST['delivery_address']);
    $special_instructions = trim($_POST['special_instructions'] ?? '');
    $payment_method = $_POST['payment_method'];

    // Get cart data from POST
    $cart_data_json = $_POST['cart_data'] ?? '[]';
    $cart_data = json_decode($cart_data_json, true);

    // Debug logging
    error_log('Checkout - Cart data received: ' . $cart_data_json);
    error_log('Checkout - Cart data array count: ' . count($cart_data));

    // Validate required fields
    if (empty($customer_name) || empty($customer_email) || empty($customer_phone) || empty($delivery_address)) {
        $error = "Please fill in all required fields";
    } elseif (!filter_var($customer_email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address";
    } elseif (empty($cart_data) || count($cart_data) === 0) {
        $error = "Your cart is empty. Please add items to your cart first.";
    } else {
        try {
            // ============================================
            // NEW CODE: Save data to session for order-success.php
            // ============================================

            // Calculate totals
            $subtotal = 0;
            foreach ($cart_data as $item) {
                $subtotal += ($item['price'] * $item['quantity']);
            }
            $delivery_fee = ($subtotal >= 2000) ? 0 : 2000;
            $tax = $subtotal * 0.1;
            $total_amount = $subtotal + $delivery_fee + $tax;

            // Save checkout data to session (this is what order-success.php expects)
            $_SESSION['checkout_data'] = [
                'delivery_address' => $delivery_address,
                'phone' => $customer_phone,
                'notes' => $special_instructions,
                'payment_method' => $payment_method
            ];

            // Save cart items with meal_id for database insertion
            $cart_items_for_db = [];
            foreach ($cart_data as $item) {
                $cart_items_for_db[] = [
                    'meal_id' => $item['id'], // Make sure your cart items have id field
                    'name' => $item['name'],
                    'price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'image' => $item['image'] ?? '',
                    'category' => $item['category'] ?? 'Main Course',
                    'notes' => $item['notes'] ?? ''
                ];
            }

            // Save to session for order-success.php to process
            $_SESSION['cart_items'] = $cart_items_for_db;

            // Also save to session for immediate display if needed
            $_SESSION['last_cart_data'] = $cart_data;

            error_log('Checkout - Data saved to session. Cart items count: ' . count($_SESSION['cart_items']));

            // ============================================
            // Redirect to order-success.php
            // ============================================

            // Clear any previous order data
            unset($_SESSION['order_id']);
            unset($_SESSION['order_total']);

            // Set a flag to indicate coming from checkout
            $_SESSION['from_checkout'] = true;

            // Save calculated totals for quick display
            $_SESSION['checkout_calculated_totals'] = [
                'subtotal' => $subtotal,
                'delivery_fee' => $delivery_fee,
                'tax' => $tax,
                'total' => $total_amount
            ];

            // Redirect to order success page
            header('Location: order-success.php');
            exit;
        } catch (Exception $e) {
            error_log('Checkout Error: ' . $e->getMessage());
            $error = "Failed to process checkout. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Aunt Joy's Kitchen</title>
    <link rel="stylesheet" href="../../public/assets/css/public-style.css">
    <link rel="stylesheet" href="../../public/assets/css/private-customer-header.css">
    <link rel="stylesheet" href="../../public/assets/css/private-customer-checkout.css">
    <link rel="stylesheet" href="../../public/assets/css/responsive.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>
    <div id="header-container"></div>

    <main class="checkout-page">
        <!-- Hero Section -->
        <section class="checkout-hero">
            <div class="checkout-hero-background">
                <div class="checkout-hero-orb checkout-orb-1"></div>
                <div class="checkout-hero-orb checkout-orb-2"></div>
                <div class="checkout-hero-orb checkout-orb-3"></div>
            </div>
            <div class="checkout-container">
                <div class="checkout-hero-content">
                    <h1 class="checkout-hero-title">
                        <span class="checkout-hero-title-text">Checkout</span>
                        <span class="checkout-hero-title-gradient"></span>
                    </h1>
                    <p class="checkout-hero-subtitle">Complete your order with secure payment</p>
                    <div class="checkout-hero-steps">
                        <div class="checkout-step-indicator">
                            <div class="checkout-step-icon">
                                <i class="fas fa-shopping-cart"></i>
                            </div>
                            <div class="checkout-step-content">
                                <span class="checkout-step-label">Step 1</span>
                                <span class="checkout-step-value">Cart Review</span>
                            </div>
                        </div>
                        <div class="checkout-step-indicator">
                            <div class="checkout-step-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="checkout-step-content">
                                <span class="checkout-step-label">Step 2</span>
                                <span class="checkout-step-value">Delivery Info</span>
                            </div>
                        </div>
                        <div class="checkout-step-indicator">
                            <div class="checkout-step-icon">
                                <i class="fas fa-credit-card"></i>
                            </div>
                            <div class="checkout-step-content">
                                <span class="checkout-step-label">Step 3</span>
                                <span class="checkout-step-value">Payment</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Checkout Content -->
        <section class="checkout-content">
            <div class="checkout-container">
                <?php if ($error): ?>
                    <div class="checkout-error-message">
                        <i class="fas fa-exclamation-circle"></i>
                        <span><?php echo htmlspecialchars($error); ?></span>
                    </div>
                <?php endif; ?>

                <form id="checkoutForm" method="POST" action="" class="checkout-grid">
                    <!-- Left Column: Form -->
                    <div class="checkout-form-container">
                        <!-- Delivery Information -->
                        <div class="checkout-step-card checkout-animated-card">
                            <div class="checkout-step-header">
                                <i class="fas fa-map-marker-alt"></i>
                                <h2 class="checkout-step-title">Delivery Information</h2>
                            </div>
                            <div class="checkout-step-body">
                                <div class="checkout-form-group">
                                    <label class="checkout-form-label checkout-form-label-required">Full Name</label>
                                    <div class="checkout-input-wrapper">
                                        <input type="text"
                                            name="customer_name"
                                            value="<?php echo htmlspecialchars($user_name); ?>"
                                            class="checkout-form-input"
                                            required
                                            placeholder="Enter your full name">
                                        <i class="fas fa-user checkout-input-icon"></i>
                                    </div>
                                </div>

                                <div class="checkout-form-group">
                                    <label class="checkout-form-label checkout-form-label-required">Email Address</label>
                                    <div class="checkout-input-wrapper">
                                        <input type="email"
                                            name="customer_email"
                                            value="<?php echo htmlspecialchars($user_email); ?>"
                                            class="checkout-form-input"
                                            required
                                            placeholder="Enter your email address">
                                        <i class="fas fa-envelope checkout-input-icon"></i>
                                    </div>
                                </div>

                                <div class="checkout-form-group">
                                    <label class="checkout-form-label checkout-form-label-required">Phone Number</label>
                                    <div class="checkout-input-wrapper">
                                        <input type="tel"
                                            name="customer_phone"
                                            value="<?php echo htmlspecialchars($user_phone); ?>"
                                            class="checkout-form-input"
                                            required
                                            placeholder="Enter your phone number">
                                        <i class="fas fa-phone checkout-input-icon"></i>
                                    </div>
                                </div>

                                <div class="checkout-form-group">
                                    <label class="checkout-form-label checkout-form-label-required">Delivery Address</label>
                                    <div class="checkout-input-wrapper">
                                        <textarea name="delivery_address"
                                            class="checkout-form-input checkout-form-textarea"
                                            rows="4"
                                            required
                                            placeholder="Enter your complete delivery address (house number, street, city)"></textarea>
                                        <i class="fas fa-home checkout-input-icon"></i>
                                    </div>
                                </div>

                                <div class="checkout-form-group">
                                    <label class="checkout-form-label">Special Instructions (Optional)</label>
                                    <div class="checkout-input-wrapper">
                                        <textarea name="special_instructions"
                                            class="checkout-form-input checkout-form-textarea"
                                            rows="3"
                                            placeholder="Any special requests or delivery instructions"></textarea>
                                        <i class="fas fa-sticky-note checkout-input-icon"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Payment Method -->
                        <div class="checkout-step-card checkout-animated-card">
                            <div class="checkout-step-header">
                                <i class="fas fa-credit-card"></i>
                                <h2 class="checkout-step-title">Payment Method</h2>
                            </div>
                            <div class="checkout-step-body">
                                <div class="checkout-payment-options">
                                    <div class="checkout-payment-option">
                                        <input type="radio"
                                            id="payment-cash"
                                            name="payment_method"
                                            value="cash"
                                            class="checkout-payment-input"
                                            checked>
                                        <label for="payment-cash" class="checkout-payment-label">
                                            <div class="checkout-payment-icon">
                                                <i class="fas fa-money-bill-wave"></i>
                                            </div>
                                            <div class="checkout-payment-content">
                                                <div class="checkout-payment-title">Cash on Delivery</div>
                                                <div class="checkout-payment-description">Pay when your order arrives</div>
                                            </div>
                                            <i class="fas fa-check-circle checkout-payment-check"></i>
                                        </label>
                                    </div>

                                    <div class="checkout-payment-option">
                                        <input type="radio"
                                            id="payment-mobile"
                                            name="payment_method"
                                            value="mobile_money"
                                            class="checkout-payment-input">
                                        <label for="payment-mobile" class="checkout-payment-label">
                                            <div class="checkout-payment-icon">
                                                <i class="fas fa-mobile-alt"></i>
                                            </div>
                                            <div class="checkout-payment-content">
                                                <div class="checkout-payment-title">Mobile Money</div>
                                                <div class="checkout-payment-description">Pay via Airtel Money or TNM Mpamba</div>
                                            </div>
                                            <i class="fas fa-check-circle checkout-payment-check"></i>
                                        </label>
                                    </div>

                                    <div class="checkout-payment-option">
                                        <input type="radio"
                                            id="payment-card"
                                            name="payment_method"
                                            value="card"
                                            class="checkout-payment-input">
                                        <label for="payment-card" class="checkout-payment-label">
                                            <div class="checkout-payment-icon">
                                                <i class="fas fa-credit-card"></i>
                                            </div>
                                            <div class="checkout-payment-content">
                                                <div class="checkout-payment-title">Debit/Credit Card</div>
                                                <div class="checkout-payment-description">Pay securely with your card</div>
                                            </div>
                                            <i class="fas fa-check-circle checkout-payment-check"></i>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Summary -->
                    <aside class="checkout-summary-container">
                        <div class="checkout-summary-card checkout-animated-card">
                            <div class="checkout-summary-header">
                                <h2 class="checkout-summary-title">
                                    <i class="fas fa-receipt"></i>
                                    Order Summary
                                </h2>
                            </div>
                            <div class="checkout-summary-body">
                                <div id="checkoutOrderItems" class="checkout-order-items">
                                    <!-- Order items will be loaded by JavaScript -->
                                    <div class="checkout-empty-state" id="checkoutEmptyState">
                                        <div class="checkout-empty-icon">
                                            <div class="checkout-empty-icon-inner">
                                                <i class="fas fa-shopping-bag"></i>
                                            </div>
                                        </div>
                                        <h3 class="checkout-empty-title">Your Cart is Empty</h3>
                                        <p class="checkout-empty-description">Add some delicious meals to get started!</p>
                                        <a href="menu.php" class="checkout-btn checkout-btn-primary checkout-btn-full">
                                            <i class="fas fa-utensils"></i>
                                            Browse Menu
                                        </a>
                                    </div>
                                </div>

                                <div class="checkout-summary-divider"></div>

                                <div class="checkout-summary-row">
                                    <span class="checkout-label">Subtotal</span>
                                    <span class="checkout-value" id="checkoutSubtotal">MK0.00</span>
                                </div>
                                <div class="checkout-summary-row">
                                    <span class="checkout-label">Delivery Fee</span>
                                    <span class="checkout-value" id="checkoutDelivery">MK2000.00</span>
                                </div>
                                <div class="checkout-summary-row">
                                    <span class="checkout-label">Tax (10%)</span>
                                    <span class="checkout-value" id="checkoutTax">MK0.00</span>
                                </div>

                                <div class="checkout-summary-divider"></div>

                                <div class="checkout-summary-row checkout-total">
                                    <span class="checkout-label">Total Amount</span>
                                    <span class="checkout-value" id="checkoutTotal">MK50.00</span>
                                </div>

                                <input type="hidden" name="cart_data" id="cartDataInput">
                                <input type="hidden" name="place_order" value="1">

                                <div class="checkout-btn-group">
                                    <button type="submit" class="checkout-btn checkout-btn-primary checkout-btn-large checkout-btn-full" id="placeOrderBtn">
                                        <i class="fas fa-lock"></i>
                                        <span>Place Secure Order</span>
                                    </button>
                                    <a href="cart.php" class="checkout-btn checkout-btn-outline checkout-btn-full">
                                        <i class="fas fa-arrow-left"></i>
                                        Back to Cart
                                    </a>
                                </div>

                                <div class="checkout-security-badge">
                                    <i class="fas fa-shield-alt checkout-security-icon"></i>
                                    <div class="checkout-security-text">
                                        <strong>100% Secure Checkout</strong> • Your payment information is encrypted
                                    </div>
                                </div>
                            </div>
                        </div>
                    </aside>
                </form>
            </div>
        </section>
    </main>

    <div id="footer-container"></div>

    <script src="../../public/assets/js/api.js"></script>
    <script src="../../public/assets/js/footer.js"></script>
    <script src="../../public/assets/js/checkout.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            loadComponent('../partials/header_customer.php', 'header-container');
            loadComponent('../partials/footer.php', 'footer-container');
            initCheckoutPage();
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