document.addEventListener('DOMContentLoaded', () => {
    // Mobile sidebar toggle
    const toggle = document.querySelector('[data-admin-menu]');
    const sidebar = document.querySelector('[data-admin-sidebar]');

    const closeSidebar = () => {
        if (!sidebar || !toggle) return;
        sidebar.classList.remove('open');
        toggle.setAttribute('aria-expanded', 'false');
    };

    toggle?.addEventListener('click', () => {
        const open = sidebar?.classList.toggle('open');
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });

    document.addEventListener('click', (event) => {
        if (!sidebar || !toggle || !sidebar.classList.contains('open')) return;
        if (!sidebar.contains(event.target) && !toggle.contains(event.target)) {
            closeSidebar();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && sidebar?.classList.contains('open')) {
            closeSidebar();
        }
    });

    // Graceful fallback when an external thumbnail fails to load
    document.querySelectorAll('img[data-img-fallback]').forEach((img) => {
        if (img.complete && img.naturalWidth === 0) {
            img.classList.add('is-broken');
        } else {
            img.addEventListener('error', () => {
                img.classList.add('is-broken');
            });
        }
    });

    // Dismissible alerts
    document.querySelectorAll('[data-alert-close]').forEach((button) => {
        button.addEventListener('click', () => {
            button.closest('[data-alert]')?.remove();
        });
    });

    // Password visibility toggle
    document.querySelectorAll('[data-toggle-password]').forEach((button) => {
        button.addEventListener('click', () => {
            const targetId = button.getAttribute('data-toggle-password');
            const input = document.getElementById(targetId);
            if (!input) return;
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            button.setAttribute('aria-label', show ? 'إخفاء كلمة المرور' : 'إظهار كلمة المرور');
        });
    });

    // Live image preview on form
    const imageInput = document.querySelector('[data-image-input]');
    const imagePreview = document.querySelector('[data-image-preview]');

    if (imageInput && imagePreview) {
        let timer = null;
        imageInput.addEventListener('input', () => {
            clearTimeout(timer);
            timer = setTimeout(() => {
                const value = imageInput.value.trim();
                imagePreview.innerHTML = '';
                if (!value) {
                    const span = document.createElement('span');
                    span.textContent = 'لا توجد صورة محددة (ستُستخدم الصورة الافتراضية)';
                    imagePreview.appendChild(span);
                    return;
                }
                const img = document.createElement('img');
                img.src = value;
                img.alt = 'معاينة صورة المنحة';
                img.addEventListener('error', () => {
                    imagePreview.innerHTML = '';
                    const span = document.createElement('span');
                    span.textContent = 'تعذّر تحميل الصورة من هذا الرابط';
                    imagePreview.appendChild(span);
                });
                imagePreview.appendChild(img);
            }, 250);
        });
    }

    // Repeatable contact group rows
    document.querySelectorAll('[data-link-list]').forEach((list) => {
        const rows = list.querySelector('[data-link-rows]');
        const template = list.querySelector('[data-link-template]');
        const addButton = list.querySelector('[data-add-link]');

        addButton?.addEventListener('click', () => {
            if (!rows || !template) {
                return;
            }

            const html = template.innerHTML.replaceAll('__INDEX__', String(Date.now()));
            rows.insertAdjacentHTML('beforeend', html);
        });

        list.addEventListener('click', (event) => {
            const button = event.target.closest('[data-remove-link]');
            if (!button || !rows) {
                return;
            }

            const row = button.closest('[data-link-row]');
            const remaining = rows.querySelectorAll('[data-link-row]');

            if (!row) {
                return;
            }

            if (remaining.length === 1) {
                row.querySelectorAll('input').forEach((input) => {
                    input.value = '';
                });
                return;
            }

            row.remove();
        });
    });

    // Featured package radio selector highlight
    const featuredOptions = document.querySelectorAll('.featured-option');
    if (featuredOptions.length) {
        const syncFeatured = () => {
            featuredOptions.forEach((option) => {
                const input = option.querySelector('input[type="radio"]');
                option.classList.toggle('is-selected', Boolean(input?.checked));
            });
        };
        featuredOptions.forEach((option) => {
            option.addEventListener('change', syncFeatured);
        });
        syncFeatured();
    }

    // Delete confirmation modal
    const modal = document.getElementById('deleteModal');
    const modalMsg = document.getElementById('deleteModalMessage');
    const btnCancel = modal?.querySelector('[data-modal-cancel]');
    const btnConfirm = modal?.querySelector('[data-modal-confirm]');
    let pendingForm = null;

    const closeModal = () => {
        if (!modal) return;
        modal.classList.remove('open');
        modal.setAttribute('aria-hidden', 'true');
        pendingForm = null;
    };

    document.querySelectorAll('form[data-confirm-delete]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!modal) return;
            event.preventDefault();
            pendingForm = form;
            const name = form.getAttribute('data-item-name');
            if (modalMsg) {
                modalMsg.textContent = name
                    ? `هل أنت متأكد من حذف «${name}»؟ لا يمكن التراجع عن هذا الإجراء.`
                    : 'هل أنت متأكد من الحذف؟ لا يمكن التراجع عن هذا الإجراء.';
            }
            modal.classList.add('open');
            modal.setAttribute('aria-hidden', 'false');
            btnConfirm?.focus();
        });
    });

    btnCancel?.addEventListener('click', closeModal);
    btnConfirm?.addEventListener('click', () => {
        if (pendingForm) {
            pendingForm.submit();
        }
        closeModal();
    });

    modal?.addEventListener('click', (event) => {
        if (event.target === modal) {
            closeModal();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && modal?.classList.contains('open')) {
            closeModal();
        }
    });
});
