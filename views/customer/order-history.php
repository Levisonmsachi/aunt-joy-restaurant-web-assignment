<?php
session_start();
require_once '../../app/helpers/auth.php';

requireRole('customer');

require_once '../../app/config/database.php';

$user_id = $_SESSION['user_id'];
$error = '';
$success = '';
$orders = []; // Initialize orders as empty array

// Initialize database connection
$database = new Database();
$conn = $database->connect();

// Fetch orders from database
try {
    // Fixed query to match your schema
    $stmt = $conn->prepare("
        SELECT o.*, 
               COUNT(oi.id) as item_count,
               SUM(oi.total_price) as subtotal
        FROM orders o
        LEFT JOIN order_items oi ON o.id = oi.order_id
        WHERE o.user_id = ?
        GROUP BY o.id
        ORDER BY o.created_at DESC
    ");
    $stmt->execute([$user_id]);
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Fetch order items for each order
    foreach ($orders as &$order) {
        $stmt = $conn->prepare("
            SELECT oi.*, m.name as meal_name, m.image_url
            FROM order_items oi
            JOIN meals m ON oi.meal_id = m.id
            WHERE oi.order_id = ?
        ");
        $stmt->execute([$order['id']]);
        $order['items'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Fix price column - your schema uses unit_price
        foreach ($order['items'] as &$item) {
            if (isset($item['unit_price'])) {
                $item['price'] = $item['unit_price'];
            }
        }
    }
} catch (PDOException $e) {
    error_log('Order History Fetch Error: ' . $e->getMessage());
    $error = "Unable to fetch order history. Please try again.";
    $orders = []; // Ensure orders is an array even on error
}

// Handle reorder request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reorder'])) {
    $order_id = $_POST['order_id'];

    try {
        // Fetch items from the original order
        $stmt = $conn->prepare("
            SELECT meal_id, quantity, unit_price as price, notes as special_instructions
            FROM order_items
            WHERE order_id = ?
        ");
        $stmt->execute([$order_id]);
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (!empty($items)) {
            // Create new order - get user details from original order
            $stmt = $conn->prepare("
                INSERT INTO orders (user_id, status, total_amount, delivery_address, payment_method)
                SELECT user_id, 'pending', total_amount, delivery_address, payment_method
                FROM orders
                WHERE id = ?
            ");
            $stmt->execute([$order_id]);
            $new_order_id = $conn->lastInsertId();

            // Copy order items
            foreach ($items as $item) {
                $stmt = $conn->prepare("
                    INSERT INTO order_items (order_id, meal_id, quantity, unit_price, notes)
                    VALUES (?, ?, ?, ?, ?)
                ");
                $stmt->execute([
                    $new_order_id,
                    $item['meal_id'],
                    $item['quantity'],
                    $item['price'],
                    $item['special_instructions'] ?? ''
                ]);
            }

            $success = "Order #$order_id has been added to your cart!";

            // Refresh orders after reorder
            $stmt = $conn->prepare("
                SELECT o.*, 
                       COUNT(oi.id) as item_count,
                       SUM(oi.total_price) as subtotal
                FROM orders o
                LEFT JOIN order_items oi ON o.id = oi.order_id
                WHERE o.user_id = ?
                GROUP BY o.id
                ORDER BY o.created_at DESC
            ");
            $stmt->execute([$user_id]);
            $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Fetch order items for each order
            foreach ($orders as &$order) {
                $stmt = $conn->prepare("
                    SELECT oi.*, m.name as meal_name, m.image_url
                    FROM order_items oi
                    JOIN meals m ON oi.meal_id = m.id
                    WHERE oi.order_id = ?
                ");
                $stmt->execute([$order['id']]);
                $order['items'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

                // Fix price column
                foreach ($order['items'] as &$item) {
                    if (isset($item['unit_price'])) {
                        $item['price'] = $item['unit_price'];
                    }
                }
            }
        }
    } catch (PDOException $e) {
        error_log('Reorder Error: ' . $e->getMessage());
        $error = "Failed to reorder. Please try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order History - Aunt Joy's Kitchen</title>
    <link rel="stylesheet" href="../../public/assets/css/public-style.css">
    <link rel="stylesheet" href="../../public/assets/css/private-customer-header.css">
    <link rel="stylesheet" href="../../public/assets/css/private-customer-order-history.css">
    <link rel="stylesheet" href="../../public/assets/css/responsive.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>
    <div id="header-container"></div>

    <main class="levvie-order-history-page">
        <?php if (isset($success)): ?>
            <div class="levvie-alert-container">
                <div class="levvie-alert levvie-alert-success" role="alert">
                    <i class="fas fa-check-circle"></i>
                    <span class="levvie-alert-message"><?php echo htmlspecialchars($success); ?></span>
                    <button class="levvie-alert-close">&times;</button>
                </div>
            </div>
        <?php elseif (isset($error)): ?>
            <div class="levvie-alert-container">
                <div class="levvie-alert levvie-alert-error" role="alert">
                    <i class="fas fa-exclamation-circle"></i>
                    <span class="levvie-alert-message"><?php echo htmlspecialchars($error); ?></span>
                    <button class="levvie-alert-close">&times;</button>
                </div>
            </div>
        <?php endif; ?>

        <section class="levvie-order-history-hero">
            <div class="levvie-container">
                <div class="levvie-hero-content">
                    <h1 class="levvie-hero-title">
                        <span class="levvie-hero-title-text">Order History</span>
                        <span class="levvie-hero-title-gradient"></span>
                    </h1>
                    <p class="levvie-hero-subtitle">Track and manage all your orders in one place</p>
                    <div class="levvie-hero-stats">
                        <div class="levvie-stat-badge levvie-stat-orders">
                            <div class="levvie-stat-icon">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="levvie-stat-content">
                                <span class="levvie-stat-label">Total Orders</span>
                                <span class="levvie-stat-value"><?php echo isset($orders) ? count($orders) : 0; ?></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="levvie-hero-background">
                    <div class="levvie-hero-orb levvie-orb-1"></div>
                    <div class="levvie-hero-orb levvie-orb-2"></div>
                    <div class="levvie-hero-orb levvie-orb-3"></div>
                </div>
            </div>
        </section>

        <section class="levvie-order-history-content">
            <div class="levvie-container">
                <!-- Filters -->
                <div class="levvie-filters-card levvie-card-elevated">
                    <div class="levvie-filters-header">
                        <h3 class="levvie-filters-title">
                            <i class="fas fa-filter levvie-filter-icon"></i>
                            Filter Orders
                        </h3>
                        <button class="levvie-clear-filters-btn" id="levvieClearFilters">
                            <i class="fas fa-undo"></i> Reset
                        </button>
                    </div>
                    <div class="levvie-filters-body">
                        <div class="levvie-filter-row">
                            <div class="levvie-filter-group">
                                <label class="levvie-filter-label">
                                    <i class="fas fa-flag levvie-filter-label-icon"></i>
                                    Status
                                </label>
                                <div class="levvie-status-filters">
                                    <button class="levvie-status-filter levvie-active" data-status="">
                                        <span class="levvie-status-filter-text">All</span>
                                        <span class="levvie-status-filter-badge"></span>
                                    </button>
                                    <button class="levvie-status-filter" data-status="pending">
                                        <span class="levvie-status-filter-text">Pending</span>
                                        <span class="levvie-status-filter-badge levvie-badge-pending"></span>
                                    </button>
                                    <button class="levvie-status-filter" data-status="confirmed">
                                        <span class="levvie-status-filter-text">Confirmed</span>
                                        <span class="levvie-status-filter-badge levvie-badge-confirmed"></span>
                                    </button>
                                    <button class="levvie-status-filter" data-status="preparing">
                                        <span class="levvie-status-filter-text">Preparing</span>
                                        <span class="levvie-status-filter-badge levvie-badge-preparing"></span>
                                    </button>
                                    <button class="levvie-status-filter" data-status="ready">
                                        <span class="levvie-status-filter-text">Ready</span>
                                        <span class="levvie-status-filter-badge levvie-badge-ready"></span>
                                    </button>
                                    <button class="levvie-status-filter" data-status="delivered">
                                        <span class="levvie-status-filter-text">Delivered</span>
                                        <span class="levvie-status-filter-badge levvie-badge-delivered"></span>
                                    </button>
                                    <button class="levvie-status-filter" data-status="cancelled">
                                        <span class="levvie-status-filter-text">Cancelled</span>
                                        <span class="levvie-status-filter-badge levvie-badge-cancelled"></span>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="levvie-filter-row">
                            <div class="levvie-filter-group">
                                <label class="levvie-filter-label">
                                    <i class="fas fa-calendar levvie-filter-label-icon"></i>
                                    Date Range
                                </label>
                                <div class="levvie-date-range">
                                    <div class="levvie-date-input-wrapper">
                                        <input type="date" id="levvieStartDate" class="levvie-date-input">
                                        <i class="fas fa-calendar-alt levvie-date-input-icon"></i>
                                    </div>
                                    <span class="levvie-date-separator">to</span>
                                    <div class="levvie-date-input-wrapper">
                                        <input type="date" id="levvieEndDate" class="levvie-date-input">
                                        <i class="fas fa-calendar-alt levvie-date-input-icon"></i>
                                    </div>
                                    <button class="levvie-btn levvie-btn-outline levvie-apply-date-filter" id="levvieApplyDateFilter">
                                        <i class="fas fa-check levvie-btn-icon"></i>
                                        <span class="levvie-btn-text">Apply</span>
                                    </button>
                                </div>
                            </div>

                            <div class="levvie-filter-group">
                                <label class="levvie-filter-label">
                                    <i class="fas fa-sort levvie-filter-label-icon"></i>
                                    Sort By
                                </label>
                                <div class="levvie-sort-select-wrapper">
                                    <select class="levvie-sort-select" id="levvieSortSelect">
                                        <option value="newest">Newest First</option>
                                        <option value="oldest">Oldest First</option>
                                        <option value="total_high">Total: High to Low</option>
                                        <option value="total_low">Total: Low to High</option>
                                    </select>
                                    <i class="fas fa-chevron-down levvie-sort-select-icon"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Orders Grid -->
                <div class="levvie-orders-grid" id="levvieOrdersContainer">
                    <?php if (empty($orders)): ?>
                        <div class="levvie-empty-state">
                            <div class="levvie-empty-icon">
                                <div class="levvie-empty-icon-inner">
                                    <i class="fas fa-shopping-bag"></i>
                                </div>
                            </div>
                            <h3 class="levvie-empty-title">No Orders Yet</h3>
                            <p class="levvie-empty-description">You haven't placed any orders yet. Start your delicious journey!</p>
                            <a href="menu.php" class="levvie-btn levvie-btn-primary levvie-btn-icon levvie-empty-btn">
                                <i class="fas fa-utensils levvie-btn-icon"></i>
                                <span class="levvie-btn-text">Browse Menu</span>
                            </a>
                        </div>
                    <?php else: ?>
                        <?php foreach ($orders as $order):
                            if (isset($order['created_at'])) {
                                $order_date = new DateTime($order['created_at']);
                                $formatted_date = $order_date->format('F j, Y');
                                $formatted_time = $order_date->format('g:i A');
                                $time_ago = getTimeAgo($order['created_at']);
                            } else {
                                $formatted_date = 'Date not available';
                                $formatted_time = '';
                                $time_ago = '';
                            }
                            $status_class = getStatusClass($order['status'] ?? 'pending');
                        ?>
                            <div class="levvie-order-card levvie-card-elevated levvie-animated-card"
                                data-status="<?php echo $order['status'] ?? 'pending'; ?>"
                                data-date="<?php echo $order['created_at'] ?? ''; ?>"
                                data-total="<?php echo $order['total_amount'] ?? 0; ?>">
                                <div class="levvie-order-header">
                                    <div class="levvie-order-header-main">
                                        <div class="levvie-order-meta">
                                            <span class="levvie-order-id">
                                                <i class="fas fa-hashtag levvie-order-icon"></i>
                                                <span class="levvie-order-id-text">#<?php echo isset($order['id']) ? str_pad($order['id'], 6, '0', STR_PAD_LEFT) : '000000'; ?></span>
                                            </span>
                                            <span class="levvie-order-date">
                                                <i class="far fa-calendar levvie-order-icon"></i>
                                                <span class="levvie-order-date-text"><?php echo $formatted_date; ?></span>
                                            </span>
                                            <?php if ($formatted_time): ?>
                                                <span class="levvie-order-time">
                                                    <i class="far fa-clock levvie-order-icon"></i>
                                                    <span class="levvie-order-time-text"><?php echo $formatted_time; ?></span>
                                                </span>
                                            <?php endif; ?>
                                            <?php if ($time_ago): ?>
                                                <span class="levvie-order-time-ago">
                                                    <i class="fas fa-history levvie-order-icon"></i>
                                                    <span class="levvie-order-time-ago-text"><?php echo $time_ago; ?></span>
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="levvie-order-status">
                                            <div class="levvie-order-status-badge <?php echo $status_class; ?>">
                                                <span class="levvie-order-status-dot"></span>
                                                <span class="levvie-order-status-text"><?php echo ucfirst($order['status'] ?? 'pending'); ?></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="levvie-order-header-decoration">
                                        <div class="levvie-order-decoration-line"></div>
                                    </div>
                                </div>

                                <div class="levvie-order-body">
                                    <div class="levvie-order-summary">
                                        <div class="levvie-summary-item">
                                            <div class="levvie-summary-icon">
                                                <i class="fas fa-cube"></i>
                                            </div>
                                            <div class="levvie-summary-content">
                                                <div class="levvie-summary-label">Items</div>
                                                <div class="levvie-summary-value"><?php echo isset($order['item_count']) ? $order['item_count'] . ' items' : '0 items'; ?></div>
                                            </div>
                                        </div>

                                        <div class="levvie-summary-item">
                                            <div class="levvie-summary-icon">
                                                <i class="fas fa-map-marker-alt"></i>
                                            </div>
                                            <div class="levvie-summary-content">
                                                <div class="levvie-summary-label">Delivery</div>
                                                <div class="levvie-summary-value">
                                                    <?php
                                                    $address = $order['delivery_address'] ?? 'Pickup';
                                                    echo htmlspecialchars(substr($address, 0, 30));
                                                    if (strlen($address) > 30): ?>...<?php endif; ?>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="levvie-summary-item">
                                            <div class="levvie-summary-icon">
                                                <i class="fas fa-receipt"></i>
                                            </div>
                                            <div class="levvie-summary-content">
                                                <div class="levvie-summary-label">Payment</div>
                                                <div class="levvie-summary-value"><?php echo ucfirst($order['payment_method'] ?? 'cash'); ?></div>
                                            </div>
                                        </div>
                                    </div>

                                    <?php if (!empty($order['items'])): ?>
                                        <div class="levvie-order-items">
                                            <div class="levvie-items-header">
                                                <h4 class="levvie-items-title">
                                                    <i class="fas fa-utensils levvie-items-title-icon"></i>
                                                    Order Items
                                                </h4>
                                                <span class="levvie-items-count"><?php echo count($order['items']); ?> items</span>
                                            </div>
                                            <div class="levvie-items-list">
                                                <?php foreach ($order['items'] as $index => $item): ?>
                                                    <div class="levvie-order-item levvie-animated-item" style="--item-index: <?php echo $index; ?>">
                                                        <div class="levvie-item-info">
                                                            <div class="levvie-item-name"><?php echo htmlspecialchars($item['meal_name'] ?? 'Unknown Item'); ?></div>
                                                            <div class="levvie-item-details">
                                                                <span class="levvie-item-quantity">
                                                                    <i class="fas fa-layer-group levvie-item-detail-icon"></i>
                                                                    Qty: <?php echo $item['quantity'] ?? 1; ?>
                                                                </span>
                                                                <span class="levvie-item-price">
                                                                    <i class="fas fa-tag levvie-item-detail-icon"></i>
                                                                    MK <?php echo isset($item['price']) ? number_format($item['price']) : '0'; ?>
                                                                </span>
                                                            </div>
                                                            <?php if (!empty($item['notes'])): ?>
                                                                <div class="levvie-item-notes">
                                                                    <i class="fas fa-sticky-note levvie-notes-icon"></i>
                                                                    <small class="levvie-notes-text"><?php echo htmlspecialchars($item['notes']); ?></small>
                                                                </div>
                                                            <?php endif; ?>
                                                        </div>
                                                        <div class="levvie-item-decoration">
                                                            <div class="levvie-item-decoration-dot"></div>
                                                        </div>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div class="levvie-order-footer">
                                    <div class="levvie-order-total">
                                        <span class="levvie-total-label">Total Amount:</span>
                                        <span class="levvie-total-amount">
                                            <span class="levvie-total-currency">MK</span>
                                            <span class="levvie-total-value"><?php echo isset($order['total_amount']) ? number_format($order['total_amount'], 2) : '0.00'; ?></span>
                                        </span>
                                    </div>

                                    <div class="levvie-order-actions">
                                        <button class="levvie-btn levvie-btn-secondary levvie-btn-sm levvie-view-details"
                                            data-order-id="<?php echo $order['id'] ?? ''; ?>">
                                            <i class="fas fa-eye levvie-btn-icon"></i>
                                            <span class="levvie-btn-text">View Details</span>
                                        </button>
                                        <form method="POST" class="levvie-reorder-form">
                                            <input type="hidden" name="order_id" value="<?php echo $order['id'] ?? ''; ?>">
                                            <button type="submit" name="reorder" class="levvie-btn levvie-btn-primary levvie-btn-sm levvie-reorder-btn">
                                                <i class="fas fa-redo levvie-btn-icon"></i>
                                                <span class="levvie-btn-text">Reorder</span>
                                            </button>
                                        </form>
                                        <?php if (($order['status'] ?? '') === 'pending' || ($order['status'] ?? '') === 'confirmed' || ($order['status'] ?? '') === 'preparing'): ?>
                                            <button class="levvie-btn levvie-btn-outline levvie-btn-sm levvie-cancel-order"
                                                data-order-id="<?php echo $order['id'] ?? ''; ?>">
                                                <i class="fas fa-times levvie-btn-icon"></i>
                                                <span class="levvie-btn-text">Cancel</span>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="levvie-order-decoration">
                                    <div class="levvie-order-corner levvie-corner-top-left"></div>
                                    <div class="levvie-order-corner levvie-corner-top-right"></div>
                                    <div class="levvie-order-corner levvie-corner-bottom-left"></div>
                                    <div class="levvie-order-corner levvie-corner-bottom-right"></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <!-- Loading Indicator -->
                <div id="levvieLoadingIndicator" class="levvie-loading-indicator" style="display: none;">
                    <div class="levvie-spinner">
                        <div class="levvie-spinner-circle"></div>
                        <div class="levvie-spinner-circle levvie-spinner-circle-2"></div>
                    </div>
                    <p class="levvie-loading-text">Loading more orders...</p>
                </div>

                <!-- Load More Button -->
                <div class="levvie-load-more-container">
                    <button class="levvie-btn levvie-btn-outline levvie-load-more-btn" id="levvieLoadMoreBtn">
                        <i class="fas fa-arrow-down levvie-btn-icon"></i>
                        <span class="levvie-btn-text">Load More Orders</span>
                    </button>
                </div>
            </div>
        </section>
    </main>

    <!-- Order Details Modal -->
    <div id="levvieOrderDetailsModal" class="levvie-modal">
        <div class="levvie-modal-backdrop"></div>
        <div class="levvie-modal-content levvie-modal-elevated">
            <div class="levvie-modal-header">
                <div class="levvie-modal-header-content">
                    <h3 class="levvie-modal-title" id="levvieModalTitle">Order Details</h3>
                    <div class="levvie-modal-subtitle">
                        <i class="fas fa-info-circle levvie-modal-subtitle-icon"></i>
                        Detailed view of your order
                    </div>
                </div>
                <button class="levvie-modal-close" id="levvieModalClose">
                    <i class="fas fa-times levvie-modal-close-icon"></i>
                </button>
            </div>
            <div class="levvie-modal-body" id="levvieModalBody">
                <!-- Content loaded dynamically -->
            </div>
            <div class="levvie-modal-footer">
                <button class="levvie-btn levvie-btn-outline levvie-modal-btn levvie-print-invoice" id="levviePrintInvoice">
                    <i class="fas fa-print levvie-btn-icon"></i>
                    <span class="levvie-btn-text">Print Invoice</span>
                </button>
                <button class="levvie-btn levvie-btn-secondary levvie-modal-btn levvie-close-modal" id="levvieCloseModal">
                    <i class="fas fa-times levvie-btn-icon"></i>
                    <span class="levvie-btn-text">Close</span>
                </button>
            </div>
        </div>
    </div>

    <div id="footer-container"></div>


    <script src="../partials/footer.php"></script>
    <script src="../../public/assets/js/private-customer-order-history.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            loadComponent('../partials/header_customer.php', 'header-container');
            loadComponent('../partials/footer.php', 'footer-container');

            if (typeof initLevvieOrderHistory === 'function') {
                initLevvieOrderHistory();
            }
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

<?php
function getStatusClass($status)
{
    $classes = [
        'pending' => 'levvie-status-pending',
        'confirmed' => 'levvie-status-confirmed',
        'preparing' => 'levvie-status-preparing',
        'ready' => 'levvie-status-ready',
        'out_for_delivery' => 'levvie-status-out-for-delivery',
        'delivered' => 'levvie-status-delivered',
        'completed' => 'levvie-status-completed',
        'cancelled' => 'levvie-status-cancelled'
    ];
    return $classes[$status] ?? 'levvie-status-pending';
}

function getTimeAgo($date)
{
    $timestamp = strtotime($date);
    $now = time();
    $diff = $now - $timestamp;

    if ($diff < 60) return 'Just now';
    if ($diff < 3600) return floor($diff / 60) . ' minutes ago';
    if ($diff < 86400) return floor($diff / 3600) . ' hours ago';
    if ($diff < 604800) return floor($diff / 86400) . ' days ago';
    if ($diff < 2592000) return floor($diff / 604800) . ' weeks ago';
    if ($diff < 31536000) return floor($diff / 2592000) . ' months ago';
    return floor($diff / 31536000) . ' years ago';
}
?>