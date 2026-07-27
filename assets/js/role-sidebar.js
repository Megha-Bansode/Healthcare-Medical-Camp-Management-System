/**
 * Shared sidebar controller for every authenticated HMCMS page.
 */
(() => {
    const sidebarScriptUrl = document.currentScript?.src || window.location.href;

    const initialize = () => {
        const sidebar = document.querySelector('.role-aware-sidebar');
        if (!sidebar || sidebar.dataset.sidebarReady === 'true') return;

        sidebar.dataset.sidebarReady = 'true';
        [...sidebar.querySelectorAll('.role-sidebar-nav a')].forEach((link, index) => {
            link.style.setProperty('--sidebar-item-delay', `${Math.min(index, 12) * 32}ms`);
        });
        let sharedTheme = [...document.querySelectorAll('link[rel="stylesheet"]')]
            .find((link) => link.href.includes('/assets/css/medservices-app.css'));
        if (!sharedTheme) {
            sharedTheme = document.createElement('link');
            sharedTheme.rel = 'stylesheet';
            sharedTheme.href = new URL('../css/medservices-app.css?v=20260724-11', sidebarScriptUrl).href;
            sharedTheme.dataset.medservicesApp = 'true';
            document.head.appendChild(sharedTheme);
        }
        let sidebarActivated = false;
        const activateSidebar = () => {
            if (sidebarActivated) return;
            sidebarActivated = true;
            requestAnimationFrame(() => {
                requestAnimationFrame(() => sidebar.classList.add('sidebar-is-ready'));
            });
        };
        if (sharedTheme.sheet) activateSidebar();
        else sharedTheme.addEventListener('load', activateSidebar, { once: true });
        window.setTimeout(activateSidebar, 700);

        const root = document.documentElement;
        const body = document.body;

        // Remove controls/backdrops injected by older page-specific scripts.
        const closeButtons = [...sidebar.querySelectorAll('.mobile-nav-close')];
        closeButtons.slice(1).forEach((button) => button.remove());
        const toggleCandidates = [...new Set(document.querySelectorAll('#sidebarToggle, .mobile-nav-toggle'))];
        const toggles = toggleCandidates.filter((toggle, index) => {
            const matchingIndex = toggleCandidates.findIndex((candidate) =>
                candidate !== toggle &&
                candidate.parentElement === toggle.parentElement &&
                candidate.className === toggle.className
            );
            const duplicate = matchingIndex !== -1 && matchingIndex < index;
            if (duplicate) toggle.remove();
            return !duplicate;
        });
        document.querySelectorAll('.mobile-nav-backdrop, .sidebar-backdrop').forEach((backdrop) => backdrop.remove());

        const closeButton = sidebar.querySelector('.mobile-nav-close');
        const desktopQuery = window.matchMedia('(min-width: 992px)');
        let lastToggle = null;

        let overlay = document.querySelector('.sidebar-overlay');
        if (!overlay) {
            overlay = document.createElement('button');
            overlay.type = 'button';
            overlay.className = 'sidebar-overlay';
            overlay.setAttribute('aria-label', 'Close navigation');
            body.appendChild(overlay);
        }

        const updateToggleState = (expanded) => {
            toggles.forEach((toggle) => {
                toggle.setAttribute('aria-expanded', String(expanded));
                toggle.setAttribute('aria-label', expanded ? 'Close navigation' : 'Open navigation');
            });
        };

        const setMobileOpen = (open, restoreFocus = false) => {
            if (!desktopQuery.matches) {
                sidebar.style.setProperty('z-index', '1200', 'important');
            }
            body.classList.toggle('sidebar-open', open);
            root.classList.toggle('mobile-nav-open', open);
            sidebar.setAttribute('aria-hidden', String(!open));
            updateToggleState(open);

            if (open) {
                closeButton?.focus({ preventScroll: true });
            } else if (restoreFocus) {
                lastToggle?.focus({ preventScroll: true });
            }
        };

        const setDesktopCollapsed = (collapsed) => {
            body.classList.add('sidebar-is-animating');
            body.classList.toggle('sidebar-collapsed', collapsed);
            updateToggleState(!collapsed);
            window.setTimeout(() => body.classList.remove('sidebar-is-animating'), 460);
            try {
                localStorage.setItem('sidebar-collapsed', String(collapsed));
            } catch (error) {
                // The sidebar still works when storage is unavailable.
            }
        };

        const syncLayout = () => {
            if (desktopQuery.matches) {
                sidebar.style.removeProperty('z-index');
                setMobileOpen(false);
                sidebar.removeAttribute('aria-hidden');
                let collapsed = false;
                try {
                    collapsed = localStorage.getItem('sidebar-collapsed') === 'true';
                } catch (error) {
                    collapsed = false;
                }
                body.classList.toggle('sidebar-collapsed', collapsed);
                updateToggleState(!collapsed);
            } else {
                body.classList.remove('sidebar-collapsed');
                setMobileOpen(false);
            }
        };

        toggles.forEach((toggle) => {
            toggle.dataset.sidebarBound = 'true';
            toggle.addEventListener('click', (event) => {
                event.preventDefault();
                event.stopPropagation();
                lastToggle = toggle;

                if (desktopQuery.matches) {
                    setDesktopCollapsed(!body.classList.contains('sidebar-collapsed'));
                } else {
                    setMobileOpen(!body.classList.contains('sidebar-open'));
                }
            });
        });

        closeButton?.addEventListener('click', () => setMobileOpen(false, true));
        overlay.addEventListener('click', () => setMobileOpen(false, true));

        sidebar.addEventListener('click', (event) => {
            if (!desktopQuery.matches && event.target.closest('a')) {
                setMobileOpen(false);
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && body.classList.contains('sidebar-open')) {
                setMobileOpen(false, true);
            }
        });

        document.addEventListener('click', (event) => {
            if (
                !desktopQuery.matches &&
                body.classList.contains('sidebar-open') &&
                !sidebar.contains(event.target) &&
                !toggles.some((toggle) => toggle.contains(event.target)) &&
                event.target !== overlay
            ) {
                setMobileOpen(false);
            }
        });

        const removeLateLegacyControls = () => {
            sidebar.querySelectorAll('.mobile-nav-close').forEach((button) => {
                if (button !== closeButton) button.remove();
            });
            document.querySelectorAll('.mobile-nav-toggle, #sidebarToggle').forEach((toggle) => {
                if (!toggles.includes(toggle)) toggle.remove();
            });
            document.querySelectorAll('.mobile-nav-backdrop, .sidebar-backdrop').forEach((backdrop) => {
                backdrop.remove();
            });
        };

        const legacyControlObserver = new MutationObserver(removeLateLegacyControls);
        legacyControlObserver.observe(body, { childList: true, subtree: true });

        desktopQuery.addEventListener?.('change', syncLayout);
        syncLayout();
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initialize, { once: true });
    } else {
        initialize();
    }
})();
