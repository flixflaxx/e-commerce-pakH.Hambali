<?php
$pageTitle = 'Konfirmasi Pesanan - ' . APP_NAME;
$statusConfig = [
    'pending' => ['yellow',  'Menunggu Pembayaran'],
    'paid'    => ['green',   'Pembayaran Dikonfirmasi'],
    'shipped' => ['blue',    'Sedang Dikirim'],
    'done'    => ['emerald', 'Selesai'],
    'failed'  => ['red',     'Gagal'],
];
[$color, $statusLabel] = $statusConfig[$order['status']] ?? ['gray', $order['status']];
ob_start();
?>
<div class="max-w-lg mx-auto">
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden fade-up animate-in">

        <!-- Banner -->
        <div class="bg-gradient-to-r from-green-500 to-emerald-400 px-6 py-8 text-center">
            <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-3">
                <svg class="w-9 h-9 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
            <h2 class="text-xl font-extrabold text-white">Pesanan Berhasil Dibuat!</h2>
            <p class="text-green-100 text-sm mt-1">Terima kasih telah berbelanja di <?= e(APP_NAME) ?></p>
        </div>

        <div class="p-6">
            <!-- Order code & status -->
            <div class="bg-gray-50 rounded-xl p-4 text-center mb-5">
                <p class="text-xs text-gray-400 mb-1">Kode Pesanan</p>
                <p class="font-mono font-extrabold text-blue-600 text-xl tracking-wider"><?= e($order['order_code']) ?></p>
                <span id="status-badge" class="inline-block mt-2 bg-<?= $color ?>-100 text-<?= $color ?>-700 border border-<?= $color ?>-200 text-xs px-3 py-1.5 rounded-full font-semibold">
                    <?= $statusLabel ?>
                </span>
            </div>

            <?php if ($order['payment_method'] === 'transfer'): ?>
            <!-- Duitku Virtual Account -->
            <div class="border border-blue-100 rounded-xl overflow-hidden mb-5">
                <div class="bg-blue-600 px-4 py-3 flex items-center gap-2">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                    <span class="text-white text-sm font-bold">Pembayaran Virtual Account (Duitku)</span>
                </div>
                <div class="p-4 bg-gray-50 space-y-3 text-sm" id="payment-section">
                    <?php if ($order['status'] === 'paid'): ?>
                    <div class="flex items-center gap-2 text-green-700 bg-green-50 border border-green-200 rounded-lg p-3">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <p class="text-sm font-bold">Pembayaran berhasil dikonfirmasi!</p>
                    </div>
                    <?php else: ?>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-500">Total Pembayaran</span>
                        <span class="font-extrabold text-blue-600"><?= formatRupiah((float)$order['total_amount']) ?></span>
                    </div>
                    <?php if (!empty($order['va_number'])): ?>
                    <div class="mt-4 mb-4 text-center">
                        <p class="text-xs text-gray-500 mb-1">Nomor Virtual Account</p>
                        <div class="flex items-center justify-center gap-2 bg-white border border-gray-200 rounded-xl p-3">
                            <span class="font-mono text-2xl font-extrabold text-blue-700 tracking-wider" id="va-number"><?= e($order['va_number']) ?></span>
                            <button type="button" onclick="navigator.clipboard.writeText('<?= e($order['va_number']) ?>').then(() => showToast('Nomor VA berhasil disalin!', 'success'));" class="p-2 text-gray-400 hover:text-blue-600 transition" title="Salin VA">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                            </button>
                        </div>
                    </div>
                    <?php elseif (!empty($order['payment_url'])): ?>
                    <a href="<?= e($order['payment_url']) ?>" target="_blank"
                        class="flex items-center justify-center gap-2 w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-xl text-sm font-bold transition shadow-sm shadow-blue-200 mt-4 mb-4">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                        Lanjutkan Pembayaran E-Wallet / QRIS
                    </a>
                    <?php endif; ?>
                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3 flex items-start gap-2">
                        <svg class="w-4 h-4 text-yellow-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <p class="text-xs text-yellow-800">Selesaikan pembayaran dalam <strong>24 jam</strong>. Status otomatis terupdate setelah pembayaran berhasil.</p>
                    </div>
                    <button onclick="checkPaymentStatus('<?= e($order['order_code']) ?>')" id="check-btn"
                        class="w-full border border-blue-300 text-blue-600 hover:bg-blue-50 py-2 rounded-xl text-xs font-semibold transition flex items-center justify-center gap-1.5">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        Cek Status Pembayaran
                    </button>
                    <?php endif; ?>
                </div>
            </div>

            <?php elseif ($order['payment_method'] === 'cod'): ?>
            <!-- COD info -->
            <div class="bg-orange-50 border border-orange-200 rounded-xl p-4 mb-5">
                <h3 class="font-bold text-orange-900 text-sm mb-2 flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    Bayar di Tempat (COD)
                </h3>
                <div class="flex justify-between text-sm mb-3">
                    <span class="text-gray-500">Siapkan uang</span>
                    <span class="font-extrabold text-orange-700"><?= formatRupiah((float)$order['total_amount']) ?></span>
                </div>
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3 flex items-start gap-2">
                    <svg class="w-4 h-4 text-yellow-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <p class="text-xs text-yellow-800">Siapkan uang pas <strong><?= formatRupiah((float)$order['total_amount']) ?></strong>. Bayar langsung kepada kurir saat barang tiba.</p>
                </div>
            </div>
            <?php endif; ?>

            <!-- Items -->
            <div class="mb-5">
                <h3 class="font-semibold text-gray-800 text-sm mb-3">Detail Produk</h3>
                <div class="space-y-2">
                    <?php foreach ($items as $item): ?>
                    <div class="flex justify-between text-sm py-2 border-b border-gray-50">
                        <span class="text-gray-700"><?= e($item['product_name']) ?> <span class="text-gray-400">×<?= $item['quantity'] ?></span></span>
                        <span class="font-medium text-gray-900"><?= formatRupiah((float)$item['subtotal']) ?></span>
                    </div>
                    <?php endforeach; ?>
                    <div class="flex justify-between font-bold pt-1">
                        <span>Total</span>
                        <span class="text-blue-600"><?= formatRupiah((float)$order['total_amount']) ?></span>
                    </div>
                </div>
            </div>

            <a href="<?= BASE_URL ?>/orders/history"
                class="block w-full text-center py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-sm font-semibold transition shadow-sm shadow-blue-200 mb-3">
                Lihat Semua Pesanan
            </a>
            <a href="<?= BASE_URL ?>/"
                class="block w-full text-center py-2.5 border border-gray-200 rounded-xl text-sm text-gray-600 hover:bg-gray-50 transition">
                Lanjut Belanja
            </a>
        </div>
    </div>
</div>

<script>
function checkPaymentStatus(orderCode) {
    const btn = document.getElementById('check-btn');
    if (btn) { btn.disabled = true; btn.innerHTML = '<svg class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"/></svg> Mengecek...'; }

    fetch(`<?= BASE_URL ?>/payment/check/${orderCode}`)
        .then(r => r.json())
        .then(data => {
            if (data.success && data.status === 'paid') {
                showToast('Pembayaran berhasil dikonfirmasi!', 'success');
                setTimeout(() => location.reload(), 1500);
            } else if (data.statusCode === '01') {
                showToast('Pembayaran masih pending. Silakan selesaikan pembayaran.', 'info');
                if (btn) { btn.disabled = false; btn.innerHTML = '🔄 Cek Status Pembayaran'; }
            } else {
                showToast('Pembayaran belum diterima.', 'error');
                if (btn) { btn.disabled = false; btn.innerHTML = '🔄 Cek Status Pembayaran'; }
            }
        })
        .catch(() => {
            showToast('Gagal cek status.', 'error');
            if (btn) { btn.disabled = false; btn.innerHTML = '🔄 Cek Status Pembayaran'; }
        });
}
</script>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
