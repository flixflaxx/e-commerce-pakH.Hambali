<?php

namespace App\core;

class RajaOngkirService {

    private string $apiKey;
    private string $baseUrl;

    public function __construct() {
        $this->apiKey  = RAJAONGKIR_API_KEY;
        $this->baseUrl = RAJAONGKIR_BASE_URL;
    }

    /** Ambil semua provinsi */
    public function getProvinces(): array {
        $data = $this->get('province');
        return $data['rajaongkir']['results'] ?? [];
    }

    /** Ambil kota berdasarkan provinsi */
    public function getCities(int $provinceId = 0): array {
        $endpoint = 'city' . ($provinceId ? '?province=' . $provinceId : '');
        $data = $this->get($endpoint);
        return $data['rajaongkir']['results'] ?? [];
    }

    /** Cari city_id berdasarkan nama kota */
    public function findCityId(string $cityName): ?int {
        $cities = $this->getCities();
        foreach ($cities as $city) {
            if (stripos($city['city_name'], $cityName) !== false) {
                return (int)$city['city_id'];
            }
        }
        return null;
    }

    /**
     * Hitung ongkir JNE
     * @return array [['service'=>'REG','description'=>'Layanan Reguler','cost'=>15000,'etd'=>'2-3'],...]
     */
    public function getCost(int $destinationCityId, int $weightGram): array {
        $data = $this->post('cost', [
            'origin'      => ORIGIN_CITY_ID,
            'destination' => $destinationCityId,
            'weight'      => max(1, $weightGram),
            'courier'     => 'jne',
        ]);

        $results = $data['rajaongkir']['results'][0]['costs'] ?? [];
        $costs = [];
        foreach ($results as $r) {
            $costs[] = [
                'service'     => $r['service'],
                'description' => $r['description'],
                'cost'        => (int)($r['cost'][0]['value'] ?? 0),
                'etd'         => $r['cost'][0]['etd'] ?? '-',
            ];
        }
        return $costs;
    }

    private function get(string $endpoint): array {
        $ch = curl_init($this->baseUrl . '/' . $endpoint);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['key: ' . $this->apiKey]);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        $res = curl_exec($ch);
        curl_close($ch);
        return json_decode($res, true) ?? [];
    }

    private function post(string $endpoint, array $params): array {
        $ch = curl_init($this->baseUrl . '/' . $endpoint);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($params));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'key: ' . $this->apiKey,
            'content-type: application/x-www-form-urlencoded',
        ]);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        $res = curl_exec($ch);
        curl_close($ch);
        return json_decode($res, true) ?? [];
    }
}
