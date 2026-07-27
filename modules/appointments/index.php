<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/clinical/backend/auth.php';
require_once dirname(__DIR__) . '/clinical/backend/data.php';
require_once dirname(__DIR__) . '/patients/portal_components.php';

clinical_require_page_auth();

try {
    $doctor = hmcm_current_doctor();
    $allAppointments = hmcm_doctor_appointments((string) $doctor['id']);
    $query = trim((string) ($_GET['q'] ?? ''));
    $status = trim((string) ($_GET['status'] ?? ''));
    $campId = trim((string) ($_GET['camp'] ?? ''));
    $date = trim((string) ($_GET['date'] ?? ''));
    $normalizedQuery = strtolower($query);
    $appointments = array_values(array_filter($allAppointments, static function (array $appointment) use ($normalizedQuery, $status, $campId, $date): bool {
        $searchable = strtolower(implode(' ', [$appointment['patientName'], $appointment['patientId'], $appointment['reason'], $appointment['consultationType'], $appointment['campName']]));
        return ($normalizedQuery === '' || str_contains($searchable, $normalizedQuery))
            && ($status === '' || $appointment['status'] === $status)
            && ($campId === '' || $appointment['campId'] === $campId)
            && ($date === '' || substr((string) $appointment['scheduledAt'], 0, 10) === $date);
    }));
    $camps = hmcm_doctor_camps((string) $doctor['id']);
} catch (Throwable $error) {
    http_response_code(500);
    exit('Consultations could not be loaded: ' . portal_escape($error->getMessage()));
}

$scheduledCount = count(array_filter($allAppointments, static fn(array $item): bool => $item['status'] === 'Scheduled'));
$checkedInCount = count(array_filter($allAppointments, static fn(array $item): bool => $item['status'] === 'Checked in'));
$priorityCount = count(array_filter($allAppointments, static fn(array $item): bool => in_array($item['priority'], ['Urgent', 'Critical'], true)));
$activeKey = 'appointments';
$pageTitle = 'Scheduled Consultations';
$htmlClass = 'neo-ui clinical-motion-mode';
$bodyClass = 'portal-page appointments-page';
$extraStylesHtml = '
<link href="../../assets/css/clinical/diagnosis.css" rel="stylesheet">
<link href="../../assets/css/clinical/macos-neo.css" rel="stylesheet">';
include '../../includes/header.php';
?>
            <div class="page-heading portal-page-heading">
                <div><span class="portal-eyebrow"><i class="fa-solid fa-clock"></i> Consultation schedule</span><h1>Scheduled Consultations</h1><p class="breadcrumb"><?= portal_escape($doctor['name']) ?> · Patient queue and appointment context</p></div>
                <div class="portal-heading-actions"><a class="btn subtle-btn" href="../assigned-camps/index.php"><i class="fa-solid fa-tent"></i> Assigned camps</a><a class="btn btn-primary" href="../patients/index.php"><i class="fa-solid fa-book-medical"></i> Patient records</a></div>
            </div>

            <section class="portal-metrics" aria-label="Consultation summary">
                <article class="card portal-metric portal-reveal"><span class="portal-metric-icon is-blue"><i class="fa-solid fa-calendar-day"></i></span><span class="portal-metric-copy"><small>Scheduled</small><strong><?= $scheduledCount ?></strong><span>Upcoming consultations</span></span></article>
                <article class="card portal-metric portal-reveal"><span class="portal-metric-icon is-mint"><i class="fa-solid fa-user-check"></i></span><span class="portal-metric-copy"><small>Checked in</small><strong><?= $checkedInCount ?></strong><span>Ready for consultation</span></span></article>
                <article class="card portal-metric portal-reveal"><span class="portal-metric-icon is-coral"><i class="fa-solid fa-triangle-exclamation"></i></span><span class="portal-metric-copy"><small>Priority reviews</small><strong><?= $priorityCount ?></strong><span>Urgent or critical</span></span></article>
            </section>

            <section class="card section-card portal-filter-card portal-reveal">
                <form method="get"><div class="consultation-filter-grid">
                    <div><label class="form-label" for="appointmentSearch">Search consultation</label><input class="form-control" id="appointmentSearch" name="q" value="<?= portal_escape($query) ?>" placeholder="Patient, ID, camp or reason…"></div>
                    <div><label class="form-label" for="appointmentDate">Date</label><input class="form-control" id="appointmentDate" type="date" name="date" value="<?= portal_escape($date) ?>"></div>
                    <div><label class="form-label" for="appointmentStatus">Status</label><select class="form-select" id="appointmentStatus" name="status"><option value="">All statuses</option><?php foreach (['Scheduled', 'Checked in', 'Completed', 'Cancelled'] as $option): ?><option value="<?= $option ?>" <?= $status === $option ? 'selected' : '' ?>><?= $option ?></option><?php endforeach; ?></select></div>
                    <div><label class="form-label" for="appointmentCamp">Assigned camp</label><select class="form-select" id="appointmentCamp" name="camp"><option value="">All camps</option><?php foreach ($camps as $camp): ?><option value="<?= portal_escape($camp['id']) ?>" <?= $campId === $camp['id'] ? 'selected' : '' ?>><?= portal_escape($camp['name']) ?></option><?php endforeach; ?></select></div>
                    <button class="btn btn-primary" type="submit"><i class="fa-solid fa-filter"></i> Apply</button>
                </div></form>
            </section>

            <section class="card section-card portal-reveal">
                <div class="section-title"><div><h2>Consultation queue</h2><span class="section-note"><?= count($appointments) ?> matching consultation<?= count($appointments) === 1 ? '' : 's' ?></span></div><?php if ($query !== '' || $status !== '' || $campId !== '' || $date !== ''): ?><a class="link" href="index.php">Clear filters</a><?php endif; ?></div>
                <?php if ($appointments === []): ?>
                    <div class="portal-empty-state"><span><i class="fa-solid fa-calendar-xmark"></i></span><h3>No consultations found</h3><p>Adjust or clear the filters to review the full schedule.</p></div>
                <?php else: ?>
                    <div class="consultation-list">
                    <?php foreach ($appointments as $appointment): $scheduled = new DateTimeImmutable((string) $appointment['scheduledAt']); $priorityClass = strtolower((string) $appointment['priority']); ?>
                        <article class="consultation-card portal-reveal">
                            <time datetime="<?= portal_escape($appointment['scheduledAt']) ?>"><strong><?= portal_escape($scheduled->format('H:i')) ?></strong><small><?= portal_escape($scheduled->format('d M')) ?></small></time>
                            <span class="portal-person-avatar"><?= portal_escape(portal_initials((string) $appointment['patientName'])) ?></span>
                            <div class="consultation-copy">
                                <div class="consultation-heading"><div><h3><?= portal_escape($appointment['patientName']) ?></h3><p><?= portal_escape($appointment['patientId']) ?> · <?= (int) $appointment['patientAge'] ?> years · <?= portal_escape($appointment['gender']) ?></p></div><div class="consultation-badges"><span class="portal-status is-<?= portal_escape($priorityClass) ?>"><?= portal_escape($appointment['priority']) ?></span><span class="portal-status is-healthy"><?= portal_escape($appointment['status']) ?></span></div></div>
                                <strong><?= portal_escape($appointment['consultationType']) ?></strong>
                                <p><?= portal_escape($appointment['reason'] ?: 'No consultation reason recorded.') ?></p>
                                <span class="consultation-location"><i class="fa-solid fa-tent"></i> <?= portal_escape($appointment['campName'] ?: 'Walk-in / OPD') ?><?php if ($appointment['campLocation']): ?> · <?= portal_escape($appointment['campLocation']) ?><?php endif; ?></span>
                            </div>
                            <div class="consultation-actions"><a class="btn subtle-btn" href="../patients/index.php?patient=<?= urlencode((string) $appointment['patientId']) ?>"><i class="fa-solid fa-book-medical"></i> History</a><a class="btn btn-primary" href="../clinical/diagnosis.php?patient=<?= urlencode((string) $appointment['patientId']) ?>"><i class="fa-solid fa-stethoscope"></i> Consult</a></div>
                        </article>
                    <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>
<?php
portal_render_scripts();
include '../../includes/footer.php';
?>
