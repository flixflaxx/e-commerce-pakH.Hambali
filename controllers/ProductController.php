<?php

namespace App\controllers;

use App\models\Product;

class ProductController {
    private Product $product;

    public function __construct() {
        $this->product = new Product();
    }

    public function index(): void {
        $products = $this->product->findActive();
        $categories = array_unique(array_column($products, 'category'));
        require __DIR__ . '/../views/products/index.php';
    }

    public function show(int $id): void {
        $product = $this->product->findById($id);
        if (!$product || !$product['is_active']) {
            http_response_code(404);
            echo '<h1>Produk tidak ditemukan</h1>';
            return;
        }
        require __DIR__ . '/../views/products/show.php';
    }
}
