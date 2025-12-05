<?php
session_start();
require_once '../../app/helpers/auth.php';
requireRole('manager');
require_once '../../app/config/database.php';

$database = new Database();
$conn = $database->connect();

$export_type = $_GET['type'] ?? 'monthly';
$filename = 'report_' . date('Y-m-d_H-i-s') . '.csv';

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');

$output = fopen('php://output', 'w');

try {
    if ($conn) {
        if ($export_type === 'monthly') {
            fputcsv($output, ['Date', 'Orders', 'Revenue (MK)']);
            
            $query = "SELECT 
                        DATE_FORMAT(created_at, '%Y-%m-%d') as date,
                        COUNT(*) as order_count,
                        SUM(total_amount) as daily_revenue
                      FROM orders 
                      WHERE MONTH(created_at) = MONTH(NOW()) 
                      AND YEAR(created_at) = YEAR(NOW())
                      GROUP BY DATE(created_at)
                      ORDER BY date DESC";
            $stmt = $conn->prepare($query);
            $stmt->execute();
            $data = $stmt->fetchAll();
            
            foreach ($data as $row) {
                fputcsv($output, [
                    date('M d, Y', strtotime($row['date'])),
                    $row['order_count'],
                    number_format($row['daily_revenue'], 2)
                ]);
            }
        } elseif ($export_type === 'bestsellers') {
            fputcsv($output, ['Rank', 'Meal Name', 'Category', 'Price', 'Times Ordered', 'Total Quantity', 'Revenue']);
            
            $query = "SELECT 
                        m.id, m.name, c.name as category, m.price,
                        COUNT(oi.id) as times_ordered,
                        SUM(oi.quantity) as total_quantity,
                        SUM(oi.quantity * oi.price) as total_revenue
                      FROM meals m
                      LEFT JOIN order_items oi ON m.id = oi.meal_id
                      LEFT JOIN categories c ON m.category_id = c.id
                      GROUP BY m.id, m.name, c.name, m.price
                      HAVING times_ordered > 0
                      ORDER BY times_ordered DESC
                      LIMIT 50";
            $stmt = $conn->prepare($query);
            $stmt->execute();
            $data = $stmt->fetchAll();
            
            $rank = 1;
            foreach ($data as $row) {
                fputcsv($output, [
                    $rank++,
                    $row['name'],
                    $row['category'] ?? 'Uncategorized',
                    number_format($row['price'], 2),
                    $row['times_ordered'],
                    $row['total_quantity'] ?? 0,
                    number_format($row['total_revenue'] ?? 0, 2)
                ]);
            }
        }
    }
} catch (PDOException $e) {
    error_log('Export Error: ' . $e->getMessage());
}

fclose($output);
exit;
?>
