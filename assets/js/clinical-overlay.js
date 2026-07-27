(() => {
    const body = document.body;
    if (!body || body.dataset.clinicalOverlayReady === 'true') return;

    body.dataset.clinicalOverlayReady = 'true';
    body.classList.add('clinical-theme-shell');

    if (!document.querySelector('link[data-medservices-app]')) {
        const sharedTheme = document.createElement('link');
        sharedTheme.rel = 'stylesheet';
        sharedTheme.href = new URL('../css/medservices-app.css?v=20260724-9', document.currentScript?.src || window.location.href).href;
        sharedTheme.dataset.medservicesApp = 'true';
        document.head.appendChild(sharedTheme);
    }

    const path = window.location.pathname;
    const isAuthentication = path.includes('/modules/authentication/');
    const isDashboard =
        path.includes('/modules/dashboard/') ||
        Boolean(document.querySelector('.app-sidebar, #sidebar'));

    if (isAuthentication) {
        body.classList.add('clinical-auth-page');
        if (path.endsWith('/register.php')) body.classList.add('clinical-auth-register');
    }
    if (isDashboard) body.classList.add('clinical-dashboard-page');

    const root = document.documentElement;
    const themeStorageKey = 'hmcmClinicalTheme';
    let storedTheme;
    try {
        storedTheme = localStorage.getItem(themeStorageKey);
        if (!storedTheme) {
            storedTheme = localStorage.getItem('swasthya-app-theme') === 'dark' ? 'dark' : 'normal';
        }
    } catch (error) {
        storedTheme = 'normal';
    }
    let theme = storedTheme === 'dark' ? 'dark' : 'normal';

    const existingThemeButton = document.querySelector('.theme-toggle');
    const themeButton = existingThemeButton || document.createElement('button');
    themeButton.type = 'button';
    themeButton.classList.add('theme-toggle', 'clinical-theme-toggle');

    const applyTheme = (nextTheme) => {
        theme = nextTheme === 'dark' ? 'dark' : 'normal';
        root.dataset.clinicalTheme = theme;
        root.dataset.appTheme = theme === 'dark' ? 'dark' : 'light';
        root.style.colorScheme = theme === 'dark' ? 'dark' : 'light';
        try {
            localStorage.setItem(themeStorageKey, theme);
            localStorage.setItem('swasthya-app-theme', theme === 'dark' ? 'dark' : 'light');
        } catch (error) {
            // Theme remains active for the current page when storage is unavailable.
        }
        const isDark = theme === 'dark';
        themeButton.setAttribute('aria-pressed', String(isDark));
        themeButton.setAttribute('aria-label', isDark ? 'Switch to normal theme' : 'Switch to dark theme');
        themeButton.innerHTML = `<span class="theme-icon"><i class="fa-solid fa-${isDark ? 'sun' : 'moon'}" aria-hidden="true"></i></span><span class="theme-label">${isDark ? 'Normal' : 'Dark'}</span>`;
    };

    applyTheme(theme);
    if (themeButton.dataset.themeBound !== 'true') themeButton.addEventListener('click', () => {
        const nextTheme = theme === 'dark' ? 'normal' : 'dark';
        if (document.startViewTransition) {
            document.startViewTransition(() => applyTheme(nextTheme));
        } else {
            applyTheme(nextTheme);
        }
    });
    themeButton.dataset.themeBound = 'true';

    const themeHost =
        document.querySelector('.app-header > div:last-child') ||
        document.querySelector('.top-header .header-actions') ||
        document.querySelector('.top-header .header-right') ||
        document.querySelector('.top-header') ||
        body;
    if (!existingThemeButton) themeHost.prepend(themeButton);

    if (isAuthentication) {
        if (!document.querySelector('.auth-home-link')) {
            const homeLink = document.createElement('a');
            homeLink.className = 'auth-home-link';
            homeLink.href = '../../index.php';
            homeLink.innerHTML = '<i class="fa-solid fa-arrow-left" aria-hidden="true"></i><span>Back to SwasthyaSetu</span>';
            body.prepend(homeLink);
        }

        const authLogo = document.querySelector('.auth-logo');
        if (authLogo) {
            authLogo.src = '../../assets/images/clinical/swasthya-setu-3d.png';
            authLogo.alt = 'SwasthyaSetu';
        }

        const authContainer = document.querySelector('.auth-container');
        if (authContainer && !document.querySelector('.auth-showcase')) {
            const showcase = document.createElement('section');
            showcase.className = 'auth-showcase';
            showcase.setAttribute('aria-label', 'SwasthyaSetu connected care platform');
            showcase.innerHTML = `
                <span class="auth-showcase-badge"><i class="fa-solid fa-heart-pulse" aria-hidden="true"></i> Welcome to SwasthyaSetu</span>
                <h2>Better community care starts here.</h2>
                <p>Securely access medical camps, patient records, diagnosis, prescriptions, and coordinated follow-up care.</p>
                <div class="auth-feature-grid">
                    <div class="auth-feature"><i class="fa-solid fa-stethoscope" aria-hidden="true"></i><strong>Clinical clarity</strong><small>Patient context at a glance</small></div>
                    <div class="auth-feature"><i class="fa-solid fa-file-prescription" aria-hidden="true"></i><strong>Safer prescribing</strong><small>Connected medicine records</small></div>
                    <div class="auth-feature"><i class="fa-solid fa-tent" aria-hidden="true"></i><strong>Camp continuity</strong><small>Community to follow-up</small></div>
                </div>`;
            authContainer.before(showcase);
        }
    }

    const currentDashboard = path.includes('/dashboard-citizen.php');
    if (isDashboard && !currentDashboard) {
        const standaloneMenu = document.querySelector('.app-sidebar .sidebar-menu');
        if (standaloneMenu) {
            const menuLinks = [...standaloneMenu.querySelectorAll('.menu-item')];
            const findByLabel = (label) =>
                menuLinks.find((link) => link.textContent.trim() === label);
            const patientLink = findByLabel('Patients');
            const prescriptionLink = findByLabel('Prescriptions');

            if (patientLink) {
                patientLink.href = '../clinical/diagnosis.php#patientListCard';
                patientLink.removeAttribute('onclick');
            }
            if (prescriptionLink) {
                prescriptionLink.href = '../clinical/prescription.php';
                prescriptionLink.removeAttribute('onclick');
                prescriptionLink.dataset.clinicalNav = 'true';
            }

            const clinicalEntries = [
                {
                    label: 'Diagnosis',
                    href: '../clinical/diagnosis.php',
                    icon: 'fa-stethoscope',
                },
                {
                    label: 'Generate Prescription',
                    href: '../clinical/generate-prescription.php',
                    icon: 'fa-print',
                },
            ];

            clinicalEntries.forEach((entry) => {
                if (findByLabel(entry.label)) return;
                standaloneMenu.insertAdjacentHTML(
                    'beforeend',
                    `<a href="${entry.href}" class="menu-item" data-clinical-nav>
                        <i class="fas ${entry.icon}" aria-hidden="true"></i><span>${entry.label}</span>
                    </a>`,
                );
            });
        }

        const sharedMenu = document.querySelector('#sidebar .sidebar-nav');
        if (sharedMenu && !sharedMenu.querySelector('[data-clinical-nav]')) {
            sharedMenu.insertAdjacentHTML(
                'beforeend',
                `<div class="nav-item" data-clinical-nav>
                    <a href="../clinical/diagnosis.php" class="nav-link">
                        <i class="fa-solid fa-stethoscope" aria-hidden="true"></i><span>Diagnosis</span>
                    </a>
                </div>
                <div class="nav-item" data-clinical-nav>
                    <a href="../clinical/prescription.php" class="nav-link">
                        <i class="fa-solid fa-file-prescription" aria-hidden="true"></i><span>Prescriptions</span>
                    </a>
                </div>`,
            );
        }
    }

    const revealTargets = [
        ...document.querySelectorAll(
            '.card, .page-header, .auth-feature, .stat-card, .table-responsive',
        ),
    ];

    if (
        !window.matchMedia('(prefers-reduced-motion: reduce)').matches &&
        'IntersectionObserver' in window
    ) {
        revealTargets.forEach((element, index) => {
            element.classList.add('clinical-reveal');
            element.style.setProperty('--clinical-delay', `${Math.min(index % 5, 4) * 55}ms`);
        });
        const observer = new IntersectionObserver(
            (entries) =>
                entries.forEach((entry) =>
                    entry.target.classList.toggle('is-visible', entry.isIntersecting),
                ),
            { threshold: 0.08, rootMargin: '4% 0px -5% 0px' },
        );
        revealTargets.forEach((element) => observer.observe(element));
    } else {
        revealTargets.forEach((element) => element.classList.add('is-visible'));
    }
})();
