<?php
$pageTitle = 'Detail Pesanan - ' . APP_NAME;
$statusConfig = [
    'pending'  => ['color' => 'yellow', 'label' => 'Menunggu Pembayaran', 'icon' => '⏳'],
    'paid'     => ['color' => 'green',  'label' => 'Sudah Dibayar',       'icon' => '✅'],
    'failed'   => ['color' => 'red',    'label' => 'Gagal',               'icon' => '❌'],
    'shipped'  => ['color' => 'blue',   'label' => 'Sedang Dikirim',      'icon' => '🚚'],
    'done'     => ['color' => 'emerald','label' => 'Selesai',             'icon' => '✓'],
];
$cfg = $statusConfig[$order['status']] ?? ['color' => 'gray', 'label' => $order['status'], 'icon' => '•'];
ob_start();
?>
<div class="max-w-2xl mx-auto">
    <a href="<?= BASE_URL ?>/orders/history" class="inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-blue-600 transition mb-5">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Riwayat Pesanan
    </a>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden fade-up animate-in">

        <!-- Header -->
        <div class="bg-gradient-to-r from-slate-700 to-slate-600 px-6 py-5 flex items-center justify-between">
            <div>
                <p class="text-slate-400 text-xs mb-0.5">Kode Pesanan</p>
                <p class="font-mono font-extrabold text-white text-lg"><?= e($order['order_code']) ?></p>
                <p class="text-slate-400 text-xs mt-1"><?= date('d M Y, H:i', strtotime($order['created_at'])) ?></p>
            </div>
            <span class="bg-<?= $cfg['color'] ?>-400/20 text-<?= $cfg['color'] ?>-200 border border-<?= $cfg['color'] ?>-400/30 text-xs px-3 py-1.5 rounded-full font-semibold">
                <?= $cfg['icon'] ?> <?= $cfg['label'] ?>
            </span>
        </div>

        <div class="p-6 space-y-5">

            <!-- Shipping info -->
            <div>
                <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Info Pengiriman</h3>
                <div class="grid grid-cols-2 gap-3 text-sm">
                    <div class="bg-gray-50 rounded-xl p-3">
                        <p class="text-gray-400 text-xs mb-0.5">Penerima</p>
                        <p class="font-semibold text-gray-800"><?= e($order['recipient_name']) ?></p>
                    </div>
                    <div class="bg-gray-50 rounded-xl p-3">
                        <p class="text-gray-400 text-xs mb-0.5">No. HP</p>
                        <p class="font-semibold text-gray-800"><?= e($order['phone']) ?></p>
                    </div>
                    <div class="bg-gray-50 rounded-xl p-3 col-span-2">
                        <p class="text-gray-400 text-xs mb-0.5">Alamat</p>
                        <p class="font-semibold text-gray-800"><?= e($order['address']) ?></p>
                    </div>
                    <div class="bg-gray-50 rounded-xl p-3">
                        <p class="text-gray-400 text-xs mb-0.5">Pembayaran</p>
                        <p class="font-semibold text-gray-800"><?= $order['payment_method'] === 'cod' ? '📦 Cash On Delivery (COD)' : '🏦 Virtual Account' ?></p>
                    </div>
                </div>
            </div>

            <!-- Items -->
            <div>
                <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Produk Dipesan</h3>
                <div class="space-y-2">
                    <?php foreach ($items as $item): ?>
                    <div class="flex justify-between items-center text-sm py-2.5 border-b border-gray-50">
                        <div class="flex items-center gap-2">
                            <span class="w-6 h-6 bg-blue-100 text-blue-700 rounded-full text-xs flex items-center justify-center font-bold shrink-0"><?= $item['quantity'] ?></span>
                            <span class="text-gray-700"><?= e($item['product_name']) ?></span>
                        </div>
                        <span class="font-semibold text-gray-900"><?= formatRupiah((float)$item['subtotal']) ?></span>
                    </div>
                    <?php endforeach; ?>
                    <div class="flex justify-between font-extrabold text-base pt-2">
                        <span>Total Pembayaran</span>
                        <span class="text-blue-600"><?= formatRupiah((float)$order['total_amount']) ?></span>
                    </div>
                </div>
            </div>

            <a href="<?= BASE_URL ?>/" class="block w-full text-center py-2.5 border border-gray-200 rounded-xl text-sm text-gray-600 hover:bg-gray-50 transition">
                Belanja Lagi
            </a>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
