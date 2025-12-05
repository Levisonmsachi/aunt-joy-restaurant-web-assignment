<?php
class Cart {
    private $conn;
    private $table = 'cart';

    public $user_id;
    public $meal_id;
    public $quantity;
    public $created_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function add() {
        try {
            $query = "INSERT INTO " . $this->table . " (user_id, meal_id, quantity) 
                      VALUES (:user_id, :meal_id, :quantity)
                      ON DUPLICATE KEY UPDATE quantity = quantity + :quantity";
            
            $stmt = $this->conn->prepare($query);
            
            $result = $stmt->execute([
                ':user_id' => $this->user_id,
                ':meal_id' => $this->meal_id,
                ':quantity' => $this->quantity
            ]);

            return ['success' => $result, 'message' => $result ? 'Added to cart' : 'Failed to add'];
        } catch (PDOException $e) {
            error_log('Add to Cart Error: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Database error'];
        }
    }

    public function getByUserId($user_id) {
        try {
            $query = "SELECT c.*, m.name, m.price, m.image_url, cat.name as category_name
                      FROM " . $this->table . " c
                      JOIN meals m ON c.meal_id = m.id
                      LEFT JOIN categories cat ON m.category_id = cat.id
                      WHERE c.user_id = :user_id";
            
            $stmt = $this->conn->prepare($query);
            $stmt->execute([':user_id' => $user_id]);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log('Get Cart Items Error: ' . $e->getMessage());
            return [];
        }
    }

    public function getItemCount($user_id) {
        try {
            $query = "SELECT COUNT(*) as total FROM " . $this->table . " WHERE user_id = :user_id";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([':user_id' => $user_id]);
            $result = $stmt->fetch();
            return $result['total'] ?? 0;
        } catch (PDOException $e) {
            error_log('Get Cart Item Count Error: ' . $e->getMessage());
            return 0;
        }
    }

    public function update($user_id, $meal_id, $quantity) {
        try {
            if ($quantity <= 0) {
                return $this->remove($user_id, $meal_id);
            }

            $query = "UPDATE " . $this->table . " SET quantity = :quantity 
                      WHERE user_id = :user_id AND meal_id = :meal_id";
            
            $stmt = $this->conn->prepare($query);
            $result = $stmt->execute([
                ':user_id' => $user_id,
                ':meal_id' => $meal_id,
                ':quantity' => $quantity
            ]);
            
            return ['success' => $result, 'message' => $result ? 'Updated' : 'Failed to update'];
        } catch (PDOException $e) {
            error_log('Update Cart Error: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Database error'];
        }
    }

    public function remove($user_id, $meal_id) {
        try {
            $query = "DELETE FROM " . $this->table . " 
                      WHERE user_id = :user_id AND meal_id = :meal_id";
            
            $stmt = $this->conn->prepare($query);
            $result = $stmt->execute([
                ':user_id' => $user_id,
                ':meal_id' => $meal_id
            ]);
            
            return ['success' => $result, 'message' => $result ? 'Removed' : 'Failed to remove'];
        } catch (PDOException $e) {
            error_log('Remove from Cart Error: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Database error'];
        }
    }

    public function clear($user_id) {
        try {
            $query = "DELETE FROM " . $this->table . " WHERE user_id = :user_id";
            $stmt = $this->conn->prepare($query);
            $result = $stmt->execute([':user_id' => $user_id]);
            
            return ['success' => $result, 'message' => $result ? 'Cart cleared' : 'Failed to clear'];
        } catch (PDOException $e) {
            error_log('Clear Cart Error: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Database error'];
        }
    }

    public function getTotal($user_id) {
        try {
            $query = "SELECT SUM(c.quantity * m.price) as total 
                      FROM " . $this->table . " c
                      JOIN meals m ON c.meal_id = m.id
                      WHERE c.user_id = :user_id";
            
            $stmt = $this->conn->prepare($query);
            $stmt->execute([':user_id' => $user_id]);
            $result = $stmt->fetch();
            return $result['total'] ?? 0;
        } catch (PDOException $e) {
            error_log('Get Cart Total Error: ' . $e->getMessage());
            return 0;
        }
    }
}
?>
