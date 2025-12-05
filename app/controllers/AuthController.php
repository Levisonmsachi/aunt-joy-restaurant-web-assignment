<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/User.php';

class AuthController {
    private $db;
    private $user;

    public function __construct() {
        $database = new Database();
        $this->db = $database->connect();
        $this->user = new User($this->db);
    }

    public function login($email, $password) {
        if (empty($email) || empty($password)) {
            return [
                'success' => false,
                'message' => 'Email and password are required',
                'code' => 400
            ];
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return [
                'success' => false,
                'message' => 'Invalid email format',
                'code' => 400
            ];
        }

        $result = $this->user->login($email, $password);

        if ($result['success']) {
            $_SESSION['user_id'] = $result['user']['id'];
            $_SESSION['user'] = $result['user'];
            $_SESSION['authenticated'] = true;

            $redirect_map = [
                'customer' => '/aunt-joy-restaurant/views/customer/dashboard.php',
                'admin' => '/aunt-joy-restaurant/views/admin/dashboard.php',
                'sales' => '/aunt-joy-restaurant/views/sales/dashboard.php',
                'manager' => '/aunt-joy-restaurant/views/manager/dashboard.php'
            ];

            $redirect_to = $redirect_map[$result['user']['role']] ?? '/aunt-joy-restaurant/views/customer/dashboard.php';

            return [
                'success' => true,
                'message' => 'Login successful',
                'user' => $result['user'],
                'token' => bin2hex(random_bytes(32)),
                'redirect_to' => $redirect_to,
                'code' => 200
            ];
        }

        return [
            'success' => false,
            'message' => $result['message'] ?? 'Login failed',
            'code' => 401
        ];
    }

    public function register($full_name, $email, $phone, $password, $confirm_password, $agree_terms) {
        $errors = [];

        if (empty($full_name) || empty($email) || empty($phone) || empty($password)) {
            return ['success' => false, 'message' => 'All fields are required', 'code' => 400];
        }

        if (strlen($full_name) < 3) {
            $errors[] = 'Full name must be at least 3 characters';
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Invalid email format';
        }

        if (strlen($phone) < 10 || !preg_match('/^[\d\s\-\+\(\)]+$/', $phone)) {
            $errors[] = 'Invalid phone number';
        }

        if (strlen($password) < 6) {
            $errors[] = 'Password must be at least 6 characters';
        }

        if ($password !== $confirm_password) {
            $errors[] = 'Passwords do not match';
        }

        if ($agree_terms !== true) {
            $errors[] = 'You must agree to the terms and conditions';
        }

        if (!empty($errors)) {
            return [
                'success' => false,
                'message' => implode(', ', $errors),
                'code' => 400
            ];
        }

        if ($this->user->emailExists($email)) {
            return [
                'success' => false,
                'message' => 'Email already exists',
                'code' => 409
            ];
        }

        $this->user->full_name = $full_name;
        $this->user->email = $email;
        $this->user->phone = $phone;
        $this->user->password = $password;

        $result = $this->user->register();

        if ($result['success']) {
            $user_data = $this->user->getUserById($result['id']);

            $_SESSION['user_id'] = $result['id'];
            $_SESSION['user'] = $user_data;
            $_SESSION['authenticated'] = true;

            return [
                'success' => true,
                'message' => 'Registration successful',
                'user' => $user_data,
                'token' => bin2hex(random_bytes(32)),
                'redirect_to' => '/aunt-joy-restaurant/views/customer/dashboard.php',
                'code' => 201
            ];
        }

        return [
            'success' => false,
            'message' => $result['message'] ?? 'Registration failed',
            'code' => 500
        ];
    }

    public function logout() {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        setcookie('user_email', '', time() - 42000, '/');
        session_destroy();
        
        return [
            'success' => true,
            'message' => 'Logged out successfully',
            'code' => 200
        ];
    }

    public function checkSession() {
        if (isset($_SESSION['user_id']) && isset($_SESSION['user'])) {
            return [
                'success' => true,
                'user' => $_SESSION['user'],
                'code' => 200
            ];
        }

        return [
            'success' => false,
            'message' => 'Not authenticated',
            'code' => 401
        ];
    }
}
?>
