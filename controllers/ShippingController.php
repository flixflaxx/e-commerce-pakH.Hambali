<?php

namespace App\controllers;

use App\core\{Auth, RajaOngkirService};

class ShippingController {

    public function provinces(): void {
        header('Content-Type: application/json');
        try {
            $pdo = getDB();
            $rows = $pdo->query("SELECT id AS province_id, name AS province FROM provinces ORDER BY name ASC")->fetchAll();
            echo json_encode(['success' => true, 'data' => $rows]);
        } catch (\Throwable $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function cities($provinceId): void {
        header('Content-Type: application/json');
        try {
            $pdo  = getDB();
            $stmt = $pdo->prepare("SELECT id AS city_id, province_id, type, name AS city_name, postal_code FROM cities WHERE province_id = ? ORDER BY name ASC");
            $stmt->execute([(int)$provinceId]);
            $rows = $stmt->fetchAll();
            echo json_encode(['success' => true, 'data' => $rows]);
        } catch (\Throwable $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function cost(): void {
        Auth::requireLogin();
        header('Content-Type: application/json');

        $cityId = (int)($_POST['city_id'] ?? 0);
        $weight = (int)($_POST['weight'] ?? 500);

        if (!$cityId) {
            echo json_encode(['success' => false, 'message' => 'Kota tujuan tidak valid.']);
            return;
        }

        // Coba RajaOngkir dulu, fallback ke tarif flat jika gagal
        try {
            $ro    = new RajaOngkirService();
            $costs = $ro->getCost($cityId, $weight);
            if (!empty($costs)) {
                echo json_encode(['success' => true, 'data' => $costs, 'origin' => ORIGIN_CITY_NAME]);
                return;
            }
        } catch (\Exception $e) {
            // Fallback ke tarif flat
        }

        // Fallback: tarif flat berdasarkan berat
        $baseRate = 9000;
        $perKg    = 7000;
        $kg       = max(1, ceil($weight / 1000));
        $flat     = $baseRate + ($kg - 1) * $perKg;

        $costs = [
            ['service' => 'REG', 'description' => 'Layanan Reguler',  'cost' => $flat,        'etd' => '2-3'],
            ['service' => 'OKE', 'description' => 'Ongkos Kirim Ekonomis', 'cost' => (int)($flat * 0.8), 'etd' => '3-5'],
            ['service' => 'YES', 'description' => 'Yakin Esok Sampai', 'cost' => $flat * 2,   'etd' => '1'],
        ];

        echo json_encode(['success' => true, 'data' => $costs, 'origin' => ORIGIN_CITY_NAME, 'note' => 'tarif estimasi']);
    }
}
