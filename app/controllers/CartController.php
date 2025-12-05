<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Cart.php';

class CartController {
    private $db;
    private $cart;

    public function __construct() {
        $database = new Database();
        $this->db = $database->connect();
        $this->cart = new Cart($this->db);
    }

    public function add($user_id, $meal_id, $quantity) {
        if (empty($user_id) || empty($meal_id) || empty($quantity)) {
            return [
                'success' => false,
                'message' => 'User ID, meal ID, and quantity are required',
                'code' => 400
            ];
        }

        $this->cart->user_id = (int)$user_id;
        $this->cart->meal_id = (int)$meal_id;
        $this->cart->quantity = (int)$quantity;

        if ($this->cart->quantity <= 0) {
            return [
                'success' => false,
                'message' => 'Quantity must be greater than 0',
                'code' => 400
            ];
        }

        $result = $this->cart->add();
        return array_merge($result, ['code' => $result['success'] ? 201 : 400]);
    }

    public function getByUserId($user_id) {
        $user_id = (int)$user_id;
        $items = $this->cart->getByUserId($user_id);

        return [
            'success' => true,
            'items' => $items,
            'code' => 200
        ];
    }

    public function getItemCount($user_id) {
        $user_id = (int)$user_id;
        $count = $this->cart->getItemCount($user_id);

        return [
            'success' => true,
            'count' => $count,
            'code' => 200
        ];
    }

    public function update($user_id, $meal_id, $quantity) {
        if (empty($user_id) || empty($meal_id)) {
            return [
                'success' => false,
                'message' => 'User ID and meal ID are required',
                'code' => 400
            ];
        }

        $user_id = (int)$user_id;
        $meal_id = (int)$meal_id;
        $quantity = (int)$quantity;

        $result = $this->cart->update($user_id, $meal_id, $quantity);
        return array_merge($result, ['code' => $result['success'] ? 200 : 400]);
    }

    public function remove($user_id, $meal_id) {
        if (empty($user_id) || empty($meal_id)) {
            return [
                'success' => false,
                'message' => 'User ID and meal ID are required',
                'code' => 400
            ];
        }

        $user_id = (int)$user_id;
        $meal_id = (int)$meal_id;

        $result = $this->cart->remove($user_id, $meal_id);
        return array_merge($result, ['code' => $result['success'] ? 200 : 400]);
    }

    public function clear($user_id) {
        if (empty($user_id)) {
            return [
                'success' => false,
                'message' => 'User ID is required',
                'code' => 400
            ];
        }

        $user_id = (int)$user_id;
        $result = $this->cart->clear($user_id);
        return array_merge($result, ['code' => $result['success'] ? 200 : 400]);
    }

    public function getTotal($user_id) {
        $user_id = (int)$user_id;
        $total = $this->cart->getTotal($user_id);

        return [
            'success' => true,
            'total' => $total,
            'code' => 200
        ];
    }
}
?>
