<?php

namespace App\controllers\admin;

use App\core\Auth;
use App\models\{Order, Product};

class DashboardController {
    public function index(): void {
        Auth::requireAdmin();
        $order = new Order();

        $totalProducts = (new Product())->countActive();
        $totalOrders   = $order->countAll();
        $totalRevenue  = $order->totalRevenue();
        $totalUsers    = (new \App\models\User())->countAll();
        $recentOrders  = $order->recentOrders(6);
        $statusCounts  = $order->countByStatus();

        // Build chart data — fill missing days with 0
        $raw7 = $order->salesLast7Days();
        $raw30 = $order->salesLast30Days();

        $chartData7  = self::fillDays($raw7, 7);
        $chartData30 = self::fillDays($raw30, 30);

        require __DIR__ . '/../../views/admin/dashboard.php';
    }

    private static function fillDays(array $rows, int $days): array {
        $map = [];
        foreach ($rows as $r) {
            $map[$r['date']] = ['orders' => (int)$r['total_orders'], 'revenue' => (float)$r['revenue']];
        }
        $result = [];
        for ($i = $days - 1; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-{$i} days"));
            $result[] = [
                'date'    => date('d/m', strtotime($date)),
                'orders'  => $map[$date]['orders'] ?? 0,
                'revenue' => $map[$date]['revenue'] ?? 0,
            ];
        }
        return $result;
    }
}
