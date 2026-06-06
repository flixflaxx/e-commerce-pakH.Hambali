<?php
$pageTitle = 'Manajemen Pesanan';
$statusStyle = [
    'pending' => 'bg-yellow-50 text-yellow-700 border border-yellow-200',
    'paid'    => 'bg-green-50 text-green-700 border border-green-200',
    'shipped' => 'bg-blue-50 text-blue-700 border border-blue-200',
    'done'    => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
    'failed'  => 'bg-red-50 text-red-700 border border-red-200',
];
$statusLabel = ['pending'=>'Menunggu','paid'=>'Dibayar','shipped'=>'Dikirim','done'=>'Selesai','failed'=>'Gagal'];

// Hitung jumlah per status langsung dari baris tabel (sumber kebenaran tunggal)
$counts = [];
foreach ($orders as $o) {
    $counts[$o['status']] = ($counts[$o['status']] ?? 0) + 1;
}
$counts[''] = count($orders); // total semua

ob_start();
?>

<div class="flex flex-col gap-4 mb-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-lg font-bold text-gray-800">Semua Pesanan</h2>
            <p class="text-xs text-gray-400 mt-0.5" id="order-count-info"><?= count($orders) ?> pesanan ditemukan</p>
        </div>
    </div>

    <!-- Filter status dengan counter -->
    <div class="flex gap-2 flex-wrap">
        <?php
        $filterBtns = [
            ''        => ['Semua',    'bg-slate-800 text-white border-slate-800',         'bg-white text-gray-600 border-gray-200 hover:border-gray-400'],
            'pending' => ['Menunggu', 'bg-yellow-500 text-white border-yellow-500',        'bg-white text-yellow-700 border-yellow-200 hover:border-yellow-400'],
            'paid'    => ['Dibayar',  'bg-green-600 text-white border-green-600',          'bg-white text-green-700 border-green-200 hover:border-green-400'],
            'shipped' => ['Dikirim',  'bg-blue-600 text-white border-blue-600',            'bg-white text-blue-700 border-blue-200 hover:border-blue-400'],
            'done'    => ['Selesai',  'bg-emerald-600 text-white border-emerald-600',      'bg-white text-emerald-700 border-emerald-200 hover:border-emerald-400'],
            'failed'  => ['Gagal',    'bg-red-600 text-white border-red-600',              'bg-white text-red-600 border-red-200 hover:border-red-400'],
        ];
        foreach ($filterBtns as $val => [$lbl, $activeClass, $inactiveClass]):
            $count = $counts[$val] ?? 0;
        ?>
        <button onclick="filterStatus('<?= $val ?>')"
            data-status="<?= $val ?>"
            class="status-filter-btn inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold border transition <?= $val === '' ? $activeClass : $inactiveClass ?>">
            <?= $lbl ?>
            <span class="inline-flex items-center justify-center min-w-[18px] h-[18px] px-1 rounded-full text-xs font-bold
                <?= $val === '' ? 'bg-white/20 text-white' : 'bg-gray-100 text-gray-600' ?>"
                data-count-badge="<?= $val ?>">
                <?= $count ?>
            </span>
        </button>
        <?php endforeach; ?>
    </div>
</div>



<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full" id="order-table">
            <thead class="bg-slate-50 border-b border-gray-100">
                <tr>
                    <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Kode Order</th>
                    <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Customer</th>
                    <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Tanggal</th>
                    <th class="text-right px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Total</th>
                    <th class="text-center px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Status</th>
                    <th class="px-5 py-3.5 w-20"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50" id="order-table-body">
                <?php foreach ($orders as $o):
                    $ss = $statusStyle[$o['status']] ?? 'bg-gray-100 text-gray-600';
                    $sl = $statusLabel[$o['status']] ?? $o['status'];
                ?>
                <tr class="hover:bg-slate-50 transition order-row"
                    data-code="<?= e(strtolower($o['order_code'])) ?>"
                    data-name="<?= e(strtolower($o['user_name'])) ?>"
                    data-status="<?= e($o['status']) ?>">
                    <td class="px-5 py-4">
                        <span class="font-mono text-sm font-bold text-blue-600"><?= e($o['order_code']) ?></span>
                    </td>
                    <td class="px-5 py-4">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-slate-400 to-slate-600 flex items-center justify-center text-white text-xs font-bold shrink-0">
                                <?= strtoupper(substr($o['user_name'], 0, 1)) ?>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-800"><?= e($o['user_name']) ?></p>
                                <p class="text-xs text-gray-400"><?= e($o['user_email'] ?? '') ?></p>
                            </div>
                        </div>
                    </td>
                    <td class="px-5 py-4 text-xs text-gray-500"><?= date('d M Y, H:i', strtotime($o['created_at'])) ?></td>
                    <td class="px-5 py-4 text-right font-bold text-gray-800 text-sm"><?= formatRupiah((float)$o['total_amount']) ?></td>
                    <td class="px-5 py-4 text-center">
                        <?php
                        $icons = [
                            'pending' => '⏳',
                            'paid'    => '✅',
                            'shipped' => '🚚',
                            'done'    => '✓',
                            'failed'  => '❌',
                        ];
                        $icon = $icons[$o['status']] ?? '';
                        ?>
                        <span class="status-badge inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold <?= $ss ?>" data-status-label="<?= $o['status'] ?>">
                            <?= $icon ?> <?= $sl ?>
                        </span>
                    </td>
                    <td class="px-5 py-4 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <a href="<?= BASE_URL ?>/admin/orders/<?= $o['id'] ?>"
                                class="inline-flex items-center gap-1 px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-xs font-semibold transition">
                                Detail
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                            <?php if ($o['status'] === 'pending'): ?>
                            <button onclick="cancelOrder(<?= $o['id'] ?>, '<?= e($o['order_code']) ?>')"
                                class="inline-flex items-center gap-1 px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 rounded-lg text-xs font-semibold transition">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                Batalkan
                            </button>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php if (empty($orders)): ?>
    <div class="text-center py-16 text-gray-400">
        <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
        </svg>
        <p class="font-medium">Belum ada pesanan</p>
    </div>
    <?php endif; ?>
</div>

<script>
let dt;
document.addEventListener('DOMContentLoaded', function() {
    if (document.getElementById('order-table')) {
        dt = new simpleDatatables.DataTable('#order-table', {
            searchable: true,
            fixedHeight: false,
            perPage: 10,
            labels: {
                placeholder: "Cari pesanan...",
                perPage: "data per halaman",
                noRows: "Tidak ada pesanan ditemukan",
                info: "Menampilkan {start} - {end} dari {rows} pesanan"
            }
        });
        
        // Handle URL status param on load
        const params = new URLSearchParams(window.location.search);
        const s = params.get('status') || '';
        if (s) {
            filterStatus(s);
        }
    }
});

function filterStatus(status) {
    const colorMap = {
        '':        ['bg-slate-800 text-white border-slate-800',       'bg-white/20 text-white'],
        'pending': ['bg-yellow-500 text-white border-yellow-500',      'bg-white/20 text-white'],
        'paid':    ['bg-green-600 text-white border-green-600',        'bg-white/20 text-white'],
        'shipped': ['bg-blue-600 text-white border-blue-600',          'bg-white/20 text-white'],
        'done':    ['bg-emerald-600 text-white border-emerald-600',    'bg-white/20 text-white'],
        'failed':  ['bg-red-600 text-white border-red-600',            'bg-white/20 text-white'],
    };
    const inactiveMap = {
        '':        ['bg-white text-gray-600 border-gray-200 hover:border-gray-400',       'bg-gray-100 text-gray-600'],
        'pending': ['bg-white text-yellow-700 border-yellow-200 hover:border-yellow-400', 'bg-yellow-50 text-yellow-700'],
        'paid':    ['bg-white text-green-700 border-green-200 hover:border-green-400',    'bg-green-50 text-green-700'],
        'shipped': ['bg-white text-blue-700 border-blue-200 hover:border-blue-400',       'bg-blue-50 text-blue-700'],
        'done':    ['bg-white text-emerald-700 border-emerald-200 hover:border-emerald-400','bg-emerald-50 text-emerald-700'],
        'failed':  ['bg-white text-red-600 border-red-200 hover:border-red-400',          'bg-red-50 text-red-600'],
    };

    document.querySelectorAll('.status-filter-btn').forEach(btn => {
        const s = btn.dataset.status;
        const isActive = s === status;
        const [btnClass, badgeClass] = isActive ? (colorMap[s] || colorMap['']) : (inactiveMap[s] || inactiveMap['']);
        btn.className = `status-filter-btn inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold border transition ${btnClass}`;
        const badge = btn.querySelector('[data-count-badge]');
        if (badge) badge.className = `inline-flex items-center justify-center min-w-[18px] h-[18px] px-1 rounded-full text-xs font-bold ${badgeClass}`;
    });

    // Use DataTable search API to filter by status label
    if (dt) {
        if(status === '') {
            dt.search("");
        } else {
            // Map status to Indonesian label for search
            const labels = {'pending':'Menunggu','paid':'Dibayar','shipped':'Dikirim','done':'Selesai','failed':'Gagal'};
            dt.search(labels[status] || status);
        }
    }

    // Update URL
    const url = new URL(window.location);
    if (status) url.searchParams.set('status', status);
    else url.searchParams.delete('status');
    window.history.replaceState({}, '', url);
}

function cancelOrder(orderId, orderCode) {
    Swal.fire({
        title: 'Batalkan Pesanan?',
        html: `Apakah Anda yakin ingin membatalkan pesanan <b>${orderCode}</b>?<br>Pesanan akan dipindah ke daftar Gagal.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#94a3b8',
        confirmButtonText: 'Ya, Batalkan!',
        cancelButtonText: 'Tutup',
        customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl', cancelButton: 'rounded-xl' }
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`<?= BASE_URL ?>/admin/orders/${orderId}/status`, {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: 'status=failed&_csrf=' + encodeURIComponent(document.querySelector('meta[name="csrf-token"]').content)
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({title:'Berhasil!', text:data.message, icon:'success', timer:2000, showConfirmButton:false});
                    setTimeout(() => window.location.reload(), 1500);
                } else {
                    Swal.fire('Gagal', data.message, 'error');
                }
            });
        }
    });
}
</script>
<?php
$content = ob_get_clean();
require __DIR__ . '/../../../views/layouts/admin.php';
