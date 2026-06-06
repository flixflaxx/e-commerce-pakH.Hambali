<?php

namespace App\core;

class Csrf {
    public static function generate(): string {
        if (empty($_SESSION['_csrf'])) {
            $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_csrf'];
    }

    public static function validate(string $token): bool {
        $stored = $_SESSION['_csrf'] ?? '';
        return hash_equals($stored, $token);
    }

    public static function field(): string {
        $token = self::generate();
        return '<input type="hidden" name="_csrf" value="' . e($token) . '">';
    }
}
