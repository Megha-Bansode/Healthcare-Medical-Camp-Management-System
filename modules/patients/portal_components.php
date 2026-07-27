<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/includes/authenticated_layout.php';

function portal_escape(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function portal_initials(string $name): string
{
    $parts = preg_split('/\s+/', trim($name)) ?: [];
    $initials = '';

    foreach (array_slice($parts, 0, 2) as $part) {
        $initials .= function_exists('mb_substr') ? mb_substr($part, 0, 1) : substr($part, 0, 1);
    }

    return strtoupper($initials ?: 'SS');
}

// Layout helper functions used by view.php template injection.
function portal_render_sidebar(string $active): void
{
    render_role_sidebar($active, true);
}

function portal_render_topbar(string $searchValue = ''): void
{
    auth_render_topbar(
        'Search patient by name, ID, mobile or diagnosis…',
        'portalGlobalSearch',
        $searchValue,
        '../patients/index.php'
    );
}

function portal_render_footer(): void
{
    auth_render_footer();
}

function portal_render_scripts(): void
{
    ?>
    <script>
        window.HMCMS_SCRIPT_BASE = '../../assets/js/clinical/';
        window.HMCMS_IMAGE_BASE = '../../assets/images/clinical/';
    </script>
    <script src="../../assets/js/clinical/app-language.js"></script>
    <script src="../../assets/js/doctor-portal.js?v=20260724-3"></script>
    <?php
    // Signal to footer.php that these scripts are already loaded on this page.
    // footer.php must check this flag to avoid double-loading.
    if (!defined('HMCMS_PORTAL_SCRIPTS_LOADED')) {
        define('HMCMS_PORTAL_SCRIPTS_LOADED', true);
    }
}
