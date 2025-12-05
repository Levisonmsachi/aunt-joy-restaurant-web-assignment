<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: Content-Type');

session_start();

require_once '../../app/config/database.php';

try {
    if (!isset($_SESSION['user_id'])) {
        http_response_code(401);
        echo json_encode([
            'success' => false,
            'message' => 'Unauthorized'
        ]);
        exit;
    }

    $database = new Database();
    $db = $database->connect();

    $user_id = $_SESSION['user_id'];

    $query = "SELECT 
                o.id, 
                o.created_at, 
                o.status, 
                o.total_amount,
                COUNT(oi.id) as items_count
              FROM orders o
              LEFT JOIN order_items oi ON o.id = oi.order_id
              WHERE o.user_id = :user_id
              GROUP BY o.id
              ORDER BY o.created_at DESC
              LIMIT 5";

    $stmt = $db->prepare($query);
    $stmt->execute([':user_id' => $user_id]);
    $orders = $stmt->fetchAll();

    http_response_code(200);
    echo json_encode([
        'success' => true,
        'data' => $orders
    ]);

} catch (PDOException $e) {
    error_log('Orders API Error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Failed to fetch orders'
    ]);
} catch (Exception $e) {
    error_log('Orders API Error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'An error occurred'
    ]);
}
?>
