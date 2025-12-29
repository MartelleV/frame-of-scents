<?php
require_once(__DIR__ . '/../../config/database.php');

class Cart {
    public $id;
    public $user_id;
    public $items = [];

    public static function getOrCreate($userId) {
        global $db;
        if ($userId) {
            $stmt = $db->prepare('SELECT * FROM carts WHERE user_id = :user_id');
            $stmt->execute([':user_id' => $userId]);
            $cart = $stmt->fetchObject('Cart');
            if (!$cart) {
                $stmt = $db->prepare('INSERT INTO carts (user_id) VALUES (:user_id)');
                $stmt->execute([':user_id' => $userId]);
                $cart = new Cart();
                $cart->id = $db->lastInsertId();
                $cart->user_id = $userId;
            }
        } else {
            $cart = new Cart();
            $cart->id = null;
        }
        $cart->loadItems();
        return $cart;
    }

    public function loadItems(): void
    {
        global $db;
        if ($this->id) {
            $stmt = $db->prepare('SELECT ci.*, p.name, p.price FROM cart_items ci JOIN products p ON ci.product_id = p.id WHERE ci.cart_id = :cart_id');
            $stmt->execute([':cart_id' => $this->id]);
            $this->items = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    }

    public function addProduct($productId, $quantity): void
    {
        global $db;
        if ($this->id) {
            $stmt = $db->prepare('INSERT INTO cart_items (cart_id, product_id, quantity) VALUES (:cart_id, :product_id, :quantity) ON DUPLICATE KEY UPDATE quantity = quantity + :quantity');
            $stmt->execute([':cart_id' => $this->id, ':product_id' => $productId, ':quantity' => $quantity]);
        } else {
            $existing = array_filter($this->items, fn($item) => $item['product_id'] == $productId);
            if ($existing) {
                $this->items[array_key_first($existing)]['quantity'] += $quantity;
            } else {
                $product = Product::find($productId);
                $this->items[] = ['product_id' => $productId, 'quantity' => $quantity, 'name' => $product->name, 'price' => $product->price];
            }
        }
        $this->loadItems();
    }

    public function updateQuantity($productId, $quantity): void
    {
        global $db;
        if ($this->id) {
            $stmt = $db->prepare('UPDATE cart_items SET quantity = :quantity WHERE cart_id = :cart_id AND product_id = :product_id');
            $stmt->execute([':quantity' => $quantity, ':cart_id' => $this->id, ':product_id' => $productId]);
            $this->loadItems();
        }
    }

    public function removeProduct($productId): void
    {
        global $db;
        if ($this->id) {
            $stmt = $db->prepare('DELETE FROM cart_items WHERE cart_id = :cart_id AND product_id = :product_id');
            $stmt->execute([':cart_id' => $this->id, ':product_id' => $productId]);
            $this->loadItems();
        } else {
            $this->items = array_filter($this->items, fn($item) => $item['product_id'] != $productId);
        }
    }

    public function clear(): void
    {
        global $db;
        if ($this->id) {
            $stmt = $db->prepare('DELETE FROM cart_items WHERE cart_id = :cart_id');
            $stmt->execute([':cart_id' => $this->id]);
            $this->loadItems();
        } else {
            $this->items = [];
        }
    }
}