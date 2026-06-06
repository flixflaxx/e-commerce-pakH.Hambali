<?php
$pageTitle = 'Manajemen Produk';
ob_start();
?>

<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
    <div>
        <h2 class="text-lg font-bold text-gray-800">Daftar Produk</h2>
        <p class="text-xs text-gray-400 mt-0.5"><?= count($products) ?> produk terdaftar</p>
    </div>
    <a href="<?= BASE_URL ?>/admin/products/create"
        class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2.5 rounded-xl text-sm font-semibold transition shadow-sm shadow-blue-200">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
        </svg>
        Tambah Produk
    </a>
</div>



<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full" id="product-table">
            <thead class="bg-slate-50 border-b border-gray-100">
                <tr>
                    <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wide w-16">Foto</th>
                    <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Produk</th>
                    <th class="text-right px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Harga</th>
                    <th class="text-center px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Stok</th>
                    <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Kategori</th>
                    <th class="text-center px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Status</th>
                    <th class="px-5 py-3.5 w-28"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50" id="product-table-body">
                <?php foreach ($products as $p): ?>
                <tr class="hover:bg-slate-50 transition">
                    <td class="px-5 py-3.5">
                        <?php if ($p['image']): ?>
                            <img src="<?= BASE_URL ?>/assets/images/products/<?= e($p['image']) ?>"
                                 class="w-11 h-11 object-cover rounded-xl border border-gray-100 shadow-sm">
                        <?php else: ?>
                            <div class="w-11 h-11 bg-gradient-to-br from-gray-100 to-gray-200 rounded-xl flex items-center justify-center">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                        <?php endif; ?>
                    </td>
                    <td class="px-5 py-3.5">
                        <p class="font-semibold text-gray-800 text-sm"><?= e($p['name']) ?></p>
                        <?php if ($p['description']): ?>
                            <p class="text-xs text-gray-400 mt-0.5 truncate max-w-xs"><?= e(substr($p['description'], 0, 60)) ?>...</p>
                        <?php endif; ?>
                    </td>
                    <td class="px-5 py-3.5 text-right font-bold text-gray-800 text-sm"><?= formatRupiah((float)$p['price']) ?></td>
                    <td class="px-5 py-3.5 text-center">
                        <span class="inline-block px-2.5 py-1 rounded-lg text-xs font-bold
                            <?= $p['stock'] == 0 ? 'bg-red-50 text-red-600' : ($p['stock'] <= 5 ? 'bg-orange-50 text-orange-600' : 'bg-gray-100 text-gray-700') ?>">
                            <?= $p['stock'] ?>
                        </span>
                    </td>
                    <td class="px-5 py-3.5">
                        <span class="inline-block bg-blue-50 text-blue-700 text-xs px-2.5 py-1 rounded-full font-medium"><?= e($p['category']) ?></span>
                    </td>
                    <td class="px-5 py-3.5 text-center">
                        <span class="inline-block px-2.5 py-1 rounded-full text-xs font-semibold
                            <?= $p['is_active'] ? 'bg-green-50 text-green-700 border border-green-200' : 'bg-gray-100 text-gray-500 border border-gray-200' ?>">
                            <?= $p['is_active'] ? '● Aktif' : '○ Nonaktif' ?>
                        </span>
                    </td>
                    <td class="px-5 py-3.5">
                        <div class="flex items-center justify-end gap-2">
                            <a href="<?= BASE_URL ?>/admin/products/<?= $p['id'] ?>/edit"
                                class="inline-flex items-center gap-1 px-3 py-1.5 bg-blue-50 hover:bg-blue-100 text-blue-700 rounded-lg text-xs font-semibold transition">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                Edit
                            </a>
                            <form method="POST" action="<?= BASE_URL ?>/admin/products/<?= $p['id'] ?>/delete" class="inline">
                                <?= \App\core\Csrf::field() ?>
                                <button type="button" onclick="confirmDelete(this.closest('form'), '<?= e($p['name']) ?>')"
                                    class="inline-flex items-center gap-1 px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 rounded-lg text-xs font-semibold transition">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php if (empty($products)): ?>
    <div class="text-center py-16 text-gray-400">
        <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
        </svg>
        <p class="font-medium">Belum ada produk</p>
        <a href="<?= BASE_URL ?>/admin/products/create" class="text-blue-600 text-sm hover:underline mt-1 inline-block">Tambah produk pertama</a>
    </div>
    <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    if (document.getElementById('product-table')) {
        new simpleDatatables.DataTable('#product-table', {
            searchable: true,
            fixedHeight: false,
            perPage: 10,
            labels: {
                placeholder: "Cari produk...",
                perPage: "data per halaman",
                noRows: "Tidak ada produk ditemukan",
                info: "Menampilkan {start} - {end} dari {rows} produk"
            }
        });
    }
});

function confirmDelete(form, name) {
    Swal.fire({
        title: 'Hapus Produk?',
        html: `Apakah Anda yakin ingin menghapus <b>${name}</b>?<br>Tindakan ini tidak dapat dibatalkan.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#94a3b8',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal',
        customClass: {
            popup: 'rounded-2xl',
            confirmButton: 'rounded-xl text-sm font-semibold px-5 py-2.5',
            cancelButton: 'rounded-xl text-sm font-semibold px-5 py-2.5'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            form.submit();
        }
    });
}
</script>
<?php
$content = ob_get_clean();
require __DIR__ . '/../../../views/layouts/admin.php';
