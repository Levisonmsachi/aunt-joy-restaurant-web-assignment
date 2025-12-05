<?php
class User {
    private $conn;
    private $table = 'users';

    public $id;
    public $full_name;
    public $email;
    public $phone;
    public $password;
    public $role;
    public $created_at;
    public $updated_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function register() {
        try {
            $query = "INSERT INTO " . $this->table . " (full_name, email, phone, password, role) VALUES (:full_name, :email, :phone, :password, :role)";
            
            $stmt = $this->conn->prepare($query);

            $hashed_password = password_hash($this->password, PASSWORD_BCRYPT);
            $role = 'customer';

            $stmt->execute([
                ':full_name' => $this->full_name,
                ':email' => $this->email,
                ':phone' => $this->phone,
                ':password' => $hashed_password,
                ':role' => $role
            ]);

            $this->id = $this->conn->lastInsertId();
            return ['success' => true, 'id' => $this->id];
        } catch (PDOException $e) {
            error_log('User Registration Error: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Registration failed'];
        }
    }

    public function login($email, $password) {
        try {
            $query = "SELECT id, full_name, email, phone, password, role FROM " . $this->table . " WHERE email = :email";
            
            $stmt = $this->conn->prepare($query);
            $stmt->execute([':email' => $email]);
            $user = $stmt->fetch();

            if ($user) {
                if (password_verify($password, $user['password'])) {
                    unset($user['password']);
                    return ['success' => true, 'user' => $user];
                } else {
                    return ['success' => false, 'message' => 'Invalid credentials'];
                }
            } else {
                return ['success' => false, 'message' => 'User not found'];
            }
        } catch (PDOException $e) {
            error_log('User Login Error: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Login failed'];
        }
    }

    public function emailExists($email) {
        try {
            $query = "SELECT id FROM " . $this->table . " WHERE email = :email";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([':email' => $email]);
            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            error_log('Email Check Error: ' . $e->getMessage());
            return false;
        }
    }

    public function getUserById($id) {
        try {
            $query = "SELECT id, full_name, email, phone, role FROM " . $this->table . " WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([':id' => $id]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log('Get User Error: ' . $e->getMessage());
            return null;
        }
    }
}
?>
