<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/clinical/backend/auth.php';
require_once dirname(__DIR__) . '/clinical/backend/data.php';
require_once dirname(__DIR__) . '/patients/portal_components.php';

check_auth(['doctor']);

try {
    $doctor = hmcm_current_doctor();
    $allCamps = hmcm_doctor_camps((string) $doctor['id']);
    $query = trim((string) ($_GET['q'] ?? ''));
    $status = trim((string) ($_GET['status'] ?? ''));
    $period = trim((string) ($_GET['period'] ?? ''));
    $today = new DateTimeImmutable('today');
    $normalizedQuery = function_exists('mb_strtolower') ? mb_strtolower($query) : strtolower($query);

    $camps = array_values(array_filter($allCamps, static function (array $camp) use ($normalizedQuery, $status, $period, $today): bool {
        $searchable = strtolower(implode(' ', [$camp['name'], $camp['location'], $camp['dutyRole'], $camp['id']]));
        $campDate = new DateTimeImmutable((string) $camp['campDate']);
        $periodMatches = match ($period) {
            'upcoming' => $campDate >= $today,
            'past' => $campDate < $today,
            default => true,
        };
        return ($normalizedQuery === '' || str_contains($searchable, $normalizedQuery))
            && ($status === '' || $camp['status'] === $status)
            && $periodMatches;
    }));
} catch (Throwable $error) {
    http_response_code(500);
    exit('Assigned camps could not be loaded: ' . portal_escape($error->getMessage()));
}

$statuses = array_values(array_unique(array_map(static fn(array $camp): string => (string) $camp['status'], $allCamps)));
$upcomingCount = count(array_filter($allCamps, static fn(array $camp): bool => $camp['campDate'] >= $today->format('Y-m-d')));
$patientCount = array_sum(array_map(static fn(array $camp): int => (int) $camp['registeredPatients'], $allCamps));

$activeKey = 'camps';
$pageTitle = 'Assigned Camps';
$htmlClass = 'neo-ui clinical-motion-mode';
$bodyClass = 'portal-page assigned-camps-page';
$extraStylesHtml = '
<link href="../../assets/css/clinical/diagnosis.css" rel="stylesheet">
<link href="../../assets/css/clinical/macos-neo.css" rel="stylesheet">';
include '../../includes/header.php';
?>
            <div class="page-heading portal-page-heading">
                <div>
                    <span class="portal-eyebrow"><i class="fa-solid fa-tent"></i> Field care assignments</span>
                    <h1>Assigned Camps</h1>
                    <p class="breadcrumb"><?= portal_escape($doctor['name']) ?> · <?= portal_escape($doctor['speciality']) ?></p>
                </div>
                <div class="portal-heading-actions">
                    <a class="btn subtle-btn" href="../appointments/index.php"><i class="fa-solid fa-clock"></i> View consultations</a>
                    <a class="btn btn-primary" href="../patients/index.php"><i class="fa-solid fa-users"></i> Patient records</a>
                </div>
            </div>

            <section class="portal-hero portal-reveal" aria-labelledby="assignedCampHero">
                <div class="portal-hero-copy">
                    <span class="portal-hero-kicker"><i class="fa-solid fa-location-dot"></i> Your camp network</span>
                    <h2 id="assignedCampHero">Every assigned location, ready at a glance.</h2>
                    <p>Review your duty schedule, patient capacity, registered patients, and camp instructions before you arrive.</p>
                    <div class="portal-hero-actions">
                        <a class="portal-hero-link" href="#assignedCampDirectory">Review assignments <i class="fa-solid fa-arrow-down"></i></a>
                        <span><i class="fa-solid fa-shield-heart"></i> Doctor-scoped records</span>
                    </div>
                </div>
                <div class="portal-hero-visual" aria-hidden="true">
                    <span class="portal-heart-orbit"><i class="fa-solid fa-house-medical-flag"></i></span>
                    <img src="../../assets/images/clinical/community-care-scene.png" alt="">
                </div>
            </section>

            <section class="portal-metrics" aria-label="Assignment summary">
                <article class="card portal-metric portal-reveal"><span class="portal-metric-icon is-blue"><i class="fa-solid fa-tent"></i></span><span class="portal-metric-copy"><small>Total assignments</small><strong><?= count($allCamps) ?></strong><span>Allocated to your profile</span></span></article>
                <article class="card portal-metric portal-reveal"><span class="portal-metric-icon is-mint"><i class="fa-solid fa-calendar-check"></i></span><span class="portal-metric-copy"><small>Upcoming camps</small><strong><?= $upcomingCount ?></strong><span>Scheduled from today</span></span></article>
                <article class="card portal-metric portal-reveal"><span class="portal-metric-icon is-amber"><i class="fa-solid fa-user-group"></i></span><span class="portal-metric-copy"><small>Registered patients</small><strong><?= $patientCount ?></strong><span>Across assigned camps</span></span></article>
            </section>

            <section class="card section-card portal-filter-card portal-reveal">
                <form method="get">
                    <div class="portal-filter-grid camp-filter-grid">
                        <div class="portal-filter-search"><label class="form-label" for="campSearch">Search assignments</label><input class="form-control" id="campSearch" name="q" value="<?= portal_escape($query) ?>" placeholder="Search by camp, location, role or ID…"></div>
                        <div><label class="form-label" for="campStatus">Status</label><select class="form-select" id="campStatus" name="status"><option value="">All statuses</option><?php foreach ($statuses as $option): ?><option value="<?= portal_escape($option) ?>" <?= $status === $option ? 'selected' : '' ?>><?= portal_escape($option) ?></option><?php endforeach; ?></select></div>
                        <div><label class="form-label" for="campPeriod">Camp period</label><select class="form-select" id="campPeriod" name="period"><option value="">All dates</option><option value="upcoming" <?= $period === 'upcoming' ? 'selected' : '' ?>>Upcoming</option><option value="past" <?= $period === 'past' ? 'selected' : '' ?>>Past</option></select></div>
                        <button class="btn btn-primary" type="submit"><i class="fa-solid fa-filter"></i> Apply filters</button>
                    </div>
                </form>
            </section>

            <section class="card section-card portal-reveal" id="assignedCampDirectory">
                <div class="section-title"><div><h2>Your camp assignments</h2><span class="section-note"><?= count($camps) ?> matching assignment<?= count($camps) === 1 ? '' : 's' ?></span></div><?php if ($query !== '' || $status !== '' || $period !== ''): ?><a class="link" href="index.php">Clear filters</a><?php endif; ?></div>
                <?php if ($camps === []): ?>
                    <div class="portal-empty-state"><span><i class="fa-solid fa-tent-arrow-left-right"></i></span><h3>No assignments found</h3><p>Try clearing the filters to see all camps assigned to your doctor profile.</p></div>
                <?php else: ?>
                    <div class="assigned-camp-grid">
                    <?php foreach ($camps as $camp): $date = new DateTimeImmutable((string) $camp['campDate']); ?>
                        <article class="assigned-camp-card portal-reveal">
                            <div class="assigned-camp-date"><small><?= portal_escape(strtoupper($date->format('M'))) ?></small><strong><?= portal_escape($date->format('d')) ?></strong><span><?= portal_escape($date->format('Y')) ?></span></div>
                            <div class="assigned-camp-copy">
                                <div class="assigned-camp-heading"><div><span class="portal-eyebrow"><?= portal_escape($camp['id']) ?></span><h3><?= portal_escape($camp['name']) ?></h3></div><span class="portal-status is-healthy"><?= portal_escape($camp['status']) ?></span></div>
                                <p><i class="fa-solid fa-location-dot"></i> <?= portal_escape($camp['location']) ?></p>
                                <div class="assigned-camp-facts">
                                    <span><small>Duty role</small><strong><?= portal_escape($camp['dutyRole']) ?></strong></span>
                                    <span><small>Shift</small><strong><?= portal_escape(substr((string) $camp['shiftStart'], 0, 5)) ?>–<?= portal_escape(substr((string) $camp['shiftEnd'], 0, 5)) ?></strong></span>
                                    <span><small>Registered</small><strong><?= (int) $camp['registeredPatients'] ?> / <?= (int) $camp['patientCapacity'] ?></strong></span>
                                </div>
                                <div class="assigned-camp-note"><i class="fa-solid fa-circle-info"></i><span><?= portal_escape($camp['notes'] ?: 'No special instructions recorded.') ?></span></div>
                                <div class="assigned-camp-actions">
                                    <a class="btn subtle-btn" href="../patients/index.php?camp=<?= urlencode((string) $camp['id']) ?>"><i class="fa-solid fa-users"></i> Camp patients</a>
                                    <a class="btn btn-primary" href="../appointments/index.php?camp=<?= urlencode((string) $camp['id']) ?>"><i class="fa-solid fa-clock"></i> Consultations</a>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>
<?php
portal_render_scripts();
include '../../includes/footer.php';
?>
