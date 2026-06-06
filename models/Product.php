<?php

namespace App\models;

use App\core\Model;

class Product extends Model {
    public function findAll(array $filters = []): array {
        $sql = 'SELECT * FROM products WHERE 1=1';
        $params = [];
        if (!empty($filters['category'])) {
            $sql .= ' AND category = ?';
            $params[] = $filters['category'];
        }
        if (!empty($filters['search'])) {
            $sql .= ' AND name LIKE ?';
            $params[] = '%' . $filters['search'] . '%';
        }
        $sql .= ' ORDER BY created_at DESC';
        return $this->query($sql, $params)->fetchAll();
    }

    public function findById(int $id): array|false {
        return $this->query('SELECT * FROM products WHERE id = ?', [$id])->fetch();
    }

    public function findByName(string $name): array|false {
        return $this->query('SELECT * FROM products WHERE name = ?', [$name])->fetch();
    }

    public function findActive(): array {
        return $this->query('SELECT * FROM products WHERE is_active = 1 ORDER BY created_at DESC')->fetchAll();
    }

    public function create(array $data): int {
        $this->query(
            'INSERT INTO products (name, description, price, stock, weight, sizes, category, image, is_active) VALUES (?,?,?,?,?,?,?,?,?)',
            [$data['name'], $data['description'], $data['price'], $data['stock'], $data['weight'] ?? 500, $data['sizes'] ?? null, $data['category'], $data['image'] ?? null, $data['is_active'] ?? 1]
        );
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool {
        $fields = [];
        $params = [];
        foreach (['name','description','price','stock','weight','sizes','category','image','is_active'] as $col) {
            if (array_key_exists($col, $data)) {
                $fields[] = "$col = ?";
                $params[] = $data[$col];
            }
        }
        if (empty($fields)) return false;
        $params[] = $id;
        $this->query('UPDATE products SET ' . implode(', ', $fields) . ' WHERE id = ?', $params);
        return true;
    }

    public function delete(int $id): bool {
        $this->query('DELETE FROM products WHERE id = ?', [$id]);
        return true;
    }

    public function countActive(): int {
        return (int)$this->query('SELECT COUNT(*) FROM products WHERE is_active = 1')->fetchColumn();
    }

    /**
     * Kurangi stok produk saat order dibuat.
     * Menggunakan atomic UPDATE agar tidak race condition.
     */
    public function decreaseStock(int $productId, int $qty): void {
        $this->query(
            'UPDATE products SET stock = GREATEST(0, stock - ?) WHERE id = ?',
            [$qty, $productId]
        );
    }

    /**
     * Kembalikan stok produk saat order dibatalkan/gagal.
     */
    public function restoreStock(int $productId, int $qty): void {
        $this->query(
            'UPDATE products SET stock = stock + ? WHERE id = ?',
            [$qty, $productId]
        );
    }

    /**
     * Kurangi stok untuk banyak item sekaligus (dalam transaksi).
     */
    public function decreaseStockBatch(array $items): void {
        $this->db->beginTransaction();
        try {
            foreach ($items as $item) {
                $this->decreaseStock((int)$item['product_id'], (int)$item['quantity']);
            }
            $this->db->commit();
        } catch (\Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    /**
     * Kembalikan stok untuk banyak item sekaligus.
     */
    public function restoreStockBatch(array $items): void {
        $this->db->beginTransaction();
        try {
            foreach ($items as $item) {
                $this->restoreStock((int)$item['product_id'], (int)$item['quantity']);
            }
            $this->db->commit();
        } catch (\Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
}
