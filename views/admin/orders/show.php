<?php
$pageTitle = 'Detail Pesanan';

$statusConfig = [
    'pending' => ['Menunggu',  'bg-yellow-50 text-yellow-700 border border-yellow-200', '#f59e0b'],
    'paid'    => ['Dibayar',   'bg-green-50 text-green-700 border border-green-200',   '#10b981'],
    'shipped' => ['Dikirim',   'bg-blue-50 text-blue-700 border border-blue-200',      '#3b82f6'],
    'done'    => ['Selesai',   'bg-emerald-50 text-emerald-700 border border-emerald-200', '#059669'],
    'failed'  => ['Gagal',     'bg-red-50 text-red-700 border border-red-200',         '#ef4444'],
];

// Alur normal (tidak termasuk failed)
$flow = ['pending', 'paid', 'shipped', 'done'];

list($sl, $ss) = $statusConfig[$order['status']] ?? [$order['status'], 'bg-gray-100 text-gray-600 border border-gray-200'];

// Tombol aksi berikutnya
$transitions = [
    'pending' => ['paid',    'Konfirmasi Pembayaran', 'bg-green-600 hover:bg-green-700 shadow-green-200'],
    'paid'    => ['shipped', 'Tandai Dikirim',        'bg-blue-600 hover:bg-blue-700 shadow-blue-200'],
    'shipped' => ['done',    'Tandai Selesai',        'bg-emerald-600 hover:bg-emerald-700 shadow-emerald-200'],
];
$next = $transitions[$order['status']] ?? null;

// Posisi status saat ini di flow
$currentIdx = array_search($order['status'], $flow);

ob_start();
?>

<a href="<?= BASE_URL ?>/admin/orders"
    class="inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-blue-600 transition mb-5 no-print">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
    Kembali ke Daftar Pesanan
</a>

<!-- Print Header (Hanya muncul saat print) -->
<div class="hidden print:block mb-8 border-b pb-4">
    <h1 class="text-2xl font-bold text-gray-900">INVOICE PESANAN</h1>
    <p class="text-sm text-gray-500">Kode: <?= e($order['order_code']) ?> | Tanggal: <?= date('d M Y, H:i', strtotime($order['created_at'])) ?></p>
</div>

<div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-3 gap-6">

    <!-- Kolom Kiri: Items & Progress -->
    <div class="lg:col-span-2 space-y-6">
        
        <!-- Header & Action Print -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 flex items-center justify-between no-print">
            <div>
                <p class="text-gray-400 text-xs font-semibold uppercase tracking-wider mb-1">Pesanan</p>
                <div class="flex items-center gap-3">
                    <h2 class="font-mono font-extrabold text-gray-900 text-2xl">#<?= e($order['order_code']) ?></h2>
                    <span class="px-2.5 py-1 rounded-full text-xs font-bold <?= $ss ?>" id="current-status-badge"><?= $sl ?></span>
                </div>
                <p class="text-gray-500 text-sm mt-1.5 flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <?= date('d F Y, H:i', strtotime($order['created_at'])) ?>
                </p>
            </div>
            <button onclick="window.print()" class="p-2.5 bg-gray-50 hover:bg-gray-100 text-gray-600 rounded-xl transition tooltip" title="Cetak Invoice">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
            </button>
        </div>

        <!-- Status tracker -->
        <?php if ($order['status'] !== 'failed'): ?>
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 no-print">
            <h3 class="text-sm font-bold text-gray-800 mb-6">Progress Pesanan</h3>
            <div class="flex items-center">
                <?php
                $stepLabels = ['pending'=>'Menunggu Pembayaran','paid'=>'Sudah Dibayar','shipped'=>'Sedang Dikirim','done'=>'Pesanan Selesai'];
                $total = count($flow);
                foreach ($flow as $idx => $step):
                    $isDone    = $currentIdx !== false && $idx <= $currentIdx;
                    $isCurrent = $currentIdx !== false && $idx === $currentIdx;
                    $dotColor  = $isDone ? 'bg-blue-600 border-blue-600' : 'bg-white border-gray-300';
                    $textColor = $isDone ? 'text-blue-700 font-semibold' : 'text-gray-400';
                    $lineColor = ($currentIdx !== false && $idx < $currentIdx) ? 'bg-blue-600' : 'bg-gray-200';
                ?>
                <div class="flex flex-col items-center <?= $idx < $total - 1 ? 'flex-1' : '' ?>">
                    <div class="flex items-center w-full">
                        <div class="relative shrink-0">
                            <div class="w-8 h-8 rounded-full border-2 <?= $dotColor ?> flex items-center justify-center transition-all <?= $isCurrent ? 'ring-4 ring-blue-50' : '' ?>">
                                <?php if ($isDone): ?>
                                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                <?php else: ?>
                                    <span class="text-xs font-bold text-gray-400"><?= $idx + 1 ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php if ($idx < $total - 1): ?>
                        <div class="flex-1 h-1 mx-2 rounded-full <?= $lineColor ?> transition-all"></div>
                        <?php endif; ?>
                    </div>
                    <p class="text-xs mt-2 <?= $textColor ?> text-center min-w-[70px] leading-tight"><?= $stepLabels[$step] ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php else: ?>
        <div class="bg-red-50 rounded-2xl border border-red-100 p-6 flex items-center gap-4 no-print">
            <div class="w-12 h-12 rounded-full bg-red-100 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <p class="text-base font-bold text-red-700">Pesanan Dibatalkan / Gagal</p>
                <p class="text-sm text-red-600 mt-0.5">Pesanan ini tidak dapat diproses lebih lanjut.</p>
            </div>
        </div>
        <?php endif; ?>

        <!-- Items -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
                <h3 class="text-sm font-bold text-gray-800">Daftar Produk</h3>
                <span class="text-xs font-medium text-gray-500"><?= count($items) ?> macam barang</span>
            </div>
            <div class="p-0">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50/50 border-b border-gray-100 hidden sm:table-header-group">
                        <tr>
                            <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Produk</th>
                            <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase text-center w-24">Jumlah</th>
                            <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase text-right w-32">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php foreach ($items as $item): ?>
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-6 py-4">
                                <p class="text-sm font-bold text-gray-800"><?= e($item['product_name']) ?></p>
                                <?php if (!empty($item['size'])): ?>
                                    <span class="inline-block mt-1 text-xs bg-slate-100 text-slate-600 px-2 py-0.5 rounded font-medium border border-slate-200">Var: <?= e($item['size']) ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="text-sm font-medium text-gray-600"><?= $item['quantity'] ?>x</span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <span class="font-bold text-gray-800 text-sm"><?= formatRupiah((float)$item['subtotal']) ?></span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-5 bg-slate-50 border-t border-gray-100 flex flex-col sm:flex-row justify-between sm:items-center gap-3">
                <p class="text-sm text-gray-500 font-medium">Total Pembayaran</p>
                <p class="text-2xl font-black text-blue-600"><?= formatRupiah((float)$order['total_amount']) ?></p>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Customer & Aksi -->
    <div class="space-y-6">
        
        <!-- Aksi Admin -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 no-print">
            <h3 class="text-sm font-bold text-gray-800 mb-4 flex items-center gap-2">
                <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                Tindakan Pesanan
            </h3>
            <div class="flex flex-col gap-3">
                <?php if ($next): ?>
                <button onclick="updateStatus(<?= $order['id'] ?>, '<?= $next[0] ?>', '<?= htmlspecialchars($next[1]) ?>')"
                    id="status-btn"
                    class="w-full flex items-center justify-center gap-2 px-4 py-2.5 <?= $next[2] ?> text-white rounded-xl text-sm font-bold transition shadow-sm">
                    <?= $next[1] ?>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </button>
                <?php else: ?>
                    <?php if($order['status'] !== 'failed'): ?>
                    <div class="p-3 bg-emerald-50 text-emerald-700 rounded-xl text-sm font-semibold text-center border border-emerald-100">
                        ✔️ Pesanan telah selesai
                    </div>
                    <?php endif; ?>
                <?php endif; ?>

                <?php if ($order['status'] === 'pending'): ?>
                <button onclick="cancelOrder(<?= $order['id'] ?>)"
                    id="cancel-btn"
                    class="w-full flex items-center justify-center gap-2 px-4 py-2.5 bg-red-50 hover:bg-red-100 text-red-600 rounded-xl text-sm font-bold transition border border-red-100">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                    Batalkan Pesanan
                </button>
                <?php endif; ?>
            </div>
        </div>

        <!-- Detail Pengiriman -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50">
                <h3 class="text-sm font-bold text-gray-800">Detail Pengiriman</h3>
            </div>
            <div class="p-6 space-y-5">
                <div>
                    <p class="text-xs text-gray-400 font-semibold uppercase tracking-wider mb-1">Penerima</p>
                    <p class="font-bold text-gray-800 text-sm flex items-center gap-2">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        <?= e($order['recipient_name']) ?>
                    </p>
                </div>
                <div>
                    <p class="text-xs text-gray-400 font-semibold uppercase tracking-wider mb-1">No. HP / WhatsApp</p>
                    <p class="font-bold text-gray-800 text-sm flex items-center gap-2">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        <?= e($order['phone']) ?>
                    </p>
                </div>
                <div>
                    <p class="text-xs text-gray-400 font-semibold uppercase tracking-wider mb-1">Alamat Lengkap</p>
                    <p class="font-medium text-gray-700 text-sm leading-relaxed flex items-start gap-2">
                        <svg class="w-4 h-4 text-gray-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <?= nl2br(e($order['address'])) ?>
                    </p>
                </div>
            </div>
        </div>

        <!-- Detail Pembayaran & Akun -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="p-6 space-y-5">
                <div>
                    <p class="text-xs text-gray-400 font-semibold uppercase tracking-wider mb-1.5">Metode Pembayaran</p>
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 bg-blue-50 border border-blue-100 rounded-lg text-sm font-bold text-blue-700">
                        <?= $order['payment_method'] === 'cod' ? '📦 Cash On Delivery (COD)' : '🏦 Virtual Account / Transfer' ?>
                    </div>
                </div>
                <div class="pt-5 border-t border-gray-100">
                    <p class="text-xs text-gray-400 font-semibold uppercase tracking-wider mb-3">Akun Pemesan</p>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-slate-700 to-slate-900 flex items-center justify-center text-white text-sm font-bold shrink-0">
                            <?= strtoupper(substr($order['user_name'] ?? 'U', 0, 1)) ?>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-gray-800"><?= e($order['user_name'] ?? '-') ?></p>
                            <p class="text-xs text-gray-500 truncate w-48"><?= e($order['user_email'] ?? '-') ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<style>
@media print {
    body { background-color: white !important; }
    .no-print { display: none !important; }
    .shadow-sm { box-shadow: none !important; }
    .border-gray-100 { border-color: #e5e7eb !important; }
    .bg-white { background-color: white !important; }
    aside, header { display: none !important; }
    .flex-1 { margin-left: 0 !important; }
}
</style>

<script>
const csrfMeta = document.querySelector('meta[name="csrf-token"]');
const csrf = csrfMeta ? csrfMeta.content : '';

function updateStatus(orderId, status, label) {
    if (!csrf) { showToast('CSRF token tidak ditemukan.', 'error'); return; }

    Swal.fire({
        title: 'Konfirmasi Tindakan',
        html: 'Anda akan mengubah status pesanan ini menjadi: <b>' + label + '</b>.<br>Lanjutkan?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#3b82f6',
        cancelButtonColor: '#94a3b8',
        confirmButtonText: 'Ya, Lanjutkan',
        cancelButtonText: 'Batal',
        customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl', cancelButton: 'rounded-xl' }
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.showLoading();
            fetch('<?= BASE_URL ?>/admin/orders/' + orderId + '/status', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: 'status=' + encodeURIComponent(status) + '&_csrf=' + encodeURIComponent(csrf)
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({title:'Berhasil!', text:data.message, icon:'success', timer:1500, showConfirmButton:false});
                    setTimeout(() => location.reload(), 1500);
                } else {
                    Swal.fire('Gagal', data.message, 'error');
                }
            }).catch(() => Swal.fire('Error', 'Terjadi kesalahan jaringan.', 'error'));
        }
    });
}

function cancelOrder(orderId) {
    Swal.fire({
        title: 'Batalkan Pesanan?',
        html: 'Apakah Anda yakin ingin membatalkan pesanan ini?<br><span class="text-red-500">Tindakan ini tidak dapat dibatalkan.</span>',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#94a3b8',
        confirmButtonText: 'Ya, Batalkan!',
        cancelButtonText: 'Tutup',
        customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl', cancelButton: 'rounded-xl' }
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.showLoading();
            fetch('<?= BASE_URL ?>/admin/orders/' + orderId + '/status', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: 'status=failed&_csrf=' + encodeURIComponent(csrf)
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({title:'Berhasil!', text:data.message, icon:'success', timer:1500, showConfirmButton:false});
                    setTimeout(() => location.reload(), 1500);
                } else {
                    Swal.fire('Gagal', data.message, 'error');
                }
            }).catch(() => Swal.fire('Error', 'Terjadi kesalahan jaringan.', 'error'));
        }
    });
}
</script>
<?php
$content = ob_get_clean();
require __DIR__ . '/../../../views/layouts/admin.php';
