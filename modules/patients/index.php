<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/clinical/backend/auth.php';
require_once dirname(__DIR__) . '/clinical/backend/data.php';
require_once __DIR__ . '/portal_components.php';

clinical_require_page_auth();

function patient_management_url(
    string $patientId,
    string $query,
    string $status,
    string $campId
): string {
    $parameters = array_filter([
        'patient' => $patientId,
        'q' => $query,
        'status' => $status,
        'camp' => $campId,
    ], static fn(string $value): bool => $value !== '');

    return 'index.php?' . http_build_query($parameters);
}

try {
    if (clinical_normalized_role() === 'doctor') {
        $currentDoctor = hmcm_current_doctor();
        $patients = hmcm_doctor_patients((string) $currentDoctor['id']);
        $camps = hmcm_doctor_camps((string) $currentDoctor['id']);
    } else {
        $patients = hmcm_patient_directory();
        $camps = hmcm_camps();
    }
    $query = trim((string) ($_GET['q'] ?? ''));
    $status = trim((string) ($_GET['status'] ?? ''));
    $campId = trim((string) ($_GET['camp'] ?? ''));
    $requestedPatientId = trim((string) ($_GET['patient'] ?? ''));
    $allowedStatuses = ['Healthy', 'Follow-up', 'Critical'];

    if (!in_array($status, $allowedStatuses, true)) {
        $status = '';
    }

    $normalizedQuery = function_exists('mb_strtolower') ? mb_strtolower($query) : strtolower($query);
    $filteredPatients = array_values(array_filter(
        $patients,
        static function (array $patient) use ($normalizedQuery, $status, $campId): bool {
            $searchable = implode(' ', [
                $patient['name'],
                $patient['id'],
                $patient['mobile'],
                $patient['diagnosis'],
                $patient['doctor'],
                $patient['camp'],
            ]);
            $normalizedSearchable = function_exists('mb_strtolower')
                ? mb_strtolower($searchable)
                : strtolower($searchable);

            return ($normalizedQuery === '' || str_contains($normalizedSearchable, $normalizedQuery))
                && ($status === '' || $patient['status'] === $status)
                && ($campId === '' || $patient['campId'] === $campId);
        }
    ));

    $selectedPatientId = $requestedPatientId !== ''
        ? $requestedPatientId
        : (string) ($filteredPatients[0]['id'] ?? '');
    if (clinical_normalized_role() === 'doctor') {
        $allowedPatientIds = array_column($patients, 'id');
        if (!in_array($selectedPatientId, $allowedPatientIds, true)) {
            $selectedPatientId = (string) ($filteredPatients[0]['id'] ?? '');
        }
    }
    $selectedBundle = $selectedPatientId !== '' ? hmcm_patient_bundle($selectedPatientId) : null;

    $criticalCount = count(array_filter(
        $patients,
        static fn(array $patient): bool => $patient['status'] === 'Critical'
    ));
    $followUpCount = count(array_filter(
        $patients,
        static fn(array $patient): bool => $patient['status'] === 'Follow-up'
    ));
    $healthyCount = count(array_filter(
        $patients,
        static fn(array $patient): bool => $patient['status'] === 'Healthy'
    ));
} catch (Throwable $error) {
    http_response_code(500);
    exit('Patient records could not be loaded: ' . portal_escape($error->getMessage()));
}

$selectedPatient = $selectedBundle['patient'] ?? null;
$latestDiagnosis = $selectedBundle['latestDiagnosis'] ?? null;
$diagnoses = $selectedBundle['diagnoses'] ?? [];
$prescriptions = $selectedBundle['prescriptions'] ?? [];

$activeKey = 'patients';
$pageTitle = 'Patient Management';
$htmlClass = 'neo-ui clinical-motion-mode';
$bodyClass = 'portal-page patient-management-page';
$extraStylesHtml = '
<link href="../../assets/css/clinical/diagnosis.css" rel="stylesheet">
<link href="../../assets/css/clinical/macos-neo.css" rel="stylesheet">';
$topbarSearchPlaceholder = 'Search patient by name, ID, mobile or diagnosis…';
$topbarSearchId = 'portalGlobalSearch';
$topbarSearchValue = $query;
$topbarSearchAction = '../patients/index.php';
include '../../includes/header.php';
?>
                <div class="page-heading portal-page-heading">
                    <div>
                        <span class="portal-eyebrow">
                            <i class="fa-solid fa-user-shield" aria-hidden="true"></i>
                            Patient records
                        </span>
                        <h1>Patient Management</h1>
                        <p class="breadcrumb">
                            <a href="../dashboard/dashboard.php">Dashboard</a>
                            <i class="fa-solid fa-chevron-right mx-1 small"></i>
                            Patients
                        </p>
                    </div>
                    <div class="portal-heading-actions">
                        <a class="btn subtle-btn" href="index.php">
                            <i class="fa-solid fa-arrows-rotate" aria-hidden="true"></i>
                            Clear filters
                        </a>
                        <a
                            class="btn btn-primary <?= $selectedPatient ? '' : 'disabled' ?>"
                            href="../clinical/diagnosis.php<?= $selectedPatient ? '?patient=' . urlencode($selectedPatient['id']) : '' ?>"
                        >
                            <i class="fa-solid fa-stethoscope" aria-hidden="true"></i>
                            Open diagnosis
                        </a>
                    </div>
                </div>

                <section class="portal-metrics portal-patient-metrics" aria-label="Patient registry summary">
                    <a class="card portal-metric portal-reveal" href="index.php">
                        <span class="portal-metric-icon is-blue"><i class="fa-solid fa-users"></i></span>
                        <span class="portal-metric-copy"><small>Total patients</small><strong><?= count($patients) ?></strong><span>Clinical registry</span></span>
                    </a>
                    <a class="card portal-metric portal-reveal" href="index.php?status=Healthy">
                        <span class="portal-metric-icon is-mint"><i class="fa-solid fa-shield-heart"></i></span>
                        <span class="portal-metric-copy"><small>Stable records</small><strong><?= $healthyCount ?></strong><span>Healthy care status</span></span>
                    </a>
                    <a class="card portal-metric portal-reveal" href="index.php?status=Follow-up">
                        <span class="portal-metric-icon is-amber"><i class="fa-solid fa-calendar-check"></i></span>
                        <span class="portal-metric-copy"><small>Follow-up</small><strong><?= $followUpCount ?></strong><span>Continued care</span></span>
                    </a>
                    <a class="card portal-metric portal-reveal" href="index.php?status=Critical">
                        <span class="portal-metric-icon is-coral"><i class="fa-solid fa-heart-pulse"></i></span>
                        <span class="portal-metric-copy"><small>Critical</small><strong><?= $criticalCount ?></strong><span>Priority review</span></span>
                    </a>
                </section>

                <section class="card section-card portal-filter-card portal-reveal">
                    <form method="get" action="index.php">
                        <div class="portal-filter-grid">
                            <div class="portal-filter-search">
                                <label class="form-label" for="patientDirectorySearch">Search patient list</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa-solid fa-magnifying-glass"></i></span>
                                    <input
                                        id="patientDirectorySearch"
                                        class="form-control"
                                        name="q"
                                        value="<?= portal_escape($query) ?>"
                                        placeholder="Search patient by name, ID, mobile or diagnosis…"
                                    >
                                </div>
                            </div>
                            <div>
                                <label class="form-label" for="patientStatusFilter">Care status</label>
                                <select id="patientStatusFilter" class="form-select" name="status">
                                    <option value="">All statuses</option>
                                    <?php foreach ($allowedStatuses as $option): ?>
                                        <option value="<?= portal_escape($option) ?>" <?= $status === $option ? 'selected' : '' ?>><?= portal_escape($option) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div>
                                <label class="form-label" for="patientCampFilter">Medical camp</label>
                                <select id="patientCampFilter" class="form-select" name="camp">
                                    <option value="">All camps</option>
                                    <?php foreach ($camps as $camp): ?>
                                        <option value="<?= portal_escape($camp['id']) ?>" <?= $campId === $camp['id'] ? 'selected' : '' ?>><?= portal_escape($camp['name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <button class="btn btn-primary" type="submit">
                                <i class="fa-solid fa-filter"></i>
                                Apply filters
                            </button>
                        </div>
                    </form>
                </section>

                <div class="patient-workspace">
                    <section class="card patient-directory portal-reveal" aria-labelledby="patientListTitle">
                        <div class="section-title patient-directory-header">
                            <div>
                                <h2 id="patientListTitle">Patient list</h2>
                                <span class="section-note"><?= count($filteredPatients) ?> result<?= count($filteredPatients) === 1 ? '' : 's' ?></span>
                            </div>
                            <span class="portal-live-indicator"><i></i> Live data</span>
                        </div>
                        <div class="patient-directory-list">
                            <?php if ($filteredPatients === []): ?>
                                <div class="portal-empty-state">
                                    <span><i class="fa-solid fa-magnifying-glass"></i></span>
                                    <h3>No patients found</h3>
                                    <p>Try another name, patient ID, status, or camp.</p>
                                    <a href="index.php" class="btn subtle-btn">Clear filters</a>
                                </div>
                            <?php else: ?>
                                <?php foreach ($filteredPatients as $patient): ?>
                                    <?php
                                    $isSelected = $selectedPatient && $selectedPatient['id'] === $patient['id'];
                                    $statusClass = strtolower(str_replace(' ', '-', $patient['status']));
                                    ?>
                                    <a
                                        class="patient-directory-item <?= $isSelected ? 'is-selected' : '' ?>"
                                        href="<?= portal_escape(patient_management_url($patient['id'], $query, $status, $campId)) ?>#patient-detail"
                                        <?= $isSelected ? 'aria-current="true"' : '' ?>
                                    >
                                        <span class="portal-person-avatar"><?= portal_escape(portal_initials($patient['name'])) ?></span>
                                        <span class="patient-directory-copy">
                                            <strong><?= portal_escape($patient['name']) ?></strong>
                                            <small><?= portal_escape($patient['id']) ?> · <?= portal_escape($patient['age']) ?> years · <?= portal_escape($patient['gender']) ?></small>
                                            <span><?= portal_escape($patient['diagnosis']) ?></span>
                                        </span>
                                        <span class="patient-directory-trailing">
                                            <span class="portal-status is-<?= portal_escape($statusClass) ?>"><?= portal_escape($patient['status']) ?></span>
                                            <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                                        </span>
                                    </a>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </section>

                    <section class="patient-detail-column" id="patient-detail" aria-live="polite">
                        <?php if (!$selectedPatient): ?>
                            <div class="card portal-empty-state portal-reveal">
                                <span><i class="fa-solid fa-user-check"></i></span>
                                <h2>Select a patient</h2>
                                <p>Choose a patient from the list to open their clinical record.</p>
                            </div>
                        <?php else: ?>
                            <?php $statusClass = strtolower(str_replace(' ', '-', $selectedPatient['status'])); ?>
                            <article class="card section-card patient-profile-card portal-reveal">
                                <div class="patient-profile-primary">
                                    <span class="patient-profile-avatar"><?= portal_escape(portal_initials($selectedPatient['name'])) ?></span>
                                    <div>
                                        <div class="patient-profile-name">
                                            <h2><?= portal_escape($selectedPatient['name']) ?></h2>
                                            <span class="portal-status is-<?= portal_escape($statusClass) ?>"><?= portal_escape($selectedPatient['status']) ?></span>
                                        </div>
                                        <p><?= portal_escape($selectedPatient['id']) ?> · <?= portal_escape($selectedPatient['age']) ?> years · <?= portal_escape($selectedPatient['gender']) ?> · <?= portal_escape($selectedPatient['bloodGroup'] ?: 'Blood group not recorded') ?></p>
                                        <div class="patient-profile-contacts">
                                            <span><i class="fa-solid fa-phone"></i><?= portal_escape($selectedPatient['mobile']) ?></span>
                                            <span><i class="fa-solid fa-user-doctor"></i><?= portal_escape($selectedPatient['doctor'] ?: 'Not assigned') ?></span>
                                            <span><i class="fa-solid fa-tent"></i><?= portal_escape($selectedPatient['camp']) ?></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="patient-health-score">
                                    <div class="score-ring portal-score-ring is-<?= portal_escape($selectedPatient['healthTone']) ?>" style="--score: <?= (int) $selectedPatient['healthScore'] ?>">
                                        <span><?= (int) $selectedPatient['healthScore'] ?></span>
                                    </div>
                                    <div>
                                        <small>Health score</small>
                                        <strong><?= portal_escape($selectedPatient['healthLabel']) ?></strong>
                                        <p><?= portal_escape($selectedPatient['healthMessage']) ?></p>
                                    </div>
                                </div>
                                <div class="patient-profile-actions">
                                    <a class="btn btn-primary" href="../clinical/diagnosis.php?patient=<?= urlencode($selectedPatient['id']) ?>">
                                        <i class="fa-solid fa-stethoscope"></i> Diagnosis
                                    </a>
                                    <a class="btn subtle-btn" href="../clinical/prescription.php?patient=<?= urlencode($selectedPatient['id']) ?>">
                                        <i class="fa-solid fa-file-prescription"></i> Prescription
                                    </a>
                                    <?php if ($prescriptions !== []): ?>
                                        <a class="btn subtle-btn" href="../clinical/generate-prescription.php?patient=<?= urlencode($selectedPatient['id']) ?>&prescription=<?= (int) $prescriptions[0]['id'] ?>">
                                            <i class="fa-solid fa-print"></i> Print latest
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </article>

                            <section class="patient-detail-grid">
                                <article class="card section-card portal-reveal">
                                    <div class="section-title">
                                        <div>
                                            <h2>Latest clinical summary</h2>
                                            <span class="section-note"><?= portal_escape($latestDiagnosis['visit'] ?? 'No consultation recorded') ?></span>
                                        </div>
                                        <i class="fa-solid fa-notes-medical"></i>
                                    </div>
                                    <?php if ($latestDiagnosis): ?>
                                        <div class="patient-clinical-summary">
                                            <div><small>Diagnosis</small><strong><?= portal_escape($latestDiagnosis['diagnosis']) ?></strong></div>
                                            <div><small>Symptoms</small><strong><?= portal_escape($latestDiagnosis['symptoms']) ?></strong></div>
                                            <div><small>Allergies</small><strong><?= portal_escape($selectedPatient['allergy']) ?></strong></div>
                                            <div><small>Chronic conditions</small><strong><?= portal_escape($selectedPatient['chronic']) ?></strong></div>
                                            <div><small>Follow-up date</small><strong><?= portal_escape(hmcm_format_date($latestDiagnosis['followupDate'] ?? null) ?: 'Not scheduled') ?></strong></div>
                                            <div><small>Treatment plan</small><strong><?= portal_escape($latestDiagnosis['treatmentPlan'] ?: 'Not recorded') ?></strong></div>
                                        </div>
                                    <?php else: ?>
                                        <div class="portal-empty-inline">No diagnosis has been recorded for this patient.</div>
                                    <?php endif; ?>
                                </article>

                                <article class="card section-card portal-reveal">
                                    <div class="section-title">
                                        <div>
                                            <h2>Current vitals</h2>
                                            <span class="section-note">Latest recorded consultation</span>
                                        </div>
                                        <i class="fa-solid fa-wave-square"></i>
                                    </div>
                                    <div class="patient-vitals">
                                        <?php
                                        $vitals = [
                                            ['fa-heart-pulse', 'Pulse', $latestDiagnosis['pulse'] ?? '—'],
                                            ['fa-droplet', 'Blood pressure', $latestDiagnosis['bloodPressure'] ?? '—'],
                                            ['fa-temperature-half', 'Temperature', $latestDiagnosis['temperature'] ?? '—'],
                                            ['fa-lungs', 'SpO₂', $latestDiagnosis['spo2'] ?? '—'],
                                            ['fa-weight-scale', 'BMI', $latestDiagnosis['bmi'] ?? $selectedPatient['bmi'] ?? '—'],
                                            ['fa-wind', 'Respiratory rate', $latestDiagnosis['respiratoryRate'] ?? '—'],
                                        ];
                                        ?>
                                        <?php foreach ($vitals as [$icon, $label, $value]): ?>
                                            <div class="vital-card">
                                                <i class="fa-solid <?= portal_escape($icon) ?>"></i>
                                                <small><?= portal_escape($label) ?></small>
                                                <strong><?= portal_escape($value) ?></strong>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </article>
                            </section>

                            <section class="card section-card portal-reveal">
                                <div class="section-title">
                                    <div>
                                        <h2>Diagnosis history</h2>
                                        <span class="section-note"><?= count($diagnoses) ?> consultation<?= count($diagnoses) === 1 ? '' : 's' ?></span>
                                    </div>
                                    <a class="link" href="../clinical/diagnosis.php?patient=<?= urlencode($selectedPatient['id']) ?>">Open full diagnosis</a>
                                </div>
                                <div class="table-responsive">
                                    <table class="table portal-table align-middle mb-0">
                                        <thead><tr><th>Visit</th><th>Diagnosis</th><th>Doctor</th><th>Severity</th><th>Prescription</th></tr></thead>
                                        <tbody>
                                        <?php foreach ($diagnoses as $diagnosis): ?>
                                            <tr>
                                                <td><?= portal_escape($diagnosis['visit']) ?></td>
                                                <td><strong class="portal-cell-title"><?= portal_escape($diagnosis['diagnosis']) ?></strong><small class="portal-cell-note"><?= portal_escape($diagnosis['camp']) ?></small></td>
                                                <td><?= portal_escape($diagnosis['doctor']) ?></td>
                                                <td><span class="portal-status is-<?= strtolower(portal_escape($diagnosis['severity'])) ?>"><?= portal_escape($diagnosis['severity']) ?></span></td>
                                                <td>
                                                    <?php if ($diagnosis['prescriptionId']): ?>
                                                        <a class="link" href="../clinical/generate-prescription.php?patient=<?= urlencode($selectedPatient['id']) ?>&prescription=<?= (int) $diagnosis['prescriptionId'] ?>">View</a>
                                                    <?php else: ?>
                                                        <a class="link" href="../clinical/prescription.php?patient=<?= urlencode($selectedPatient['id']) ?>">Create</a>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </section>
                        <?php endif; ?>
                    </section>
<?php
portal_render_scripts();
include '../../includes/footer.php';
?>
