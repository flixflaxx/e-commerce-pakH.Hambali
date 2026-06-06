<?php

namespace App\controllers\admin;

use App\core\{Auth, Csrf, Session};
use App\models\{Order, OrderItem};

class OrderController {
    private Order $order;

    public function __construct() {
        $this->order = new Order();
    }

    public function index(): void {
        Auth::requireAdmin();
        $orders = $this->order->findAll();
        require __DIR__ . '/../../views/admin/orders/index.php';
    }

    public function show(int $id): void {
        Auth::requireAdmin();
        $order = $this->order->findById($id);
        if (!$order) { http_response_code(404); echo '<h1>Tidak ditemukan</h1>'; return; }
        $items = (new OrderItem())->findByOrderId($id);
        require __DIR__ . '/../../views/admin/orders/show.php';
    }

    public function updateStatus(int $id): void {
        Auth::requireAdmin();
        header('Content-Type: application/json');

        if (!Csrf::validate($_POST['_csrf'] ?? '')) {
            echo json_encode(['success' => false, 'message' => 'Token tidak valid.']);
            return;
        }

        $order = $this->order->findById($id);
        if (!$order) {
            echo json_encode(['success' => false, 'message' => 'Order tidak ditemukan.']);
            return;
        }

        $newStatus = $_POST['status'] ?? '';
        $transitions = [
            'pending' => ['paid', 'failed'],
            'paid'    => ['shipped'],
            'shipped' => ['done'],
        ];

        $allowed = $transitions[$order['status']] ?? [];
        if (!in_array($newStatus, $allowed)) {
            echo json_encode(['success' => false, 'message' => 'Transisi status tidak valid.']);
            return;
        }

        $this->order->updateStatus($id, $newStatus);

        // Kembalikan stok jika pesanan dibatalkan
        if ($newStatus === 'failed') {
            $items = (new OrderItem())->findByOrderId($id);
            (new \App\models\Product())->restoreStockBatch($items);
        }

        $msg = $newStatus === 'failed' ? 'Pesanan berhasil dibatalkan.' : 'Status berhasil diperbarui.';
        echo json_encode(['success' => true, 'message' => $msg]);
    }
}
