<?php
$pageTitle = 'Dashboard';

// Status counts map
$statusMap = [];
foreach ($statusCounts as $s) $statusMap[$s['status']] = (int)$s['total'];

ob_start();
?>

<!-- Stat cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-8">
<?php
$stats = [
    ['label'=>'Total Pendapatan', 'value'=>$totalRevenue,  'fmt'=>'rupiah', 'icon'=>'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 6v1m0 4v1m-3-5h6', 'color'=>'emerald'],
    ['label'=>'Total Pesanan',    'value'=>$totalOrders,   'fmt'=>'number', 'icon'=>'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2', 'color'=>'blue'],
    ['label'=>'Produk Aktif',     'value'=>$totalProducts, 'fmt'=>'number', 'icon'=>'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4', 'color'=>'violet'],
    ['label'=>'Total Pelanggan',  'value'=>$totalUsers,    'fmt'=>'number', 'icon'=>'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z', 'color'=>'orange'],
];
$statIds = ['stat-total-revenue', 'stat-total-orders', 'stat-total-products', 'stat-total-users'];
foreach ($stats as $i => $s): 
    $c = $s['color'];
?>
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 relative overflow-hidden group hover:shadow-md hover:border-<?= $c ?>-200 transition-all duration-300">
    <!-- Decorative background shape -->
    <div class="absolute -right-6 -top-6 w-24 h-24 bg-<?= $c ?>-50 rounded-full opacity-50 group-hover:scale-150 transition-transform duration-500 ease-out pointer-events-none"></div>
    
    <div class="relative z-10 flex items-start justify-between">
        <div class="min-w-0 pr-4">
            <p class="text-sm font-bold text-gray-500 mb-1"><?= $s['label'] ?></p>
            <h3 class="text-2xl font-black text-gray-900 truncate" id="<?= $statIds[$i] ?>">
                <?php if ($s['fmt'] === 'rupiah'): ?>
                    Rp <?= number_format($s['value'], 0, ',', '.') ?>
                <?php else: ?>
                    <?= number_format($s['value'], 0, ',', '.') ?>
                <?php endif; ?>
            </h3>
        </div>
        <div class="w-12 h-12 rounded-xl bg-<?= $c ?>-100 text-<?= $c ?>-600 flex items-center justify-center shrink-0 shadow-sm">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?= $s['icon'] ?>"/></svg>
        </div>
    </div>
</div>
<?php endforeach; ?>
</div>

<!-- Charts row -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">

    <!-- Revenue chart -->
    <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden flex flex-col">
        <div class="px-6 py-5 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h3 class="font-bold text-gray-900 flex items-center gap-2">
                    <span class="w-2 h-5 bg-blue-500 rounded-full"></span>
                    Grafik Penjualan
                </h3>
            </div>
            <div class="flex gap-1 bg-gray-50/80 rounded-xl p-1 border border-gray-100">
                <button onclick="switchChart('7')" id="btn-7"
                    class="px-4 py-1.5 rounded-lg text-xs font-bold transition bg-white text-blue-700 shadow-sm border-blue-100">
                    7 Hari
                </button>
                <button onclick="switchChart('30')" id="btn-30"
                    class="px-4 py-1.5 rounded-lg text-xs font-semibold transition text-gray-500 hover:text-gray-700 hover:bg-gray-100/50">
                    30 Hari
                </button>
            </div>
        </div>
        <div class="p-6 flex-1 relative min-h-[300px]">
            <canvas id="salesChart"></canvas>
        </div>
    </div>

    <!-- Status donut -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm flex flex-col overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100">
            <h3 class="font-bold text-gray-900 flex items-center gap-2">
                <span class="w-2 h-5 bg-violet-500 rounded-full"></span>
                Distribusi Status Pesanan
            </h3>
        </div>
        <div class="p-6 flex-1 flex flex-col justify-center">
            <div class="relative h-48 flex items-center justify-center mb-6">
                <canvas id="statusChart"></canvas>
            </div>
            <div class="grid grid-cols-2 gap-y-3 gap-x-2">
                <?php
                $statusLabels = ['pending'=>['Menunggu','#f59e0b'],'paid'=>['Dibayar','#10b981'],'shipped'=>['Dikirim','#3b82f6'],'done'=>['Selesai','#059669'],'failed'=>['Gagal','#ef4444']];
                foreach ($statusLabels as $key => [$label, $color]):
                    $count = $statusMap[$key] ?? 0;
                ?>
                <div class="flex items-center justify-between p-2 rounded-lg border border-gray-50 bg-gray-50/30 hover:bg-gray-50 transition cursor-default">
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full shrink-0 shadow-sm" style="background:<?= $color ?>"></span>
                        <span class="text-xs font-semibold text-gray-600 truncate"><?= $label ?></span>
                    </div>
                    <span class="text-xs font-black text-gray-900" id="status-count-<?= $key ?>"><?= $count ?></span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
const data7  = <?= json_encode($chartData7) ?>;
const data30 = <?= json_encode($chartData30) ?>;

let salesChart;

function buildChart(data) {
    const labels   = data.map(d => d.date);
    const revenues = data.map(d => parseFloat(d.revenue));
    const orders   = data.map(d => parseInt(d.orders));

    const ctx = document.getElementById('salesChart');
    if (!ctx) return;

    const gradient = ctx.getContext('2d').createLinearGradient(0, 0, 0, 220);
    gradient.addColorStop(0, 'rgba(59,130,246,0.18)');
    gradient.addColorStop(1, 'rgba(59,130,246,0)');

    if (salesChart) salesChart.destroy();

    salesChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels,
            datasets: [
                {
                    label: 'Pendapatan (Rp)',
                    data: revenues,
                    borderColor: '#3b82f6',
                    backgroundColor: gradient,
                    borderWidth: 2.5,
                    pointRadius: 3,
                    pointBackgroundColor: '#3b82f6',
                    tension: 0.4,
                    fill: true,
                    yAxisID: 'y',
                },
                {
                    label: 'Pesanan',
                    data: orders,
                    borderColor: '#a78bfa',
                    backgroundColor: 'transparent',
                    borderWidth: 2,
                    pointRadius: 3,
                    pointBackgroundColor: '#a78bfa',
                    tension: 0.4,
                    borderDash: [5, 3],
                    yAxisID: 'y1',
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: { position: 'top', labels: { font: { size: 11 }, boxWidth: 12, padding: 16 } },
                tooltip: {
                    callbacks: {
                        label: ctx => ctx.datasetIndex === 0
                            ? ' Rp ' + Number(ctx.raw).toLocaleString('id-ID')
                            : ' ' + ctx.raw + ' pesanan'
                    }
                }
            },
            scales: {
                x: { grid: { display: false }, ticks: { font: { size: 10 } } },
                y: {
                    position: 'left',
                    grid: { color: '#f1f5f9' },
                    ticks: {
                        font: { size: 10 },
                        callback: v => 'Rp ' + (v >= 1000000 ? (v/1000000).toFixed(1)+'jt' : v >= 1000 ? (v/1000).toFixed(0)+'rb' : v)
                    }
                },
                y1: {
                    position: 'right',
                    grid: { display: false },
                    ticks: { font: { size: 10 }, stepSize: 1 }
                }
            }
        }
    });
}

window.switchChart = function(range) {
    buildChart(range === '7' ? data7 : data30);
    const activeClass = 'px-4 py-1.5 rounded-lg text-xs font-bold transition bg-white text-blue-700 shadow-sm border-blue-100';
    const inactiveClass = 'px-4 py-1.5 rounded-lg text-xs font-semibold transition text-gray-500 hover:text-gray-700 hover:bg-gray-100/50';
    
    document.getElementById('btn-7').className  = range === '7' ? activeClass : inactiveClass;
    document.getElementById('btn-30').className = range === '30' ? activeClass : inactiveClass;
};

// Donut chart
const statusCtx = document.getElementById('statusChart');
if (statusCtx) {
    const statusData = [
        <?= (int)($statusMap['pending'] ?? 0) ?>,
        <?= (int)($statusMap['paid']    ?? 0) ?>,
        <?= (int)($statusMap['shipped'] ?? 0) ?>,
        <?= (int)($statusMap['done']    ?? 0) ?>,
        <?= (int)($statusMap['failed']  ?? 0) ?>
    ];
    const total = statusData.reduce((a, b) => a + b, 0);

    new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: ['Menunggu', 'Dibayar', 'Dikirim', 'Selesai', 'Gagal'],
            datasets: [{
                data: statusData,
                backgroundColor: ['#fbbf24','#10b981','#3b82f6','#059669','#ef4444'],
                borderWidth: total === 0 ? 0 : 2,
                borderColor: '#fff',
                hoverOffset: 6,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '72%',
            plugins: {
                legend: { display: false },
                tooltip: { callbacks: { label: ctx => ' ' + ctx.label + ': ' + ctx.raw } }
            }
        }
    });
}

buildChart(data7);
}); // end DOMContentLoaded
</script>
<?php
$content = ob_get_clean();
require __DIR__ . '/../../views/layouts/admin.php';
