<?php
declare(strict_types=1);

require_once __DIR__ . '/authenticated_layout.php';

function resource_escape(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function resource_page_head(string $title): void
{
    global $pageTitle, $extraStylesHtml;
    $pageTitle = $title;
    $extraStylesHtml = '
    <style>
    .resource-card{border:0;border-radius:20px;box-shadow:0 15px 38px rgba(15,23,42,.07)}
    .resource-metric{border:0;border-radius:18px;transition:transform .35s cubic-bezier(.16,1,.3,1),box-shadow .35s ease}
    .resource-metric:hover{transform:translateY(-5px);box-shadow:0 16px 36px rgba(15,23,42,.1)!important}
    .resource-card tbody tr{transition:background .25s ease}.resource-card tbody tr:hover{background:#f5fbfe}
    .resource-action{display:inline-grid;width:36px;height:36px;place-items:center;border:1px solid #dceaf0;border-radius:11px;background:#fff;transition:.25s}
    .resource-action:hover{color:#087eaa;border-color:#8dd9f0;transform:translateY(-2px)}
    .resource-page-heading{animation:resourceRise .5s ease both}.resource-card,.resource-metric{animation:resourceRise .55s ease both}
    @keyframes resourceRise{from{opacity:0;transform:translateY(14px)}to{opacity:1;transform:none}}
    @media(max-width:767px){.resource-page-heading{align-items:flex-start!important;flex-direction:column;gap:14px}}
    </style>';
}

function resource_page_start(string $active, string $title, string $description, string $actionHtml = ''): void
{
    global $activeKey, $topbarSearchPlaceholder, $topbarSearchId;
    $activeKey = $active;
    $topbarSearchPlaceholder = 'Search this page…';
    $topbarSearchId = 'resourcePageSearch';
    include __DIR__ . '/header.php';
    ?>
    <div class="d-flex align-items-center justify-content-between mb-4 resource-page-heading">
        <div>
            <h1 class="h3 fw-bold mb-1"><?= resource_escape($title) ?></h1>
            <p class="text-muted mb-0"><?= resource_escape($description) ?></p>
        </div>
        <?= $actionHtml ?>
    </div>
    <?php
}

function resource_page_end(): void
{
    include __DIR__ . '/footer.php';
}
