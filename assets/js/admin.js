/**
 * Admin Real-time Polling — update data tanpa refresh halaman
 */

const ADMIN_BASE = document.querySelector('meta[name="base-url"]')?.content || '';
const POLL_INTERVAL = 15000; // 15 detik

// ── Dashboard ──────────────────────────────────────────────────────────────
function initDashboardPolling() {
    if (!document.getElementById('stat-total-orders')) return;

    function fetchStats() {
        fetch(ADMIN_BASE + '/admin/api/stats')
            .then(r => r.json())
            .then(data => {
                updateStat('stat-total-orders',   data.totalOrders);
                updateStat('stat-total-revenue',  'Rp ' + Number(data.totalRevenue).toLocaleString('id-ID'));
                updateStat('stat-total-products', data.totalProducts);
                updateStat('stat-total-users',    data.totalUsers);
                if (data.recentOrders) updateRecentOrders(data.recentOrders);
                if (data.statusCounts) updateStatusLegend(data.statusCounts);
            })
            .catch(() => {});
    }

    fetchStats();
    setInterval(fetchStats, POLL_INTERVAL);
}

function updateStat(id, value) {
    const el = document.getElementById(id);
    if (!el || el.textContent == value) return;
    el.textContent = value;
    const card = el.closest('.bg-white');
    if (card) {
        card.classList.add('ring-2', 'ring-blue-300');
        setTimeout(() => card.classList.remove('ring-2', 'ring-blue-300'), 1500);
    }
}

function updateRecentOrders(orders) {
    const tbody = document.getElementById('recent-orders-tbody');
    if (!tbody || !orders) return;

    const statusStyle = {
        pending: 'bg-yellow-50 text-yellow-700 border border-yellow-200',
        paid:    'bg-green-50 text-green-700 border border-green-200',
        shipped: 'bg-blue-50 text-blue-700 border border-blue-200',
        done:    'bg-emerald-50 text-emerald-700 border border-emerald-200',
        failed:  'bg-red-50 text-red-700 border border-red-200',
    };
    const statusLabel = { pending:'Menunggu', paid:'Dibayar', shipped:'Dikirim', done:'Selesai', failed:'Gagal' };

    const rows = orders.map(o => {
        const ss   = statusStyle[o.status] || 'bg-gray-100 text-gray-600';
        const sl   = statusLabel[o.status] || o.status;
        const date = new Date(o.created_at).toLocaleDateString('id-ID', {
            day:'2-digit', month:'short', year:'numeric', hour:'2-digit', minute:'2-digit'
        });
        const amount = 'Rp ' + Number(o.total_amount).toLocaleString('id-ID');
        return `<tr class="hover:bg-slate-50 transition">
            <td class="px-5 py-3.5 font-mono text-xs text-blue-600 font-semibold">${o.order_code}</td>
            <td class="px-5 py-3.5 text-sm text-gray-700 font-medium">${o.user_name}</td>
            <td class="px-5 py-3.5 text-xs text-gray-400">${date}</td>
            <td class="px-5 py-3.5 text-right text-sm font-bold text-gray-800">${amount}</td>
            <td class="px-5 py-3.5 text-center"><span class="inline-block px-2.5 py-1 rounded-full text-xs font-semibold ${ss}">${sl}</span></td>
            <td class="px-5 py-3.5 text-center"><a href="${ADMIN_BASE}/admin/orders/${o.id}" class="text-xs text-blue-600 hover:text-blue-800 font-semibold">Detail</a></td>
        </tr>`;
    }).join('');

    if (tbody.innerHTML !== rows) tbody.innerHTML = rows;
}

function updateStatusLegend(statusCounts) {
    Object.entries(statusCounts).forEach(([status, count]) => {
        const el = document.getElementById('status-count-' + status);
        if (el) el.textContent = count;
    });
}

// ── Daftar Pesanan ─────────────────────────────────────────────────────────
function initOrdersPolling() {
    if (!document.getElementById('order-table-body')) return;

    const statusStyle = {
        pending: 'bg-yellow-50 text-yellow-700 border border-yellow-200',
        paid:    'bg-green-50 text-green-700 border border-green-200',
        shipped: 'bg-blue-50 text-blue-700 border border-blue-200',
        done:    'bg-emerald-50 text-emerald-700 border border-emerald-200',
        failed:  'bg-red-50 text-red-700 border border-red-200',
    };
    const statusLabel = { pending:'Menunggu', paid:'Dibayar', shipped:'Dikirim', done:'Selesai', failed:'Gagal' };
    const statusIcon  = { pending:'', paid:'', shipped:'', done:'', failed:'' };

    function fetchOrders() {
        fetch(ADMIN_BASE + '/admin/api/orders')
            .then(r => r.json())
            .then(data => {
                if (!data.orders) return;
                let changed = false;

                data.orders.forEach(o => {
                    const row = document.querySelector(`.order-row[data-code="${o.order_code.toLowerCase()}"]`);
                    if (!row) {
                        if (!document.getElementById('new-order-' + o.id)) {
                            showNewOrderNotif(o);
                            changed = true;
                        }
                        return;
                    }
                    if (row.dataset.status !== o.status) {
                        row.dataset.status = o.status;
                        const badge = row.querySelector('.status-badge');
                        if (badge) {
                            badge.className = `status-badge inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold ${statusStyle[o.status] || ''}`;
                            badge.textContent = (statusLabel[o.status] || o.status);
                        }
                        changed = true;
                    }
                });

                if (changed) updateOrderCounters(data.orders);
            })
            .catch(() => {});
    }

    setInterval(fetchOrders, POLL_INTERVAL);
}

function updateOrderCounters(orders) {
    const counts = { '': orders.length };
    orders.forEach(o => { counts[o.status] = (counts[o.status] || 0) + 1; });

    document.querySelectorAll('[data-count-badge]').forEach(badge => {
        const key = badge.dataset.countBadge;
        if (counts[key] !== undefined) badge.textContent = counts[key];
    });

    const info = document.getElementById('order-count-info');
    if (info) info.textContent = orders.length + ' pesanan ditemukan';
}

function showNewOrderNotif(order) {
    const amount = 'Rp ' + Number(order.total_amount).toLocaleString('id-ID');
    const notif  = document.createElement('div');
    notif.id = 'new-order-' + order.id;
    notif.className = 'fixed bottom-4 right-4 z-50 bg-blue-600 text-white px-4 py-3 rounded-xl shadow-lg flex items-center gap-3 text-sm font-medium';
    notif.innerHTML = `
        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
        </svg>
        <div>
            <p>Pesanan baru masuk!</p>
            <p class="text-blue-200 text-xs">${order.order_code} &mdash; ${amount}</p>
        </div>
        <a href="${ADMIN_BASE}/admin/orders/${order.id}" class="ml-2 bg-white text-blue-600 px-2 py-1 rounded-lg text-xs font-bold hover:bg-blue-50">Lihat</a>
    `;
    document.body.appendChild(notif);
    setTimeout(() => notif.remove(), 8000);
}

// ── Detail Pesanan ─────────────────────────────────────────────────────────
function initOrderDetailPolling(orderId) {
    if (!orderId) return;

    const statusLabel = { pending:'Menunggu', paid:'Dibayar', shipped:'Dikirim', done:'Selesai', failed:'Gagal' };

    function fetchStatus() {
        fetch(ADMIN_BASE + '/admin/api/order/' + orderId + '/status')
            .then(r => r.json())
            .then(data => {
                if (!data.status) return;
                const badge = document.getElementById('current-status-badge');
                if (badge && badge.dataset.status !== data.status) {
                    badge.dataset.status = data.status;
                    showToast('Status pesanan berubah: ' + (statusLabel[data.status] || data.status), 'info');
                    setTimeout(() => location.reload(), 1500);
                }
            })
            .catch(() => {});
    }

    setInterval(fetchStatus, POLL_INTERVAL);
}

// ── Init ───────────────────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
    initDashboardPolling();
    initOrdersPolling();

    const match = window.location.pathname.match(/\/admin\/orders\/(\d+)$/);
    if (match) initOrderDetailPolling(match[1]);
});
