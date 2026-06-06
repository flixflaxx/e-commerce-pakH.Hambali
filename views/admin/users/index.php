<?php
$pageTitle = 'Manajemen User';
$currentUserId = \App\core\Auth::user()['id'];
ob_start();
?>

<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
    <div>
        <h2 class="text-lg font-bold text-gray-800">Daftar User</h2>
        <p class="text-xs text-gray-400 mt-0.5"><?= count($users) ?> akun terdaftar</p>
    </div>
    <div class="flex items-center gap-2 text-xs text-gray-500 bg-blue-50 border border-blue-100 px-3 py-2 rounded-xl">
        <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        Perubahan role tersimpan otomatis
    </div>
</div>



<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full" id="user-table">
            <thead class="bg-slate-50 border-b border-gray-100">
                <tr>
                    <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">User</th>
                    <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Email</th>
                    <th class="text-center px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Role</th>
                    <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Bergabung</th>
                    <th class="px-5 py-3.5 w-20"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50" id="user-table-body">
                <?php foreach ($users as $u): ?>
                <tr class="hover:bg-slate-50 transition" id="user-row-<?= $u['id'] ?>">

                    <!-- Avatar + name -->
                    <td class="px-5 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full flex items-center justify-center font-bold text-sm shrink-0
                                <?= $u['role'] === 'admin' ? 'bg-gradient-to-br from-purple-500 to-purple-700 text-white' : 'bg-gradient-to-br from-slate-400 to-slate-600 text-white' ?>">
                                <?= strtoupper(substr($u['name'], 0, 1)) ?>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800 text-sm flex items-center gap-1.5">
                                    <?= e($u['name']) ?>
                                    <?php if ($u['id'] == $currentUserId): ?>
                                        <span class="text-xs bg-blue-100 text-blue-600 px-1.5 py-0.5 rounded-full font-medium">Anda</span>
                                    <?php endif; ?>
                                </p>
                            </div>
                        </div>
                    </td>

                    <td class="px-5 py-4 text-sm text-gray-500"><?= e($u['email']) ?></td>

                    <!-- Role -->
                    <td class="px-5 py-4 text-center">
                        <?php if ($u['id'] == $currentUserId): ?>
                            <span class="inline-block bg-purple-100 text-purple-700 border border-purple-200 text-xs px-3 py-1.5 rounded-full font-bold">
                                ADMIN
                            </span>
                        <?php else: ?>
                            <select onchange="updateRole(<?= $u['id'] ?>, this)"
                                class="text-xs border border-gray-200 rounded-xl px-3 py-1.5 bg-white focus:border-blue-400 transition font-semibold text-gray-700 cursor-pointer">
                                <option value="user"  <?= $u['role'] === 'user'  ? 'selected' : '' ?>>👤 User</option>
                                <option value="admin" <?= $u['role'] === 'admin' ? 'selected' : '' ?>>⚙️ Admin</option>
                            </select>
                        <?php endif; ?>
                    </td>

                    <td class="px-5 py-4 text-xs text-gray-400"><?= date('d M Y', strtotime($u['created_at'])) ?></td>

                    <!-- Actions -->
                    <td class="px-5 py-4 text-center">
                        <?php if ($u['id'] != $currentUserId): ?>
                            <form method="POST" action="<?= BASE_URL ?>/admin/users/<?= $u['id'] ?>/delete" class="inline">
                                <?= \App\core\Csrf::field() ?>
                                <button type="button" onclick="confirmDelete(this.closest('form'), '<?= e($u['name']) ?>')"
                                class="inline-flex items-center gap-1 px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 rounded-lg text-xs font-semibold transition">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                Hapus
                            </button>
                        </form>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

document.addEventListener('DOMContentLoaded', function() {
    if (document.getElementById('user-table')) {
        new simpleDatatables.DataTable('#user-table', {
            searchable: true,
            fixedHeight: false,
            perPage: 10,
            labels: {
                placeholder: "Cari pengguna...",
                perPage: "data per halaman",
                noRows: "Tidak ada pengguna ditemukan",
                info: "Menampilkan {start} - {end} dari {rows} pengguna"
            }
        });
    }
});

function confirmDelete(form, name) {
    Swal.fire({
        title: 'Hapus Akun?',
        html: `Apakah Anda yakin ingin menghapus akun <b>${name}</b>?<br>Tindakan ini tidak dapat dibatalkan.`,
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

function updateRole(userId, select) {
    const role = select.value;
    const original = select.dataset.original || select.value;
    select.disabled = true;

    fetch(`<?= BASE_URL ?>/admin/users/${userId}/role`, {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `_csrf=${encodeURIComponent(csrfToken)}&role=${role}`
    })
    .then(r => r.json())
    .then(data => {
        showToast(data.message, data.success ? 'success' : 'error');
        if (!data.success) select.value = original;
        else select.dataset.original = role;
        select.disabled = false;
    })
    .catch(() => {
        showToast('Terjadi kesalahan.', 'error');
        select.value = original;
        select.disabled = false;
    });
}
</script>
<?php
$content = ob_get_clean();
require __DIR__ . '/../../../views/layouts/admin.php';
