<?php
session_start();
require_once '../../app/helpers/auth.php';

requireRole('customer');

require_once '../../app/config/database.php';

$user_id = $_SESSION['user_id'];
$error = '';
$success = '';
$recent_orders = [];
$profile_updated_recently = false;

function getInitials($name) {
    return strtoupper(substr(preg_replace('/[^a-zA-Z]/', '', $name), 0, 2));
}

function getTimeAgo($date) {
    $timestamp = strtotime($date);
    $now = time();
    $diff = $now - $timestamp;
    
    if ($diff < 60) return 'Just now';
    if ($diff < 3600) return floor($diff / 60) . ' minutes ago';
    if ($diff < 86400) return floor($diff / 3600) . ' hours ago';
    if ($diff < 604800) return floor($diff / 86400) . ' days ago';
    return date('M d, Y', $timestamp);
}

$database = new Database();
$conn = $database->connect();

try {
    $stmt = $conn->prepare("SELECT full_name, email, phone, address, created_at FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        header('Location: ../auth/login.php');
        exit;
    }

    $user_name = $user['full_name'];
    $user_email = $user['email'];
    $user_phone = $user['phone'] ?? '';
    $user_address = $user['address'] ?? '';
    $member_since = date('F Y', strtotime($user['created_at']));

    $_SESSION['user_name'] = $user_name;
    $_SESSION['user_email'] = $user_email;
    $_SESSION['user_phone'] = $user_phone;
    
    $stmt = $conn->prepare("SELECT id, created_at, status, total_amount FROM orders WHERE user_id = ? ORDER BY created_at DESC LIMIT 3");
    $stmt->execute([$user_id]);
    $recent_orders = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log('Profile Fetch Error: ' . $e->getMessage());
    $error = "Unable to fetch user data. Please try again.";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);

    if (empty($name)) {
        $error = "Full name is required";
    } elseif (strlen($name) < 3) {
        $error = "Full name must be at least 3 characters long";
    } elseif (!empty($phone) && !preg_match('/^[\d\s\-\+\(\)]{10,20}$/', $phone)) {
        $error = "Please enter a valid phone number";
    } else {
        try {
            $stmt = $conn->prepare("UPDATE users SET full_name = ?, phone = ?, address = ?, updated_at = NOW() WHERE id = ?");
            $stmt->execute([$name, $phone, $address, $user_id]);

            $_SESSION['user_name'] = $name;
            $_SESSION['user_phone'] = $phone;
            $profile_updated_recently = true;

            $success = "Profile updated successfully!";

            $stmt = $conn->prepare("SELECT full_name, email, phone, address FROM users WHERE id = ?");
            $stmt->execute([$user_id]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            $user_name = $user['full_name'];
            $user_phone = $user['phone'] ?? '';
            $user_address = $user['address'] ?? '';
        } catch (PDOException $e) {
            error_log('Profile Update Error: ' . $e->getMessage());
            $error = "Failed to update profile. Please try again.";
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $current_password = trim($_POST['current_password']);
    $new_password = trim($_POST['new_password']);
    $confirm_password = trim($_POST['confirm_password']);

    if (empty($current_password)) {
        $error = "Current password is required";
    } elseif (empty($new_password)) {
        $error = "New password is required";
    } elseif (empty($confirm_password)) {
        $error = "Password confirmation is required";
    } elseif ($new_password !== $confirm_password) {
        $error = "New passwords do not match";
    } elseif (strlen($new_password) < 8) {
        $error = "Password must be at least 8 characters long";
    } elseif ($current_password === $new_password) {
        $error = "New password must be different from current password";
    } else {
        try {
            $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
            $stmt->execute([$user_id]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            $db_password = $result ? $result['password'] : null;

            if (!$db_password || !password_verify($current_password, $db_password)) {
                $error = "Current password is incorrect";
            } else {
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("UPDATE users SET password = ?, updated_at = NOW() WHERE id = ?");
                $stmt->execute([$hashed_password, $user_id]);

                $success = "Password changed successfully!";
            }
        } catch (PDOException $e) {
            error_log('Password Change Error: ' . $e->getMessage());
            $error = "Failed to change password. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Aunt Joy's Kitchen</title>
    <link rel="stylesheet" href="../../public/assets/css/public-style.css">
    <link rel="stylesheet" href="../../public/assets/css/private-customer-header.css">
    <link rel="stylesheet" href="../../public/assets/css/private-customer-profile.css">
    <link rel="stylesheet" href="../../public/assets/css/responsive.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>
    <div id="header-container"></div>

    <main class="profile-page">
        <?php if ($success): ?>
            <div class="alert-container">
                <div class="alert alert-success" role="alert">
                    <i class="fas fa-check-circle"></i>
                    <?php echo htmlspecialchars($success); ?>
                    <button class="alert-close">&times;</button>
                </div>
            </div>
        <?php elseif ($error): ?>
            <div class="alert-container">
                <div class="alert alert-error" role="alert">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo htmlspecialchars($error); ?>
                    <button class="alert-close">&times;</button>
                </div>
            </div>
        <?php endif; ?>

        <section class="profile-hero">
            <div class="container">
                <div class="hero-content">
                    <h1 class="hero-title">My Profile</h1>
                    <p class="hero-subtitle">Manage your account information and preferences</p>
                </div>
            </div>
        </section>

        <section class="profile-content">
            <div class="container">
                <div class="profile-grid">
                    <div class="profile-main">
                        <div class="profile-card card-elevated">
                            <div class="card-header">
                                <h2><i class="fas fa-user-circle"></i> Personal Information</h2>
                                <p class="card-subtitle">Update your personal details</p>
                            </div>

                            <form method="POST" action="" class="profile-form" id="profileForm">
                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="name" class="form-label">
                                            <i class="fas fa-user"></i> Full Name
                                        </label>
                                        <div class="input-with-icon">
                                            <input type="text"
                                                id="name"
                                                name="name"
                                                value="<?php echo htmlspecialchars($user_name); ?>"
                                                class="form-input"
                                                required>
                                            <i class="input-icon fas fa-edit"></i>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label for="email" class="form-label">
                                            <i class="fas fa-envelope"></i> Email Address
                                        </label>
                                        <div class="input-with-icon">
                                            <input type="email"
                                                id="email"
                                                value="<?php echo htmlspecialchars($user_email); ?>"
                                                class="form-input"
                                                disabled>
                                            <i class="input-icon fas fa-lock"></i>
                                        </div>
                                        <small class="form-hint">Email cannot be changed</small>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="phone" class="form-label">
                                            <i class="fas fa-phone"></i> Phone Number
                                        </label>
                                        <div class="input-with-icon">
                                            <input type="tel"
                                                id="phone"
                                                name="phone"
                                                value="<?php echo htmlspecialchars($user_phone); ?>"
                                                class="form-input">
                                            <i class="input-icon fas fa-mobile-alt"></i>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label for="address" class="form-label">
                                            <i class="fas fa-home"></i> Delivery Address
                                        </label>
                                        <div class="input-with-icon">
                                            <textarea id="address"
                                                name="address"
                                                class="form-textarea"
                                                rows="3"><?php echo htmlspecialchars($user_address); ?></textarea>
                                            <i class="input-icon fas fa-map-marker-alt"></i>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-actions">
                                    <button type="submit"
                                        name="update_profile"
                                        class="profile-btn profile-btn-primary">
                                        <i class="fas fa-save"></i> Save Changes
                                    </button>
                                    <button type="button"
                                        class="profile-btn profile-btn-secondary"
                                        onclick="resetProfileForm()">
                                        <i class="fas fa-undo"></i> Reset
                                    </button>
                                </div>
                            </form>
                        </div>

                        <div class="profile-card card-elevated">
                            <div class="card-header">
                                <h2><i class="fas fa-lock"></i> Security & Password</h2>
                                <p class="card-subtitle">Change your password</p>
                            </div>

                            <form method="POST" action="" class="profile-form" id="passwordForm">
                                <div class="form-group">
                                    <label for="current_password" class="form-label">
                                        <i class="fas fa-key"></i> Current Password
                                    </label>
                                    <div class="input-with-icon">
                                        <input type="password"
                                            id="current_password"
                                            name="current_password"
                                            class="form-input profile-password-input"
                                            data-password-toggle="current_password"
                                            required>
                                        <i class="input-icon fas fa-eye profile-password-toggle" data-target="current_password"></i>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="new_password" class="form-label">
                                            <i class="fas fa-lock"></i> New Password
                                        </label>
                                        <div class="input-with-icon">
                                            <input type="password"
                                                id="new_password"
                                                name="new_password"
                                                class="form-input profile-password-input"
                                                data-password-toggle="new_password"
                                                required>
                                            <i class="input-icon fas fa-eye profile-password-toggle" data-target="new_password"></i>
                                        </div>
                                        <small class="form-hint">At least 8 characters</small>
                                    </div>

                                    <div class="form-group">
                                        <label for="confirm_password" class="form-label">
                                            <i class="fas fa-check-circle"></i> Confirm Password
                                        </label>
                                        <div class="input-with-icon">
                                            <input type="password"
                                                id="confirm_password"
                                                name="confirm_password"
                                                class="form-input profile-password-input"
                                                data-password-toggle="confirm_password"
                                                required>
                                            <i class="input-icon fas fa-eye profile-password-toggle" data-target="confirm_password"></i>
                                        </div>
                                    </div>
                                </div>

                                <div class="password-strength">
                                    <div class="strength-bar">
                                        <div class="strength-fill" id="passwordStrength"></div>
                                    </div>
                                    <div class="strength-text" id="passwordStrengthText">Password strength</div>
                                </div>

                                <div class="form-actions">
                                    <button type="submit"
                                        name="change_password"
                                        class="profile-btn profile-btn-primary">
                                        <i class="fas fa-key"></i> Change Password
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <aside class="profile-sidebar">
                        <div class="summary-card card-elevated">
                            <div class="user-avatar">
                                <div class="avatar-circle">
                                    <span class="avatar-initials"><?php echo getInitials($user_name); ?></span>
                                </div>
                                <div class="user-info">
                                    <h3><?php echo htmlspecialchars($user_name); ?></h3>
                                    <p class="user-email"><?php echo htmlspecialchars($user_email); ?></p>
                                </div>
                            </div>

                            <div class="user-stats">
                                <div class="stat-item">
                                    <i class="fas fa-user-clock"></i>
                                    <div class="stat-content">
                                        <div class="stat-label">Member Since</div>
                                        <div class="stat-value"><?php echo $member_since; ?></div>
                                    </div>
                                </div>
                                <div class="stat-item">
                                    <i class="fas fa-badge-check"></i>
                                    <div class="stat-content">
                                        <div class="stat-label">Account Status</div>
                                        <div class="stat-value status-active">Verified</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="actions-card card-elevated">
                            <h3><i class="fas fa-bolt"></i> Quick Actions</h3>
                            <div class="actions-list">
                                <a href="order-history.php" class="action-item">
                                    <div class="action-icon">
                                        <i class="fas fa-history"></i>
                                    </div>
                                    <div class="action-content">
                                        <div class="action-title">Order History</div>
                                        <div class="action-desc">View past orders</div>
                                    </div>
                                    <i class="fas fa-chevron-right action-arrow"></i>
                                </a>

                                <a href="settings.php" class="action-item">
                                    <div class="action-icon">
                                        <i class="fas fa-cog"></i>
                                    </div>
                                    <div class="action-content">
                                        <div class="action-title">Settings</div>
                                        <div class="action-desc">Preferences & notifications</div>
                                    </div>
                                    <i class="fas fa-chevron-right action-arrow"></i>
                                </a>

                                <a href="../../api/auth/logout.php" class="action-item logout-action">
                                    <div class="action-icon">
                                        <i class="fas fa-sign-out-alt"></i>
                                    </div>
                                    <div class="action-content">
                                        <div class="action-title">Logout</div>
                                        <div class="action-desc">Sign out of your account</div>
                                    </div>
                                    <i class="fas fa-chevron-right action-arrow"></i>
                                </a>
                            </div>
                        </div>

                        <div class="notifications-card card-elevated">
                            <h3><i class="fas fa-bell"></i> Recent Activity</h3>
                            <div class="notifications-list">
                                <?php if ($profile_updated_recently): ?>
                                    <div class="notification-item">
                                        <div class="notification-icon success">
                                            <i class="fas fa-check"></i>
                                        </div>
                                        <div class="notification-content">
                                            <div class="notification-title">Profile Updated</div>
                                            <div class="notification-time">Just now</div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if (count($recent_orders) > 0): ?>
                                    <?php foreach ($recent_orders as $order): ?>
                                        <div class="notification-item">
                                            <div class="notification-icon <?php echo $order['status'] === 'delivered' ? 'success' : ($order['status'] === 'pending' ? 'warning' : 'info'); ?>">
                                                <i class="fas fa-<?php echo $order['status'] === 'delivered' ? 'check-circle' : ($order['status'] === 'pending' ? 'clock' : 'box'); ?>"></i>
                                            </div>
                                            <div class="notification-content">
                                                <div class="notification-title">Order #<?php echo htmlspecialchars($order['id']); ?> - <?php echo ucfirst($order['status']); ?></div>
                                                <div class="notification-time"><?php echo getTimeAgo($order['created_at']); ?></div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div class="notification-item no-orders">
                                        <div class="notification-icon info">
                                            <i class="fas fa-shopping-bag"></i>
                                        </div>
                                        <div class="notification-content">
                                            <div class="notification-title">No Orders Yet</div>
                                            <div class="notification-time">Start ordering to see activity here</div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </aside>
                </div>
            </div>
        </section>
    </main>

    <div id="footer-container"></div>

    <script src="../../public/assets/js/api.js"></script>
    <script src="../../public/assets/js/footer.js"></script>
    <script src="../../public/assets/js/private-customer-profile.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            loadComponent('../partials/header_customer.php', 'header-container');
            loadComponent('../partials/footer.php', 'footer-container');

            if (typeof initProfilePage === 'function') {
                initProfilePage();
            }
            
            initPasswordToggles();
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

        function resetProfileForm() {
            document.getElementById('profileForm').reset();
        }

        function initPasswordToggles() {
            const toggleButtons = document.querySelectorAll('.profile-password-toggle');
            
            toggleButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const targetId = this.getAttribute('data-target');
                    const inputField = document.getElementById(targetId);
                    
                    if (!inputField) return;
                    
                    const isPassword = inputField.getAttribute('type') === 'password';
                    inputField.setAttribute('type', isPassword ? 'text' : 'password');
                    
                    this.classList.toggle('fa-eye');
                    this.classList.toggle('fa-eye-slash');
                    this.style.cursor = 'pointer';
                    this.style.color = isPassword ? 'var(--primary-500)' : 'var(--neutral-500)';
                });
            });
        }
    </script>
</body>

</html>
