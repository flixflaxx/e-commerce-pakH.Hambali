<?php

namespace App\controllers;

use App\models\Product;

class HomeController {
    public function index(): void {

        $pageTitle = APP_NAME . ' - Solusi Seragam Kualitas Terbaik';
        require __DIR__ . '/../views/home/index.php';
    }
}
