<?php

if (!function_exists('formatPrice')) {
    function formatPrice($price) {
        return number_format($price, 2);
    }
}

if (!function_exists('formatCurrency')) {
    function formatCurrency($amount, $currency = 'MK') {
        return $currency . number_format($amount, 2);
    }
}

if (!function_exists('formatDate')) {
    function formatDate($date, $format = 'Y-m-d H:i:s') {
        if (is_string($date)) {
            $date = strtotime($date);
        }
        return date($format, $date);
    }
}

if (!function_exists('formatDateTime')) {
    function formatDateTime($date) {
        if (is_string($date)) {
            $date = strtotime($date);
        }
        return date('F d, Y H:i', $date);
    }
}

if (!function_exists('timeAgo')) {
    function timeAgo($timestamp) {
        if (is_string($timestamp)) {
            $timestamp = strtotime($timestamp);
        }
        
        $time_elapsed = time() - $timestamp;
        
        if ($time_elapsed < 60) {
            return 'just now';
        } elseif ($time_elapsed < 3600) {
            $minutes = floor($time_elapsed / 60);
            return $minutes . ' minute' . ($minutes > 1 ? 's' : '') . ' ago';
        } elseif ($time_elapsed < 86400) {
            $hours = floor($time_elapsed / 3600);
            return $hours . ' hour' . ($hours > 1 ? 's' : '') . ' ago';
        } elseif ($time_elapsed < 604800) {
            $days = floor($time_elapsed / 86400);
            return $days . ' day' . ($days > 1 ? 's' : '') . ' ago';
        } else {
            return date('F d, Y', $timestamp);
        }
    }
}

if (!function_exists('generateOrderNumber')) {
    function generateOrderNumber() {
        return 'ORD-' . date('Ymd') . '-' . strtoupper(substr(uniqid(mt_rand(), true), -6));
    }
}

if (!function_exists('calculateDeliveryFee')) {
    function calculateDeliveryFee($subtotal, $threshold = 2000, $fee = 2000) {
        return $subtotal >= $threshold ? 0 : $fee;
    }
}

if (!function_exists('calculateTax')) {
    function calculateTax($amount, $tax_rate = 0.1) {
        return $amount * $tax_rate;
    }
}

if (!function_exists('calculateOrderTotal')) {
    function calculateOrderTotal($subtotal, $delivery_fee = 0, $tax = 0) {
        return $subtotal + $delivery_fee + $tax;
    }
}

if (!function_exists('getOrderStatusColor')) {
    function getOrderStatusColor($status) {
        $colors = [
            'pending' => '#FFA500',
            'confirmed' => '#4169E1',
            'processing' => '#FF6347',
            'preparing' => '#FF8C00',
            'out_for_delivery' => '#32CD32',
            'delivered' => '#228B22',
            'cancelled' => '#DC143C'
        ];
        
        return $colors[$status] ?? '#808080';
    }
}

if (!function_exists('getOrderStatusBadge')) {
    function getOrderStatusBadge($status) {
        $badges = [
            'pending' => '<span class="badge badge-warning">Pending</span>',
            'confirmed' => '<span class="badge badge-info">Confirmed</span>',
            'processing' => '<span class="badge badge-primary">Processing</span>',
            'preparing' => '<span class="badge badge-warning">Preparing</span>',
            'out_for_delivery' => '<span class="badge badge-success">Out for Delivery</span>',
            'delivered' => '<span class="badge badge-success">Delivered</span>',
            'cancelled' => '<span class="badge badge-danger">Cancelled</span>'
        ];
        
        return $badges[$status] ?? '<span class="badge badge-secondary">Unknown</span>';
    }
}

if (!function_exists('truncateText')) {
    function truncateText($text, $limit = 50, $suffix = '...') {
        if (strlen($text) > $limit) {
            return substr($text, 0, $limit) . $suffix;
        }
        return $text;
    }
}

if (!function_exists('generateRandomCode')) {
    function generateRandomCode($length = 8) {
        return strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, $length));
    }
}

if (!function_exists('redirect')) {
    function redirect($url) {
        header('Location: ' . $url);
        exit;
    }
}

if (!function_exists('redirectWithMessage')) {
    function redirectWithMessage($url, $message, $type = 'success') {
        $_SESSION['message'] = $message;
        $_SESSION['message_type'] = $type;
        redirect($url);
    }
}

if (!function_exists('getFlashMessage')) {
    function getFlashMessage() {
        $message = $_SESSION['message'] ?? null;
        $type = $_SESSION['message_type'] ?? 'info';
        
        if ($message) {
            unset($_SESSION['message']);
            unset($_SESSION['message_type']);
            return ['message' => $message, 'type' => $type];
        }
        
        return null;
    }
}

if (!function_exists('isProduction')) {
    function isProduction() {
        return $_ENV['APP_ENV'] === 'production' || defined('APP_ENV') && APP_ENV === 'production';
    }
}

if (!function_exists('isLocalhost')) {
    function isLocalhost() {
        return in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1']) || $_SERVER['HTTP_HOST'] === 'localhost';
    }
}

if (!function_exists('getCurrentPage')) {
    function getCurrentPage() {
        $uri = trim($_SERVER['REQUEST_URI'], '/');
        return $uri;
    }
}

if (!function_exists('isActivePage')) {
    function isActivePage($page) {
        return strpos(getCurrentPage(), $page) !== false;
    }
}

if (!function_exists('roundPrice')) {
    function roundPrice($price) {
        return round($price, 2);
    }
}

?>
