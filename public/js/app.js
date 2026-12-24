document.addEventListener('DOMContentLoaded', () => {
    const navToggle = document.querySelector('[data-nav-toggle]');
    const nav = document.querySelector('[data-nav]');
    const filterToggle = document.querySelector('[data-filter-toggle]');
    const filters = document.querySelector('[data-filters]');
    const toast = document.getElementById('toast');
    let toastTimer = null;

    const showToast = (message) => {
        if (!toast) return;
        toast.textContent = message;
        toast.classList.add('show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => {
            toast.classList.remove('show');
        }, 2600);
    };

    const closeNav = () => {
        if (!nav || !navToggle) return;
        nav.classList.remove('open');
        navToggle.setAttribute('aria-expanded', 'false');
    };

    navToggle?.addEventListener('click', () => {
        const open = nav.classList.toggle('open');
        navToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });

    filterToggle?.addEventListener('click', () => {
        if (!filters) return;
        const open = filters.classList.toggle('open');
        filterToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        const label = filterToggle.querySelector('span');
        if (label) {
            label.textContent = open ? 'إخفاء التصفية' : 'تصفية المنح';
        }
    });

    document.addEventListener('click', (event) => {
        if (!nav || !navToggle) return;
        if (!nav.contains(event.target) && !navToggle.contains(event.target)) {
            closeNav();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeNav();
        }
    });

    // Graceful fallback when an external cover image fails to load
    document.querySelectorAll('img[data-img-fallback]').forEach((img) => {
        if (img.complete && img.naturalWidth === 0) {
            img.classList.add('is-broken');
        } else {
            img.addEventListener('error', () => {
                img.classList.add('is-broken');
            });
        }
    });

    document.querySelectorAll('[data-copy-link]').forEach((button) => {
        button.addEventListener('click', async () => {
            const url = button.getAttribute('data-copy-link') || window.location.href;
            try {
                if (navigator.clipboard && window.isSecureContext) {
                    await navigator.clipboard.writeText(url);
                } else {
                    const helper = document.createElement('textarea');
                    helper.value = url;
                    helper.style.position = 'fixed';
                    helper.style.opacity = '0';
                    document.body.appendChild(helper);
                    helper.select();
                    document.execCommand('copy');
                    helper.remove();
                }
                showToast('تم نسخ رابط المنحة بنجاح');
            } catch {
                showToast('تعذّر نسخ الرابط، انسخه من شريط العنوان');
            }
        });
    });
});
