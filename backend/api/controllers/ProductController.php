<?php
require_once __DIR__ . '/../models/Product.php';

class ProductController {
    public function index(): void
    {
        $products = Product::all();
        // Decode notes for each product
        foreach ($products as $product) {
            $product->top_notes = json_decode($product->top_notes);
            $product->middle_notes = json_decode($product->middle_notes);
            $product->base_notes = json_decode($product->base_notes);
        }

        echo json_encode($products);
    }

    public function show($id): void
    {
        $product = Product::find($id);
        if ($product) {
            // Decode JSON fields to arrays
            $product->top_notes = json_decode($product->top_notes);
            $product->middle_notes = json_decode($product->middle_notes);
            $product->base_notes = json_decode($product->base_notes);
            echo json_encode($product);
        } else {
            http_response_code(404);
            echo json_encode(['message' => 'Product not found']);
        }
    }
}