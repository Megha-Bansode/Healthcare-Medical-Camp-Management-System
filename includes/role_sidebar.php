<?php
declare(strict_types=1);

require_once __DIR__ . '/role_navigation.php';

function render_role_sidebar(string $active = 'dashboard', bool $portalMode = false): void
{
    $role = hmcm_normalized_session_role();
    $roleLabel = match ($role) {
        'super-admin' => 'Super Admin',
        'camp-admin' => 'Camp Admin',
        'health-worker' => 'Health Worker',
        'doctor' => 'Doctor',
        default => 'Citizen / Patient',
    };
    ?>
    <aside
        class="app-sidebar role-aware-sidebar sidebar portal-sidebar diagnosis-sidebar"
        id="<?= $portalMode ? 'portalNavigation' : 'sidebar' ?>"
        aria-label="<?= htmlspecialchars($roleLabel, ENT_QUOTES, 'UTF-8') ?> navigation"
    >
        <button class="mobile-nav-close" type="button" aria-label="Close navigation">
            <i class="fa-solid fa-xmark" aria-hidden="true"></i>
        </button>
        <a class="brand role-sidebar-brand" href="../dashboard/dashboard.php" aria-label="SwasthyaSetu dashboard">
            <span class="brand-logo-frame">
                <img src="../../assets/images/clinical/swasthya-setu-3d.png" alt="SwasthyaSetu logo">
            </span>
            <span class="brand-logo-copy">
                <strong class="brand-logo-text">SwasthyaSetu</strong>
                <small>Healthcare &amp; Medical Camps</small>
            </span>
        </a>
        <div class="role-sidebar-context">
            <span class="role-sidebar-context-icon"><i class="fa-solid fa-heart-pulse" aria-hidden="true"></i></span>
            <span><small>Signed in workspace</small><strong><?= htmlspecialchars($roleLabel, ENT_QUOTES, 'UTF-8') ?></strong></span>
        </div>
        <nav class="role-sidebar-nav" aria-label="<?= htmlspecialchars($roleLabel, ENT_QUOTES, 'UTF-8') ?> menu">
            <?php $currentGroup = null; ?>
            <?php foreach (hmcm_role_navigation($role) as $item): ?>
                <?php
                [$key, $href, $icon, $label] = $item;
                $group = $item[4] ?? 'default';
                if ($currentGroup !== null && $group !== $currentGroup):
                ?>
                    <div class="role-sidebar-divider" role="separator" aria-label="<?= htmlspecialchars(ucwords(str_replace('-', ' ', $group)), ENT_QUOTES, 'UTF-8') ?>"></div>
                <?php endif; ?>
                <a href="<?= htmlspecialchars($href, ENT_QUOTES, 'UTF-8') ?>" class="<?= $active === $key ? 'active' : '' ?>">
                    <i class="fa-solid <?= htmlspecialchars($icon, ENT_QUOTES, 'UTF-8') ?>" aria-hidden="true"></i>
                    <span><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></span>
                </a>
                <?php $currentGroup = $group; ?>
            <?php endforeach; ?>
            <div class="role-sidebar-divider"></div>
            <a href="../authentication/logout.php" class="role-sidebar-logout">
                <i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i>
                <span>Logout</span>
            </a>
        </nav>
    </aside>
    <script src="../../assets/js/role-sidebar.js?v=1.4"></script>
    <?php
}
