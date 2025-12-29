<?php
require_once(__DIR__ . '/../../config/database.php');

class Order {
    public $id;
    public $user_id;
    public $status;
    public $total_amount;
    public $shipping_address;
    public $created_at;
    public $updated_at;
    public $items = [];
    public $user = []; // User info as public properties for binding in frontend

    public static function all(): array
    {
        global $db;
        $stmt = $db->query('
            SELECT o.*, u.name AS user_name 
            FROM orders o 
            JOIN users u ON o.user_id = u.id 
            ORDER BY o.created_at ASC
        ');
        $orders = $stmt->fetchAll(PDO::FETCH_CLASS, 'Order');
        foreach ($orders as $order) {
            $order->loadItems();
        }
        return $orders;
    }

    public static function find($id): ?Order
    {
        global $db;

        // Join users to get user data with the order
        $stmt = $db->prepare('
            SELECT 
                o.*, 
                u.username, 
                u.name AS user_name, 
                u.email, 
                u.avatar 
            FROM orders o
            JOIN users u ON o.user_id = u.id
            WHERE o.id = :id
        ');
        $stmt->execute([':id' => $id]);
        $orderData = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$orderData) return null;

        $order = new self();
        foreach ($orderData as $key => $value) {
            if (property_exists($order, $key)) {
                $order->$key = $value;
            }
        }

        // Attach nested user info
        $order->user = [
            'id' => $orderData['user_id'],
            'username' => $orderData['username'],
            'name' => $orderData['user_name'],
            'email' => $orderData['email'],
            'avatar' => $orderData['avatar']
        ];

        $order->loadItems();
        return $order;
    }

    public static function findByUser($userId): array
    {
        global $db;
        $stmt = $db->prepare('SELECT * FROM orders WHERE user_id = :user_id');
        $stmt->execute([':user_id' => $userId]);
        $orders = $stmt->fetchAll(PDO::FETCH_CLASS, 'Order');
        foreach ($orders as $order) {
            $order->loadItems();
        }
        return $orders;
    }

    public function loadItems(): void
    {
        global $db;
        $stmt = $db->prepare('
            SELECT oi.*, p.name, p.brand, p.img_src
            FROM order_items oi
            JOIN products p ON oi.product_id = p.id
            WHERE oi.order_id = :order_id
        ');
        $stmt->execute([':order_id' => $this->id]);
        $this->items = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function createFromCart($cart, $userId, $data): ?Order
    {
        global $db;

        $total = array_reduce($cart->items, fn($sum, $item) => $sum + ($item['price'] * $item['quantity']), 0);

        $stmt = $db->prepare('
            INSERT INTO orders (user_id, status, total_amount, shipping_address)
            VALUES (:user_id, "pending", :total_amount, :shipping_address)
        ');
        $stmt->execute([
            ':user_id' => $userId,
            ':total_amount' => $total,
            ':shipping_address' => $data['shipping_address'] ?? ''
        ]);
        $orderId = $db->lastInsertId();

        foreach ($cart->items as $item) {
            $stmt = $db->prepare('
                INSERT INTO order_items (order_id, product_id, quantity, price)
                VALUES (:order_id, :product_id, :quantity, :price)
            ');
            $stmt->execute([
                ':order_id' => $orderId,
                ':product_id' => $item['product_id'],
                ':quantity' => $item['quantity'],
                ':price' => $item['price']
            ]);
        }

        return self::find($orderId);
    }

    public function updateStatus($status): void
    {
        global $db;
        $stmt = $db->prepare('UPDATE orders SET status = :status WHERE id = :id');
        $stmt->execute([
            ':status' => $status,
            ':id' => $this->id
        ]);
        $this->status = $status;
    }
}