<?php

namespace App\models;

use App\core\Model;

class OrderItem extends Model {
    public function createBatch(int $orderId, array $items): bool {
        $this->db->beginTransaction();
        try {
            foreach ($items as $item) {
                $this->query(
                    'INSERT INTO order_items (order_id, product_id, product_name, price, quantity, subtotal, size) VALUES (?,?,?,?,?,?,?)',
                    [$orderId, $item['product_id'], $item['name'], $item['price'], $item['quantity'], $item['price'] * $item['quantity'], $item['size'] ?? null]
                );
            }
            $this->db->commit();
            return true;
        } catch (\Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }

    public function findByOrderId(int $orderId): array {
        return $this->query('SELECT * FROM order_items WHERE order_id = ?', [$orderId])->fetchAll();
    }
}
