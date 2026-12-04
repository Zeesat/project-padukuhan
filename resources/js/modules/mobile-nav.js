export function initMobileNav() {
    // Public mobile drawer
    const drawer = document.querySelector('[data-mobile-drawer]');
    const backdrop = document.querySelector('[data-mobile-drawer-backdrop]');
    const openBtns = document.querySelectorAll('[data-mobile-drawer-open]');
    const closeBtns = document.querySelectorAll('[data-mobile-drawer-close]');

    const toggleDrawer = (open) => {
        if (!drawer || !backdrop) {
            return;
        }
        drawer.classList.toggle('is-open', open);
        backdrop.classList.toggle('is-open', open);
        drawer.setAttribute('aria-hidden', open ? 'false' : 'true');
        openBtns.forEach((btn) => btn.setAttribute('aria-expanded', open ? 'true' : 'false'));
    };

    openBtns.forEach((btn) => btn.addEventListener('click', () => toggleDrawer(true)));
    closeBtns.forEach((btn) => btn.addEventListener('click', () => toggleDrawer(false)));
    backdrop?.addEventListener('click', () => toggleDrawer(false));

    // Admin sidebar drawer (tablet/mobile)
    const adminSidebar = document.querySelector('[data-admin-sidebar]');
    const adminBackdrop = document.querySelector('[data-admin-drawer-backdrop]');
    const adminOpenBtns = document.querySelectorAll('[data-admin-drawer-open]');
    const adminCloseBtns = document.querySelectorAll('[data-admin-drawer-close]');

    const toggleAdminSidebar = (open) => {
        if (!adminSidebar || !adminBackdrop) {
            return;
        }
        adminSidebar.classList.toggle('is-open', open);
        adminBackdrop.classList.toggle('is-open', open);
        adminOpenBtns.forEach((btn) => btn.setAttribute('aria-expanded', open ? 'true' : 'false'));
    };

    adminOpenBtns.forEach((btn) => btn.addEventListener('click', () => toggleAdminSidebar(true)));
    adminCloseBtns.forEach((btn) => btn.addEventListener('click', () => toggleAdminSidebar(false)));
    adminBackdrop?.addEventListener('click', () => toggleAdminSidebar(false));

    // Account dropdown
    const dropdowns = Array.from(document.querySelectorAll('[data-account-dropdown]'));
    dropdowns.forEach((dropdown) => {
        const trigger = dropdown.querySelector('[data-account-trigger]');
        if (!trigger) {
            return;
        }

        trigger.addEventListener('click', (event) => {
            event.stopPropagation();
            const isOpen = dropdown.classList.toggle('is-open');
            trigger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
    });

    document.addEventListener('click', (event) => {
        dropdowns.forEach((dropdown) => {
            if (!dropdown.contains(event.target)) {
                dropdown.classList.remove('is-open');
                dropdown.querySelector('[data-account-trigger]')?.setAttribute('aria-expanded', 'false');
            }
        });
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            toggleDrawer(false);
            toggleAdminSidebar(false);
            dropdowns.forEach((dropdown) => {
                dropdown.classList.remove('is-open');
                dropdown.querySelector('[data-account-trigger]')?.setAttribute('aria-expanded', 'false');
            });
        }
    });
}
