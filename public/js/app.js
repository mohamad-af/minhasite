document.addEventListener('DOMContentLoaded', () => {
    const header = document.querySelector('[data-site-header]');
    const navToggle = document.querySelector('[data-nav-toggle]');
    const nav = document.querySelector('[data-nav]');
    const filterToggle = document.querySelector('[data-filter-toggle]');
    const filters = document.querySelector('[data-filters]');
    const toast = document.getElementById('toast');
    let toastTimer = null;

    if (header) {
        const syncHeader = () => {
            header.classList.toggle('scrolled', window.scrollY > 8);
        };
        syncHeader();
        window.addEventListener('scroll', syncHeader, { passive: true });
    }

    // Hero search switcher (Scholarships / LinkedIn Jobs)
    const searchTabs = document.querySelectorAll('[data-search-mode]');
    const heroForm = document.querySelector('[data-hero-search-form]');
    const heroInput = document.querySelector('[data-hero-search-input]');
    const heroBtnLabel = document.querySelector('[data-hero-search-btn] span');

    if (searchTabs.length && heroForm && heroInput) {
        searchTabs.forEach((tab) => {
            tab.addEventListener('click', () => {
                searchTabs.forEach((item) => {
                    const active = item === tab;
                    item.classList.toggle('active', active);
                    item.setAttribute('aria-selected', active ? 'true' : 'false');
                });
                const action = tab.getAttribute('data-action');
                const placeholder = tab.getAttribute('data-placeholder');
                const btnText = tab.getAttribute('data-btn');
                if (action) heroForm.setAttribute('action', action);
                if (placeholder) heroInput.setAttribute('placeholder', placeholder);
                if (btnText && heroBtnLabel) heroBtnLabel.textContent = btnText;
                heroInput.focus();
            });
        });
    }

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
            const openLabel = filterToggle.getAttribute('data-filter-open-label') || 'تصفية النتائج';
            const closeLabel = filterToggle.getAttribute('data-filter-close-label') || 'إخفاء التصفية';
            label.textContent = open ? closeLabel : openLabel;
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

    const applyForm = document.querySelector('[data-apply-form]');
    if (applyForm) {
        const methodInput = applyForm.querySelector('[data-contact-method]');
        const packageCards = applyForm.querySelectorAll('.package-card');

        const syncSelectedPackage = () => {
            packageCards.forEach((card) => {
                const input = card.querySelector('input[name="package"]');
                card.classList.toggle('is-selected', Boolean(input?.checked));
            });
        };

        packageCards.forEach((card) => {
            card.addEventListener('change', syncSelectedPackage);
        });
        syncSelectedPackage();

        applyForm.querySelector('[data-submit-form]')?.addEventListener('click', () => {
            if (methodInput) methodInput.value = 'form';
        });

        applyForm.querySelector('[data-submit-whatsapp]')?.addEventListener('click', () => {
            if (methodInput) methodInput.value = 'whatsapp';
        });
    }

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
                showToast('تم نسخ الرابط بنجاح');
            } catch {
                showToast('تعذّر نسخ الرابط، انسخه من شريط العنوان');
            }
        });
    });
});
