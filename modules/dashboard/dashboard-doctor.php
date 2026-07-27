<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__, 2) . '/includes/session.php';
require_once dirname(__DIR__) . '/clinical/backend/data.php';
require_once dirname(__DIR__) . '/patients/portal_components.php';

check_auth(['doctor']);

try {
    $doctor = hmcm_current_doctor();
    $patients = hmcm_doctor_patients((string) $doctor['id']);
    $medicines = hmcm_medicines();
    $camps = hmcm_doctor_camps((string) $doctor['id']);
    $appointments = hmcm_doctor_appointments((string) $doctor['id']);
    $database = hmcm_database();

    usort($patients, static function (array $left, array $right): int {
        return strcmp((string) ($right['visitDate'] ?? ''), (string) ($left['visitDate'] ?? ''));
    });

    $totalPatients = count($patients);
    $criticalPatients = count(array_filter(
        $patients,
        static fn(array $patient): bool => $patient['status'] === 'Critical'
    ));
    $followUpPatients = count(array_filter(
        $patients,
        static fn(array $patient): bool => $patient['status'] === 'Follow-up'
    ));
    $lowStockMedicines = array_values(array_filter(
        $medicines,
        static fn(array $medicine): bool => $medicine['stockStatus'] === 'Low stock'
    ));
    $stmtPresc = $database->prepare('SELECT COUNT(*) FROM clinical_prescriptions WHERE doctor_id = :doctor_id');
    $stmtPresc->execute(['doctor_id' => $doctor['id']]);
    $totalPrescriptions = (int) $stmtPresc->fetchColumn();
    $recentPatients = array_slice($patients, 0, 6);
    $upcomingCamps = array_slice($camps, 0, 3);
    $activeAppointments = array_values(array_filter(
        $appointments,
        static fn(array $appointment): bool => in_array($appointment['status'], ['Scheduled', 'Checked in'], true)
    ));
    $upcomingAppointments = array_slice($activeAppointments, 0, 4);
} catch (Throwable $error) {
    http_response_code(500);
    exit('Doctor dashboard data could not be loaded: ' . portal_escape($error->getMessage()));
}

$activeKey = 'dashboard';
$pageTitle = 'Doctor Dashboard';
$htmlClass = 'neo-ui clinical-motion-mode';
$bodyClass = 'portal-page doctor-dashboard-page';
$extraStylesHtml = '
<link href="../../assets/css/clinical/diagnosis.css" rel="stylesheet">
<link href="../../assets/css/clinical/macos-neo.css" rel="stylesheet">
<style>
/*
 * Doctor Dashboard — Header Normalisation
 * Forces the doctor topbar to be pixel-identical to the Super Admin header.
 * Overrides macos-neo.css (.neo-ui) rules that give the topbar a floating
 * pill/card appearance. Only the header is affected; all other neo-ui
 * animations, cards, and content styles are preserved.
 * Specificity: html.neo-ui body .authenticated-topbar > style.css !important
 */

/* ── 1. Erase the macOS floating pill shape ─────────────────────────────── */
html.neo-ui .topbar.authenticated-topbar,
html.neo-ui.app-ready .topbar.authenticated-topbar {
    position: sticky !important;
    top: 0 !important;
    left: 0 !important;
    right: 0 !important;
    width: 100% !important;
    min-height: 72px !important;
    margin: 0 !important;
    padding: 0 clamp(14px, 2vw, 32px) !important;
    border-radius: 0 !important;
    border-left: none !important;
    border-right: none !important;
    border-top: 3px solid #0ea5c9 !important;
    border-bottom: 1px solid rgba(184, 215, 228, 0.72) !important;
    background: rgba(247, 253, 255, 0.92) !important;
    box-shadow: 0 8px 24px rgba(31, 80, 104, 0.06) !important;
    backdrop-filter: blur(20px) saturate(150%) !important;
    -webkit-backdrop-filter: blur(20px) saturate(150%) !important;
    z-index: 1000 !important;
    display: flex !important;
    align-items: center !important;
    gap: clamp(8px, 1.2vw, 18px) !important;
    animation: none !important;
}

/* ── 2. Remove macOS traffic-light dots ─────────────────────────────────── */
html.neo-ui .topbar.authenticated-topbar::before {
    content: none !important;
    display: none !important;
    width: 0 !important;
    flex: none !important;
}

/* ── 3. Match avatar to Super Admin style ─────────────────────────────────
   Super Admin uses .avatar inside .profile — same gradient, same radius    */
html.neo-ui body.doctor-dashboard-page .topbar.authenticated-topbar .avatar,
html.neo-ui body.doctor-dashboard-page .topbar.authenticated-topbar .topbar-avatar {
    background: linear-gradient(135deg, #1ca7db, #2563eb) !important;
    border: none !important;
    border-radius: 13px !important;
    box-shadow: 0 6px 16px rgba(37, 99, 235, 0.2) !important;
    width: 40px !important;
    height: 40px !important;
    font-size: 14px !important;
    font-weight: 800 !important;
    color: #fff !important;
}

/* ── 4. Match profile text colours to Super Admin ────────────────────────── */
html.neo-ui body.doctor-dashboard-page .topbar.authenticated-topbar .profile strong,
html.neo-ui body.doctor-dashboard-page .topbar.authenticated-topbar .profile-copy strong {
    color: #0f172a !important;
    font-size: 13px !important;
    font-weight: 650 !important;
}

html.neo-ui body.doctor-dashboard-page .topbar.authenticated-topbar .profile small,
html.neo-ui body.doctor-dashboard-page .topbar.authenticated-topbar .profile-copy small {
    color: #66778a !important;
    font-size: 11px !important;
}

/* ── 5. Match search bar to Super Admin style ─────────────────────────────
   Super Admin: rounded-16 white glass, teal focus ring                      */
html.neo-ui .topbar.authenticated-topbar .search {
    min-height: 48px !important;
    border: 1px solid rgba(184, 215, 228, 0.9) !important;
    border-radius: 16px !important;
    background: rgba(255, 255, 255, 0.82) !important;
    box-shadow: inset 0 1px 2px rgba(15, 23, 42, 0.035) !important;
    color: inherit !important;
}

html.neo-ui .topbar.authenticated-topbar .search:focus {
    border-color: rgba(28, 167, 219, 0.72) !important;
    background: rgba(255, 255, 255, 0.82) !important;
    box-shadow: 0 0 0 4px rgba(28, 167, 219, 0.12) !important;
}

/* ── 6. Match language selector to Super Admin style ─────────────────────── */
html.neo-ui .topbar.authenticated-topbar .app-language-box {
    flex-basis: auto !important;
    min-height: 42px !important;
    border-color: rgba(184, 215, 228, 0.85) !important;
    border-radius: 13px !important;
    background: rgba(255, 255, 255, 0.72) !important;
    box-shadow: none !important;
    padding: 5px 8px !important;
    width: auto !important;
}

html.neo-ui .topbar.authenticated-topbar .app-language-icon {
    background: linear-gradient(135deg, #1ca7db, #2563eb) !important;
    box-shadow: 0 4px 10px rgba(28, 167, 219, 0.22) !important;
    border-radius: 9px !important;
}

html.neo-ui .topbar.authenticated-topbar .app-language-select {
    color: #0f172a !important;
    background-color: transparent !important;
    border-color: transparent !important;
}

/* ── 7. Match dark mode toggle to Super Admin style ──────────────────────── */
html.neo-ui .topbar.authenticated-topbar .theme-toggle,
html.neo-ui .topbar.authenticated-topbar .portal-theme-toggle {
    min-height: 42px !important;
    border-color: rgba(184, 215, 228, 0.85) !important;
    border-radius: 13px !important;
    background: rgba(255, 255, 255, 0.72) !important;
    box-shadow: none !important;
    color: #0f172a !important;
}

html.neo-ui .topbar.authenticated-topbar .theme-icon {
    background: linear-gradient(145deg, #1ca7db, #2563eb) !important;
    box-shadow: 0 4px 10px rgba(28, 167, 219, 0.22) !important;
    color: #fff !important;
}

/* ── 8. Dark mode — match Super Admin dark header ─────────────────────────
   html[data-clinical-theme="dark"] overrides                                */
html.neo-ui.clinical-motion-mode[data-clinical-theme="dark"] .topbar.authenticated-topbar,
html.neo-ui.clinical-motion-mode[data-clinical-theme="dark"].app-ready .topbar.authenticated-topbar {
    background: rgba(10, 17, 30, 0.92) !important;
    border-bottom-color: rgba(51, 68, 93, 0.7) !important;
    box-shadow: 0 8px 24px rgba(2, 6, 23, 0.36) !important;
}

html.neo-ui.clinical-motion-mode[data-clinical-theme="dark"] .topbar.authenticated-topbar .search,
html.neo-ui.clinical-motion-mode[data-clinical-theme="dark"] .topbar.authenticated-topbar .app-language-box,
html.neo-ui.clinical-motion-mode[data-clinical-theme="dark"] .topbar.authenticated-topbar .theme-toggle {
    border-color: rgba(255, 255, 255, 0.1) !important;
    color: #e2e8f0 !important;
    background: rgba(118, 118, 128, 0.18) !important;
    box-shadow: none !important;
}

html.neo-ui.clinical-motion-mode[data-clinical-theme="dark"] .topbar.authenticated-topbar .app-language-select {
    color: #e2e8f0 !important;
    background-color: transparent !important;
}

html.neo-ui.clinical-motion-mode[data-clinical-theme="dark"] .topbar.authenticated-topbar .profile strong,
html.neo-ui.clinical-motion-mode[data-clinical-theme="dark"] .topbar.authenticated-topbar .profile-copy strong {
    color: #e2e8f0 !important;
}

html.neo-ui.clinical-motion-mode[data-clinical-theme="dark"] .topbar.authenticated-topbar .profile small,
html.neo-ui.clinical-motion-mode[data-clinical-theme="dark"] .topbar.authenticated-topbar .profile-copy small {
    color: #94a3b8 !important;
}

/* ── 9. Responsive — same breakpoints as Super Admin ─────────────────────── */
@media (max-width: 991.98px) {
    html.neo-ui .topbar.authenticated-topbar,
    html.neo-ui.app-ready .topbar.authenticated-topbar {
        top: 0 !important;
        margin: 0 !important;
        border-radius: 0 !important;
    }
}

@media (max-width: 767px) {
    html.neo-ui .topbar.authenticated-topbar,
    html.neo-ui.app-ready .topbar.authenticated-topbar {
        min-height: 64px !important;
        flex-wrap: wrap !important;
        gap: 8px !important;
        padding: 8px 12px !important;
    }
}
</style>';
include '../../includes/header.php';
?>
                <div class="page-heading portal-page-heading">
                    <div>
                        <span class="portal-eyebrow">
                            <i class="fa-solid fa-heart-pulse" aria-hidden="true"></i>
                            Clinical command center
                        </span>
                        <h1>Doctor Dashboard</h1>
                        <p class="breadcrumb">
                            Welcome back, <?= portal_escape((string) $doctor['name']) ?>.
                            Your patient-care workspace is ready.
                        </p>
                    </div>
                    <div class="portal-heading-actions">
                        <a class="btn subtle-btn" href="../patients/index.php">
                            <i class="fa-solid fa-users" aria-hidden="true"></i>
                            View patients
                        </a>
                        <a class="btn btn-primary" href="../clinical/diagnosis.php">
                            <i class="fa-solid fa-stethoscope" aria-hidden="true"></i>
                            Start diagnosis
                        </a>
                    </div>
                </div>

                <section class="portal-hero portal-reveal" aria-labelledby="doctorHeroTitle">
                    <div class="portal-hero-copy">
                        <span class="portal-hero-kicker">
                            <i class="fa-solid fa-sparkles" aria-hidden="true"></i>
                            Connected clinical care
                        </span>
                        <h2 id="doctorHeroTitle">Every patient signal, one focused view.</h2>
                        <p>
                            Review live patient records, prioritize critical cases, complete diagnosis,
                            and continue directly to prescription without losing clinical context.
                        </p>
                        <div class="portal-hero-actions">
                            <a href="../patients/index.php?status=Critical" class="portal-hero-link">
                                Review critical cases
                                <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                            </a>
                            <span><i class="fa-solid fa-shield-heart" aria-hidden="true"></i> Secure clinical access</span>
                        </div>
                    </div>
                    <div class="portal-hero-visual" aria-hidden="true">
                        <span class="portal-heart-orbit"><i class="fa-solid fa-heart-pulse"></i></span>
                        <img src="../../assets/images/clinical/medical-hero.png" alt="">
                    </div>
                </section>

                <section class="portal-metrics" aria-label="Clinical summary">
                    <a class="card portal-metric portal-reveal" href="../patients/index.php">
                        <span class="portal-metric-icon is-blue"><i class="fa-solid fa-users"></i></span>
                        <span class="portal-metric-copy">
                            <small>Patient records</small>
                            <strong><?= portal_escape($totalPatients) ?></strong>
                            <span>Available in the clinical registry</span>
                        </span>
                        <i class="fa-solid fa-arrow-up-right-from-square portal-metric-arrow" aria-hidden="true"></i>
                    </a>
                    <a class="card portal-metric portal-reveal" href="../patients/index.php?status=Critical">
                        <span class="portal-metric-icon is-coral"><i class="fa-solid fa-triangle-exclamation"></i></span>
                        <span class="portal-metric-copy">
                            <small>Critical cases</small>
                            <strong><?= portal_escape($criticalPatients) ?></strong>
                            <span>Require priority review</span>
                        </span>
                        <i class="fa-solid fa-arrow-up-right-from-square portal-metric-arrow" aria-hidden="true"></i>
                    </a>
                    <a class="card portal-metric portal-reveal" href="../appointments/index.php">
                        <span class="portal-metric-icon is-amber"><i class="fa-solid fa-calendar-check"></i></span>
                        <span class="portal-metric-copy">
                            <small>Consultations</small>
                            <strong><?= portal_escape(count($activeAppointments)) ?></strong>
                            <span>Scheduled or checked in</span>
                        </span>
                        <i class="fa-solid fa-arrow-up-right-from-square portal-metric-arrow" aria-hidden="true"></i>
                    </a>
                    <a class="card portal-metric portal-reveal" href="../clinical/prescription.php">
                        <span class="portal-metric-icon is-mint"><i class="fa-solid fa-file-prescription"></i></span>
                        <span class="portal-metric-copy">
                            <small>Prescriptions</small>
                            <strong><?= portal_escape($totalPrescriptions) ?></strong>
                            <span>Stored treatment records</span>
                        </span>
                        <i class="fa-solid fa-arrow-up-right-from-square portal-metric-arrow" aria-hidden="true"></i>
                    </a>
                </section>

                <div class="portal-dashboard-grid">
                    <section class="card section-card portal-reveal">
                        <div class="section-title">
                            <div>
                                <h2>Recent patient activity</h2>
                                <span class="section-note">Live records from the clinical database</span>
                            </div>
                            <a class="link" href="../patients/index.php">View all patients</a>
                        </div>
                        <div class="table-responsive">
                            <table class="table portal-table align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Patient</th>
                                        <th>Latest diagnosis</th>
                                        <th>Care status</th>
                                        <th>Visit</th>
                                        <th><span class="visually-hidden">Actions</span></th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php foreach ($recentPatients as $patient): ?>
                                    <?php $statusClass = strtolower(str_replace(' ', '-', $patient['status'])); ?>
                                    <tr>
                                        <td>
                                            <a class="portal-person" href="../patients/index.php?patient=<?= urlencode($patient['id']) ?>">
                                                <span class="portal-person-avatar"><?= portal_escape(portal_initials($patient['name'])) ?></span>
                                                <span>
                                                    <strong><?= portal_escape($patient['name']) ?></strong>
                                                    <small><?= portal_escape($patient['id']) ?> · <?= portal_escape($patient['age']) ?> years</small>
                                                </span>
                                            </a>
                                        </td>
                                        <td>
                                            <strong class="portal-cell-title"><?= portal_escape($patient['diagnosis']) ?></strong>
                                            <small class="portal-cell-note"><?= portal_escape($patient['doctor'] ?: 'Doctor not assigned') ?></small>
                                        </td>
                                        <td><span class="portal-status is-<?= portal_escape($statusClass) ?>"><?= portal_escape($patient['status']) ?></span></td>
                                        <td><?= portal_escape($patient['visit'] ?: 'Not recorded') ?></td>
                                        <td>
                                            <a
                                                class="portal-icon-action"
                                                href="../clinical/diagnosis.php?patient=<?= urlencode($patient['id']) ?>"
                                                aria-label="Open diagnosis for <?= portal_escape($patient['name']) ?>"
                                            ><i class="fa-solid fa-stethoscope"></i></a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </section>

                    <div class="portal-side-stack">
                        <section class="card section-card portal-reveal">
                            <div class="section-title">
                                <div>
                                    <h2>Quick actions</h2>
                                    <span class="section-note">Continue the care journey</span>
                                </div>
                            </div>
                            <div class="portal-quick-actions">
                                <a href="../patients/index.php"><span class="is-blue"><i class="fa-solid fa-user-group"></i></span><strong>Patient management</strong><small>Search and review records</small></a>
                                <a href="../clinical/diagnosis.php"><span class="is-coral"><i class="fa-solid fa-stethoscope"></i></span><strong>New diagnosis</strong><small>Capture clinical findings</small></a>
                                <a href="../clinical/prescription.php"><span class="is-mint"><i class="fa-solid fa-file-prescription"></i></span><strong>Write prescription</strong><small>Continue treatment planning</small></a>
                                <a href="../clinical/generate-prescription.php"><span class="is-amber"><i class="fa-solid fa-print"></i></span><strong>Review & print</strong><small>Generate final document</small></a>
                            </div>
                        </section>

                        <section class="card section-card portal-reveal">
                            <div class="section-title">
                                <div>
                                    <h2>Medicine alerts</h2>
                                    <span class="section-note"><?= count($lowStockMedicines) ?> low-stock item<?= count($lowStockMedicines) === 1 ? '' : 's' ?></span>
                                </div>
                            </div>
                            <div class="portal-alert-list">
                                <?php if ($lowStockMedicines === []): ?>
                                    <div class="portal-empty-inline"><i class="fa-solid fa-circle-check"></i> All medicines are sufficiently stocked.</div>
                                <?php else: ?>
                                    <?php foreach (array_slice($lowStockMedicines, 0, 3) as $medicine): ?>
                                        <div class="portal-alert-item">
                                            <span class="portal-alert-icon"><i class="fa-solid fa-capsules"></i></span>
                                            <span><strong><?= portal_escape($medicine['name']) ?> <?= portal_escape($medicine['strength']) ?></strong><small><?= portal_escape($medicine['stock']) ?> <?= portal_escape($medicine['unit']) ?> remaining</small></span>
                                            <span class="portal-status is-critical">Low</span>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </section>
                    </div>
                </div>

                <section class="card section-card portal-reveal">
                    <div class="section-title">
                        <div>
                            <h2>Medical camps</h2>
                            <span class="section-note">Care locations connected to patient records</span>
                        </div>
                        <a class="link" href="../assigned-camps/index.php">View assigned camps</a>
                    </div>
                    <div class="portal-camp-grid">
                        <?php foreach ($upcomingCamps as $camp): ?>
                            <?php
                            $campDate = new DateTimeImmutable((string) $camp['campDate']);
                            ?>
                            <article class="portal-camp-card">
                                <time datetime="<?= portal_escape($camp['campDate']) ?>">
                                    <small><?= portal_escape(strtoupper($campDate->format('M'))) ?></small>
                                    <strong><?= portal_escape($campDate->format('d')) ?></strong>
                                </time>
                                <span>
                                    <strong><?= portal_escape($camp['name']) ?></strong>
                                    <small><i class="fa-solid fa-location-dot"></i> <?= portal_escape($camp['location']) ?></small>
                                </span>
                                <span class="portal-status is-healthy"><?= portal_escape($camp['status']) ?></span>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </section>

                <section class="card section-card portal-reveal">
                    <div class="section-title">
                        <div>
                            <h2>Scheduled consultations</h2>
                            <span class="section-note">Your next patient reviews</span>
                        </div>
                        <a class="link" href="../appointments/index.php">View full schedule</a>
                    </div>
                    <?php if ($upcomingAppointments === []): ?>
                        <div class="portal-empty-inline"><i class="fa-solid fa-calendar-check"></i> No scheduled consultations are waiting.</div>
                    <?php else: ?>
                        <div class="consultation-list">
                        <?php foreach ($upcomingAppointments as $appointment): $scheduled = new DateTimeImmutable((string) $appointment['scheduledAt']); ?>
                            <article class="consultation-card portal-reveal">
                                <time datetime="<?= portal_escape($appointment['scheduledAt']) ?>"><strong><?= portal_escape($scheduled->format('H:i')) ?></strong><small><?= portal_escape($scheduled->format('d M')) ?></small></time>
                                <span class="portal-person-avatar"><?= portal_escape(portal_initials((string) $appointment['patientName'])) ?></span>
                                <div class="consultation-copy">
                                    <div class="consultation-heading"><div><h3><?= portal_escape($appointment['patientName']) ?></h3><p><?= portal_escape($appointment['patientId']) ?> · <?= portal_escape($appointment['consultationType']) ?></p></div><span class="portal-status is-healthy"><?= portal_escape($appointment['status']) ?></span></div>
                                    <p><?= portal_escape($appointment['reason']) ?></p>
                                    <span class="consultation-location"><i class="fa-solid fa-tent"></i> <?= portal_escape($appointment['campName'] ?: 'Walk-in / OPD') ?></span>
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
