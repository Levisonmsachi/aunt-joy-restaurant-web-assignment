<?php
class Report {
    private $conn;
    private $table = 'orders';

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getMonthlyReport() {
        try {
            $query = "SELECT 
                        DATE_FORMAT(created_at, '%Y-%m-%d') as date,
                        COUNT(*) as order_count,
                        SUM(total_amount) as daily_revenue
                      FROM " . $this->table . "
                      WHERE MONTH(created_at) = MONTH(NOW()) 
                      AND YEAR(created_at) = YEAR(NOW())
                      GROUP BY DATE(created_at)
                      ORDER BY date DESC";
            
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log('Get Monthly Report Error: ' . $e->getMessage());
            return [];
        }
    }

    public function getMonthlyStats() {
        try {
            $query = "SELECT 
                        COUNT(*) as total_orders,
                        SUM(total_amount) as total_revenue,
                        AVG(total_amount) as avg_order_value
                      FROM " . $this->table . "
                      WHERE MONTH(created_at) = MONTH(NOW()) 
                      AND YEAR(created_at) = YEAR(NOW())";
            
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC) ?? [];
        } catch (PDOException $e) {
            error_log('Get Monthly Stats Error: ' . $e->getMessage());
            return [];
        }
    }

    public function getBestsellers($limit = 50) {
        try {
            $query = "SELECT 
                        m.id,
                        m.name,
                        c.name as category,
                        m.price,
                        COUNT(oi.id) as times_ordered,
                        SUM(oi.quantity) as total_quantity,
                        SUM(oi.quantity * oi.price) as total_revenue
                      FROM meals m
                      LEFT JOIN order_items oi ON m.id = oi.meal_id
                      LEFT JOIN categories c ON m.category_id = c.id
                      GROUP BY m.id, m.name, c.name, m.price
                      HAVING times_ordered > 0
                      ORDER BY times_ordered DESC
                      LIMIT " . (int)$limit;
            
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log('Get Bestsellers Report Error: ' . $e->getMessage());
            return [];
        }
    }

    public function getReportByMonth($month, $year) {
        try {
            $query = "SELECT 
                        DATE_FORMAT(created_at, '%Y-%m-%d') as date,
                        COUNT(*) as order_count,
                        SUM(total_amount) as daily_revenue
                      FROM " . $this->table . "
                      WHERE MONTH(created_at) = :month 
                      AND YEAR(created_at) = :year
                      GROUP BY DATE(created_at)
                      ORDER BY date DESC";
            
            $stmt = $this->conn->prepare($query);
            $stmt->execute([':month' => $month, ':year' => $year]);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log('Get Report by Month Error: ' . $e->getMessage());
            return [];
        }
    }

    public function getStatsByMonth($month, $year) {
        try {
            $query = "SELECT 
                        COUNT(*) as total_orders,
                        SUM(total_amount) as total_revenue,
                        AVG(total_amount) as avg_order_value
                      FROM " . $this->table . "
                      WHERE MONTH(created_at) = :month 
                      AND YEAR(created_at) = :year";
            
            $stmt = $this->conn->prepare($query);
            $stmt->execute([':month' => $month, ':year' => $year]);
            return $stmt->fetch(PDO::FETCH_ASSOC) ?? [];
        } catch (PDOException $e) {
            error_log('Get Stats by Month Error: ' . $e->getMessage());
            return [];
        }
    }

    public function getTotalRevenue() {
        try {
            $query = "SELECT SUM(total_amount) as total FROM " . $this->table;
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            $result = $stmt->fetch();
            return $result['total'] ?? 0;
        } catch (PDOException $e) {
            error_log('Get Total Revenue Error: ' . $e->getMessage());
            return 0;
        }
    }

    public function getTopCustomers($limit = 10) {
        try {
            $query = "SELECT 
                        u.id,
                        u.full_name,
                        u.email,
                        COUNT(o.id) as total_orders,
                        SUM(o.total_amount) as total_spent
                      FROM users u
                      LEFT JOIN " . $this->table . " o ON u.id = o.user_id
                      WHERE u.role = 'customer'
                      GROUP BY u.id
                      ORDER BY total_spent DESC
                      LIMIT " . (int)$limit;
            
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log('Get Top Customers Error: ' . $e->getMessage());
            return [];
        }
    }

    public function getDailyRevenue($days = 30) {
        try {
            $query = "SELECT 
                        DATE_FORMAT(created_at, '%Y-%m-%d') as date,
                        COUNT(*) as order_count,
                        SUM(total_amount) as daily_revenue
                      FROM " . $this->table . "
                      WHERE created_at >= DATE_SUB(NOW(), INTERVAL " . (int)$days . " DAY)
                      GROUP BY DATE(created_at)
                      ORDER BY date ASC";
            
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log('Get Daily Revenue Error: ' . $e->getMessage());
            return [];
        }
    }

    public function getOrderStatusBreakdown() {
        try {
            $query = "SELECT 
                        status,
                        COUNT(*) as count,
                        SUM(total_amount) as total_revenue
                      FROM " . $this->table . "
                      GROUP BY status";
            
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log('Get Order Status Breakdown Error: ' . $e->getMessage());
            return [];
        }
    }
}
?>
