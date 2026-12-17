document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.querySelector('.sidebar');
    const toggle = document.querySelector('.sidebar-toggle');
    const backdrop = document.querySelector('.sidebar-backdrop');
    const mobileViewport = window.matchMedia('(max-width: 767px)');

    if (!sidebar || !toggle || !backdrop) {
        throw new Error('Sidebar menu markup is incomplete.');
    }

    const closeMenu = () => {
        const focusWasInSidebar = sidebar.contains(document.activeElement);
        sidebar.classList.remove('is-open');
        sidebar.inert = mobileViewport.matches;
        backdrop.hidden = true;
        toggle.setAttribute('aria-expanded', 'false');
        toggle.setAttribute('aria-label', 'Buka menu navigasi');
        document.body.classList.remove('menu-open');
        if (focusWasInSidebar && mobileViewport.matches) {
            toggle.focus();
        }
    };

    const openMenu = () => {
        sidebar.inert = false;
        sidebar.classList.add('is-open');
        backdrop.hidden = false;
        toggle.setAttribute('aria-expanded', 'true');
        toggle.setAttribute('aria-label', 'Tutup menu navigasi');
        document.body.classList.add('menu-open');
    };

    toggle.addEventListener('click', () => {
        if (sidebar.classList.contains('is-open')) {
            closeMenu();
        } else {
            openMenu();
        }
    });

    backdrop.addEventListener('click', () => {
        closeMenu();
        toggle.focus();
    });
    sidebar.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', closeMenu);
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeMenu();
        }
    });

    closeMenu();
    if (typeof mobileViewport.addEventListener === 'function') {
        mobileViewport.addEventListener('change', closeMenu);
    } else {
        mobileViewport.addListener(closeMenu);
    }
});
