<?php

if (!function_exists('startSessionSafely')) {
    function startSessionSafely() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }
}

if (!function_exists('guestOnly')) {
    function guestOnly() {
        startSessionSafely();
        if (!empty($_SESSION['user_id'])) {
            $role = $_SESSION['user']['role'] ?? 'customer';
            $paths = [
                'admin' => '/aunt-joy-restaurant/views/admin/dashboard.php',
                'manager' => '/aunt-joy-restaurant/views/manager/dashboard.php',
                'sales' => '/aunt-joy-restaurant/views/sales/dashboard.php',
                'customer' => '/aunt-joy-restaurant/views/customer/dashboard.php'
            ];
            $path = $paths[$role] ?? '/aunt-joy-restaurant/views/customer/dashboard.php';
            header('Location: ' . $path, true, 302);
            exit;
        }
    }
}

if (!function_exists('customerOnly')) {
    function customerOnly() {
        startSessionSafely();
        if (empty($_SESSION['user_id'])) {
            header('Location: /aunt-joy-restaurant/views/auth/login.php', true, 302);
            exit;
        }
    }
}

if (!function_exists('isLoggedIn')) {
    function isLoggedIn() {
        startSessionSafely();
        return !empty($_SESSION['user_id']);
    }
}

if (!function_exists('logout')) {
    function logout() {
        startSessionSafely();
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        setcookie('user_email', '', time() - 42000, '/');
        setcookie('PHPSESSID', '', time() - 42000, '/');
        session_destroy();
    }
}

if (!function_exists('getCurrentUserId')) {
    function getCurrentUserId() {
        startSessionSafely();
        return $_SESSION['user_id'] ?? null;
    }
}

if (!function_exists('getSessionData')) {
    function getSessionData($key, $default = null) {
        startSessionSafely();
        return $_SESSION[$key] ?? $default;
    }
}

if (!function_exists('getUserRole')) {
    function getUserRole() {
        startSessionSafely();
        return $_SESSION['user']['role'] ?? null;
    }
}

if (!function_exists('getRoleDashboardPath')) {
    function getRoleDashboardPath($role = null) {
        if (!$role) {
            $role = getUserRole();
        }
        
        $paths = [
            'admin' => '/aunt-joy-restaurant/views/admin/dashboard.php',
            'manager' => '/aunt-joy-restaurant/views/manager/dashboard.php',
            'sales' => '/aunt-joy-restaurant/views/sales/dashboard.php',
            'customer' => '/aunt-joy-restaurant/views/customer/dashboard.php'
        ];
        
        return $paths[$role] ?? '/aunt-joy-restaurant/views/customer/dashboard.php';
    }
}

if (!function_exists('requireRole')) {
    function requireRole($required_role) {
        startSessionSafely();
        
        if (empty($_SESSION['user_id'])) {
            header('Location: /aunt-joy-restaurant/views/auth/login.php', true, 302);
            exit;
        }
        
        $current_role = getUserRole();
        
        if ($current_role !== $required_role) {
            header('Location: ' . getRoleDashboardPath($current_role), true, 302);
            exit;
        }
    }
}

?>
