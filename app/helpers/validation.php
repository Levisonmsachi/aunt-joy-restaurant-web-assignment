<?php

if (!function_exists('validateEmail')) {
    function validateEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
}

if (!function_exists('validatePhone')) {
    function validatePhone($phone) {
        return strlen($phone) >= 10 && preg_match('/^[\d\s\-\+\(\)]+$/', $phone);
    }
}

if (!function_exists('validatePassword')) {
    function validatePassword($password, $min_length = 6) {
        return strlen($password) >= $min_length;
    }
}

if (!function_exists('validateName')) {
    function validateName($name, $min_length = 3) {
        return strlen(trim($name)) >= $min_length;
    }
}

if (!function_exists('validatePrice')) {
    function validatePrice($price) {
        $price = floatval($price);
        return $price > 0;
    }
}

if (!function_exists('validateQuantity')) {
    function validateQuantity($quantity) {
        $quantity = intval($quantity);
        return $quantity > 0;
    }
}

if (!function_exists('validateURL')) {
    function validateURL($url) {
        return filter_var($url, FILTER_VALIDATE_URL) !== false;
    }
}

if (!function_exists('validateDeliveryAddress')) {
    function validateDeliveryAddress($address) {
        return !empty(trim($address)) && strlen(trim($address)) >= 5;
    }
}

if (!function_exists('sanitizeString')) {
    function sanitizeString($string) {
        return htmlspecialchars(trim($string), ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('sanitizeEmail')) {
    function sanitizeEmail($email) {
        return filter_var(strtolower(trim($email)), FILTER_SANITIZE_EMAIL);
    }
}

if (!function_exists('validateFormData')) {
    function validateFormData($data, $required_fields = []) {
        $errors = [];
        
        foreach ($required_fields as $field) {
            if (!isset($data[$field]) || empty(trim($data[$field]))) {
                $errors[] = ucfirst(str_replace('_', ' ', $field)) . ' is required';
            }
        }
        
        return $errors;
    }
}

if (!function_exists('validatePasswordMatch')) {
    function validatePasswordMatch($password, $confirm_password) {
        return $password === $confirm_password;
    }
}

if (!function_exists('validateInteger')) {
    function validateInteger($value) {
        return is_numeric($value) && intval($value) == $value && intval($value) > 0;
    }
}

if (!function_exists('validateFloat')) {
    function validateFloat($value) {
        return is_numeric($value) && floatval($value) > 0;
    }
}

if (!function_exists('validatePaymentMethod')) {
    function validatePaymentMethod($method) {
        $valid_methods = ['cash', 'mobile_money', 'card'];
        return in_array($method, $valid_methods);
    }
}

if (!function_exists('validateOrderStatus')) {
    function validateOrderStatus($status) {
        $valid_statuses = ['pending', 'confirmed', 'processing', 'preparing', 'out_for_delivery', 'delivered', 'cancelled'];
        return in_array($status, $valid_statuses);
    }
}

if (!function_exists('validateUserRole')) {
    function validateUserRole($role) {
        $valid_roles = ['customer', 'admin', 'sales', 'manager'];
        return in_array($role, $valid_roles);
    }
}

if (!function_exists('validateImageFile')) {
    function validateImageFile($file, $max_size = 5242880) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        
        if (!isset($file['type']) || !isset($file['size'])) {
            return false;
        }
        
        if (!in_array($file['type'], $allowed_types)) {
            return false;
        }
        
        if ($file['size'] > $max_size) {
            return false;
        }
        
        return true;
    }
}

?>
