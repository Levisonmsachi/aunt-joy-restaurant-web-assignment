<?php
session_start();
require_once '../../app/helpers/auth.php';
requireRole('manager');
require_once '../../app/config/database.php';

$database = new Database();
$conn = $database->connect();

$export_type = $_GET['type'] ?? 'monthly';
$data = [];
$title = '';

try {
    if ($conn) {
        if ($export_type === 'monthly') {
            $title = 'Monthly Report - ' . date('F Y');
            $query = "SELECT 
                        DATE_FORMAT(created_at, '%Y-%m-%d') as date,
                        COUNT(*) as order_count,
                        SUM(total_amount) as daily_revenue
                      FROM orders 
                      WHERE MONTH(created_at) = MONTH(NOW()) 
                      AND YEAR(created_at) = YEAR(NOW())
                      GROUP BY DATE(created_at)
                      ORDER BY date DESC";
        } else {
            $title = 'Best Sellers Report - ' . date('F Y');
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
        }
        
        $stmt = $conn->prepare($query);
        $stmt->execute();
        $data = $stmt->fetchAll();
    }
} catch (PDOException $e) {
    error_log('PDF Export Error: ' . $e->getMessage());
}

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($title); ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: Arial, sans-serif; 
            line-height: 1.6; 
            color: #333;
            padding: 20px;
        }
        .container { max-width: 1000px; margin: 0 auto; }
        .header { 
            text-align: center; 
            margin-bottom: 30px; 
            border-bottom: 2px solid #0ea5e9;
            padding-bottom: 20px;
        }
        .header h1 { color: #0ea5e9; font-size: 24px; margin-bottom: 10px; }
        .header p { color: #666; font-size: 14px; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        thead {
            background: #0ea5e9;
            color: white;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border: 1px solid #ddd;
        }
        tbody tr:nth-child(even) {
            background: #f8f9fa;
        }
        tbody tr:hover {
            background: #f0f0f0;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            color: #666;
            font-size: 12px;
            border-top: 1px solid #ddd;
            padding-top: 20px;
        }
        @media print {
            body { padding: 0; }
            .print-btn { display: none; }
        }
        .print-btn {
            display: inline-block;
            padding: 10px 20px;
            background: #0ea5e9;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .print-btn:hover { background: #0284c7; }
    </style>
</head>
<body>
    <div class="container">
        <button class="print-btn" onclick="window.print()">Print / Save as PDF</button>
        
        <div class="header">
            <h1><?php echo htmlspecialchars($title); ?></h1>
            <p>Generated on <?php echo date('F d, Y \a\t H:i A'); ?></p>
            <p>Aunt Joy's Restaurant Management System</p>
        </div>

        <?php if ($export_type === 'monthly'): ?>
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Orders</th>
                        <th>Revenue (MK)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $total_orders = 0;
                    $total_revenue = 0;
                    foreach ($data as $row): 
                        $total_orders += $row['order_count'];
                        $total_revenue += $row['daily_revenue'];
                    ?>
                        <tr>
                            <td><?php echo date('M d, Y', strtotime($row['date'])); ?></td>
                            <td><?php echo $row['order_count']; ?></td>
                            <td>MK <?php echo number_format($row['daily_revenue'], 2); ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <tr style="background: #e8f5ff; font-weight: bold;">
                        <td>TOTAL</td>
                        <td><?php echo $total_orders; ?></td>
                        <td>MK <?php echo number_format($total_revenue, 2); ?></td>
                    </tr>
                </tbody>
            </table>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Rank</th>
                        <th>Meal Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Times Ordered</th>
                        <th>Total Quantity</th>
                        <th>Revenue</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $rank = 1;
                    foreach ($data as $row): 
                    ?>
                        <tr>
                            <td>#<?php echo $rank++; ?></td>
                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                            <td><?php echo htmlspecialchars($row['category'] ?? 'Uncategorized'); ?></td>
                            <td>MK <?php echo number_format($row['price'], 2); ?></td>
                            <td><?php echo $row['times_ordered']; ?></td>
                            <td><?php echo $row['total_quantity'] ?? 0; ?></td>
                            <td>MK <?php echo number_format($row['total_revenue'] ?? 0, 2); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <div class="footer">
            <p>&copy; <?php echo date('Y'); ?> Aunt Joy's Restaurant. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
