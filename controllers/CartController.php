<?php

namespace App\controllers;

use App\core\{Auth, Csrf};
use App\models\Product;

class CartController {
    public function index(): void {
        Auth::requireLogin();
        $cart = $_SESSION['cart'] ?? ['items' => [], 'total' => 0];
        require __DIR__ . '/../views/cart/index.php';
    }

    public function add(): void {
        Auth::requireLogin();
        header('Content-Type: application/json');

        if (!Csrf::validate($_POST['_csrf'] ?? '')) {
            echo json_encode(['success' => false, 'message' => 'Token tidak valid.']);
            return;
        }

        $productId = (int)($_POST['product_id'] ?? 0);
        $size      = trim($_POST['size'] ?? '');
        $product   = (new Product())->findById($productId);

        if (!$product || !$product['is_active'] || $product['stock'] < 1) {
            echo json_encode(['success' => false, 'message' => 'Produk tidak tersedia.']);
            return;
        }

        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = ['items' => [], 'total' => 0];
        }

        // Key unik: product_id + size (agar S dan M bisa beda item)
        $itemKey = $productId . ($size ? '_' . $size : '');
        $items   = &$_SESSION['cart']['items'];

        if (isset($items[$itemKey])) {
            $items[$itemKey]['quantity']++;
        } else {
            $items[$itemKey] = [
                'product_id' => $productId,
                'name'       => $product['name'],
                'price'      => (float)$product['price'],
                'quantity'   => 1,
                'image'      => $product['image'],
                'size'       => $size ?: null,
            ];
        }

        $_SESSION['cart']['total'] = $this->calcTotal($items);
        echo json_encode(['success' => true, 'count' => count($items), 'message' => 'Produk ditambahkan ke keranjang.']);
    }

    public function update(): void {
        Auth::requireLogin();
        header('Content-Type: application/json');

        if (!Csrf::validate($_POST['_csrf'] ?? '')) {
            echo json_encode(['success' => false, 'message' => 'Token tidak valid.']);
            return;
        }

        $itemKey = $_POST['item_key'] ?? (string)(int)($_POST['product_id'] ?? 0);
        $qty     = (int)($_POST['quantity'] ?? 0);

        if (!isset($_SESSION['cart']['items'][$itemKey])) {
            echo json_encode(['success' => false, 'message' => 'Item tidak ditemukan.']);
            return;
        }

        if ($qty <= 0) {
            unset($_SESSION['cart']['items'][$itemKey]);
        } else {
            $_SESSION['cart']['items'][$itemKey]['quantity'] = $qty;
        }

        $_SESSION['cart']['total'] = $this->calcTotal($_SESSION['cart']['items']);
        echo json_encode(['success' => true, 'total' => $_SESSION['cart']['total'], 'count' => count($_SESSION['cart']['items'])]);
    }

    public function remove(): void {
        Auth::requireLogin();
        header('Content-Type: application/json');

        if (!Csrf::validate($_POST['_csrf'] ?? '')) {
            echo json_encode(['success' => false, 'message' => 'Token tidak valid.']);
            return;
        }

        $itemKey = $_POST['item_key'] ?? (string)(int)($_POST['product_id'] ?? 0);
        unset($_SESSION['cart']['items'][$itemKey]);
        $_SESSION['cart']['total'] = $this->calcTotal($_SESSION['cart']['items'] ?? []);
        $count = count($_SESSION['cart']['items'] ?? []);
        echo json_encode(['success' => true, 'total' => $_SESSION['cart']['total'], 'count' => $count]);
    }

    private function calcTotal(array $items): float {
        return array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $items));
    }
}
