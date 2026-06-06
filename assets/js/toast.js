function showToast(message, type = 'success') {
    const container = document.getElementById('toast-container');
    if (!container) return;

    const icons = {
        success: '<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>',
        error:   '<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>',
        info:    '<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
    };
    const styles = {
        success: 'bg-white border border-green-200 text-green-800 shadow-lg shadow-green-100',
        error:   'bg-white border border-red-200 text-red-800 shadow-lg shadow-red-100',
        info:    'bg-white border border-blue-200 text-blue-800 shadow-lg shadow-blue-100',
    };
    const iconStyles = {
        success: 'text-green-500',
        error:   'text-red-500',
        info:    'text-blue-500',
    };

    const toast = document.createElement('div');
    toast.className = `pointer-events-auto flex items-center gap-2.5 px-4 py-3 rounded-xl text-sm max-w-xs ${styles[type] || styles.info} translate-x-full transition-transform duration-300`;
    toast.innerHTML = `<span class="${iconStyles[type] || ''}">${icons[type] || icons.info}</span><span>${message}</span>`;
    container.appendChild(toast);

    requestAnimationFrame(() => {
        requestAnimationFrame(() => toast.classList.remove('translate-x-full'));
    });

    setTimeout(() => {
        toast.classList.add('translate-x-full', 'opacity-0');
        setTimeout(() => toast.remove(), 350);
    }, 3000);
}
