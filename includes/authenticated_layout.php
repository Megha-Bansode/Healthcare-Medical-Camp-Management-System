<?php
declare(strict_types=1);

require_once __DIR__ . '/role_sidebar.php';

function auth_layout_escape(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function auth_layout_initials(string $name): string
{
    $parts = preg_split('/\s+/', trim($name)) ?: [];
    $initials = '';

    foreach (array_slice($parts, 0, 2) as $part) {
        $initials .= function_exists('mb_substr') ? mb_substr($part, 0, 1) : substr($part, 0, 1);
    }

    return strtoupper($initials ?: 'SS');
}

function auth_render_topbar(
    string $searchPlaceholder = 'Search records…',
    string $searchId = 'authenticatedPageSearch',
    string $searchValue = '',
    string $searchAction = ''
): void {
    $name = (string) ($_SESSION['full_name'] ?? $_SESSION['username'] ?? 'SwasthyaSetu User');
    $role = ucwords(str_replace('-', ' ', str_replace('_', '-', (string) ($_SESSION['role'] ?? 'user'))));
    // Determine logout path relative to any module depth
    $phpSelf   = (string) ($_SERVER['PHP_SELF'] ?? '');
    $depth     = max(0, substr_count($phpSelf, '/', 1) - 2);
    $logoutHref = str_repeat('../', $depth) . 'modules/authentication/logout.php';
    ?>
    <header class="topbar portal-topbar app-header authenticated-topbar" data-auth="true">
        <!-- 1. Sidebar Toggle -->
        <button
            class="mobile-nav-toggle topbar-ctrl"
            id="sidebarToggle"
            type="button"
            aria-label="Open navigation"
            aria-controls="sidebar portalNavigation"
            aria-expanded="false"
        >
            <i class="fa-solid fa-bars" aria-hidden="true"></i>
        </button>

        <!-- 2. Search Bar -->
        <form
            class="portal-global-search authenticated-global-search"
            <?= $searchAction !== '' ? 'action="' . auth_layout_escape($searchAction) . '" method="get"' : '' ?>
            role="search"
            onsubmit="<?= $searchAction === '' ? 'return false' : 'return true' ?>"
        >
            <button class="portal-search-submit" type="<?= $searchAction !== '' ? 'submit' : 'button' ?>" aria-label="Search">
                <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
            </button>
            <label class="visually-hidden" for="<?= auth_layout_escape($searchId) ?>">Search</label>
            <input
                id="<?= auth_layout_escape($searchId) ?>"
                class="form-control search"
                name="q"
                value="<?= auth_layout_escape($searchValue) ?>"
                placeholder="<?= auth_layout_escape($searchPlaceholder) ?>"
                autocomplete="off"
                inputmode="search"
                enterkeyhint="search"
            >
            <kbd aria-hidden="true">/</kbd>
        </form>

        <!-- 3+4. Language Selector + Dark Mode Toggle injected by JS (app-language.js / doctor-portal.js) -->

        <!-- 5. Right Controls -->
        <div class="profile authenticated-profile topbar-right">
            <!-- 5a. Notification Bell -->
            <button class="notification-button topbar-ctrl" type="button" aria-label="Notifications">
                <i class="fa-regular fa-bell" aria-hidden="true"></i>
                <span aria-hidden="true"></span>
            </button>
            <!-- 5b. Avatar + Name + Role -->
            <span class="avatar topbar-avatar"><?= auth_layout_escape(auth_layout_initials($name)) ?></span>
            <span class="profile-copy">
                <strong><?= auth_layout_escape($name) ?></strong>
                <small class="text-secondary"><?= auth_layout_escape($role) ?></small>
            </span>
            <!-- 5c. Logout -->
            <a class="authenticated-logout topbar-ctrl" href="<?= auth_layout_escape($logoutHref) ?>" aria-label="Logout">
                <i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i>
            </a>
        </div>
    </header>
    <?php
}

function auth_render_footer(): void
{
    ?>
    <footer class="app-footer authenticated-footer">
        <span>&copy; <?= date('Y') ?> SwasthyaSetu Healthcare &amp; Medical Camps</span>
        <span class="authenticated-footer-meta">Secure role-based workspace</span>
    </footer>
    <?php
}
