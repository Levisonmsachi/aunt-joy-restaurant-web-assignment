<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/User.php';

class UserController {
    private $db;
    private $user;

    public function __construct() {
        $database = new Database();
        $this->db = $database->connect();
        $this->user = new User($this->db);
    }

    public function getAll() {
        try {
            $query = "SELECT id, full_name, email, phone, role, is_active, created_at FROM users ORDER BY created_at DESC";
            $stmt = $this->db->prepare($query);
            $stmt->execute();
            $users = $stmt->fetchAll();

            return [
                'success' => true,
                'users' => $users,
                'code' => 200
            ];
        } catch (PDOException $e) {
            error_log('Get All Users Error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Failed to fetch users',
                'code' => 500
            ];
        }
    }

    public function getStats() {
        try {
            $stats = [];

            $query = "SELECT COUNT(*) as total FROM users";
            $stmt = $this->db->prepare($query);
            $stmt->execute();
            $stats['total'] = $stmt->fetch()['total'] ?? 0;

            $query = "SELECT COUNT(*) as total FROM users WHERE role = 'customer'";
            $stmt = $this->db->prepare($query);
            $stmt->execute();
            $stats['customers'] = $stmt->fetch()['total'] ?? 0;

            $query = "SELECT COUNT(*) as total FROM users WHERE role IN ('admin','manager','sales')";
            $stmt = $this->db->prepare($query);
            $stmt->execute();
            $stats['staff'] = $stmt->fetch()['total'] ?? 0;

            return [
                'success' => true,
                'stats' => $stats,
                'code' => 200
            ];
        } catch (PDOException $e) {
            error_log('Get User Stats Error: ' . $e->getMessage());
            return [
                'success' => false,
                'code' => 500
            ];
        }
    }

    public function create($full_name, $email, $phone, $password, $role) {
        if (empty($full_name) || empty($email) || empty($phone) || empty($password) || empty($role)) {
            return [
                'success' => false,
                'message' => 'All fields are required',
                'code' => 400
            ];
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return [
                'success' => false,
                'message' => 'Invalid email format',
                'code' => 400
            ];
        }

        if ($this->user->emailExists($email)) {
            return [
                'success' => false,
                'message' => 'Email already exists',
                'code' => 409
            ];
        }

        try {
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);
            $query = "INSERT INTO users (full_name, email, phone, password, role, is_active) 
                      VALUES (:full_name, :email, :phone, :password, :role, 1)";
            
            $stmt = $this->db->prepare($query);
            $result = $stmt->execute([
                ':full_name' => $full_name,
                ':email' => $email,
                ':phone' => $phone,
                ':password' => $hashed_password,
                ':role' => $role
            ]);

            if ($result) {
                return [
                    'success' => true,
                    'message' => 'User created successfully',
                    'code' => 201
                ];
            }

            return [
                'success' => false,
                'message' => 'Failed to create user',
                'code' => 400
            ];
        } catch (PDOException $e) {
            error_log('Create User Error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Database error',
                'code' => 500
            ];
        }
    }

    public function update($id, $full_name, $email, $phone, $role) {
        if (empty($id) || empty($full_name) || empty($email) || empty($phone) || empty($role)) {
            return [
                'success' => false,
                'message' => 'All fields are required',
                'code' => 400
            ];
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return [
                'success' => false,
                'message' => 'Invalid email format',
                'code' => 400
            ];
        }

        try {
            $query = "UPDATE users SET full_name = :full_name, email = :email, phone = :phone, role = :role 
                      WHERE id = :id";
            
            $stmt = $this->db->prepare($query);
            $result = $stmt->execute([
                ':id' => (int)$id,
                ':full_name' => $full_name,
                ':email' => $email,
                ':phone' => $phone,
                ':role' => $role
            ]);

            return [
                'success' => $result,
                'message' => $result ? 'User updated successfully' : 'Failed to update user',
                'code' => $result ? 200 : 400
            ];
        } catch (PDOException $e) {
            error_log('Update User Error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Database error',
                'code' => 500
            ];
        }
    }

    public function delete($id) {
        if (empty($id)) {
            return [
                'success' => false,
                'message' => 'User ID is required',
                'code' => 400
            ];
        }

        try {
            $query = "DELETE FROM users WHERE id = :id";
            $stmt = $this->db->prepare($query);
            $result = $stmt->execute([':id' => (int)$id]);

            return [
                'success' => $result,
                'message' => $result ? 'User deleted successfully' : 'Failed to delete user',
                'code' => $result ? 200 : 400
            ];
        } catch (PDOException $e) {
            error_log('Delete User Error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Database error',
                'code' => 500
            ];
        }
    }

    public function getUserById($id) {
        $user = $this->user->getUserById($id);

        if (!$user) {
            return [
                'success' => false,
                'message' => 'User not found',
                'code' => 404
            ];
        }

        return [
            'success' => true,
            'user' => $user,
            'code' => 200
        ];
    }
}
?>
