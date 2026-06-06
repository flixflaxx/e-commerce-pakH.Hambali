<?php

namespace App\controllers;

use App\core\{Auth, Csrf, Session, Validator, DuitkuService};
use App\models\{Order, OrderItem};

class OrderController {
    private Order $order;
    private OrderItem $orderItem;

    public function __construct() {
        $this->order     = new Order();
        $this->orderItem = new OrderItem();
    }

    public function checkout(): void {
        Auth::requireLogin();
        $cart = $_SESSION['cart'] ?? ['items' => [], 'total' => 0];
        if (empty($cart['items'])) redirect('/cart');
        require __DIR__ . '/../views/orders/checkout.php';
    }

    public function store(): void {
        Auth::requireLogin();

        if (!Csrf::validate($_POST['_csrf'] ?? '')) {
            Session::flash('error', 'Token tidak valid.');
            redirect('/checkout');
        }

        $v = Validator::make($_POST, [
            'recipient_name'      => 'required|max:100',
            'address'             => 'required',
            'phone'               => 'required|regex:/^[0-9+\-\s]{8,20}$/',
            'payment_method'      => 'required',
            'destination_city_id' => 'required|numeric',
            'shipping_service'    => 'required',
        ]);

        if ($v->fails()) {
            Session::flash('errors', $v->errors());
            Session::flash('old', $_POST);
            redirect('/checkout');
        }

        $paymentMethod = $_POST['payment_method'] ?? '';
        if (empty($paymentMethod)) {
            Session::flash('error', 'Metode pembayaran tidak valid.');
            redirect('/checkout');
        }

        $dbPaymentMethod = ($paymentMethod === 'cod') ? 'cod' : 'transfer';

        $cart = $_SESSION['cart'] ?? ['items' => [], 'total' => 0];
        if (empty($cart['items'])) redirect('/cart');

        $shippingCost    = max(0, (int)($_POST['shipping_cost'] ?? 0));
        $shippingService = trim($_POST['shipping_service'] ?? '');
        $destCityId      = (int)($_POST['destination_city_id'] ?? 0);
        $destCity        = trim($_POST['destination_city'] ?? '');
        $totalAmount     = $cart['total'] + $shippingCost;

        $user      = Auth::user();
        $orderCode = $this->order->generateOrderCode();

        $orderId = $this->order->create([
            'order_code'          => $orderCode,
            'user_id'             => $user['id'],
            'recipient_name'      => $_POST['recipient_name'],
            'address'             => $_POST['address'],
            'phone'               => $_POST['phone'],
            'payment_method'      => $dbPaymentMethod,
            'total_amount'        => $totalAmount,
            'shipping_cost'       => $shippingCost,
            'shipping_service'    => $shippingService ?: null,
            'destination_city_id' => $destCityId ?: null,
            'destination_city'    => $destCity ?: null,
            'status'              => 'pending',
        ]);

        $this->orderItem->createBatch($orderId, array_values($cart['items']));

        // Kurangi stok produk yang dipesan
        (new \App\models\Product())->decreaseStockBatch(array_values($cart['items']));

        $_SESSION['cart'] = ['items' => [], 'total' => 0];

        // Jika selain COD → buat invoice Duitku Native API
        if ($dbPaymentMethod === 'transfer') {
            try {
                $orderData = $this->order->findById($orderId);
                $items     = $this->orderItem->findByOrderId($orderId);
                $duitku    = new DuitkuService();
                $result    = $duitku->createInvoiceApi($orderData, $items, $user['email'], $paymentMethod);

                if (isset($result['statusCode']) && $result['statusCode'] === '00') {
                    $this->order->updatePayment(
                        $orderId,
                        $result['reference'] ?? '',
                        $result['paymentUrl'] ?? '',
                        $result['vaNumber'] ?? null
                    );
                } else {
                    Session::flash('error', 'Gagal membuat invoice pembayaran: ' . ($result['statusMessage'] ?? 'Unknown error'));
                }
            } catch (\Exception $e) {
                Session::flash('error', 'Payment gateway error: ' . $e->getMessage());
            }
        }

        redirect('/orders/confirm/' . $orderCode);
    }

    public function confirm(string $orderCode): void {
        Auth::requireLogin();
        $order = $this->order->findByCode($orderCode);
        if (!$order || $order['user_id'] != Auth::user()['id']) {
            http_response_code(403); echo '<h1>Akses ditolak</h1>'; return;
        }

        // Cek status terbaru dari Duitku jika transfer dan masih pending
        if ($order['payment_method'] === 'transfer' && $order['status'] === 'pending' && !empty($order['duitku_reference'])) {
            try {
                $duitku = new DuitkuService();
                $status = $duitku->checkStatus($orderCode);
                if (isset($status['statusCode']) && $status['statusCode'] === '00') {
                    $this->order->updateStatus($order['id'], 'paid');
                    $order['status'] = 'paid';
                }
            } catch (\Exception $e) {
                // Abaikan error cek status
            }
        }

        $items = $this->orderItem->findByOrderId($order['id']);
        require __DIR__ . '/../views/orders/confirm.php';
    }

    public function paymentCallback(): void {
        // Endpoint callback dari Duitku (POST)
        try {
            $duitku   = new DuitkuService();
            $notif    = $duitku->handleCallback();

            $orderCode  = $notif['merchantOrderId'] ?? '';
            $resultCode = $notif['resultCode'] ?? '';

            if ($orderCode) {
                $order = $this->order->findByCode($orderCode);
                if ($order) {
                    if ($resultCode === '00' && $order['status'] === 'pending') {
                        $this->order->updateStatus($order['id'], 'paid');
                    } elseif ($resultCode === '02' && $order['status'] === 'pending') {
                        $this->order->updateStatus($order['id'], 'failed');
                    }
                }
            }

            http_response_code(200);
            echo 'OK';
        } catch (\Exception $e) {
            http_response_code(400);
            echo $e->getMessage();
        }
    }

    public function checkPayment(string $orderCode): void {
        Auth::requireLogin();
        header('Content-Type: application/json');

        $order = $this->order->findByCode($orderCode);
        if (!$order || $order['user_id'] != Auth::user()['id']) {
            echo json_encode(['success' => false, 'message' => 'Order tidak ditemukan.']);
            return;
        }

        try {
            $duitku = new DuitkuService();
            $status = $duitku->checkStatus($orderCode);

            if (isset($status['statusCode'])) {
                if ($status['statusCode'] === '00' && $order['status'] === 'pending') {
                    $this->order->updateStatus($order['id'], 'paid');
                    echo json_encode(['success' => true, 'status' => 'paid', 'message' => 'Pembayaran berhasil dikonfirmasi!']);
                    return;
                }
                echo json_encode(['success' => true, 'status' => $order['status'], 'statusCode' => $status['statusCode']]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Gagal cek status.']);
            }
        } catch (\Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function pay(string $orderCode): void {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Akses ditolak.']);
    }

    public function history(): void {
        Auth::requireLogin();
        $orders = $this->order->findByUserId(Auth::user()['id']);
        require __DIR__ . '/../views/orders/history.php';
    }

    public function show(int $id): void {
        Auth::requireLogin();
        $order = $this->order->findById($id);
        if (!$order || $order['user_id'] != Auth::user()['id']) {
            http_response_code(403); echo '<h1>Akses ditolak</h1>'; return;
        }
        $items = $this->orderItem->findByOrderId($id);
        require __DIR__ . '/../views/orders/detail.php';
    }

    public function paymentMethods(): void {
        header('Content-Type: application/json');
        $amount = (int)($_POST['amount'] ?? 0);
        if ($amount <= 0) {
            echo json_encode(['success' => false, 'data' => []]);
            return;
        }
        
        try {
            $duitku = new DuitkuService();
            $methods = $duitku->getPaymentMethods($amount);
            echo json_encode(['success' => true, 'data' => $methods]);
        } catch (\Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
    }
}
