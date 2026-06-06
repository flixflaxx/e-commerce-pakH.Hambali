<?php

namespace App\controllers\admin;

use App\core\Auth;
use App\models\{Order, Product};

class ApiController {

    public function stats(): void {
        Auth::requireAdmin();
        header('Content-Type: application/json');

        $order = new Order();
        echo json_encode([
            'totalOrders'   => $order->countAll(),
            'totalRevenue'  => $order->totalRevenue(),
            'totalProducts' => (new Product())->countActive(),
            'totalUsers'    => (new \App\models\User())->countAll(),
            'statusCounts'  => $this->buildStatusMap($order->countByStatus()),
            'recentOrders'  => $order->recentOrders(6),
        ]);
    }

    public function orders(): void {
        Auth::requireAdmin();
        header('Content-Type: application/json');

        $orders = (new Order())->findAll();
        echo json_encode(['orders' => $orders, 'total' => count($orders)]);
    }

    public function orderStatus(int $id): void {
        Auth::requireAdmin();
        header('Content-Type: application/json');

        $order = (new Order())->findById($id);
        if (!$order) { echo json_encode(['status' => null]); return; }
        echo json_encode(['status' => $order['status']]);
    }

    private function buildStatusMap(array $rows): array {
        $map = [];
        foreach ($rows as $r) $map[$r['status']] = (int)$r['total'];
        return $map;
    }
}
