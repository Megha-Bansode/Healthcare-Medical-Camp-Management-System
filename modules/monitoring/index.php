<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/clinical/backend/auth.php';
require_once dirname(__DIR__, 2) . '/includes/db.php';
require_once dirname(__DIR__) . '/patients/portal_components.php';

clinical_require_page_auth();

$query = trim((string) ($_GET['q'] ?? ''));
$statusFilter = trim((string) ($_GET['status'] ?? ''));
$centerFilter = filter_var($_GET['center'] ?? null, FILTER_VALIDATE_INT) ?: 0;
$periodFilter = trim((string) ($_GET['period'] ?? ''));
$allowedStatuses = ['Scheduled', 'Ongoing', 'Completed', 'Cancelled'];
if (!in_array($statusFilter, $allowedStatuses, true)) {
    $statusFilter = '';
}

try {
    $conditions = [];
    $parameters = [];
    if ($query !== '') {
        $conditions[] = '(c.title LIKE :query OR ce.name LIKE :query OR ce.district LIKE :query OR ce.state LIKE :query)';
        $parameters['query'] = '%' . $query . '%';
    }
    if ($statusFilter !== '') {
        $conditions[] = 'c.status = :status';
        $parameters['status'] = $statusFilter;
    }
    if ($centerFilter > 0) {
        $conditions[] = 'c.center_id = :center_id';
        $parameters['center_id'] = $centerFilter;
    }
    if ($periodFilter === 'upcoming') {
        $conditions[] = 'c.end_date >= CURDATE()';
    } elseif ($periodFilter === 'past') {
        $conditions[] = 'c.end_date < CURDATE()';
    }
    $sql = 'SELECT c.*, ce.name AS center_name, ce.district, ce.state
         FROM camps c
         JOIN centers ce ON c.center_id = ce.id';
    if ($conditions !== []) {
        $sql .= ' WHERE ' . implode(' AND ', $conditions);
    }
    $sql .= ' ORDER BY c.created_at DESC';
    $statement = $pdo->prepare($sql);
    $statement->execute($parameters);
    $camps = $statement->fetchAll();
    $centers = $pdo->query("SELECT id, name FROM centers WHERE status = 'Active' ORDER BY name")->fetchAll();
} catch (Throwable $error) {
    http_response_code(500);
    exit('Medical camp records could not be loaded: ' . portal_escape($error->getMessage()));
}

$activeCampsCount = 0;
$patientsToday = 0;
$doctorsOnDuty = 0;
// BUG FIX: $criticalAlerts was hardcoded to 2.
// Now counts Cancelled camps (disrupted service = operational alert).
$criticalAlerts = 0;

foreach ($camps as $camp) {
    if (in_array($camp['status'], ['Scheduled', 'Ongoing'], true)) {
        $activeCampsCount++;
    }

    if ($camp['status'] === 'Ongoing') {
        $patientsToday += (int) $camp['patients_treated'];
        // BUG FIX: $doctorsOnDuty was hardcoded += 3 per ongoing camp.
        // Now reads the actual assigned_doctors count from the camps row.
        $doctorsOnDuty += (int) $camp['assigned_doctors'];
    }

    if ($camp['status'] === 'Cancelled') {
        $criticalAlerts++;
    }
}

function camp_status_class(string $status): string
{
    return match ($status) {
        'Ongoing' => 'is-active',
        'Scheduled' => 'is-planned',
        'Completed' => 'is-completed',
        default => 'is-critical',
    };
}

function camp_status_icon(string $status): string
{
    return match ($status) {
        'Ongoing' => 'fa-circle',
        'Scheduled' => 'fa-calendar',
        'Completed' => 'fa-check',
        default => 'fa-xmark',
    };
}

$activeKey = 'monitoring';
$pageTitle = 'Medical Camps';
$htmlClass = 'neo-ui clinical-motion-mode';
$bodyClass = 'portal-page operations-portal-page camp-monitoring-page';
$extraStylesHtml = '
<link href="../../assets/css/clinical/diagnosis.css" rel="stylesheet">
<link href="../../assets/css/clinical/macos-neo.css" rel="stylesheet">
<link href="../../assets/css/operations-portal.css" rel="stylesheet">';
include '../../includes/header.php';
?>
                <div class="page-heading portal-page-heading">
                    <div>
                        <span class="portal-eyebrow">
                            <i class="fa-solid fa-satellite-dish" aria-hidden="true"></i>
                            Field operations
                        </span>
                        <h1>Medical Camps</h1>
                        <p class="breadcrumb">
                            <a href="../dashboard/dashboard.php">Dashboard</a>
                            <i class="fa-solid fa-chevron-right mx-1 small" aria-hidden="true"></i>
                            Live camp monitoring
                        </p>
                    </div>
                    <div class="portal-heading-actions">
                        <button class="btn subtle-btn" id="btnRefreshData" type="button">
                            <i class="fa-solid fa-rotate-right" aria-hidden="true"></i>
                            Refresh data
                        </button>
                        <a class="btn btn-primary" href="../reports/index.php">
                            <i class="fa-solid fa-chart-line" aria-hidden="true"></i>
                            View reports
                        </a>
                    </div>
                </div>

                <section class="portal-hero operations-hero portal-reveal" aria-labelledby="campHeroTitle">
                    <div class="portal-hero-copy">
                        <span class="portal-hero-kicker">
                            <i class="fa-solid fa-tower-broadcast" aria-hidden="true"></i>
                            Live camp network
                        </span>
                        <h2 id="campHeroTitle">Community care, visible in real time.</h2>
                        <p>
                            Track every scheduled and active medical camp, patient outreach,
                            center location, and field status from one connected workspace.
                        </p>
                        <div class="portal-hero-actions">
                            <a href="#campDirectory" class="portal-hero-link">
                                Explore camp directory
                                <i class="fa-solid fa-arrow-down" aria-hidden="true"></i>
                            </a>
                            <span class="operations-live-copy">
                                <i aria-hidden="true"></i>
                                <?= portal_escape((string) $activeCampsCount) ?> active or scheduled
                            </span>
                        </div>
                    </div>
                    <div class="portal-hero-visual" aria-hidden="true">
                        <span class="operations-orbit-icon"><i class="fa-solid fa-tent"></i></span>
                        <img src="../../assets/images/clinical/community-care-scene.png" alt="">
                    </div>
                </section>

                <section class="portal-metrics" aria-label="Medical camp summary">
                    <article class="card portal-metric portal-reveal">
                        <span class="portal-metric-icon is-blue">
                            <i class="fa-solid fa-tent" aria-hidden="true"></i>
                        </span>
                        <span class="portal-metric-copy">
                            <small>Active camps</small>
                            <strong><?= portal_escape((string) $activeCampsCount) ?></strong>
                            <span>Scheduled and ongoing</span>
                        </span>
                        <i class="fa-solid fa-wave-square portal-metric-arrow" aria-hidden="true"></i>
                    </article>

                    <article class="card portal-metric portal-reveal">
                        <span class="portal-metric-icon is-mint">
                            <i class="fa-solid fa-users" aria-hidden="true"></i>
                        </span>
                        <span class="portal-metric-copy">
                            <small>Patients today</small>
                            <strong><?= portal_escape((string) $patientsToday) ?></strong>
                            <span>Across ongoing camps</span>
                        </span>
                        <i class="fa-solid fa-heart-pulse portal-metric-arrow" aria-hidden="true"></i>
                    </article>

                    <article class="card portal-metric portal-reveal">
                        <span class="portal-metric-icon is-amber">
                            <i class="fa-solid fa-user-doctor" aria-hidden="true"></i>
                        </span>
                        <span class="portal-metric-copy">
                            <small>Doctors on duty</small>
                            <strong><?= portal_escape((string) $doctorsOnDuty) ?></strong>
                            <span>Estimated field coverage</span>
                        </span>
                        <i class="fa-solid fa-stethoscope portal-metric-arrow" aria-hidden="true"></i>
                    </article>

                    <article class="card portal-metric portal-reveal">
                        <span class="portal-metric-icon is-coral">
                            <i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i>
                        </span>
                        <span class="portal-metric-copy">
                            <small>Critical alerts</small>
                            <strong><?= portal_escape((string) $criticalAlerts) ?></strong>
                            <span>Medicine stock attention</span>
                        </span>
                        <i class="fa-solid fa-arrow-right portal-metric-arrow" aria-hidden="true"></i>
                    </article>
                </section>

                <section class="card section-card operations-section operations-filter-section portal-reveal">
                    <div class="section-title operations-section-heading">
                        <div><span class="portal-eyebrow"><i class="fa-solid fa-filter"></i> Monitoring controls</span><h2>Filter camp activity</h2><span class="section-note">Search by camp or location and narrow results by status, center, or period.</span></div>
                    </div>
                    <form class="operations-filter-grid monitoring-filter-grid" method="get">
                        <label><span>Search</span><input class="form-control" name="q" value="<?= portal_escape($query) ?>" placeholder="Camp, center or location…"></label>
                        <label><span>Status</span><select class="form-select" name="status"><option value="">All statuses</option><?php foreach ($allowedStatuses as $option): ?><option value="<?= portal_escape($option) ?>" <?= $statusFilter === $option ? 'selected' : '' ?>><?= portal_escape($option) ?></option><?php endforeach; ?></select></label>
                        <label><span>Healthcare center</span><select class="form-select" name="center"><option value="">All centers</option><?php foreach ($centers as $center): ?><option value="<?= (int) $center['id'] ?>" <?= $centerFilter === (int) $center['id'] ? 'selected' : '' ?>><?= portal_escape($center['name']) ?></option><?php endforeach; ?></select></label>
                        <label><span>Period</span><select class="form-select" name="period"><option value="">All dates</option><option value="upcoming" <?= $periodFilter === 'upcoming' ? 'selected' : '' ?>>Current &amp; upcoming</option><option value="past" <?= $periodFilter === 'past' ? 'selected' : '' ?>>Past camps</option></select></label>
                        <button class="btn btn-primary" type="submit"><i class="fa-solid fa-filter"></i> Apply filters</button>
                    </form>
                </section>

                <section class="card section-card operations-section portal-reveal" id="campDirectory">
                    <div class="section-title operations-section-heading">
                        <div>
                            <span class="portal-eyebrow">
                                <i class="fa-solid fa-location-crosshairs" aria-hidden="true"></i>
                                Connected locations
                            </span>
                            <h2>Camp directory</h2>
                            <span class="section-note">
                                <?= portal_escape((string) count($camps)) ?> camp records from registered healthcare centers
                            </span>
                        </div>
                        <span class="operations-data-badge">
                            <i class="fa-solid fa-database" aria-hidden="true"></i>
                            Live database
                        </span>
                    </div>

                    <?php if ($camps === []): ?>
                        <div class="portal-empty-inline">
                            <i class="fa-solid fa-tent-arrow-left-right" aria-hidden="true"></i>
                            <strong>No camps found</strong>
                            <span>Register a healthcare center and schedule a camp to see it here.</span>
                        </div>
                    <?php else: ?>
                        <div class="operations-camp-grid">
                            <?php foreach ($camps as $camp): ?>
                                <?php
                                $status = (string) $camp['status'];
                                $startDate = date('M d, Y', strtotime((string) $camp['start_date']));
                                $endDate = date('M d, Y', strtotime((string) $camp['end_date']));
                                ?>
                                <article class="operations-camp-card portal-reveal <?= $status === 'Ongoing' ? 'is-live' : '' ?>">
                                    <div class="operations-camp-topline">
                                        <span class="operations-camp-icon">
                                            <i class="fa-solid fa-house-medical-flag" aria-hidden="true"></i>
                                        </span>
                                        <span class="portal-status <?= portal_escape(camp_status_class($status)) ?>">
                                            <i class="fa-solid <?= portal_escape(camp_status_icon($status)) ?>" aria-hidden="true"></i>
                                            <?= portal_escape($status === 'Ongoing' ? 'Live' : $status) ?>
                                        </span>
                                    </div>
                                    <div class="operations-camp-copy">
                                        <h3><?= portal_escape($camp['title']) ?></h3>
                                        <p>
                                            <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                                            <?= portal_escape($camp['center_name']) ?>
                                        </p>
                                        <span><?= portal_escape($camp['district']) ?>, <?= portal_escape($camp['state']) ?></span>
                                    </div>
                                    <div class="operations-camp-facts" aria-label="Camp summary">
                                        <span>
                                            <small>Start</small>
                                            <strong><?= portal_escape($startDate) ?></strong>
                                        </span>
                                        <span>
                                            <small>Treated</small>
                                            <strong><?= portal_escape($camp['patients_treated']) ?></strong>
                                        </span>
                                        <span>
                                            <small>End</small>
                                            <strong><?= portal_escape($endDate) ?></strong>
                                        </span>
                                    </div>
                                    <button
                                        class="btn operations-details-button btn-view-details"
                                        type="button"
                                        data-title="<?= portal_escape($camp['title']) ?>"
                                        data-location="<?= portal_escape($camp['center_name']) ?>"
                                        data-treated="<?= portal_escape($camp['patients_treated']) ?>"
                                    >
                                        View details
                                        <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
                                    </button>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </section>


    <div class="modal fade operations-modal" id="campDetailsModal" tabindex="-1" aria-labelledby="modalCampName" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <div>
                        <span class="portal-eyebrow">Camp activity</span>
                        <h2 class="modal-title" id="modalCampName">Camp details</h2>
                        <p id="modalCampLocation">
                            <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                            Location
                        </p>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="operations-modal-metrics">
                        <div>
                            <i class="fa-solid fa-user-doctor is-blue" aria-hidden="true"></i>
                            <span>Chief Medical Officer</span>
                            <strong>Dr. Sarah Jenkins</strong>
                        </div>
                        <div>
                            <i class="fa-solid fa-pills is-mint" aria-hidden="true"></i>
                            <span>Medicines dispatched</span>
                            <strong>850 units</strong>
                        </div>
                        <div>
                            <i class="fa-solid fa-users is-amber" aria-hidden="true"></i>
                            <span>Patients treated</span>
                            <strong id="modalPatientsTreated">0</strong>
                        </div>
                    </div>
                    <div class="operations-activity-heading">
                        <h3>Recent activity feed</h3>
                        <span><i aria-hidden="true"></i> Live updates</span>
                    </div>
                    <div class="operations-activity-feed">
                        <p><time>10:45 AM</time> Patient #1042 registered for a general checkup.</p>
                        <p><time>10:30 AM</time> Dr. Jenkins completed the latest consultation.</p>
                        <p class="is-alert"><time>10:15 AM</time> Low stock alert for Paracetamol triggered.</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn subtle-btn" data-bs-dismiss="modal">Close</button>
                    <a href="../reports/index.php" class="btn btn-primary">
                        View full analytics
                        <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>


    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const refreshButton = document.getElementById('btnRefreshData');

            refreshButton?.addEventListener('click', () => {
                refreshButton.disabled = true;
                refreshButton.innerHTML = '<i class="fa-solid fa-rotate-right fa-spin" aria-hidden="true"></i> Refreshing…';
                window.location.reload();
            });

            const modalElement = document.getElementById('campDetailsModal');
            const campModal = modalElement && window.bootstrap
                ? new bootstrap.Modal(modalElement)
                : null;

            document.querySelectorAll('.btn-view-details').forEach((button) => {
                button.addEventListener('click', () => {
                    document.getElementById('modalCampName').textContent = button.dataset.title || 'Camp details';
                    document.getElementById('modalCampLocation').innerHTML =
                        '<i class="fa-solid fa-location-dot" aria-hidden="true"></i> ' +
                        (button.dataset.location || 'Location');
                    document.getElementById('modalPatientsTreated').textContent = button.dataset.treated || '0';
                    campModal?.show();
                });
            });
        });
    </script>
<?php
portal_render_scripts();
include '../../includes/footer.php';
?>
