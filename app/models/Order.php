<?php
class Order {
    private $conn;
    private $table = 'orders';

    public $id;
    public $user_id;
    public $delivery_address;
    public $customer_phone;
    public $special_notes;
    public $payment_method;
    public $total_amount;
    public $status;
    public $created_at;
    public $updated_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create() {
        try {
            $query = "INSERT INTO " . $this->table . " 
                      (user_id, delivery_address, customer_phone, special_notes, payment_method, total_amount, status) 
                      VALUES (:user_id, :delivery_address, :customer_phone, :special_notes, :payment_method, :total_amount, :status)";
            
            $stmt = $this->conn->prepare($query);
            
            $result = $stmt->execute([
                ':user_id' => $this->user_id,
                ':delivery_address' => $this->delivery_address,
                ':customer_phone' => $this->customer_phone,
                ':special_notes' => $this->special_notes ?? '',
                ':payment_method' => $this->payment_method,
                ':total_amount' => $this->total_amount,
                ':status' => $this->status ?? 'confirmed'
            ]);

            if ($result) {
                $this->id = $this->conn->lastInsertId();
                return ['success' => true, 'id' => $this->id];
            }
            return ['success' => false, 'message' => 'Failed to create order'];
        } catch (PDOException $e) {
            error_log('Create Order Error: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Database error'];
        }
    }

    public function getOrderById($id) {
        try {
            $query = "SELECT o.*, u.full_name, u.email, u.phone 
                      FROM " . $this->table . " o
                      JOIN users u ON o.user_id = u.id
                      WHERE o.id = :id";
            
            $stmt = $this->conn->prepare($query);
            $stmt->execute([':id' => $id]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log('Get Order by ID Error: ' . $e->getMessage());
            return null;
        }
    }

    public function getOrdersByUserId($user_id, $limit = 5) {
        try {
            $query = "SELECT 
                        o.id, 
                        o.created_at, 
                        o.status, 
                        o.total_amount,
                        COUNT(oi.id) as items_count
                      FROM " . $this->table . " o
                      LEFT JOIN order_items oi ON o.id = oi.order_id
                      WHERE o.user_id = :user_id
                      GROUP BY o.id
                      ORDER BY o.created_at DESC
                      LIMIT " . (int)$limit;

            $stmt = $this->conn->prepare($query);
            $stmt->execute([':user_id' => $user_id]);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log('Get User Orders Error: ' . $e->getMessage());
            return [];
        }
    }

    public function getAllOrders($limit = 50) {
        try {
            $query = "SELECT o.id, u.full_name, o.total_amount, o.status, o.delivery_address, o.created_at 
                      FROM " . $this->table . " o 
                      JOIN users u ON o.user_id = u.id 
                      ORDER BY o.created_at DESC 
                      LIMIT " . (int)$limit;
            
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log('Get All Orders Error: ' . $e->getMessage());
            return [];
        }
    }

    public function getOrderStats() {
        try {
            $stats = [];
            
            $query = "SELECT COUNT(*) as total FROM " . $this->table;
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            $stats['total'] = $stmt->fetch()['total'] ?? 0;

            $query = "SELECT COUNT(*) as total FROM " . $this->table . " WHERE status = 'pending'";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            $stats['pending'] = $stmt->fetch()['total'] ?? 0;

            $query = "SELECT COUNT(*) as total FROM " . $this->table . " WHERE status = 'processing'";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            $stats['processing'] = $stmt->fetch()['total'] ?? 0;

            $query = "SELECT COUNT(*) as total FROM " . $this->table . " WHERE status IN ('completed', 'delivered')";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            $stats['completed'] = $stmt->fetch()['total'] ?? 0;

            return $stats;
        } catch (PDOException $e) {
            error_log('Get Order Stats Error: ' . $e->getMessage());
            return ['total' => 0, 'pending' => 0, 'processing' => 0, 'completed' => 0];
        }
    }

    public function updateStatus($id, $status) {
        try {
            $query = "UPDATE " . $this->table . " SET status = :status WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $result = $stmt->execute([
                ':id' => $id,
                ':status' => $status
            ]);
            
            return ['success' => $result, 'message' => $result ? 'Status updated' : 'Failed to update'];
        } catch (PDOException $e) {
            error_log('Update Order Status Error: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Database error'];
        }
    }

    public function delete($id) {
        try {
            $this->conn->beginTransaction();
            
            $query = "DELETE FROM order_items WHERE order_id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([':id' => $id]);

            $query = "DELETE FROM " . $this->table . " WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $result = $stmt->execute([':id' => $id]);

            $this->conn->commit();
            
            return ['success' => $result, 'message' => $result ? 'Order deleted' : 'Failed to delete'];
        } catch (PDOException $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            error_log('Delete Order Error: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Database error'];
        }
    }
}
?>
