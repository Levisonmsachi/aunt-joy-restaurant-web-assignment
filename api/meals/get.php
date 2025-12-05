<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: Content-Type');

session_start();

require_once '../../app/config/database.php';

try {
    $database = new Database();
    $db = $database->connect();

    $category = isset($_GET['category']) ? $_GET['category'] : 'all';
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $limit = 9;
    $offset = ($page - 1) * $limit;

    if ($category === 'all') {
        $query = "SELECT m.id, m.name, m.description, m.price, m.image_url, m.preparation_time, 
                         c.name as category_name
                  FROM meals m
                  LEFT JOIN categories c ON m.category_id = c.id
                  WHERE m.is_available = 1
                  ORDER BY m.created_at DESC
                  LIMIT " . (int)$limit . " OFFSET " . (int)$offset;
        
        $countQuery = "SELECT COUNT(*) as total FROM meals WHERE is_available = 1";
    } else {
        $query = "SELECT m.id, m.name, m.description, m.price, m.image_url, m.preparation_time, 
                         c.name as category_name
                  FROM meals m
                  LEFT JOIN categories c ON m.category_id = c.id
                  WHERE m.is_available = 1 AND m.category_id = :category
                  ORDER BY m.created_at DESC
                  LIMIT " . (int)$limit . " OFFSET " . (int)$offset;
        
        $countQuery = "SELECT COUNT(*) as total FROM meals WHERE is_available = 1 AND category_id = :category";
    }

    try {
        $countStmt = $db->prepare($countQuery);
        if ($category !== 'all') {
            $countStmt->execute([':category' => $category]);
        } else {
            $countStmt->execute();
        }
        $countResult = $countStmt->fetch();
        $totalMeals = $countResult['total'] ?? 0;

        $stmt = $db->prepare($query);
        
        if ($category !== 'all') {
            $stmt->execute([':category' => $category]);
        } else {
            $stmt->execute();
        }

        $meals = $stmt->fetchAll();

        $totalPages = ceil($totalMeals / $limit);
        $hasMore = $page < $totalPages;

        http_response_code(200);
        echo json_encode([
            'success' => true,
            'meals' => $meals,
            'page' => $page,
            'totalPages' => $totalPages,
            'hasMore' => $hasMore,
            'totalMeals' => $totalMeals
        ]);
    } catch (PDOException $e) {
        error_log('Meals Query Error: ' . $e->getMessage());
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Failed to fetch meals'
        ]);
    }

} catch (Exception $e) {
    error_log('Meals API Error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'An error occurred'
    ]);
}
?>
