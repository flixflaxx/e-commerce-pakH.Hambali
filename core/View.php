<?php

namespace App\core;

class View {
    public static function render(string $view, array $data = [], string $layout = 'main'): void {
        extract($data);
        ob_start();
        require __DIR__ . '/../views/' . $view . '.php';
        $content = ob_get_clean();
        require __DIR__ . '/../views/layouts/' . $layout . '.php';
    }
}
