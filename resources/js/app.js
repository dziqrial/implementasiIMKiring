import './bootstrap';

// Order status polling
window.initOrderPolling = function(orderId) {
    setInterval(async () => {
        try {
            const response = await fetch(`/api/orders/${orderId}/status`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                }
            });
            if (response.ok) {
                const data = await response.json();
                window.updateOrderStatus?.(data.status);
            }
        } catch (e) {
            // Silently ignore polling errors
        }
    }, 10000);
};

// Promotion carousel dots
window.initCarousel = function(containerId, dotsId) {
    const container = document.getElementById(containerId);
    const dots = document.querySelectorAll(`#${dotsId} .carousel-dot`);
    if (!container || !dots.length) return;

    container.addEventListener('scroll', () => {
        const index = Math.round(container.scrollLeft / container.offsetWidth);
        dots.forEach((dot, i) => {
            dot.classList.toggle('active', i === index);
        });
    });
};

// Auto-slug generation for admin forms
document.addEventListener('DOMContentLoaded', () => {
    const nameInput = document.getElementById('name-input');
    const slugInput = document.getElementById('slug-input');
    if (nameInput && slugInput) {
        nameInput.addEventListener('input', () => {
            if (!slugInput.dataset.manual) {
                slugInput.value = nameInput.value
                    .toLowerCase()
                    .replace(/[^a-z0-9]+/g, '-')
                    .replace(/^-|-$/g, '');
            }
        });
        slugInput.addEventListener('input', () => {
            slugInput.dataset.manual = '1';
        });
    }
});
