<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Order.php';

class OrderController {
    private $db;
    private $order;

    public function __construct() {
        $database = new Database();
        $this->db = $database->connect();
        $this->order = new Order($this->db);
    }

    public function create($user_id, $delivery_address, $customer_phone, $special_notes, $payment_method, $total_amount) {
        if (empty($user_id) || empty($delivery_address) || empty($customer_phone) || empty($total_amount)) {
            return [
                'success' => false,
                'message' => 'Required fields are missing',
                'code' => 400
            ];
        }

        $this->order->user_id = (int)$user_id;
        $this->order->delivery_address = $delivery_address;
        $this->order->customer_phone = $customer_phone;
        $this->order->special_notes = $special_notes ?? '';
        $this->order->payment_method = $payment_method ?? 'cash';
        $this->order->total_amount = (float)$total_amount;
        $this->order->status = 'confirmed';

        $result = $this->order->create();
        return array_merge($result, ['code' => $result['success'] ? 201 : 400]);
    }

    public function getOrderById($id) {
        $id = (int)$id;
        $order = $this->order->getOrderById($id);

        if (!$order) {
            return [
                'success' => false,
                'message' => 'Order not found',
                'code' => 404
            ];
        }

        return [
            'success' => true,
            'order' => $order,
            'code' => 200
        ];
    }

    public function getOrdersByUserId($user_id, $limit = 5) {
        $user_id = (int)$user_id;
        $limit = (int)$limit;

        $orders = $this->order->getOrdersByUserId($user_id, $limit);

        return [
            'success' => true,
            'data' => $orders,
            'code' => 200
        ];
    }

    public function getAllOrders($limit = 50) {
        $limit = (int)$limit;
        $orders = $this->order->getAllOrders($limit);

        return [
            'success' => true,
            'orders' => $orders,
            'code' => 200
        ];
    }

    public function getOrderStats() {
        $stats = $this->order->getOrderStats();

        return [
            'success' => true,
            'stats' => $stats,
            'code' => 200
        ];
    }

    public function updateStatus($id, $status) {
        $id = (int)$id;

        if (empty($status)) {
            return [
                'success' => false,
                'message' => 'Status is required',
                'code' => 400
            ];
        }

        $valid_statuses = ['pending', 'confirmed', 'processing', 'preparing', 'out_for_delivery', 'delivered', 'cancelled'];
        if (!in_array($status, $valid_statuses)) {
            return [
                'success' => false,
                'message' => 'Invalid status',
                'code' => 400
            ];
        }

        $result = $this->order->updateStatus($id, $status);
        return array_merge($result, ['code' => $result['success'] ? 200 : 400]);
    }

    public function delete($id) {
        $id = (int)$id;
        $result = $this->order->delete($id);
        return array_merge($result, ['code' => $result['success'] ? 200 : 400]);
    }
}
?>
