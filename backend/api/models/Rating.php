<?php
require_once(__DIR__ . '/../../config/database.php');

class Rating {
    public $id;
    public $product_id;
    public $user_id;
    public $stars;
    public $comment;

    public static function create($userId, $productId, $stars, $comment) {
        global $db;
        $stmt = $db->prepare('INSERT INTO ratings (product_id, user_id, stars, comment) VALUES (:product_id, :user_id, :stars, :comment)');
        $stmt->execute([
            ':product_id' => $productId,
            ':user_id' => $userId,
            ':stars' => $stars,
            ':comment' => $comment
        ]);
        return self::find($db->lastInsertId());
    }

    public static function find($id) {
        global $db;
        $stmt = $db->prepare('SELECT * FROM ratings WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetchObject('Rating');
    }

    public static function findByProduct($productId) {
        global $db;
        $stmt = $db->prepare('SELECT r.*, c.name FROM ratings r JOIN users c ON r.user_id = c.id WHERE r.product_id = :product_id');
        $stmt->execute([':product_id' => $productId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}