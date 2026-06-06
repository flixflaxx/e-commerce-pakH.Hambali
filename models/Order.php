<?php

namespace App\models;

use App\core\Model;

class Order extends Model {
    public function create(array $data): int {
        $this->query(
            'INSERT INTO orders (order_code, user_id, recipient_name, address, phone, payment_method, total_amount, shipping_cost, shipping_service, destination_city_id, destination_city, status, duitku_reference, payment_url, va_number) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)',
            [
                $data['order_code'], $data['user_id'], $data['recipient_name'],
                $data['address'], $data['phone'], $data['payment_method'],
                $data['total_amount'], $data['shipping_cost'] ?? 0,
                $data['shipping_service'] ?? null,
                $data['destination_city_id'] ?? null,
                $data['destination_city'] ?? null,
                $data['status'] ?? 'pending',
                $data['duitku_reference'] ?? null,
                $data['payment_url'] ?? null,
                $data['va_number'] ?? null,
            ]
        );
        return (int)$this->db->lastInsertId();
    }

    public function updatePayment(int $id, string $reference, string $paymentUrl, ?string $vaNumber = null): void {
        $this->query(
            'UPDATE orders SET duitku_reference=?, payment_url=?, va_number=? WHERE id=?',
            [$reference, $paymentUrl, $vaNumber, $id]
        );
    }

    public function findByCode(string $code): array|false {
        return $this->query('SELECT * FROM orders WHERE order_code = ?', [$code])->fetch();
    }

    public function findById(int $id): array|false {
        return $this->query('SELECT * FROM orders WHERE id = ?', [$id])->fetch();
    }

    public function findByUserId(int $userId): array {
        return $this->query('SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC', [$userId])->fetchAll();
    }

    public function findAll(): array {
        return $this->query('SELECT o.*, u.name as user_name, u.email as user_email FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC')->fetchAll();
    }

    public function updateStatus(int $id, string $status): bool {
        $valid = ['pending', 'paid', 'failed', 'shipped', 'done'];
        if (!in_array($status, $valid)) return false;
        $this->query('UPDATE orders SET status = ? WHERE id = ?', [$status, $id]);
        return true;
    }

    public function generateOrderCode(): string {
        return 'ORD-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));
    }

    public function totalRevenue(): float {
        return (float)$this->query("SELECT COALESCE(SUM(total_amount),0) FROM orders WHERE status != 'failed'")->fetchColumn();
    }

    public function countAll(): int {
        return (int)$this->query('SELECT COUNT(*) FROM orders')->fetchColumn();
    }

    public function salesLast7Days(): array {
        return $this->query(
            "SELECT DATE(created_at) as date, COUNT(*) as total_orders, COALESCE(SUM(total_amount),0) as revenue
             FROM orders
             WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 6 DAY) AND status != 'failed'
             GROUP BY DATE(created_at)
             ORDER BY date ASC"
        )->fetchAll();
    }

    public function salesLast30Days(): array {
        return $this->query(
            "SELECT DATE(created_at) as date, COUNT(*) as total_orders, COALESCE(SUM(total_amount),0) as revenue
             FROM orders
             WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 29 DAY) AND status != 'failed'
             GROUP BY DATE(created_at)
             ORDER BY date ASC"
        )->fetchAll();
    }

    public function recentOrders(int $limit = 5): array {
        return $this->query(
            "SELECT o.*, u.name as user_name, u.email as user_email FROM orders o
             JOIN users u ON o.user_id = u.id
             ORDER BY o.created_at DESC LIMIT ?",
            [$limit]
        )->fetchAll();
    }

    public function countByStatus(): array {
        return $this->query(
            "SELECT status, COUNT(*) as total FROM orders GROUP BY status"
        )->fetchAll();
    }

    public function reportRevenue(string $from, string $to): array {
        return $this->query(
            "SELECT
                DATE(o.created_at) AS tanggal,
                COUNT(o.id)        AS jumlah_order,
                COALESCE(SUM(oi_count.item_count), 0) AS jumlah_item,
                SUM(CASE WHEN o.status IN ('paid','shipped','done') THEN o.total_amount ELSE 0 END) AS pendapatan,
                SUM(CASE WHEN o.status = 'pending' THEN o.total_amount ELSE 0 END) AS pending,
                SUM(CASE WHEN o.status = 'failed'  THEN o.total_amount ELSE 0 END) AS gagal,
                SUM(o.total_amount) AS total_semua
             FROM orders o
             LEFT JOIN (
                SELECT order_id, SUM(quantity) AS item_count
                FROM order_items GROUP BY order_id
             ) oi_count ON oi_count.order_id = o.id
             WHERE DATE(o.created_at) BETWEEN ? AND ?
             GROUP BY DATE(o.created_at)
             ORDER BY tanggal ASC",
            [$from, $to]
        )->fetchAll();
    }

    public function reportOrders(string $from, string $to): array {
        return $this->query(
            "SELECT
                o.order_code,
                u.name           AS nama_customer,
                u.email          AS email,
                o.recipient_name AS nama_penerima,
                o.phone          AS no_hp,
                o.address        AS alamat,
                o.payment_method AS metode_bayar,
                o.total_amount   AS total,
                o.status,
                o.created_at     AS tanggal
             FROM orders o
             JOIN users u ON o.user_id = u.id
             WHERE DATE(o.created_at) BETWEEN ? AND ?
             ORDER BY o.created_at DESC",
            [$from, $to]
        )->fetchAll();
    }

    public function reportSales(string $from, string $to): array {
        return $this->query(
            "SELECT
                oi.product_name  AS nama_produk,
                SUM(oi.quantity) AS total_terjual,
                SUM(oi.subtotal) AS total_pendapatan,
                AVG(oi.price)    AS harga_rata_rata,
                COUNT(DISTINCT o.id) AS jumlah_order
             FROM order_items oi
             JOIN orders o ON oi.order_id = o.id
             WHERE DATE(o.created_at) BETWEEN ? AND ?
               AND o.status != 'failed'
             GROUP BY oi.product_name
             ORDER BY total_terjual DESC",
            [$from, $to]
        )->fetchAll();
    }
}
