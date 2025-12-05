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

    if (!isset($input['email']) || !isset($input['password'])) {
        http_response_code(400);
        die(json_encode([
            'success' => false,
            'message' => 'Email and password are required'
        ]));
    }

    $email = trim($input['email']);
    $password = $input['password'];

    if (empty($email) || empty($password)) {
        http_response_code(400);
        die(json_encode([
            'success' => false,
            'message' => 'Email and password cannot be empty'
        ]));
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        die(json_encode([
            'success' => false,
            'message' => 'Invalid email format'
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

    $result = $user->login($email, $password);

    if ($result['success']) {
        $_SESSION['user_id'] = $result['user']['id'];
        $_SESSION['user'] = $result['user'];
        $_SESSION['authenticated'] = true;

        if (isset($input['remember_me']) && $input['remember_me'] === true) {
            setcookie('user_email', $email, time() + (30 * 24 * 60 * 60), '/');
        }

        $redirect_map = [
            'customer' => '../customer/dashboard.php',
            'admin' => '../admin/dashboard.php',
            'sales' => '../sales/dashboard.php',
            'manager' => '../manager/dashboard.php'
        ];

        $redirect_to = isset($redirect_map[$result['user']['role']]) 
            ? $redirect_map[$result['user']['role']] 
            : '../customer/dashboard.php';

        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'Login successful',
            'user' => $result['user'],
            'token' => bin2hex(random_bytes(32)),
            'redirect_to' => $redirect_to,
            'remember_me' => isset($input['remember_me']) ? $input['remember_me'] : false
        ]);
    } else {
        http_response_code(401);
        echo json_encode([
            'success' => false,
            'message' => $result['message'] ?? 'Login failed'
        ]);
    }

} catch (Exception $e) {
    error_log('Login Error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'An error occurred during login'
    ]);
}
?>
