<?php
session_start();
require_once '../../app/helpers/auth.php';

requireRole('customer');

require_once '../../app/config/database.php';

// Debug: Check what's in session
error_log('Session user_id: ' . ($_SESSION['user_id'] ?? 'NOT SET'));
error_log('Session user_name: ' . ($_SESSION['user_name'] ?? 'NOT SET'));

// Get user data from session
$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) {
    header('Location: ../auth/login.php');
    exit;
}

// Initialize database connection
$database = new Database();
$conn = $database->connect();

// Fetch user data from database (not just preferences)
$user_data = null;
$preferences = null;

try {
    // First, get user basic info
    $stmt = $conn->prepare("
        SELECT u.id, u.full_name, u.email, u.phone, u.address, u.created_at 
        FROM users u 
        WHERE u.id = ?
    ");
    $stmt->execute([$user_id]);
    $user_data = $stmt->fetch();
    
    // Then get preferences if they exist
    $stmt = $conn->prepare("
        SELECT up.* 
        FROM user_preferences up 
        WHERE up.user_id = ?
    ");
    $stmt->execute([$user_id]);
    $preferences = $stmt->fetch();
    
} catch (PDOException $e) {
    error_log('Settings error: ' . $e->getMessage());
}

// Set session variables from database if they're not set
if ($user_data) {
    $_SESSION['user_name'] = $user_data['full_name'] ?? 'Customer';
    $_SESSION['user_email'] = $user_data['email'] ?? '';
    $_SESSION['user_phone'] = $user_data['phone'] ?? '';
    $_SESSION['user_address'] = $user_data['address'] ?? '';
    $_SESSION['created_at'] = $user_data['created_at'] ?? date('Y-m-d');
}

// Use database values directly
$user_name = $user_data['full_name'] ?? 'Customer';
$user_email = $user_data['email'] ?? '';
$user_phone = $user_data['phone'] ?? '';
$user_address = $user_data['address'] ?? '';
$created_at = $user_data['created_at'] ?? date('Y-m-d');

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $error = '';
    $success = '';
    
    try {
        if ($action === 'update_preferences') {
            // Update preferences
            $email_notifications = isset($_POST['email_notifications']) ? 1 : 0;
            $sms_notifications = isset($_POST['sms_notifications']) ? 1 : 0;
            $marketing_emails = isset($_POST['marketing_emails']) ? 1 : 0;
            $show_order_history = isset($_POST['show_order_history']) ? 1 : 0;
            $profile_visibility = $_POST['profile_visibility'] ?? 'private';
            $preferred_payment_method = $_POST['preferred_payment_method'] ?? 'cash';
            $default_delivery_address = $_POST['default_delivery_address'] ?? '';
            $language = $_POST['language'] ?? 'English';

            // Check if preferences exist
            $stmt = $conn->prepare("SELECT id FROM user_preferences WHERE user_id = ?");
            $stmt->execute([$user_id]);
            
            if ($stmt->rowCount() > 0) {
                // Update existing preferences
                $stmt = $conn->prepare("
                    UPDATE user_preferences SET
                        email_notifications = ?,
                        sms_notifications = ?,
                        marketing_emails = ?,
                        save_order_history = ?,
                        profile_visibility = ?,
                        preferred_payment_method = ?,
                        language = ?,
                        updated_at = CURRENT_TIMESTAMP
                    WHERE user_id = ?
                ");
                $stmt->execute([
                    $email_notifications,
                    $sms_notifications,
                    $marketing_emails,
                    $show_order_history,
                    $profile_visibility,
                    $preferred_payment_method,
                    $language,
                    $user_id
                ]);
            } else {
                // Insert new preferences
                $stmt = $conn->prepare("
                    INSERT INTO user_preferences (
                        user_id,
                        email_notifications,
                        sms_notifications,
                        marketing_emails,
                        save_order_history,
                        profile_visibility,
                        preferred_payment_method,
                        language
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([
                    $user_id,
                    $email_notifications,
                    $sms_notifications,
                    $marketing_emails,
                    $show_order_history,
                    $profile_visibility,
                    $preferred_payment_method,
                    $language
                ]);
            }
            
            // Update user address if provided
            if (!empty($default_delivery_address)) {
                $stmt = $conn->prepare("UPDATE users SET address = ? WHERE id = ?");
                $stmt->execute([$default_delivery_address, $user_id]);
                $_SESSION['user_address'] = $default_delivery_address;
            }
            
            $success = "Settings updated successfully!";
            
        } elseif ($action === 'change_password') {
            // Change password
            $current_password = $_POST['current_password'] ?? '';
            $new_password = $_POST['new_password'] ?? '';
            $confirm_password = $_POST['confirm_password'] ?? '';
            
            // Validate inputs
            if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
                $error = "All password fields are required";
            } else {
                // Fetch current password hash
                $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
                $stmt->execute([$user_id]);
                $user = $stmt->fetch();

                if (!$user || !password_verify($current_password, $user['password'])) {
                    $error = "Current password is incorrect";
                } elseif ($new_password !== $confirm_password) {
                    $error = "New passwords do not match";
                } elseif (strlen($new_password) < 8) {
                    $error = "Password must be at least 8 characters long";
                } else {
                    // Update password
                    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                    $stmt = $conn->prepare("UPDATE users SET password = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?");
                    $stmt->execute([$hashed_password, $user_id]);

                    // Log security event
                    $stmt = $conn->prepare("
                        INSERT INTO security_events (user_id, event_type, ip_address, user_agent)
                        VALUES (?, 'password_change', ?, ?)
                    ");
                    $stmt->execute([
                        $user_id,
                        $_SERVER['REMOTE_ADDR'],
                        $_SERVER['HTTP_USER_AGENT']
                    ]);

                    $success = "Password changed successfully!";
                }
            }
            
        } elseif ($action === 'delete_account') {
            // Verify password before deleting account
            $password = $_POST['password'] ?? '';
            
            if (empty($password)) {
                $error = "Password is required to delete account";
            } else {
                // Fetch current password hash
                $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
                $stmt->execute([$user_id]);
                $user = $stmt->fetch();

                if (!$user || !password_verify($password, $user['password'])) {
                    $error = "Incorrect password. Account deletion cancelled.";
                } else {
                    // Begin transaction
                    $conn->beginTransaction();
                    
                    try {
                        // Delete related data
                        $stmt = $conn->prepare("DELETE FROM security_events WHERE user_id = ?");
                        $stmt->execute([$user_id]);
                        
                        $stmt = $conn->prepare("DELETE FROM notifications WHERE user_id = ?");
                        $stmt->execute([$user_id]);
                        
                        $stmt = $conn->prepare("DELETE FROM user_preferences WHERE user_id = ?");
                        $stmt->execute([$user_id]);
                        
                        $stmt = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
                        $stmt->execute([$user_id]);
                        
                        // Delete user
                        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
                        $stmt->execute([$user_id]);
                        
                        $conn->commit();
                        
                        // Clear session
                        session_destroy();
                        
                        // Redirect to dashboard
                        echo '<script>
                            localStorage.clear();
                            sessionStorage.clear();
                            window.location.href = "../../index.php";
                        </script>';
                        exit;
                        
                    } catch (Exception $e) {
                        $conn->rollBack();
                        error_log('Account deletion error: ' . $e->getMessage());
                        $error = "An error occurred while deleting account. Please try again.";
                    }
                }
            }
        }
        
        // Store messages in session for display after redirect
        if (!empty($error)) {
            $_SESSION['settings_error'] = $error;
        }
        if (!empty($success)) {
            $_SESSION['settings_success'] = $success;
        }
        
        // Redirect to avoid form resubmission
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
        
    } catch (PDOException $e) {
        error_log('Settings submission error: ' . $e->getMessage());
        $_SESSION['settings_error'] = "An error occurred while updating settings. Please try again.";
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }
}

// Get messages from session
$error = $_SESSION['settings_error'] ?? '';
$success = $_SESSION['settings_success'] ?? '';

// Clear messages after displaying
unset($_SESSION['settings_error'], $_SESSION['settings_success']);

// Refresh user data after updates
try {
    $stmt = $conn->prepare("
        SELECT u.*, up.* 
        FROM users u 
        LEFT JOIN user_preferences up ON u.id = up.user_id 
        WHERE u.id = ?
    ");
    $stmt->execute([$user_id]);
    $combined_data = $stmt->fetch();
    
    // Update local variables
    if ($combined_data) {
        $user_name = $combined_data['full_name'] ?? 'Customer';
        $user_email = $combined_data['email'] ?? '';
        $user_address = $combined_data['address'] ?? '';
        $created_at = $combined_data['created_at'] ?? date('Y-m-d');
        $preferences = $combined_data; // This now contains both user and preferences data
    }
} catch (PDOException $e) {
    error_log('Refresh data error: ' . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - Aunt Joy's Kitchen</title>
    <link rel="stylesheet" href="../../public/assets/css/public-style.css">
    <link rel="stylesheet" href="../../public/assets/css/private-customer-header.css">
    <link rel="stylesheet" href="../../public/assets/css/private-customer-settings.css">
    <link rel="stylesheet" href="../../public/assets/css/responsive.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <style>
        /* Message styles */
        .settings-message {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: slideIn 0.3s ease;
        }
        
        .settings-message.success {
            background-color: rgba(76, 175, 80, 0.1);
            color: #2e7d32;
            border: 1px solid rgba(76, 175, 80, 0.3);
        }
        
        .settings-message.error {
            background-color: rgba(244, 67, 54, 0.1);
            color: #c62828;
            border: 1px solid rgba(244, 67, 54, 0.3);
        }
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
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

    <main class="settings-page">
        <!-- Background Effects -->
        <div class="settings-background">
            <div class="bg-gradient-settings"></div>
            <div class="floating-shapes">
                <div class="shape shape-1"></div>
                <div class="shape shape-2"></div>
                <div class="shape shape-3"></div>
            </div>
        </div>

        <!-- Settings Content -->
        <section class="settings-section">
            <div class="container">
                <!-- Display Messages -->
                <?php if (!empty($success)): ?>
                    <div class="settings-message success animate__animated animate__fadeInDown">
                        <i class="fas fa-check-circle"></i>
                        <?php echo htmlspecialchars($success); ?>
                    </div>
                <?php endif; ?>
                
                <?php if (!empty($error)): ?>
                    <div class="settings-message error animate__animated animate__fadeInDown">
                        <i class="fas fa-exclamation-circle"></i>
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <!-- Hero Header -->
                <div class="settings-hero animate__animated animate__fadeInDown">
                    <div class="settings-hero-content">
                        <div class="settings-avatar">
                            <div class="avatar-circle">
                                <span class="avatar-initials"><?php echo strtoupper(substr($user_name, 0, 1)); ?></span>
                                <div class="avatar-status"></div>
                            </div>
                            <div class="avatar-info">
                                <h1 class="avatar-name"><?php echo htmlspecialchars($user_name); ?></h1>
                                <p class="avatar-email"><?php echo htmlspecialchars($user_email); ?></p>
                            </div>
                        </div>
                        <div class="settings-hero-text">
                            <h1 class="settings-title">Account Settings</h1>
                            <p class="settings-subtitle">Manage your preferences, privacy, and security</p>
                        </div>
                    </div>

                    <!-- Save All Button -->
                    <button class="settings-save-all" id="saveAllBtn">
                        <i class="fas fa-save"></i>
                        Save All Changes
                    </button>
                </div>

                <!-- Settings Grid -->
                <div class="settings-grid">
                    <!-- Left Navigation -->
                    <aside class="settings-sidebar">
                        <nav class="settings-nav">
                            <div class="nav-group">
                                <h3 class="nav-group-title">Preferences</h3>
                                <button class="nav-item active" data-target="notifications">
                                    <div class="nav-icon">
                                        <i class="fas fa-bell"></i>
                                    </div>
                                    <div class="nav-content">
                                        <span class="nav-title">Notifications</span>
                                        <span class="nav-subtitle">Alerts & updates</span>
                                    </div>
                                    <i class="fas fa-chevron-right nav-arrow"></i>
                                </button>
                                <button class="nav-item" data-target="privacy">
                                    <div class="nav-icon">
                                        <i class="fas fa-shield-alt"></i>
                                    </div>
                                    <div class="nav-content">
                                        <span class="nav-title">Privacy</span>
                                        <span class="nav-subtitle">Data & visibility</span>
                                    </div>
                                    <i class="fas fa-chevron-right nav-arrow"></i>
                                </button>
                                <button class="nav-item" data-target="preferences">
                                    <div class="nav-icon">
                                        <i class="fas fa-sliders-h"></i>
                                    </div>
                                    <div class="nav-content">
                                        <span class="nav-title">Preferences</span>
                                        <span class="nav-subtitle">Customize experience</span>
                                    </div>
                                    <i class="fas fa-chevron-right nav-arrow"></i>
                                </button>
                            </div>

                            <div class="nav-group">
                                <h3 class="nav-group-title">Security</h3>
                                <button class="nav-item" data-target="security">
                                    <div class="nav-icon">
                                        <i class="fas fa-key"></i>
                                    </div>
                                    <div class="nav-content">
                                        <span class="nav-title">Security</span>
                                        <span class="nav-subtitle">Password & login</span>
                                    </div>
                                    <i class="fas fa-chevron-right nav-arrow"></i>
                                </button>
                                <button class="nav-item" data-target="danger">
                                    <div class="nav-icon danger">
                                        <i class="fas fa-exclamation-triangle"></i>
                                    </div>
                                    <div class="nav-content">
                                        <span class="nav-title danger">Danger Zone</span>
                                        <span class="nav-subtitle">Critical actions</span>
                                    </div>
                                    <i class="fas fa-chevron-right nav-arrow danger"></i>
                                </button>
                            </div>

                            <div class="nav-footer">
                                <div class="nav-stats">
                                    <div class="stat-item">
                                        <i class="fas fa-user-check"></i>
                                        <span>Member since <?php echo date('M Y', strtotime($created_at)); ?></span>
                                    </div>
                                    <div class="stat-item">
                                        <i class="fas fa-shield-check"></i>
                                        <span>Account verified</span>
                                    </div>
                                </div>
                            </div>
                        </nav>
                    </aside>

                    <!-- Main Content -->
                    <div class="settings-main">
                        <!-- Notifications Section -->
                        <form class="settings-section-content active" id="notifications" data-section="notifications">
                            <div class="section-header">
                                <h2 class="section-title">
                                    <i class="fas fa-bell"></i>
                                    Notification Settings
                                </h2>
                                <p class="section-description">Control how and when you receive updates</p>
                            </div>

                            <div class="settings-options">
                                <div class="option-card">
                                    <div class="option-header">
                                        <div class="option-icon success">
                                            <i class="fas fa-envelope"></i>
                                        </div>
                                        <div class="option-info">
                                            <h3 class="option-title">Email Notifications</h3>
                                            <p class="option-description">Order updates, promotions, and account info</p>
                                        </div>
                                    </div>
                                    <label class="switch">
                                        <input type="checkbox" name="email_notifications"
                                            class="switch-input"
                                            <?php echo ($preferences['email_notifications'] ?? 1) ? 'checked' : ''; ?>>
                                        <span class="switch-slider"></span>
                                    </label>
                                </div>

                                <div class="option-card">
                                    <div class="option-header">
                                        <div class="option-icon primary">
                                            <i class="fas fa-sms"></i>
                                        </div>
                                        <div class="option-info">
                                            <h3 class="option-title">SMS Alerts</h3>
                                            <p class="option-description">Instant text messages for order status</p>
                                        </div>
                                    </div>
                                    <label class="switch">
                                        <input type="checkbox" name="sms_notifications"
                                            class="switch-input"
                                            <?php echo ($preferences['sms_notifications'] ?? 1) ? 'checked' : ''; ?>>
                                        <span class="switch-slider"></span>
                                    </label>
                                </div>

                                <div class="option-card">
                                    <div class="option-header">
                                        <div class="option-icon warning">
                                            <i class="fas fa-tag"></i>
                                        </div>
                                        <div class="option-info">
                                            <h3 class="option-title">Promotional Offers</h3>
                                            <p class="option-description">Special deals and discounts</p>
                                        </div>
                                    </div>
                                    <label class="switch">
                                        <input type="checkbox" name="marketing_emails"
                                            class="switch-input"
                                            <?php echo ($preferences['marketing_emails'] ?? 0) ? 'checked' : ''; ?>>
                                        <span class="switch-slider"></span>
                                    </label>
                                </div>
                            </div>
                        </form>

                        <!-- Privacy Section -->
                        <form class="settings-section-content" id="privacy" data-section="privacy">
                            <div class="section-header">
                                <h2 class="section-title">
                                    <i class="fas fa-shield-alt"></i>
                                    Privacy Settings
                                </h2>
                                <p class="section-description">Control your data and visibility preferences</p>
                            </div>

                            <div class="settings-options">
                                <div class="option-card">
                                    <div class="option-header">
                                        <div class="option-icon info">
                                            <i class="fas fa-user-shield"></i>
                                        </div>
                                        <div class="option-info">
                                            <h3 class="option-title">Profile Visibility</h3>
                                            <p class="option-description">Control who can see your profile</p>
                                        </div>
                                    </div>
                                    <div class="option-control">
                                        <select class="select-input" name="profile_visibility">
                                            <option value="private" <?php echo ($preferences['profile_visibility'] ?? 'private') === 'private' ? 'selected' : ''; ?>>Private - Only You</option>
                                            <option value="friends" <?php echo ($preferences['profile_visibility'] ?? 'private') === 'friends' ? 'selected' : ''; ?>>Friends Only</option>
                                            <option value="public" <?php echo ($preferences['profile_visibility'] ?? 'private') === 'public' ? 'selected' : ''; ?>>Public - Everyone</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="option-card">
                                    <div class="option-header">
                                        <div class="option-icon secondary">
                                            <i class="fas fa-history"></i>
                                        </div>
                                        <div class="option-info">
                                            <h3 class="option-title">Show Order History</h3>
                                            <p class="option-description">Allow others to see your orders</p>
                                        </div>
                                    </div>
                                    <label class="switch">
                                        <input type="checkbox" name="show_order_history"
                                            class="switch-input"
                                            <?php echo ($preferences['save_order_history'] ?? 1) ? 'checked' : ''; ?>>
                                        <span class="switch-slider"></span>
                                    </label>
                                </div>
                            </div>
                        </form>

                        <!-- Preferences Section -->
                        <form class="settings-section-content" id="preferences" data-section="preferences">
                            <div class="section-header">
                                <h2 class="section-title">
                                    <i class="fas fa-sliders-h"></i>
                                    Preferences
                                </h2>
                                <p class="section-description">Customize your experience</p>
                            </div>

                            <div class="settings-options">
                                <div class="option-card">
                                    <div class="option-header">
                                        <div class="option-icon primary">
                                            <i class="fas fa-map-marker-alt"></i>
                                        </div>
                                        <div class="option-info">
                                            <h3 class="option-title">Default Delivery Address</h3>
                                            <p class="option-description">Your preferred delivery location</p>
                                        </div>
                                    </div>
                                    <div class="option-control">
                                        <input type="text"
                                            class="text-input"
                                            name="default_delivery_address"
                                            value="<?php echo htmlspecialchars($user_address ?? ''); ?>"
                                            placeholder="Enter your full address">
                                    </div>
                                </div>

                                <div class="option-card">
                                    <div class="option-header">
                                        <div class="option-icon success">
                                            <i class="fas fa-language"></i>
                                        </div>
                                        <div class="option-info">
                                            <h3 class="option-title">Language</h3>
                                            <p class="option-description">Interface language</p>
                                        </div>
                                    </div>
                                    <div class="option-control">
                                        <select class="select-input" name="language">
                                            <option value="English" <?php echo ($preferences['language'] ?? 'English') === 'English' ? 'selected' : ''; ?>>English</option>
                                            <option value="Chichewa" <?php echo ($preferences['language'] ?? 'English') === 'Chichewa' ? 'selected' : ''; ?>>Chichewa</option>
                                            <option value="Portuguese" <?php echo ($preferences['language'] ?? 'English') === 'Portuguese' ? 'selected' : ''; ?>>Portuguese</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="option-card">
                                    <div class="option-header">
                                        <div class="option-icon warning">
                                            <i class="fas fa-credit-card"></i>
                                        </div>
                                        <div class="option-info">
                                            <h3 class="option-title">Preferred Payment Method</h3>
                                            <p class="option-description">Default payment option</p>
                                        </div>
                                    </div>
                                    <div class="option-control">
                                        <select class="select-input" name="preferred_payment_method">
                                            <option value="cash" <?php echo ($preferences['preferred_payment_method'] ?? 'cash') === 'cash' ? 'selected' : ''; ?>>Cash on Delivery</option>
                                            <option value="mobile_money" <?php echo ($preferences['preferred_payment_method'] ?? 'cash') === 'mobile_money' ? 'selected' : ''; ?>>Mobile Money</option>
                                            <option value="card" <?php echo ($preferences['preferred_payment_method'] ?? 'cash') === 'card' ? 'selected' : ''; ?>>Card Payment</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </form>

                        <!-- Security Section -->
                        <form class="settings-section-content" id="security" data-section="security">
                            <div class="section-header">
                                <h2 class="section-title">
                                    <i class="fas fa-key"></i>
                                    Security Settings
                                </h2>
                                <p class="section-description">Manage password and login security</p>
                            </div>

                            <div class="settings-options">
                                <div class="option-card password-change">
                                    <div class="option-header">
                                        <div class="option-icon danger">
                                            <i class="fas fa-key"></i>
                                        </div>
                                        <div class="option-info">
                                            <h3 class="option-title">Change Password</h3>
                                            <p class="option-description">Update your account password</p>
                                        </div>
                                    </div>

                                    <div class="password-form">
                                        <div class="form-group">
                                            <label class="form-label">
                                                <i class="fas fa-lock"></i>
                                                Current Password
                                            </label>
                                            <div class="input-wrapper">
                                                <input type="password"
                                                    name="current_password"
                                                    class="text-input"
                                                    placeholder="Enter current password">
                                                <button type="button" class="toggle-password">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label class="form-label">
                                                <i class="fas fa-lock"></i>
                                                New Password
                                            </label>
                                            <div class="input-wrapper">
                                                <input type="password"
                                                    name="new_password"
                                                    class="text-input"
                                                    placeholder="Enter new password">
                                                <button type="button" class="toggle-password">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </div>
                                            <div class="password-strength">
                                                <div class="strength-meter">
                                                    <div class="strength-bar"></div>
                                                </div>
                                                <span class="strength-text">Password strength</span>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label class="form-label">
                                                <i class="fas fa-lock"></i>
                                                Confirm New Password
                                            </label>
                                            <div class="input-wrapper">
                                                <input type="password"
                                                    name="confirm_password"
                                                    class="text-input"
                                                    placeholder="Confirm new password">
                                                <button type="button" class="toggle-password">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </div>
                                        </div>

                                        <div class="password-requirements">
                                            <p class="requirements-title">Password must contain:</p>
                                            <ul class="requirements-list">
                                                <li class="requirement" data-check="length">
                                                    <i class="fas fa-circle"></i>
                                                    At least 8 characters
                                                </li>
                                                <li class="requirement" data-check="uppercase">
                                                    <i class="fas fa-circle"></i>
                                                    One uppercase letter
                                                </li>
                                                <li class="requirement" data-check="lowercase">
                                                    <i class="fas fa-circle"></i>
                                                    One lowercase letter
                                                </li>
                                                <li class="requirement" data-check="number">
                                                    <i class="fas fa-circle"></i>
                                                    One number
                                                </li>
                                            </ul>
                                        </div>

                                        <button type="button" class="btn btn-primary btn-change-password">
                                            <i class="fas fa-key"></i>
                                            Change Password
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>

                        <!-- Danger Zone Section -->
                        <div class="settings-section-content danger-zone" id="danger" data-section="danger">
                            <div class="section-header">
                                <h2 class="section-title danger">
                                    <i class="fas fa-exclamation-triangle"></i>
                                    Danger Zone
                                </h2>
                                <p class="section-description">Critical account actions - proceed with caution</p>
                            </div>

                            <div class="danger-actions">
                                <!-- Export Data -->
                                <div class="danger-card">
                                    <div class="danger-content">
                                        <div class="danger-icon info">
                                            <i class="fas fa-download"></i>
                                        </div>
                                        <div class="danger-info">
                                            <h3 class="danger-title">Export Your Data</h3>
                                            <p class="danger-description">Download all your account data in a secure format</p>
                                        </div>
                                    </div>
                                    <button type="button" class="btn btn-secondary btn-export">
                                        <i class="fas fa-download"></i>
                                        Export Data
                                    </button>
                                </div>

                                <!-- Delete Account -->
                                <div class="danger-card delete-account">
                                    <div class="danger-content">
                                        <div class="danger-icon danger">
                                            <i class="fas fa-trash-alt"></i>
                                        </div>
                                        <div class="danger-info">
                                            <h3 class="danger-title">Delete Account</h3>
                                            <p class="danger-description">
                                                Permanently delete your account and all associated data.
                                                <strong class="danger-warning">This action cannot be undone.</strong>
                                            </p>
                                        </div>
                                    </div>
                                    <button type="button" class="btn btn-danger btn-delete-account">
                                        <i class="fas fa-trash-alt"></i>
                                        Delete Account
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Delete Account Modal -->
    <div class="modal-overlay" id="deleteAccountModal">
        <div class="modal-content">
            <div class="modal-header">
                <div class="modal-icon danger">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <h3 class="modal-title">Delete Your Account</h3>
                <button class="modal-close" id="closeDeleteModal">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="warning-message">
                    <i class="fas fa-exclamation-circle"></i>
                    <p>This action is permanent and cannot be undone. All your data will be deleted.</p>
                </div>

                <form id="deleteAccountForm">
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-lock"></i>
                            Confirm Password
                        </label>
                        <p class="form-help">Enter your password to confirm account deletion</p>
                        <div class="input-wrapper">
                            <input type="password"
                                name="password"
                                class="text-input"
                                placeholder="Enter your password"
                                required>
                            <button type="button" class="toggle-password">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="modal-actions">
                        <button type="button" class="btn btn-secondary btn-cancel">
                            Cancel
                        </button>
                        <button type="submit" class="btn btn-danger btn-confirm-delete">
                            <i class="fas fa-trash-alt"></i>
                            Delete Account
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Success Toast -->
    <div class="toast-container" id="toastContainer"></div>

    <div id="footer-container"></div>

    <!-- JavaScript Files -->
    <script src="../../public/assets/js/api.js"></script>
    <script src="../../public/assets/js/footer.js"></script>
    <script src="../../public/assets/js/private-customer-settings.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            loadComponent('../partials/header_customer.php', 'header-container');
            loadComponent('../partials/footer.php', 'footer-container');

            // Initialize settings page
            setTimeout(() => {
                initSettingsPage();

                // Hide loader
                document.querySelector('.page-loader').style.opacity = '0';
                setTimeout(() => {
                    document.querySelector('.page-loader').style.display = 'none';
                }, 300);
            }, 500);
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