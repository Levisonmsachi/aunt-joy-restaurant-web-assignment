<?php
class Meal {
    private $conn;
    private $table = 'meals';

    public $id;
    public $name;
    public $description;
    public $price;
    public $category_id;
    public $image_url;
    public $preparation_time;
    public $is_available;
    public $is_featured;
    public $created_at;
    public $updated_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        try {
            $query = "SELECT m.id, m.name, m.description, m.price, m.image_url, m.preparation_time, 
                             c.name as category_name, m.is_available, m.is_featured, m.created_at
                      FROM " . $this->table . " m
                      LEFT JOIN categories c ON m.category_id = c.id
                      ORDER BY m.created_at DESC";
            
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log('Get All Meals Error: ' . $e->getMessage());
            return [];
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
            error_log('Get Total Meals Count Error: ' . $e->getMessage());
            return 0;
        }
    }

    public function getAvailableMeals($page = 1, $limit = 9) {
        try {
            $offset = ($page - 1) * $limit;
            
            $query = "SELECT m.id, m.name, m.description, m.price, m.image_url, m.preparation_time, 
                             c.name as category_name
                      FROM " . $this->table . " m
                      LEFT JOIN categories c ON m.category_id = c.id
                      WHERE m.is_available = 1
                      ORDER BY m.created_at DESC
                      LIMIT " . (int)$limit . " OFFSET " . (int)$offset;
            
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log('Get Available Meals Error: ' . $e->getMessage());
            return [];
        }
    }

    public function getAvailableCount() {
        try {
            $query = "SELECT COUNT(*) as total FROM " . $this->table . " WHERE is_available = 1";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            $result = $stmt->fetch();
            return $result['total'] ?? 0;
        } catch (PDOException $e) {
            error_log('Get Available Meals Count Error: ' . $e->getMessage());
            return 0;
        }
    }

    public function getByCategory($category_id, $page = 1, $limit = 9) {
        try {
            $offset = ($page - 1) * $limit;
            
            $query = "SELECT m.id, m.name, m.description, m.price, m.image_url, m.preparation_time, 
                             c.name as category_name
                      FROM " . $this->table . " m
                      LEFT JOIN categories c ON m.category_id = c.id
                      WHERE m.is_available = 1 AND m.category_id = :category_id
                      ORDER BY m.created_at DESC
                      LIMIT " . (int)$limit . " OFFSET " . (int)$offset;
            
            $stmt = $this->conn->prepare($query);
            $stmt->execute([':category_id' => $category_id]);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log('Get Meals by Category Error: ' . $e->getMessage());
            return [];
        }
    }

    public function getCategoryCount($category_id) {
        try {
            $query = "SELECT COUNT(*) as total FROM " . $this->table . " 
                      WHERE is_available = 1 AND category_id = :category_id";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([':category_id' => $category_id]);
            $result = $stmt->fetch();
            return $result['total'] ?? 0;
        } catch (PDOException $e) {
            error_log('Get Category Count Error: ' . $e->getMessage());
            return 0;
        }
    }

    public function getMealById($id) {
        try {
            $query = "SELECT m.id, m.name, m.description, m.price, m.image_url, m.preparation_time, 
                             c.name as category_name, m.is_available, m.is_featured
                      FROM " . $this->table . " m
                      LEFT JOIN categories c ON m.category_id = c.id
                      WHERE m.id = :id";
            
            $stmt = $this->conn->prepare($query);
            $stmt->execute([':id' => $id]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log('Get Meal by ID Error: ' . $e->getMessage());
            return null;
        }
    }

    public function create() {
        try {
            $query = "INSERT INTO " . $this->table . " 
                      (name, description, price, category_id, preparation_time, is_available) 
                      VALUES (:name, :description, :price, :category_id, :preparation_time, :is_available)";
            
            $stmt = $this->conn->prepare($query);
            
            $result = $stmt->execute([
                ':name' => $this->name,
                ':description' => $this->description,
                ':price' => $this->price,
                ':category_id' => $this->category_id,
                ':preparation_time' => $this->preparation_time,
                ':is_available' => $this->is_available ?? 1
            ]);

            if ($result) {
                $this->id = $this->conn->lastInsertId();
                return ['success' => true, 'id' => $this->id];
            }
            return ['success' => false, 'message' => 'Failed to create meal'];
        } catch (PDOException $e) {
            error_log('Create Meal Error: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Database error'];
        }
    }

    public function update() {
        try {
            $query = "UPDATE " . $this->table . " 
                      SET name = :name, description = :description, price = :price, 
                          category_id = :category_id, preparation_time = :preparation_time
                      WHERE id = :id";
            
            $stmt = $this->conn->prepare($query);
            
            $result = $stmt->execute([
                ':id' => $this->id,
                ':name' => $this->name,
                ':description' => $this->description,
                ':price' => $this->price,
                ':category_id' => $this->category_id,
                ':preparation_time' => $this->preparation_time
            ]);

            return ['success' => $result, 'message' => $result ? 'Meal updated' : 'Failed to update'];
        } catch (PDOException $e) {
            error_log('Update Meal Error: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Database error'];
        }
    }

    public function delete($id) {
        try {
            $query = "DELETE FROM " . $this->table . " WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $result = $stmt->execute([':id' => $id]);
            
            return ['success' => $result, 'message' => $result ? 'Meal deleted' : 'Failed to delete'];
        } catch (PDOException $e) {
            error_log('Delete Meal Error: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Database error'];
        }
    }

    public function toggleAvailability($id, $is_available) {
        try {
            $query = "UPDATE " . $this->table . " SET is_available = :is_available WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $result = $stmt->execute([
                ':id' => $id,
                ':is_available' => $is_available ? 1 : 0
            ]);
            
            return ['success' => $result, 'message' => $result ? 'Status updated' : 'Failed to update'];
        } catch (PDOException $e) {
            error_log('Toggle Availability Error: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Database error'];
        }
    }

    public function setFeatured($id, $is_featured) {
        try {
            $query = "UPDATE " . $this->table . " SET is_featured = :is_featured WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $result = $stmt->execute([
                ':id' => $id,
                ':is_featured' => $is_featured ? 1 : 0
            ]);
            
            return ['success' => $result];
        } catch (PDOException $e) {
            error_log('Set Featured Error: ' . $e->getMessage());
            return ['success' => false];
        }
    }

    public function getFeatured() {
        try {
            $query = "SELECT m.id, m.name, m.description, m.price, m.image_url, 
                             c.name as category_name
                      FROM " . $this->table . " m
                      LEFT JOIN categories c ON m.category_id = c.id
                      WHERE m.is_available = 1 AND m.is_featured = 1
                      ORDER BY m.created_at DESC
                      LIMIT 8";
            
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log('Get Featured Meals Error: ' . $e->getMessage());
            return [];
        }
    }

    public function updateImage($id, $image_url) {
        try {
            $query = "UPDATE " . $this->table . " SET image_url = :image_url WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $result = $stmt->execute([
                ':id' => $id,
                ':image_url' => $image_url
            ]);
            
            return ['success' => $result];
        } catch (PDOException $e) {
            error_log('Update Image Error: ' . $e->getMessage());
            return ['success' => false];
        }
    }

    public function search($keyword) {
        try {
            $keyword = '%' . $keyword . '%';
            $query = "SELECT m.id, m.name, m.description, m.price, m.image_url, 
                             c.name as category_name
                      FROM " . $this->table . " m
                      LEFT JOIN categories c ON m.category_id = c.id
                      WHERE m.is_available = 1 AND (m.name LIKE :keyword OR m.description LIKE :keyword)
                      ORDER BY m.name ASC";
            
            $stmt = $this->conn->prepare($query);
            $stmt->execute([':keyword' => $keyword]);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log('Search Meals Error: ' . $e->getMessage());
            return [];
        }
    }
}
?>
