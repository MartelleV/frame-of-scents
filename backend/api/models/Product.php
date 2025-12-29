<?php
require_once(__DIR__ . '/../../config/database.php');

class Product {
    public $id;
    public $name;
    public $description;
    public $price;
    public $img_src;

    public static function all(): array
    {
        global $db;
        $stmt = $db->query('SELECT * FROM products');
        return $stmt->fetchAll(PDO::FETCH_CLASS, 'Product');
    }

    public static function find($id) {
        global $db;
        $stmt = $db->prepare('SELECT * FROM products WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetchObject('Product');
    }

    public function save(): void
    {
        global $db;
        $stmt = $db->prepare('INSERT INTO products (name, description, price, img_src) VALUES (:name, :description, :price, :img_src)');
        $stmt->execute([
            ':name' => $this->name,
            ':description' => $this->description,
            ':price' => $this->price,
            ':image' => $this->img_src
        ]);
        $this->id = $db->lastInsertId();
    }
}