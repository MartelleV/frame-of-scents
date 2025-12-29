<?php
require_once __DIR__ . '/../models/Cart.php';

class CartController {
    public function index(): void
    {
        $userId = $_SESSION['user_id'] ?? null;
        $cart = Cart::getOrCreate($userId);
        echo json_encode($cart);
    }

    public function add(): void
    {
        $data = json_decode(file_get_contents('php://input'), true);
        $userId = $_SESSION['user_id'] ?? null;
        $cart = Cart::getOrCreate($userId);
        $cart->addProduct($data['product_id'], $data['quantity']);
        echo json_encode(['message' => 'Product added to cart', 'cart' => $cart]);
    }

    public function update(): void
    {
        $data = json_decode(file_get_contents('php://input'), true);
        $userId = $_SESSION['user_id'] ?? null;
        $cart = Cart::getOrCreate($userId);
        $cart->updateQuantity($data['product_id'], $data['quantity']);
        echo json_encode(['message' => 'Cart updated', 'cart' => $cart]);
    }

    public function remove(): void
    {
        $data = json_decode(file_get_contents('php://input'), true);
        $userId = $_SESSION['user_id'] ?? null;
        $cart = Cart::getOrCreate($userId);
        $cart->removeProduct($data['product_id']);
        echo json_encode(['message' => 'Product removed from cart', 'cart' => $cart]);
    }
}