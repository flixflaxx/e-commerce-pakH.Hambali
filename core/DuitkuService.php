<?php

namespace App\core;

require_once __DIR__ . '/../vendor/duitkupg/duitku-php/Duitku.php';

class DuitkuService {

    private \Duitku\Config $config;

    public function __construct() {
        $this->config = new \Duitku\Config(
            DUITKU_API_KEY,
            DUITKU_MERCHANT_CODE,
            DUITKU_SANDBOX,
            false, // sanitized mode off agar tidak strip karakter
            false  // log off
        );
    }

    /**
     * Dapatkan daftar metode pembayaran Duitku
     */
    public function getPaymentMethods(int $amount): array {
        try {
            $response = \Duitku\Api::getPaymentMethod($amount, $this->config);
            $data = json_decode($response, true);
            return $data['paymentFee'] ?? [];
        } catch (\Exception $e) {
            return [];
        }
    }

    /**
     * Buat invoice Duitku API (Native V2)
     * Return: array response dari API (vaNumber, qrString, etc.)
     */
    public function createInvoiceApi(array $order, array $items, string $email, string $paymentMethod): array {
        $nameParts = explode(' ', $order['recipient_name'], 2);
        $firstName = $nameParts[0];
        $lastName  = $nameParts[1] ?? '';

        $address = [
            'firstName'   => $firstName,
            'lastName'    => $lastName,
            'address'     => $order['address'],
            'city'        => '-',
            'postalCode'  => '00000',
            'phone'       => $order['phone'],
            'countryCode' => 'ID',
        ];

        $customerDetail = [
            'firstName'       => $firstName,
            'lastName'        => $lastName,
            'email'           => $email,
            'phoneNumber'     => $order['phone'],
            'billingAddress'  => $address,
            'shippingAddress' => $address,
        ];

        $itemDetails = array_map(fn($item) => [
            'name'     => $item['product_name'] ?? $item['name'],
            'price'    => (int)$item['price'],
            'quantity' => (int)$item['quantity'],
        ], $items);

        $shippingCost = (int)($order['shipping_cost'] ?? 0);
        if ($shippingCost > 0) {
            $service = $order['shipping_service'] ?? 'Pengiriman';
            $itemDetails[] = [
                'name'     => 'Ongkos Kirim JNE ' . $service,
                'price'    => $shippingCost,
                'quantity' => 1,
            ];
        }

        $itemTotal = array_sum(array_map(
            fn($i) => (int)$i['price'] * (int)$i['quantity'],
            $itemDetails
        ));
        $paymentAmount = (int)$order['total_amount'];

        if ($itemTotal !== $paymentAmount && !empty($itemDetails)) {
            $diff = $paymentAmount - $itemTotal;
            if ($diff > 0) {
                $itemDetails[] = [
                    'name'     => 'Biaya Lainnya',
                    'price'    => $diff,
                    'quantity' => 1,
                ];
            } else if ($diff < 0) {
                $itemDetails[] = [
                    'name'     => 'Diskon',
                    'price'    => $diff,
                    'quantity' => 1,
                ];
            }
        }

        $params = [
            'paymentAmount'   => (int)$order['total_amount'],
            'paymentMethod'   => $paymentMethod,
            'merchantOrderId' => $order['order_code'],
            'productDetails'  => 'Pembayaran ' . APP_NAME . ' - ' . $order['order_code'],
            'additionalParam' => '',
            'merchantUserInfo'=> '',
            'customerVaName'  => $order['recipient_name'],
            'email'           => $email,
            'phoneNumber'     => $order['phone'],
            'itemDetails'     => $itemDetails,
            'customerDetail'  => $customerDetail,
            'callbackUrl'     => BASE_URL . '/payment/callback',
            'returnUrl'       => BASE_URL . '/orders/confirm/' . $order['order_code'],
            'expiryPeriod'    => 1440,
        ];

        $response = \Duitku\Api::createInvoice($params, $this->config);
        $data = json_decode($response, true);

        if (!$data || (isset($data['statusCode']) && $data['statusCode'] !== '00')) {
            throw new \Exception('Gagal menghubungi payment gateway: ' . ($data['statusMessage'] ?? 'Unknown error'));
        }

        return $data;
    }

    /**
     * Cek status transaksi
     * statusCode: "00" = sukses, "01" = pending, lainnya = gagal
     */
    public function checkStatus(string $merchantOrderId): array {
        $response = \Duitku\Api::transactionStatus($merchantOrderId, $this->config);
        $data = json_decode($response, true);
        return $data ?? [];
    }

    /**
     * Handle callback dari Duitku
     */
    public function handleCallback(): array {
        $response = \Duitku\Api::callback($this->config);
        return json_decode($response, true) ?? [];
    }
}
