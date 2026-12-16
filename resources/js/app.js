// Klinik Rumah Sakti R4: Interactive UI Behaviors (R-26, R-32, R-39)

document.addEventListener('DOMContentLoaded', () => {
    initMobileMenu();
    initDropdowns();
    initModals();
    initTabs();
    initToasts();
});

function initMobileMenu() {
    const toggleBtn = document.querySelector('[data-mobile-menu-toggle]');
    const mobileMenu = document.querySelector('[data-mobile-menu]');
    const iconOpen = document.querySelector('[data-mobile-icon-open]');
    const iconClose = document.querySelector('[data-mobile-icon-close]');

    if (!toggleBtn || !mobileMenu) return;

    const closeMenu = () => {
        mobileMenu.classList.add('hidden');
        toggleBtn.setAttribute('aria-expanded', 'false');
        if (iconOpen && iconClose) {
            iconOpen.classList.remove('hidden');
            iconClose.classList.add('hidden');
        }
    };

    toggleBtn.addEventListener('click', () => {
        const isHidden = mobileMenu.classList.contains('hidden');
        mobileMenu.classList.toggle('hidden', !isHidden);
        toggleBtn.setAttribute('aria-expanded', String(isHidden));
        if (iconOpen && iconClose) {
            iconOpen.classList.toggle('hidden', isHidden);
            iconClose.classList.toggle('hidden', !isHidden);
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !mobileMenu.classList.contains('hidden')) {
            closeMenu();
            toggleBtn.focus();
        }
    });
}

function initDropdowns() {
    document.querySelectorAll('[data-dropdown-toggle]').forEach((btn) => {
        const targetId = btn.getAttribute('data-dropdown-toggle');
        const menu = document.getElementById(targetId);
        if (!menu) return;

        btn.addEventListener('click', (e) => {
            e.stopPropagation();
            const isOpen = !menu.classList.contains('hidden');
            document.querySelectorAll('[data-dropdown-menu]').forEach((m) => m.classList.add('hidden'));
            document.querySelectorAll('[data-dropdown-toggle]').forEach((b) => b.setAttribute('aria-expanded', 'false'));
            if (!isOpen) {
                menu.classList.remove('hidden');
                btn.setAttribute('aria-expanded', 'true');
            }
        });
    });

    document.addEventListener('click', () => {
        document.querySelectorAll('[data-dropdown-menu]').forEach((m) => m.classList.add('hidden'));
        document.querySelectorAll('[data-dropdown-toggle]').forEach((b) => b.setAttribute('aria-expanded', 'false'));
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            document.querySelectorAll('[data-dropdown-menu]').forEach((m) => m.classList.add('hidden'));
            document.querySelectorAll('[data-dropdown-toggle]').forEach((b) => b.setAttribute('aria-expanded', 'false'));
        }
    });
}

function initModals() {
    let lastTrigger = null;

    const closeModal = (modal) => {
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
        if (lastTrigger) {
            lastTrigger.focus();
            lastTrigger = null;
        }
    };

    window.closeModalById = (id) => {
        closeModal(document.getElementById(id));
    };

    document.querySelectorAll('[data-modal-open]').forEach((trigger) => {
        trigger.addEventListener('click', () => {
            const modalId = trigger.getAttribute('data-modal-open');
            const modal = document.getElementById(modalId);
            if (modal) {
                lastTrigger = trigger;
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                document.body.classList.add('overflow-hidden');
                const focusTarget = modal.querySelector('input, select, textarea, button');
                if (focusTarget) focusTarget.focus();
            }
        });
    });

    document.querySelectorAll('[data-modal-close]').forEach((btn) => {
        btn.addEventListener('click', () => closeModal(btn.closest('[data-modal]')));
    });

    document.querySelectorAll('[data-modal]').forEach((modal) => {
        modal.addEventListener('click', (e) => {
            if (e.target === modal) closeModal(modal);
        });
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            const openModal = document.querySelector('[data-modal].flex');
            if (openModal) closeModal(openModal);
        }
    });
}

function initTabs() {
    document.querySelectorAll('[data-tab-group]').forEach((group) => {
        const buttons = group.querySelectorAll('[data-tab-target]');
        const panels = group.querySelectorAll('[data-tab-panel]');

        buttons.forEach((btn) => {
            btn.addEventListener('click', () => {
                const target = btn.getAttribute('data-tab-target');

                buttons.forEach((b) => {
                    b.classList.remove('bg-primary-700', 'text-white');
                    b.classList.add('text-slate-700', 'hover:bg-stone-soft');
                    b.setAttribute('aria-selected', 'false');
                });
                btn.classList.add('bg-primary-700', 'text-white');
                btn.classList.remove('text-slate-700', 'hover:bg-stone-soft');
                btn.setAttribute('aria-selected', 'true');

                panels.forEach((panel) => {
                    const isMatch = panel.getAttribute('data-tab-panel') === target;
                    panel.classList.toggle('hidden', !isMatch);
                });
            });
        });
    });
}

function initToasts() {
    window.showToast = function (message, type = 'success') {
        const container = document.getElementById('toast-container');
        if (!container) return;

        const styles = {
            success: 'bg-primary-800 text-white border-primary-900',
            warning: 'bg-amber-800 text-white border-amber-900',
            danger: 'bg-rose-800 text-white border-rose-900',
            info: 'bg-slate-900 text-white border-slate-950',
        };

        const toast = document.createElement('div');
        toast.setAttribute('role', 'status');
        toast.className = `flex items-center gap-3 px-4 py-3 rounded-lg border shadow-md text-sm font-medium transition-opacity duration-200 ${styles[type] || styles.info}`;
        toast.innerHTML = `
            <span class="flex-1">${message}</span>
            <button type="button" aria-label="Tutup notifikasi" class="text-white/80 hover:text-white font-bold px-1" onclick="this.parentElement.remove()">&times;</button>
        `;
        container.appendChild(toast);

        setTimeout(() => {
            toast.classList.add('opacity-0');
            setTimeout(() => toast.remove(), 200);
        }, 3500);
    };
}
