<?php
class Category {
    private $conn;
    private $table = 'categories';

    public $id;
    public $name;
    public $description;
    public $created_at;
    public $updated_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        try {
            $query = "SELECT c.id, c.name, c.description, COUNT(m.id) as meal_count 
                      FROM " . $this->table . " c 
                      LEFT JOIN meals m ON c.id = m.category_id 
                      GROUP BY c.id 
                      ORDER BY c.name";
            
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log('Get All Categories Error: ' . $e->getMessage());
            return [];
        }
    }

    public function getCategoryById($id) {
        try {
            $query = "SELECT * FROM " . $this->table . " WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([':id' => $id]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log('Get Category by ID Error: ' . $e->getMessage());
            return null;
        }
    }

    public function getTotalCount() {
        try {
            $query = "SELECT COUNT(*) as total FROM " . $this->table;
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            $result = $stmt->fetch();
            return $result['total'] ?? 0;
        } catch (PDOException $e) {
            error_log('Get Total Categories Count Error: ' . $e->getMessage());
            return 0;
        }
    }

    public function create() {
        try {
            $query = "INSERT INTO " . $this->table . " (name, description) 
                      VALUES (:name, :description)";
            
            $stmt = $this->conn->prepare($query);
            
            $result = $stmt->execute([
                ':name' => $this->name,
                ':description' => $this->description ?? ''
            ]);

            if ($result) {
                $this->id = $this->conn->lastInsertId();
                return ['success' => true, 'id' => $this->id];
            }
            return ['success' => false, 'message' => 'Failed to create category'];
        } catch (PDOException $e) {
            error_log('Create Category Error: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Database error'];
        }
    }

    public function update() {
        try {
            $query = "UPDATE " . $this->table . " 
                      SET name = :name, description = :description 
                      WHERE id = :id";
            
            $stmt = $this->conn->prepare($query);
            
            $result = $stmt->execute([
                ':id' => $this->id,
                ':name' => $this->name,
                ':description' => $this->description ?? ''
            ]);

            return ['success' => $result, 'message' => $result ? 'Category updated' : 'Failed to update'];
        } catch (PDOException $e) {
            error_log('Update Category Error: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Database error'];
        }
    }

    public function delete($id) {
        try {
            $query = "DELETE FROM " . $this->table . " WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $result = $stmt->execute([':id' => $id]);
            
            return ['success' => $result, 'message' => $result ? 'Category deleted' : 'Failed to delete'];
        } catch (PDOException $e) {
            error_log('Delete Category Error: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Database error'];
        }
    }

    public function getCategoriesWithMealCount() {
        try {
            $query = "SELECT c.id, c.name, c.description, COUNT(m.id) as meal_count 
                      FROM " . $this->table . " c
                      LEFT JOIN meals m ON c.id = m.category_id
                      GROUP BY c.id
                      ORDER BY c.name ASC";
            
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log('Get Categories with Meal Count Error: ' . $e->getMessage());
            return [];
        }
    }
}
?>
