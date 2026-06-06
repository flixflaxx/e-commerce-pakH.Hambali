// =============================================
// Global animations & interactions
// =============================================

// Animate elements on scroll
const observer = new IntersectionObserver((entries) => {
    entries.forEach(el => {
        if (el.isIntersecting) {
            el.target.classList.add('animate-in');
            observer.unobserve(el.target);
        }
    });
}, { threshold: 0.1 });
document.addEventListener('click', function(e) {
    const btn = e.target.closest('.ripple');
    if (!btn) return;
    const circle = document.createElement('span');
    const rect = btn.getBoundingClientRect();
    const size = Math.max(rect.width, rect.height);
    circle.style.cssText = `width:${size}px;height:${size}px;left:${e.clientX - rect.left - size/2}px;top:${e.clientY - rect.top - size/2}px`;
    circle.classList.add('ripple-effect');
    btn.appendChild(circle);
    setTimeout(() => circle.remove(), 600);
});

// Number counter animation
function animateCounter(el, target, duration = 1200) {
    let start = 0;
    const step = target / (duration / 16);
    const timer = setInterval(() => {
        start += step;
        if (start >= target) { start = target; clearInterval(timer); }
        el.textContent = Math.floor(start).toLocaleString('id-ID');
    }, 16);
}

function initInteractions(context = document) {
    context.querySelectorAll('.fade-up').forEach(el => observer.observe(el));
    
    context.querySelectorAll('[data-counter]').forEach(el => {
        if(el.dataset.initialized) return;
        el.dataset.initialized = 'true';
        const target = parseInt(el.dataset.counter);
        const io = new IntersectionObserver(entries => {
            if (entries[0].isIntersecting) {
                animateCounter(el, target);
                io.disconnect();
            }
        });
        io.observe(el);
    });
}

// Initial load
document.addEventListener('DOMContentLoaded', () => initInteractions(document));

// HTMX / SPA load
document.addEventListener('htmx:load', (e) => {
    initInteractions(e.detail.elt);
});
