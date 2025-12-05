<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

session_start();

require_once '../../app/config/database.php';
require_once '../../app/models/User.php';

try {
    $input = json_decode(file_get_contents('php://input'), true);

    $required_fields = ['full_name', 'email', 'phone', 'password', 'confirm_password', 'agree_terms'];
    
    foreach ($required_fields as $field) {
        if (!isset($input[$field]) || empty($input[$field])) {
            http_response_code(400);
            die(json_encode([
                'success' => false,
                'message' => ucfirst(str_replace('_', ' ', $field)) . ' is required'
            ]));
        }
    }

    $full_name = trim($input['full_name']);
    $email = trim($input['email']);
    $phone = trim($input['phone']);
    $password = $input['password'];
    $confirm_password = $input['confirm_password'];
    $agree_terms = $input['agree_terms'];

    if (strlen($full_name) < 3) {
        http_response_code(400);
        die(json_encode([
            'success' => false,
            'message' => 'Full name must be at least 3 characters'
        ]));
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        die(json_encode([
            'success' => false,
            'message' => 'Invalid email format'
        ]));
    }

    if (strlen($phone) < 10 || !preg_match('/^[\d\s\-\+\(\)]+$/', $phone)) {
        http_response_code(400);
        die(json_encode([
            'success' => false,
            'message' => 'Invalid phone number'
        ]));
    }

    if (strlen($password) < 6) {
        http_response_code(400);
        die(json_encode([
            'success' => false,
            'message' => 'Password must be at least 6 characters'
        ]));
    }

    if ($password !== $confirm_password) {
        http_response_code(400);
        die(json_encode([
            'success' => false,
            'message' => 'Passwords do not match'
        ]));
    }

    if ($agree_terms !== true) {
        http_response_code(400);
        die(json_encode([
            'success' => false,
            'message' => 'You must agree to the terms and conditions'
        ]));
    }

    try {
        $database = new Database();
        $db = $database->connect();
        $user = new User($db);
    } catch (PDOException $e) {
        error_log('Database Connection Error: ' . $e->getMessage());
        http_response_code(500);
        die(json_encode([
            'success' => false,
            'message' => 'Database connection failed'
        ]));
    }

    if ($user->emailExists($email)) {
        http_response_code(409);
        die(json_encode([
            'success' => false,
            'message' => 'Email already exists'
        ]));
    }

    $user->full_name = $full_name;
    $user->email = $email;
    $user->phone = $phone;
    $user->password = $password;

    $result = $user->register();

    if ($result['success']) {
        $user_data = $user->getUserById($result['id']);

        $_SESSION['user_id'] = $result['id'];
        $_SESSION['user'] = $user_data;
        $_SESSION['authenticated'] = true;

        if (isset($input['agree_marketing']) && $input['agree_marketing'] === true) {
            setcookie('user_email', $email, time() + (30 * 24 * 60 * 60), '/');
        }

        $redirect_to = '../customer/dashboard.php';

        http_response_code(201);
        echo json_encode([
            'success' => true,
            'message' => 'Registration successful',
            'user' => $user_data,
            'token' => bin2hex(random_bytes(32)),
            'redirect_to' => $redirect_to
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => $result['message'] ?? 'Registration failed'
        ]);
    }

} catch (Exception $e) {
    error_log('Registration Error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'An error occurred during registration'
    ]);
}
?>
