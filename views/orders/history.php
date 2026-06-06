<?php
$pageTitle = 'Riwayat Pesanan - ' . APP_NAME;
$statusConfig = [
    'pending'  => ['color' => 'yellow', 'label' => 'Menunggu', 'icon' => '⏳'],
    'paid'     => ['color' => 'green',  'label' => 'Dibayar',  'icon' => '✅'],
    'failed'   => ['color' => 'red',    'label' => 'Gagal',    'icon' => '❌'],
    'shipped'  => ['color' => 'blue',   'label' => 'Dikirim',  'icon' => '🚚'],
    'done'     => ['color' => 'emerald','label' => 'Selesai',  'icon' => '✓'],
];
ob_start();
?>

<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-extrabold text-gray-900">Pesanan Saya</h1>
        <p class="text-gray-500 text-sm mt-0.5"><?= count($orders) ?> pesanan ditemukan</p>
    </div>
    <a href="<?= BASE_URL ?>/" class="text-sm text-blue-600 hover:underline flex items-center gap-1">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
        Belanja Lagi
    </a>
</div>

<?php if (empty($orders)): ?>
    <div class="text-center py-20 fade-up animate-in">
        <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
        </div>
        <h3 class="font-bold text-gray-700 text-lg mb-1">Belum Ada Pesanan</h3>
        <p class="text-gray-400 text-sm mb-6">Yuk mulai belanja seragam favoritmu!</p>
        <a href="<?= BASE_URL ?>/" class="inline-flex items-center gap-2 bg-blue-600 text-white px-6 py-2.5 rounded-xl hover:bg-blue-700 font-semibold transition shadow-sm shadow-blue-200">
            Mulai Belanja
        </a>
    </div>
<?php else: ?>
    <div class="flex flex-col gap-3">
        <?php foreach ($orders as $i => $o):
            $cfg = $statusConfig[$o['status']] ?? ['color' => 'gray', 'label' => $o['status'], 'icon' => '•'];
        ?>
        <div class="card-hover bg-white rounded-2xl border border-gray-100 shadow-sm p-4 fade-up" style="animation-delay:<?= $i * 50 ?>ms">
            <div class="flex items-start justify-between gap-3">
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="font-mono font-bold text-blue-600 text-sm"><?= e($o['order_code']) ?></span>
                        <span class="bg-<?= $cfg['color'] ?>-100 text-<?= $cfg['color'] ?>-700 text-xs px-2.5 py-0.5 rounded-full font-semibold">
                            <?= $cfg['icon'] ?> <?= $cfg['label'] ?>
                        </span>
                    </div>
                    <p class="text-xs text-gray-400 mt-1"><?= date('d M Y, H:i', strtotime($o['created_at'])) ?></p>
                </div>
                <div class="text-right shrink-0">
                    <p class="font-extrabold text-gray-900"><?= formatRupiah((float)$o['total_amount']) ?></p>
                </div>
            </div>
            <div class="flex items-center justify-between mt-3 pt-3 border-t border-gray-50">
                <span class="text-xs text-gray-400">
                    <?= $o['payment_method'] === 'cod' ? '📦 Cash On Delivery (COD)' : '🏦 Virtual Account' ?>
                </span>
                <a href="<?= BASE_URL ?>/orders/<?= $o['id'] ?>"
                    class="text-xs font-semibold text-blue-600 hover:text-blue-800 flex items-center gap-1 transition">
                    Lihat Detail
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
