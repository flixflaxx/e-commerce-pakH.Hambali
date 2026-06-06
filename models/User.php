<?php

namespace App\models;

use App\core\Model;

class User extends Model {
    public function findByEmail(string $email): array|false {
        return $this->query('SELECT * FROM users WHERE email = ?', [$email])->fetch();
    }

    public function findById(int $id): array|false {
        return $this->query('SELECT * FROM users WHERE id = ?', [$id])->fetch();
    }

    public function create(array $data): int {
        $this->query(
            'INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)',
            [$data['name'], $data['email'], $data['password'], $data['role'] ?? 'user']
        );
        return (int)$this->db->lastInsertId();
    }

    public function findAll(): array {
        return $this->query('SELECT id, name, email, role, created_at FROM users ORDER BY created_at DESC')->fetchAll();
    }

    public function updateRole(int $id, string $role): bool {
        if (!in_array($role, ['user', 'admin'])) return false;
        $this->query('UPDATE users SET role = ? WHERE id = ?', [$role, $id]);
        return true;
    }

    public function delete(int $id): bool {
        $this->db->beginTransaction();
        try {
            // Hapus order_items milik semua order user ini
            $this->query(
                'DELETE oi FROM order_items oi
                 INNER JOIN orders o ON oi.order_id = o.id
                 WHERE o.user_id = ?',
                [$id]
            );
            // Hapus orders milik user ini
            $this->query('DELETE FROM orders WHERE user_id = ?', [$id]);
            // Hapus user
            $this->query('DELETE FROM users WHERE id = ?', [$id]);
            $this->db->commit();
            return true;
        } catch (\Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function countAll(): int {
        return (int)$this->query('SELECT COUNT(*) FROM users')->fetchColumn();
    }
}
