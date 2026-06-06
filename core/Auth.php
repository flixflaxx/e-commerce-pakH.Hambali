<?php

namespace App\core;

class Auth {
    public static function check(): bool {
        return isset($_SESSION['user']);
    }

    public static function user(): array|null {
        return $_SESSION['user'] ?? null;
    }

    public static function isAdmin(): bool {
        return ($_SESSION['user']['role'] ?? '') === 'admin';
    }

    public static function requireLogin(): void {
        if (!self::check()) {
            redirect('/login');
        }
    }

    public static function requireAdmin(): void {
        if (!self::isAdmin()) {
            redirect('/');
        }
    }
}
