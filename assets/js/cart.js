function getBaseUrl() {
    const meta = document.querySelector('meta[name="base-url"]');
    return meta ? meta.content : '';
}

function getCsrf() {
    return document.querySelector('meta[name="csrf-token"]')?.content || '';
}

function addToCart(productId, btn = null) {
    if (window.isLoggedIn === false) {
        window.location.href = getBaseUrl() + '/login';
        return;
    }

    const csrf = getCsrf();
    if (!csrf) {
        showToast('CSRF token hilang, coba muat ulang', 'error');
        return;
    }

    let original = '';
    if (btn) {
        original = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"/></svg>';
    }

    fetch(getBaseUrl() + '/cart/add', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `product_id=${productId}&_csrf=${encodeURIComponent(csrf)}`
    })
    .then(r => r.json())
    .then(data => {
        showToast(data.message, data.success ? 'success' : 'error');
        if (data.success) {
            const badge = document.getElementById('cart-badge');
            if (badge) {
                badge.textContent = data.count;
                badge.classList.remove('hidden');
            }
            if (btn) {
                btn.innerHTML = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg> Ditambahkan';
                btn.classList.replace('bg-blue-600', 'bg-green-500');
                setTimeout(() => {
                    btn.innerHTML = original;
                    btn.classList.replace('bg-green-500', 'bg-blue-600');
                    btn.disabled = false;
                }, 1800);
            }
        } else {
            if (btn) {
                btn.innerHTML = original;
                btn.disabled = false;
            }
        }
    })
    .catch(() => {
        showToast('Terjadi kesalahan.', 'error');
        if (btn) {
            btn.innerHTML = original;
            btn.disabled = false;
        }
    });
}

function updateQty(productId, qty) {
    fetch(getBaseUrl() + '/cart/update', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `product_id=${productId}&quantity=${qty}&_csrf=${encodeURIComponent(getCsrf())}`
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            if (qty <= 0) {
                document.getElementById('row-' + productId)?.remove();
                updateCartTotal(data.total, data.count);
                checkEmptyCart();
            } else {
                const qtyEl = document.getElementById('qty-' + productId);
                if (qtyEl) qtyEl.textContent = qty;
                updateCartTotal(data.total, data.count);
                // recalc subtotal
                const subEl = document.getElementById('sub-' + productId);
                if (subEl && data.items && data.items[productId]) {
                    subEl.textContent = formatRupiah(data.items[productId].subtotal);
                } else {
                    location.reload();
                }
            }
        }
    })
    .catch(() => showToast('Terjadi kesalahan.', 'error'));
}

function removeItem(productId) {
    fetch(getBaseUrl() + '/cart/remove', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `product_id=${productId}&_csrf=${encodeURIComponent(getCsrf())}`
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            document.getElementById('row-' + productId)?.remove();
            updateCartTotal(data.total, data.count);
            checkEmptyCart();
        }
    })
    .catch(() => showToast('Terjadi kesalahan.', 'error'));
}

function updateCartTotal(total, count) {
    const totalEl = document.getElementById('cart-total');
    if (totalEl && total !== undefined) {
        totalEl.textContent = 'Rp ' + Number(total).toLocaleString('id-ID');
    }
    const badge = document.getElementById('cart-badge');
    if (badge) {
        badge.textContent = count;
        if (count === 0) badge.classList.add('hidden');
        else badge.classList.remove('hidden');
    }
}

function checkEmptyCart() {
    const rows = document.querySelectorAll('#cart-body tr');
    if (rows.length === 0) {
        location.reload();
    }
}
