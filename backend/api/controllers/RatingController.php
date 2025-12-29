<?php
require_once __DIR__ . '/../models/Rating.php';

class RatingController
{
    public function index(): void
    {
        // Basic validation
        if (empty($_GET['product_id'])) {
            http_response_code(400);
            echo json_encode(['message' => 'product_id is required']);
            return;
        }

        // Fetch all ratings for the product
        $ratings = Rating::findByProduct((int) $_GET['product_id']);

        // Always return an array
        echo json_encode($ratings, JSON_UNESCAPED_UNICODE);
    }

    public function store(): void
    {
        $data   = json_decode(file_get_contents('php://input'), true);
        $rating = Rating::create(
            $_SESSION['user_id'],
            $data['product_id'],
            $data['stars'],
            trim($data['comment'])
        );

        echo json_encode(['message' => 'Rating added', 'rating' => $rating]);
    }
}