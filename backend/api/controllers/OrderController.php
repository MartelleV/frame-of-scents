<?php
require_once __DIR__ . '/../models/Order.php';
require_once __DIR__ . '/../models/Cart.php';

class OrderController {
    public function index(): void
    {
        $orders = Order::findByUser($_SESSION['user_id']);
        foreach ($orders as $order) {
            $order->total_amount = (float) $order->total_amount;
        }
        
        echo json_encode($orders);
    }

    public function store(): void
    {
        $data = json_decode(file_get_contents('php://input'), true);
        $cart = Cart::getOrCreate($_SESSION['user_id']);
        $order = Order::createFromCart($cart, $_SESSION['user_id'], $data);
        $cart->clear();
        echo json_encode(['message' => 'Order placed', 'order' => $order]);
    }

    public function show($id): void
    {
        $order = Order::find($id);
        if (!$order || $order->user_id !== $_SESSION['user_id']) {
            http_response_code(404);
            echo json_encode(['message' => 'Order not found']);
            return;
        }
        echo json_encode($order);
    }

    public function updateStatus($id): void
    {
        $data = json_decode(file_get_contents('php://input'), true);
        $order = Order::find($id);
        
        if (!$order || $order->user_id !== $_SESSION['user_id']) {
            http_response_code(404);
            echo json_encode(['message' => 'Order not found']);
            return;
        }

        $order->updateStatus($data['status']);
        echo json_encode(['message' => 'Order status updated', 'order' => $order]);
    }

    public function cancel($id): void
    {
        $order = Order::find($id);
        
        if (!$order || $order->user_id !== $_SESSION['user_id']) {
            http_response_code(404);
            echo json_encode(['message' => 'Order not found']);
            return;
        }

        if ($order->status !== 'pending') {
            http_response_code(400);
            echo json_encode(['message' => 'Cannot cancel non-pending order']);
            return;
        }

        $order->updateStatus('cancelled');
        echo json_encode(['message' => 'Order cancelled', 'order' => $order]);
    }
}