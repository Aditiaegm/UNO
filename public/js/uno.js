document.addEventListener('DOMContentLoaded', function () {
    if (window.lucide) {
        window.lucide.createIcons();
    }

    // Mobile Sidebar Toggle
    const sidebarToggle = document.getElementById('unoSidebarToggle');
    const sidebar = document.getElementById('unoSidebar');
    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', function () {
            sidebar.classList.toggle('show');
        });
    }

    // AJAX Favorite Toggle
    document.querySelectorAll('.uno-fav-btn').forEach(btn => {
        btn.addEventListener('click', async function (e) {
            e.preventDefault();
            e.stopPropagation();

            const url = this.dataset.url;
            const token = document.querySelector('meta[name="csrf-token"]')?.content;
            if (!url || !token) return;

            this.disabled = true;

            try {
                const res = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': token,
                        'Accept': 'application/json',
                    },
                });

                if (res.status === 401) {
                    window.location.href = '/login';
                    return;
                }

                if (!res.ok) return;
                const data = await res.json();
                const icon = this.querySelector('i');
                const label = this.querySelector('.fav-label');

                if (data.favorited) {
                    if (icon) {
                        icon.classList.remove('bi-heart');
                        icon.classList.add('bi-heart-fill', 'text-danger');
                    }
                    if (label) label.textContent = 'Favorited';
                } else {
                    if (icon) {
                        icon.classList.remove('bi-heart-fill', 'text-danger');
                        icon.classList.add('bi-heart');
                    }
                    if (label) label.textContent = 'Add to Favorites';
                }

                this.dispatchEvent(new CustomEvent('uno:favorite-toggled', {
                    bubbles: true,
                    detail: { favorited: Boolean(data.favorited) },
                }));
            } catch (err) {
                console.error(err);
            } finally {
                this.disabled = false;
            }
        });
    });

    // Confirmation Dialog Modal Support
    const confirmModalEl = document.getElementById('unoConfirmModal');
    if (confirmModalEl && window.bootstrap) {
        const confirmModal = new window.bootstrap.Modal(confirmModalEl);
        const msgEl = document.getElementById('unoConfirmMessage');
        const confirmBtn = document.getElementById('unoConfirmSubmit');
        let pendingForm = null;

        document.querySelectorAll('form[data-confirm]').forEach(form => {
            form.addEventListener('submit', function (e) {
                if (form.dataset.confirmed === '1') return;
                e.preventDefault();
                pendingForm = form;
                msgEl.textContent = form.dataset.confirm || 'Are you sure you want to proceed?';
                confirmModal.show();
            });
        });

        confirmBtn?.addEventListener('click', function () {
            if (pendingForm) {
                pendingForm.dataset.confirmed = '1';
                confirmModal.hide();
                pendingForm.submit();
            }
        });
    }

    // Accessible Password Visibility Toggles
    document.querySelectorAll('[data-toggle-password]').forEach(btn => {
        btn.addEventListener('click', function () {
            const targetId = this.getAttribute('data-toggle-password');
            const input = targetId ? document.getElementById(targetId) : null;
            if (!input) return;

            const isHidden = input.getAttribute('type') === 'password';
            input.setAttribute('type', isHidden ? 'text' : 'password');
            this.setAttribute('aria-label', isHidden ? 'Hide password' : 'Show password');
        });
    });

    // Prevent double-submission on auth & action forms
    document.querySelectorAll('form[data-submit-loading]').forEach(form => {
        form.addEventListener('submit', function () {
            const submitBtn = form.querySelector('button[type="submit"]');
            if (!submitBtn || submitBtn.disabled) return;
            submitBtn.disabled = true;
            submitBtn.dataset.originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span><span>Processing...</span>';
        });
    });
});
