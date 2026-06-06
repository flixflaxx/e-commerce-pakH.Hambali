<?php
$pageTitle = 'Laporan';
$type = $_GET['type'] ?? 'revenue';
$from = $_GET['from'] ?? date('Y-m-01');
$to   = $_GET['to']   ?? date('Y-m-d');

$tabs = [
    'revenue' => ['label' => 'Pendapatan',  'icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 6v1m0 4v1m-3-5h6', 'color' => 'emerald'],
    'orders'  => ['label' => 'Pemesanan',   'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2', 'color' => 'blue'],
    'sales'   => ['label' => 'Penjualan',   'icon' => 'M16 8v8m-4-5v5m-4-2v2m-2 4h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z', 'color' => 'violet'],
];

$statusLabel = ['pending'=>'Menunggu','paid'=>'Dibayar','shipped'=>'Dikirim','done'=>'Selesai','failed'=>'Gagal'];
$methodLabel = ['cod' => 'Cash On Delivery (COD)', 'transfer' => 'Virtual Account'];
$statusStyle = [
    'pending' => 'bg-yellow-50 text-yellow-700 border border-yellow-200',
    'paid'    => 'bg-green-50 text-green-700 border border-green-200',
    'shipped' => 'bg-blue-50 text-blue-700 border border-blue-200',
    'done'    => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
    'failed'  => 'bg-red-50 text-red-700 border border-red-200',
];

ob_start();
?>

<!-- Header & Control Panel -->
<div class="bg-white rounded-3xl border border-gray-100 shadow-sm mb-6 overflow-hidden">
    <!-- Top Bar -->
    <div class="px-6 py-5 border-b border-gray-100 flex flex-col lg:flex-row lg:items-center justify-between gap-5">
        <div>
            <h2 class="text-xl font-extrabold text-gray-900">Laporan & Analitik</h2>
            <p class="text-sm text-gray-500 mt-1">Periode: <span class="font-semibold text-gray-700"><?= date('d M Y', strtotime($from)) ?></span> s/d <span class="font-semibold text-gray-700"><?= date('d M Y', strtotime($to)) ?></span></p>
        </div>
        
        <!-- Tabs -->
        <div class="flex p-1 bg-gray-50/80 rounded-xl border border-gray-100 overflow-x-auto">
            <?php foreach ($tabs as $key => $tab):
                $isActive = $type === $key;
                $activeClass = 'bg-white text-blue-700 shadow-sm border-blue-100 font-bold';
                $inactiveClass = 'text-gray-500 hover:text-gray-700 hover:bg-gray-100/50 font-medium border-transparent';
            ?>
            <a href="?type=<?= $key ?>&from=<?= $from ?>&to=<?= $to ?>"
                class="flex items-center gap-2 px-5 py-2.5 rounded-lg text-sm border transition whitespace-nowrap <?= $isActive ? $activeClass : $inactiveClass ?>">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?= $tab['icon'] ?>"/></svg>
                <?= $tab['label'] ?>
            </a>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Filters -->
    <div class="px-6 py-4 bg-gray-50/30 flex flex-col lg:flex-row lg:items-center justify-between gap-5">
        <form method="GET" action="<?= BASE_URL ?>/admin/reports" class="flex flex-wrap items-center gap-3 w-full lg:w-auto">
            <input type="hidden" name="type" value="<?= e($type) ?>">
            <div class="flex items-center gap-2 bg-white border border-gray-200 rounded-xl px-3 py-1.5 focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-100 transition">
                <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Dari</span>
                <input type="date" name="from" value="<?= e($from) ?>" class="border-0 bg-transparent text-sm font-semibold text-gray-700 focus:ring-0 p-0">
            </div>
            <span class="text-gray-300 font-bold">-</span>
            <div class="flex items-center gap-2 bg-white border border-gray-200 rounded-xl px-3 py-1.5 focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-100 transition">
                <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Sampai</span>
                <input type="date" name="to" value="<?= e($to) ?>" class="border-0 bg-transparent text-sm font-semibold text-gray-700 focus:ring-0 p-0">
            </div>
            <button type="submit" class="p-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl shadow-sm transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </button>
        </form>

        <!-- Quick ranges -->
        <div class="flex gap-2 overflow-x-auto hide-scrollbar">
            <?php
            $ranges = [
                'Hari ini'    => [date('Y-m-d'), date('Y-m-d')],
                '7 Hari'      => [date('Y-m-d', strtotime('-6 days')), date('Y-m-d')],
                'Bulan ini'   => [date('Y-m-01'), date('Y-m-d')],
                'Bulan lalu'  => [date('Y-m-01', strtotime('first day of last month')), date('Y-m-t', strtotime('last day of last month'))],
            ];
            foreach ($ranges as $label => [$f, $t]):
                $active = ($from === $f && $to === $t);
            ?>
            <a href="?type=<?= $type ?>&from=<?= $f ?>&to=<?= $t ?>"
                class="px-4 py-1.5 rounded-full text-xs font-bold transition border whitespace-nowrap
                    <?= $active ? 'bg-slate-800 text-white border-slate-800' : 'bg-white text-gray-600 border-gray-200 hover:border-gray-400' ?>">
                <?= $label ?>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Summary cards -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-5">
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 6v1m0 4v1m-3-5h6"/></svg>
        </div>
        <div>
            <p class="text-xs text-gray-400">Total Pendapatan</p>
            <p class="font-extrabold text-gray-900 text-base">Rp <?= number_format($totalRevenue, 0, ',', '.') ?></p>
        </div>
    </div>
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center shrink-0">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
        </div>
        <div>
            <p class="text-xs text-gray-400">Total Pesanan</p>
            <p class="font-extrabold text-gray-900 text-base"><?= number_format($totalOrders, 0, ',', '.') ?> order</p>
        </div>
    </div>
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-violet-100 text-violet-600 flex items-center justify-center shrink-0">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 8v8m-4-5v5m-4-2v2m-2 4h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        </div>
        <div>
            <p class="text-xs text-gray-400">Total Terjual</p>
            <p class="font-extrabold text-gray-900 text-base"><?= number_format($totalSoldQty, 0, ',', '.') ?> pcs</p>
        </div>
    </div>
</div>

<!-- Table -->
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

    <?php if ($type === 'revenue'): ?>
    <!-- ── Laporan Pendapatan ── -->
    <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between">
        <h3 class="font-extrabold text-gray-900 text-lg flex items-center gap-2">
            <span class="w-3 h-8 bg-emerald-500 rounded-full"></span>
            Rincian Pendapatan
        </h3>
        <a href="<?= BASE_URL ?>/admin/reports/export?type=<?= $type ?>&from=<?= $from ?>&to=<?= $to ?>" class="inline-flex items-center gap-2 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 px-4 py-2.5 rounded-xl text-sm font-bold transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
            Export Excel
        </a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full" id="report-table">
            <thead class="bg-slate-50 border-b border-gray-100">
                <tr>
                    <th class="text-center px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wide w-12">No</th>
                    <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Tanggal</th>
                    <th class="text-center px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Item Order</th>
                    <th class="text-center px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Jumlah Item</th>
                    <th class="text-right px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Pendapatan</th>
                    <th class="text-right px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Pending</th>
                    <th class="text-right px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Gagal</th>
                    <th class="text-right px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Total</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                <?php if (empty($reportRevenue)): ?>
                <tr><td colspan="8" class="text-center py-12 text-gray-400 text-sm">Tidak ada data pada periode ini</td></tr>
                <?php else: ?>
                <?php $sumOrder=$sumItem=$sumPend=$sumPending=$sumGagal=$sumTotal=0; ?>
                <?php foreach ($reportRevenue as $i => $r):
                    $jumlahItem = (int)($r['jumlah_item'] ?? 0);
                    $totalSemua = (float)($r['total_semua'] ?? ($r['pendapatan'] + $r['pending'] + $r['gagal']));
                ?>
                <tr class="hover:bg-slate-50 transition">
                    <td class="px-5 py-3.5 text-center text-gray-400 text-sm"><?= $i+1 ?></td>
                    <td class="px-5 py-3.5 font-semibold text-gray-800 text-sm"><?= date('d M Y', strtotime($r['tanggal'])) ?></td>
                    <td class="px-5 py-3.5 text-center">
                        <span class="inline-block bg-blue-50 text-blue-700 px-2.5 py-1 rounded-full text-xs font-bold"><?= $r['jumlah_order'] ?></span>
                    </td>
                    <td class="px-5 py-3.5 text-center">
                        <span class="inline-block bg-slate-100 text-slate-700 px-2.5 py-1 rounded-full text-xs font-bold"><?= $jumlahItem ?></span>
                    </td>
                    <td class="px-5 py-3.5 text-right font-bold text-emerald-700">Rp <?= number_format($r['pendapatan'], 0, ',', '.') ?></td>
                    <td class="px-5 py-3.5 text-right text-yellow-600 text-sm">Rp <?= number_format($r['pending'], 0, ',', '.') ?></td>
                    <td class="px-5 py-3.5 text-right text-red-500 text-sm">Rp <?= number_format($r['gagal'], 0, ',', '.') ?></td>
                    <td class="px-5 py-3.5 text-right font-semibold text-gray-800 text-sm">Rp <?= number_format($totalSemua, 0, ',', '.') ?></td>
                    <?php $sumOrder+=$r['jumlah_order']; $sumItem+=$jumlahItem; $sumPend+=$r['pendapatan']; $sumPending+=$r['pending']; $sumGagal+=$r['gagal']; $sumTotal+=$totalSemua; ?>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
            <?php if (!empty($reportRevenue)): ?>
            <tfoot>
                <tr class="bg-slate-800 text-white">
                    <td class="px-5 py-3.5 text-center text-slate-400 text-xs">—</td>
                    <td class="px-5 py-3.5 font-bold text-sm">TOTAL KESELURUHAN</td>
                    <td class="px-5 py-3.5 text-center font-bold text-lg"><?= $sumOrder ?></td>
                    <td class="px-5 py-3.5 text-center font-bold text-lg"><?= $sumItem ?></td>
                    <td class="px-5 py-3.5 text-right font-extrabold text-emerald-400">Rp <?= number_format($sumPend, 0, ',', '.') ?></td>
                    <td class="px-5 py-3.5 text-right font-bold text-yellow-400">Rp <?= number_format($sumPending, 0, ',', '.') ?></td>
                    <td class="px-5 py-3.5 text-right font-bold text-red-400">Rp <?= number_format($sumGagal, 0, ',', '.') ?></td>
                    <td class="px-5 py-3.5 text-right font-black text-white text-lg">Rp <?= number_format($sumTotal, 0, ',', '.') ?></td>
                </tr>
            </tfoot>
            <?php endif; ?>
        </table>
    </div>

    <?php elseif ($type === 'orders'): ?>
    <!-- ── Laporan Pemesanan ── -->
    <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between">
        <h3 class="font-extrabold text-gray-900 text-lg flex items-center gap-2">
            <span class="w-3 h-8 bg-blue-500 rounded-full"></span>
            Rincian Pemesanan
        </h3>
        <a href="<?= BASE_URL ?>/admin/reports/export?type=<?= $type ?>&from=<?= $from ?>&to=<?= $to ?>" class="inline-flex items-center gap-2 bg-blue-50 hover:bg-blue-100 text-blue-700 px-4 py-2.5 rounded-xl text-sm font-bold transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
            Export Excel
        </a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full" id="report-table">
            <thead class="bg-slate-50 border-b border-gray-100">
                <tr>
                    <th class="text-center px-4 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wide w-10">No</th>
                    <th class="text-left px-4 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Kode Order</th>
                    <th class="text-left px-4 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Customer</th>
                    <th class="text-left px-4 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Penerima</th>
                    <th class="text-left px-4 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Metode</th>
                    <th class="text-right px-4 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Total</th>
                    <th class="text-center px-4 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Status</th>
                    <th class="text-left px-4 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Tanggal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                <?php if (empty($reportOrders)): ?>
                <tr><td colspan="8" class="text-center py-12 text-gray-400 text-sm">Tidak ada data pada periode ini</td></tr>
                <?php else: ?>
                <?php foreach ($reportOrders as $i => $r):
                    $ss = $statusStyle[$r['status']] ?? 'bg-gray-100 text-gray-600';
                    $sl = $statusLabel[$r['status']] ?? $r['status'];
                ?>
                <tr class="hover:bg-slate-50 transition">
                    <td class="px-4 py-3.5 text-center text-gray-400 text-xs"><?= $i+1 ?></td>
                    <td class="px-4 py-3.5 font-mono text-xs font-bold text-blue-600"><?= e($r['order_code']) ?></td>
                    <td class="px-4 py-3.5">
                        <p class="text-sm font-semibold text-gray-800"><?= e($r['nama_customer']) ?></p>
                        <p class="text-xs text-gray-400"><?= e($r['email']) ?></p>
                    </td>
                    <td class="px-4 py-3.5">
                        <p class="text-sm text-gray-700"><?= e($r['nama_penerima']) ?></p>
                        <p class="text-xs text-gray-400"><?= e($r['no_hp']) ?></p>
                    </td>
                    <td class="px-4 py-3.5 text-xs text-gray-600"><?= $r['metode_bayar'] === 'cod' ? '📦 Cash On Delivery (COD)' : '🏦 Virtual Account' ?></td>
                    <td class="px-4 py-3.5 text-right font-bold text-gray-800 text-sm">Rp <?= number_format($r['total'], 0, ',', '.') ?></td>
                    <td class="px-4 py-3.5 text-center">
                        <span class="inline-block px-2.5 py-1 rounded-full text-xs font-semibold <?= $ss ?>"><?= $sl ?></span>
                    </td>
                    <td class="px-4 py-3.5 text-xs text-gray-500"><?= date('d M Y, H:i', strtotime($r['tanggal'])) ?></td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php else: ?>
    <!-- ── Laporan Penjualan ── -->
    <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between">
        <h3 class="font-extrabold text-gray-900 text-lg flex items-center gap-2">
            <span class="w-3 h-8 bg-violet-500 rounded-full"></span>
            Performa Penjualan Produk
        </h3>
        <a href="<?= BASE_URL ?>/admin/reports/export?type=<?= $type ?>&from=<?= $from ?>&to=<?= $to ?>" class="inline-flex items-center gap-2 bg-violet-50 hover:bg-violet-100 text-violet-700 px-4 py-2.5 rounded-xl text-sm font-bold transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
            Export Excel
        </a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full" id="report-table">
            <thead class="bg-slate-50 border-b border-gray-100">
                <tr>
                    <th class="text-center px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wide w-12">No</th>
                    <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Nama Produk</th>
                    <th class="text-center px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Terjual (pcs)</th>
                    <th class="text-center px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Jumlah Order</th>
                    <th class="text-right px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Harga Rata-rata</th>
                    <th class="text-right px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Total Pendapatan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                <?php if (empty($reportSales)): ?>
                <tr><td colspan="6" class="text-center py-12 text-gray-400 text-sm">Tidak ada data pada periode ini</td></tr>
                <?php else: ?>
                <?php $sumQty=$sumOrd=$sumRev=0; ?>
                <?php foreach ($reportSales as $i => $r): ?>
                <tr class="hover:bg-slate-50 transition">
                    <td class="px-5 py-3.5 text-center text-gray-400 text-sm"><?= $i+1 ?></td>
                    <td class="px-5 py-3.5 font-semibold text-gray-800 text-sm"><?= e($r['nama_produk']) ?></td>
                    <td class="px-5 py-3.5 text-center">
                        <span class="inline-block bg-violet-50 text-violet-700 px-2.5 py-1 rounded-full text-xs font-bold"><?= number_format($r['total_terjual'], 0, ',', '.') ?></span>
                    </td>
                    <td class="px-5 py-3.5 text-center text-sm text-gray-600"><?= $r['jumlah_order'] ?></td>
                    <td class="px-5 py-3.5 text-right text-sm text-gray-600">Rp <?= number_format($r['harga_rata_rata'], 0, ',', '.') ?></td>
                    <td class="px-5 py-3.5 text-right font-bold text-emerald-700">Rp <?= number_format($r['total_pendapatan'], 0, ',', '.') ?></td>
                    <?php $sumQty+=$r['total_terjual']; $sumOrd+=$r['jumlah_order']; $sumRev+=$r['total_pendapatan']; ?>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
            <?php if (!empty($reportSales)): ?>
            <tfoot>
                <tr class="bg-slate-800 text-white">
                    <td class="px-5 py-3.5 text-center text-slate-400 text-xs">—</td>
                    <td class="px-5 py-3.5 font-bold text-sm">TOTAL KESELURUHAN</td>
                    <td class="px-5 py-3.5 text-center font-extrabold text-violet-300 text-lg"><?= number_format($sumQty, 0, ',', '.') ?></td>
                    <td class="px-5 py-3.5 text-center font-bold text-lg"><?= $sumOrd ?></td>
                    <td class="px-5 py-3.5"></td>
                    <td class="px-5 py-3.5 text-right font-black text-emerald-400 text-lg">Rp <?= number_format($sumRev, 0, ',', '.') ?></td>
                </tr>
            </tfoot>
            <?php endif; ?>
        </table>
    </div>
    <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    if (document.getElementById('report-table')) {
        new simpleDatatables.DataTable('#report-table', {
            searchable: true,
            fixedHeight: false,
            perPage: 10,
            labels: {
                placeholder: "Cari data...",
                perPage: "data per halaman",
                noRows: "Tidak ada data ditemukan",
                info: "Menampilkan {start} - {end} dari {rows} data"
            }
        });
    }
});
</script>

<?php
$content = ob_get_clean();
require __DIR__ . '/../../../views/layouts/admin.php';
