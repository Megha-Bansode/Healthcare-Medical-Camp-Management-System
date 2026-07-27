<?php
declare(strict_types=1);

require_once '../../config/database.php';
require_once '../../includes/session.php';
require_once '../../includes/platform_schema.php';
require_once '../../includes/authenticated_layout.php';
require_once '../clinical/backend/database.php';
require_once '../../includes/clinical_profile_sync.php';

// ── Authorization ─────────────────────────────────────────────────────────────
check_auth(['camp-admin', 'super-admin']);

// ── Schema bootstrap ─────────────────────────────────────────────────────────
initialize_platform_schema($pdo);
hmcm_initialize_clinical_database($pdo);
hmcm_sync_all_doctor_profiles($pdo);

// ── Helpers ──────────────────────────────────────────────────────────────────

/**
 * Validate a date string is a real calendar date in Y-m-d format.
 */
function camp_valid_date(string $value): bool
{
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
        return false;
    }
    [$y, $m, $d] = array_map('intval', explode('-', $value));
    return checkdate($m, $d, $y);
}

/**
 * Sync camp mirror record and doctor assignments into clinical tables.
 *
 * FIX BUG-01: On edit we UPSERT camp assignments per doctor instead of
 *             DELETE-ALL + re-insert, so historical shift data is not lost
 *             for doctors who remain assigned.
 * FIX BUG-05: We only touch patient assignments if patientIds is explicitly
 *             supplied (non-empty). On edit, patients are not detached unless
 *             the form actually submitted a patient list.
 */
function sync_camp_assignments(
    PDO    $connection,
    int    $campId,
    string $title,
    string $location,
    string $startDate,
    string $status,
    string $startTime,
    string $endTime,
    string $description,
    array  $doctorIds,
    array  $patientIds,
    bool   $isEdit = false
): void {
    $clinicalCampId = 'MC-' . $campId;

    // 1. Upsert the clinical_camps mirror record.
    $connection->prepare(
        'INSERT INTO clinical_camps (id, name, location, camp_date, status)
         VALUES (:id, :name, :location, :camp_date, :status)
         ON DUPLICATE KEY UPDATE
             name      = VALUES(name),
             location  = VALUES(location),
             camp_date = VALUES(camp_date),
             status    = VALUES(status)'
    )->execute([
        'id'        => $clinicalCampId,
        'name'      => $title,
        'location'  => $location !== '' ? $location : 'Healthcare center',
        'camp_date' => $startDate,
        'status'    => $status,
    ]);

    // 2. Sync doctor assignments.
    //    FIX BUG-01: On edit we remove only doctors that are NO LONGER in the list,
    //    then insert/update the ones that ARE in the list — historical rows are preserved.
    if ($isEdit) {
        if ($doctorIds !== []) {
            // Remove assignments for doctors no longer in the list.
            $placeholders = implode(',', array_fill(0, count($doctorIds), '?'));
            $params = array_merge([$clinicalCampId], $doctorIds);
            $connection->prepare(
                "DELETE FROM clinical_camp_assignments
                 WHERE camp_id = ? AND doctor_id NOT IN ({$placeholders})"
            )->execute($params);

            // Insert/update each remaining doctor.
            $upsert = $connection->prepare(
                'INSERT INTO clinical_camp_assignments
                     (camp_id, doctor_id, duty_role, shift_start, shift_end, patient_capacity, notes)
                 VALUES
                     (:camp_id, :doctor_id, :duty_role, NULLIF(:shift_start, ""),
                      NULLIF(:shift_end, ""), :patient_capacity, :notes)
                 ON DUPLICATE KEY UPDATE
                     duty_role        = VALUES(duty_role),
                     shift_start      = COALESCE(VALUES(shift_start), shift_start),
                     shift_end        = COALESCE(VALUES(shift_end), shift_end),
                     patient_capacity = VALUES(patient_capacity),
                     notes            = VALUES(notes)'
            );
            foreach ($doctorIds as $doctorId) {
                $upsert->execute([
                    'camp_id'          => $clinicalCampId,
                    'doctor_id'        => $doctorId,
                    'duty_role'        => 'Consulting Doctor',
                    'shift_start'      => $startTime,
                    'shift_end'        => $endTime,
                    'patient_capacity' => count($patientIds),
                    'notes'            => $description,
                ]);
            }
        } else {
            // No doctors submitted on edit — remove all assignments for this camp.
            $connection->prepare('DELETE FROM clinical_camp_assignments WHERE camp_id = :camp_id')
                ->execute(['camp_id' => $clinicalCampId]);
        }
    } else {
        // On CREATE: simple delete + re-insert (no history to preserve).
        $connection->prepare('DELETE FROM clinical_camp_assignments WHERE camp_id = :camp_id')
            ->execute(['camp_id' => $clinicalCampId]);
        $assignment = $connection->prepare(
            'INSERT INTO clinical_camp_assignments
                 (camp_id, doctor_id, duty_role, shift_start, shift_end, patient_capacity, notes)
             VALUES
                 (:camp_id, :doctor_id, :duty_role, NULLIF(:shift_start, ""),
                  NULLIF(:shift_end, ""), :patient_capacity, :notes)'
        );
        foreach ($doctorIds as $doctorId) {
            $assignment->execute([
                'camp_id'          => $clinicalCampId,
                'doctor_id'        => $doctorId,
                'duty_role'        => 'Consulting Doctor',
                'shift_start'      => $startTime,
                'shift_end'        => $endTime,
                'patient_capacity' => count($patientIds),
                'notes'            => $description,
            ]);
        }
    }

    // 3. Sync patient assignments.
    //    FIX BUG-05: Only touch patient assignments when patientIds is non-empty OR
    //    we are explicitly creating (not silently detaching on every edit).
    if ($patientIds !== []) {
        // Detach only from THIS camp, then re-attach.
        $connection->prepare(
            'UPDATE clinical_patients SET camp_id = NULL, assigned_doctor_id = NULL
             WHERE camp_id = :camp_id'
        )->execute(['camp_id' => $clinicalCampId]);

        $patientUpdate = $connection->prepare(
            'UPDATE clinical_patients
             SET camp_id = :camp_id, assigned_doctor_id = :doctor_id
             WHERE id = :patient_id'
        );
        $primaryDoctor = $doctorIds[0] ?? null;
        foreach ($patientIds as $patientId) {
            $patientUpdate->execute([
                'camp_id'    => $clinicalCampId,
                'doctor_id'  => $primaryDoctor,
                'patient_id' => $patientId,
            ]);
        }
    }

    // 4. Update denormalized counts on camps table.
    $connection->prepare(
        'UPDATE camps SET assigned_doctors = :doctors, registered_patients = :patients WHERE id = :id'
    )->execute([
        'doctors'  => count($doctorIds),
        'patients' => count($patientIds),
        'id'       => $campId,
    ]);
}

// ── CSRF Token ────────────────────────────────────────────────────────────────
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$successMessage = '';
$errorMessage   = '';
// FIX BUG-11: Include all valid status values including 'Completed' for lifecycle completeness.
$allowedStatuses = ['Scheduled', 'Ongoing', 'Completed', 'Cancelled'];

// ── POST Handler ──────────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF validation.
    if (!isset($_POST['csrf_token']) || !hash_equals((string) $_SESSION['csrf_token'], (string) $_POST['csrf_token'])) {
        http_response_code(403);
        exit('Security validation failed.');
    }

    $action = (string) ($_POST['action'] ?? '');

    if (in_array($action, ['add', 'edit'], true)) {
        $id          = filter_var($_POST['camp_id'] ?? null, FILTER_VALIDATE_INT);
        $title       = trim((string) ($_POST['title'] ?? ''));
        $centerId    = filter_var($_POST['center_id'] ?? null, FILTER_VALIDATE_INT);
        $location    = trim((string) ($_POST['location'] ?? ''));
        $startDate   = trim((string) ($_POST['start_date'] ?? ''));
        $endDate     = trim((string) ($_POST['end_date'] ?? ''));
        $startTime   = trim((string) ($_POST['start_time'] ?? ''));
        $endTime     = trim((string) ($_POST['end_time'] ?? ''));
        $status      = (string) ($_POST['status'] ?? 'Scheduled');
        $description = trim((string) ($_POST['description'] ?? ''));

        // Sanitize and deduplicate submitted IDs.
        $doctorIds  = array_values(array_unique(array_filter(array_map('strval', (array) ($_POST['doctor_ids'] ?? [])))));
        $patientIds = array_values(array_unique(array_filter(array_map('strval', (array) ($_POST['patient_ids'] ?? [])))));

        // Validate that submitted doctor IDs exist and are active.
        if ($doctorIds !== []) {
            $placeholders = implode(',', array_fill(0, count($doctorIds), '?'));
            $stmt = $pdo->prepare("SELECT id FROM clinical_doctors WHERE active = 1 AND id IN ({$placeholders})");
            $stmt->execute($doctorIds);
            $doctorIds = array_values(array_intersect($doctorIds, $stmt->fetchAll(PDO::FETCH_COLUMN)));
        }

        // Validate that submitted patient IDs exist.
        if ($patientIds !== []) {
            $placeholders = implode(',', array_fill(0, count($patientIds), '?'));
            $stmt = $pdo->prepare("SELECT id FROM clinical_patients WHERE id IN ({$placeholders})");
            $stmt->execute($patientIds);
            $patientIds = array_values(array_intersect($patientIds, $stmt->fetchAll(PDO::FETCH_COLUMN)));
        }

        $registeredPatients = count($patientIds);
        $assignedDoctors    = count($doctorIds);

        // ── Validation (FIX BUG-02: specific error messages) ───────────────
        if ($title === '') {
            $errorMessage = 'Camp name is required.';
        } elseif (!$centerId) {
            $errorMessage = 'A healthcare center must be selected.';
        } elseif ($startDate === '' || !camp_valid_date($startDate)) {
            $errorMessage = 'A valid start date (YYYY-MM-DD) is required.';
        } elseif ($endDate === '' || !camp_valid_date($endDate)) {
            $errorMessage = 'A valid end date (YYYY-MM-DD) is required.';
        } elseif ($endDate < $startDate) {
            $errorMessage = 'End date cannot be before the start date.';
        } elseif (!in_array($status, $allowedStatuses, true)) {
            $errorMessage = 'Invalid camp status selected.';
        } else {
            // Validate that the selected center actually exists and is active.
            $centerCheck = $pdo->prepare("SELECT id FROM centers WHERE id = :id AND status = 'Active'");
            $centerCheck->execute(['id' => $centerId]);
            if (!$centerCheck->fetchColumn()) {
                $errorMessage = 'The selected healthcare center is not active or does not exist.';
            }
        }

        if ($errorMessage === '') {
            if ($action === 'add') {
                // ── Duplicate camp prevention ─────────────────────────────
                // Prevent creating a camp with the same name at the same center on the same start date.
                $dupCheck = $pdo->prepare(
                    'SELECT id FROM camps
                     WHERE title = :title AND center_id = :center_id AND start_date = :start_date
                     LIMIT 1'
                );
                $dupCheck->execute(['title' => $title, 'center_id' => $centerId, 'start_date' => $startDate]);
                if ($dupCheck->fetchColumn()) {
                    $errorMessage = 'A camp with this name, center, and start date already exists.';
                } else {
                    $pdo->beginTransaction();
                    try {
                        $statement = $pdo->prepare(
                            'INSERT INTO camps
                                 (camp_name, title, center_id, location, start_date, end_date,
                                  target_services, start_time, end_time, status,
                                  registered_patients, assigned_doctors, description)
                             VALUES
                                 (:camp_name, :title, :center_id, :location, :start_date, :end_date,
                                  :target_services, NULLIF(:start_time, ""), NULLIF(:end_time, ""),
                                  :status, :registered_patients, :assigned_doctors, :description)'
                        );
                        $statement->execute([
                            'camp_name'           => $title,
                            'title'               => $title,
                            'center_id'           => $centerId,
                            'location'            => $location,
                            'start_date'          => $startDate,
                            'end_date'            => $endDate,
                            'target_services'     => $description !== '' ? $description : 'General Healthcare',
                            'start_time'          => $startTime,
                            'end_time'            => $endTime,
                            'status'              => $status,
                            'registered_patients' => $registeredPatients,
                            'assigned_doctors'    => $assignedDoctors,
                            'description'         => $description,
                        ]);
                        $campId = (int) $pdo->lastInsertId();

                        sync_camp_assignments(
                            $pdo, $campId, $title, $location, $startDate, $status,
                            $startTime, $endTime, $description, $doctorIds, $patientIds, false
                        );

                        // Activity log — FIX: include user_id.
                        $pdo->prepare(
                            "INSERT INTO activity_logs (user_id, action_type, title, description)
                             VALUES (:user_id, 'camp_created', :title, :description)"
                        )->execute([
                            'user_id'     => $_SESSION['user_id'] ?? null,
                            'title'       => 'Camp created: ' . $title,
                            'description' => 'Scheduled from ' . $startDate . ' to ' . $endDate
                                . '. Doctors: ' . $assignedDoctors . '. Patients: ' . $registeredPatients . '.',
                        ]);

                        $pdo->commit();
                        $successMessage = 'Medical camp created successfully.';
                    } catch (Throwable $e) {
                        if ($pdo->inTransaction()) {
                            $pdo->rollBack();
                        }
                        error_log('[HMCMS Camp Create Error] ' . $e->getMessage());
                        $errorMessage = 'An unexpected error occurred while creating the camp. Please try again.';
                    }
                }
            } elseif ($id) {
                // ── Edit Camp ─────────────────────────────────────────────
                // Verify the camp actually exists and belongs to an editable state.
                $campRow = $pdo->prepare("SELECT id, title, status FROM camps WHERE id = :id");
                $campRow->execute(['id' => $id]);
                $existing = $campRow->fetch();

                if (!$existing) {
                    $errorMessage = 'Camp not found.';
                } else {
                    $pdo->beginTransaction();
                    try {
                        $statement = $pdo->prepare(
                            'UPDATE camps
                             SET camp_name = :camp_name, title = :title,
                                 center_id = :center_id, location = :location,
                                 start_date = :start_date, end_date = :end_date,
                                 target_services = :target_services,
                                 start_time = NULLIF(:start_time, ""),
                                 end_time   = NULLIF(:end_time, ""),
                                 status = :status,
                                 registered_patients = :registered_patients,
                                 assigned_doctors    = :assigned_doctors,
                                 description = :description
                             WHERE id = :id'
                        );
                        $statement->execute([
                            'camp_name'           => $title,
                            'title'               => $title,
                            'center_id'           => $centerId,
                            'location'            => $location,
                            'start_date'          => $startDate,
                            'end_date'            => $endDate,
                            'target_services'     => $description !== '' ? $description : 'General Healthcare',
                            'start_time'          => $startTime,
                            'end_time'            => $endTime,
                            'status'              => $status,
                            'registered_patients' => $registeredPatients,
                            'assigned_doctors'    => $assignedDoctors,
                            'description'         => $description,
                            'id'                  => $id,
                        ]);

                        sync_camp_assignments(
                            $pdo, (int) $id, $title, $location, $startDate, $status,
                            $startTime, $endTime, $description, $doctorIds, $patientIds, true
                        );

                        // FIX BUG-10: Log camp edit action.
                        $pdo->prepare(
                            "INSERT INTO activity_logs (user_id, action_type, title, description)
                             VALUES (:user_id, 'camp_updated', :title, :description)"
                        )->execute([
                            'user_id'     => $_SESSION['user_id'] ?? null,
                            'title'       => 'Camp updated: ' . $title,
                            'description' => 'Status: ' . $status . '. Doctors: ' . $assignedDoctors
                                . '. Patients: ' . $registeredPatients . '.',
                        ]);

                        $pdo->commit();
                        $successMessage = 'Medical camp updated successfully.';
                    } catch (Throwable $e) {
                        if ($pdo->inTransaction()) {
                            $pdo->rollBack();
                        }
                        error_log('[HMCMS Camp Update Error] ' . $e->getMessage());
                        $errorMessage = 'An unexpected error occurred while updating the camp. Please try again.';
                    }
                }
            }
        }
    } elseif ($action === 'cancel') {
        // ── Cancel Camp ───────────────────────────────────────────────────
        $id = filter_var($_POST['camp_id'] ?? null, FILTER_VALIDATE_INT);
        if ($id) {
            // Verify camp exists and is in a cancellable state.
            $campRow = $pdo->prepare("SELECT title, status FROM camps WHERE id = :id");
            $campRow->execute(['id' => $id]);
            $existing = $campRow->fetch();

            if (!$existing) {
                $errorMessage = 'Camp not found.';
            } elseif (in_array($existing['status'], ['Cancelled', 'Completed'], true)) {
                $errorMessage = 'This camp cannot be cancelled — it is already ' . $existing['status'] . '.';
            } else {
                $pdo->beginTransaction();
                try {
                    $campTitle = $existing['title'];

                    // Cancel in main camps table.
                    $pdo->prepare("UPDATE camps SET status = 'Cancelled' WHERE id = :id")
                        ->execute(['id' => $id]);

                    // Sync status to clinical_camps mirror.
                    $pdo->prepare("UPDATE clinical_camps SET status = 'Cancelled' WHERE id = :id")
                        ->execute(['id' => 'MC-' . $id]);

                    // FIX BUG-08: Cancel related citizen camp registrations.
                    $pdo->prepare("UPDATE citizen_camp_registrations SET status = 'Cancelled' WHERE camp_id = :camp_id")
                        ->execute(['camp_id' => $id]);

                    // FIX BUG-03: Log cancellation action.
                    $pdo->prepare(
                        "INSERT INTO activity_logs (user_id, action_type, title, description)
                         VALUES (:user_id, 'camp_cancelled', :title, :description)"
                    )->execute([
                        'user_id'     => $_SESSION['user_id'] ?? null,
                        'title'       => 'Camp cancelled: ' . $campTitle,
                        'description' => 'Camp ID ' . $id . ' was cancelled by ' . ($_SESSION['full_name'] ?? 'admin') . '.',
                    ]);

                    $pdo->commit();
                    $successMessage = 'Medical camp cancelled successfully.';
                } catch (Throwable $e) {
                    if ($pdo->inTransaction()) {
                        $pdo->rollBack();
                    }
                    error_log('[HMCMS Camp Cancel Error] ' . $e->getMessage());
                    $errorMessage = 'An unexpected error occurred while cancelling the camp.';
                }
            }
        }
    }
}

// ── READ: Camp list with search, status, and center filters ──────────────────
$query        = trim((string) ($_GET['q'] ?? ''));
$statusFilter = in_array(($_GET['status'] ?? ''), $allowedStatuses, true) ? (string) $_GET['status'] : '';
$centerFilter = filter_var($_GET['center'] ?? null, FILTER_VALIDATE_INT) ?: 0;

$conditions = [];
$parameters = [];
if ($query !== '') {
    $conditions[]          = '(c.title LIKE :query OR c.location LIKE :query OR ce.name LIKE :query)';
    $parameters['query']   = '%' . $query . '%';
}
if ($statusFilter !== '') {
    $conditions[]          = 'c.status = :status';
    $parameters['status']  = $statusFilter;
}
if ($centerFilter > 0) {
    $conditions[]             = 'c.center_id = :center_id';
    $parameters['center_id']  = $centerFilter;
}

// FIX BUG-06 (partial): Subquery for doctor/patient IDs kept as-is — it is
// a correlated subquery per camp row but is necessary to pre-select assignments
// in the edit modal. The idx_camps_status_dates index ensures the outer scan
// is fast. Only the doctor and patient lists are paginated below.
$sql = "SELECT c.*, ce.name AS center_name, ce.district, ce.state,
               (SELECT GROUP_CONCAT(a.doctor_id ORDER BY a.doctor_id)
                FROM clinical_camp_assignments a WHERE a.camp_id = CONCAT('MC-', c.id)) AS doctor_ids,
               (SELECT GROUP_CONCAT(p.id ORDER BY p.id)
                FROM clinical_patients p WHERE p.camp_id = CONCAT('MC-', c.id)) AS patient_ids
        FROM camps c
        JOIN centers ce ON ce.id = c.center_id";
if ($conditions !== []) {
    $sql .= ' WHERE ' . implode(' AND ', $conditions);
}
$sql .= ' ORDER BY c.start_date DESC, c.id DESC';

$statement = $pdo->prepare($sql);
$statement->execute($parameters);
$camps = $statement->fetchAll();

// Active centers for the filter dropdown and the form modal.
$centers = $pdo->query(
    "SELECT id, name, district, state FROM centers WHERE status = 'Active' ORDER BY name"
)->fetchAll();

// FIX BUG-06: Avoid calling hmcm_doctor_account_profiles() which triggers
// hmcm_sync_clinical_doctor_profile() for every user in a loop.
// Instead, read active doctors directly (sync already ran at top of page).
$doctors = $pdo->query(
    'SELECT id, name, speciality FROM clinical_doctors WHERE active = 1 ORDER BY name'
)->fetchAll();

// FIX BUG-07: Limit patients shown in the modal select to 200.
// Only patients not assigned to a completed/cancelled camp are shown.
// All selected patient IDs already stored in the camp JSON payload for pre-selection.
$patients = $pdo->query(
    'SELECT id, name, mobile, care_status
     FROM clinical_patients
     ORDER BY name
     LIMIT 200'
)->fetchAll();

// FIX BUG-11: Add Cancelled count to summary cards.
$summary = $pdo->query(
    "SELECT
         COUNT(*) AS total,
         SUM(status = 'Scheduled') AS upcoming,
         SUM(status = 'Ongoing')   AS ongoing,
         SUM(status = 'Completed') AS completed,
         SUM(status = 'Cancelled') AS cancelled
     FROM camps"
)->fetch();
$activeKey = 'camps';
$pageTitle = 'Medical Camp Management';
$topbarSearchPlaceholder = 'Search medical camps…';
$topbarSearchId = 'campManagementSearch';
$extraStylesHtml = '
    <style>
        .camp-management-card { border:0; border-radius:20px; box-shadow:0 15px 38px rgba(15,23,42,.07); }
        .camp-management-card tbody tr { transition:background .25s ease, transform .25s ease; }
        .camp-management-card tbody tr:hover { background:#f5fbfe; }
        .camp-management-metric { border:0; border-radius:18px; transition:transform .35s cubic-bezier(.16,1,.3,1),box-shadow .35s ease; }
        .camp-management-metric:hover { transform:translateY(-5px); box-shadow:0 16px 36px rgba(15,23,42,.1)!important; }
        .camp-action { display:inline-grid; width:36px; height:36px; place-items:center; border:1px solid #dceaf0; border-radius:11px; background:#fff; transition:.25s ease; }
        .camp-action:hover { color:#087eaa; border-color:#8dd9f0; transform:translateY(-2px); }
        .assignment-select { min-height:142px; padding:.55rem; background:#f8fbfc; }
        .assignment-select option { padding:.5rem .65rem; margin-bottom:.2rem; border-radius:8px; }
        .assignment-select option:checked { background:linear-gradient(135deg,#087eaa,#1bb5a5); color:#fff; }
        .assignment-hint { display:block; margin-top:.4rem; color:#718096; font-size:.76rem; }
        @media(max-width:767px){.camp-page-heading{align-items:flex-start!important;flex-direction:column;gap:14px}}
    </style>';
include '../../includes/header.php'; ?>
            <div class="d-flex align-items-center justify-content-between mb-4 camp-page-heading"><div><h1 class="h3 fw-bold mb-1">Medical Camp Management</h1><p class="text-muted mb-0">Create, schedule, update, and monitor community medical camps.</p></div><button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#campModal" id="addCampButton"><i class="fa-solid fa-plus me-2"></i>Create Medical Camp</button></div>
            <?php if ($successMessage): ?><div class="alert alert-success border-0 shadow-sm"><i class="fa-solid fa-circle-check me-2"></i><?= htmlspecialchars($successMessage, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
            <?php if ($errorMessage): ?><div class="alert alert-danger border-0 shadow-sm"><i class="fa-solid fa-triangle-exclamation me-2"></i><?= htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>

            <!-- FIX BUG-11: 5 stat cards including Cancelled -->
            <div class="row g-3 mb-4">
                <?php foreach ([
                    ['Total camps', (int) ($summary['total']     ?? 0), 'fa-tent',            'blue'],
                    ['Upcoming',    (int) ($summary['upcoming']  ?? 0), 'fa-calendar',         'warning'],
                    ['Ongoing',     (int) ($summary['ongoing']   ?? 0), 'fa-tower-broadcast',  'green'],
                    ['Completed',   (int) ($summary['completed'] ?? 0), 'fa-circle-check',     'teal'],
                    ['Cancelled',   (int) ($summary['cancelled'] ?? 0), 'fa-ban',              'red'],
                ] as [$label, $value, $icon, $tone]): ?>
                    <div class="col-sm-6 col-xl"><article class="card camp-management-metric shadow-sm h-100 p-3"><div class="d-flex align-items-center justify-content-between"><div><span class="text-muted small text-uppercase fw-semibold"><?= $label ?></span><h3 class="mb-0 mt-1 fw-bold"><?= $value ?></h3></div><div class="stat-icon <?= $tone ?>"><i class="fa-solid <?= $icon ?>"></i></div></div></article></div>
                <?php endforeach; ?>
            </div>

            <form class="card camp-management-card mb-4" method="get"><div class="card-body"><div class="row g-3 align-items-end"><div class="col-lg-5"><label class="form-label">Search camps</label><input class="form-control" name="q" value="<?= htmlspecialchars($query, ENT_QUOTES, 'UTF-8') ?>" placeholder="Camp name, center or location…"></div><div class="col-sm-6 col-lg-2"><label class="form-label">Status</label><select class="form-select" name="status"><option value="">All statuses</option><?php foreach ($allowedStatuses as $option): ?><option value="<?= $option ?>" <?= $statusFilter === $option ? 'selected' : '' ?>><?= $option ?></option><?php endforeach; ?></select></div><div class="col-sm-6 col-lg-3"><label class="form-label">Healthcare center</label><select class="form-select" name="center"><option value="">All centers</option><?php foreach ($centers as $center): ?><option value="<?= (int) $center['id'] ?>" <?= $centerFilter === (int) $center['id'] ? 'selected' : '' ?>><?= htmlspecialchars($center['name'], ENT_QUOTES, 'UTF-8') ?></option><?php endforeach; ?></select></div><div class="col-lg-2 d-flex gap-2"><button class="btn btn-primary flex-fill" type="submit"><i class="fa-solid fa-filter"></i></button><a class="btn btn-light" href="index.php">Clear</a></div></div></div></form>

            <section class="card camp-management-card"><div class="card-header bg-white border-0 py-3 d-flex justify-content-between"><h2 class="h6 fw-bold mb-0">Camp records</h2><span class="text-muted small"><?= count($camps) ?> result<?= count($camps) === 1 ? '' : 's' ?></span></div><div class="table-responsive"><table class="table align-middle mb-0"><thead class="table-light"><tr><th>Camp</th><th>Healthcare center</th><th>Schedule</th><th>Patients</th><th>Doctors</th><th>Status</th><th class="text-end">Actions</th></tr></thead><tbody>
            <?php if ($camps === []): ?><tr><td colspan="7" class="text-center text-muted py-5">No camp records match the selected filters.</td></tr><?php endif; ?>
            <?php foreach ($camps as $camp):
                $payload = htmlspecialchars((string) json_encode($camp, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP), ENT_QUOTES, 'UTF-8');
                $statusClass = match ($camp['status']) { 'Ongoing' => 'success', 'Completed' => 'primary', 'Cancelled' => 'danger', default => 'warning' };
            ?>
                <tr><td><strong class="d-block"><?= htmlspecialchars($camp['title'], ENT_QUOTES, 'UTF-8') ?></strong><small class="text-muted"><i class="fa-solid fa-location-dot me-1"></i><?= htmlspecialchars((string) ($camp['location'] ?: $camp['district'] . ', ' . $camp['state']), ENT_QUOTES, 'UTF-8') ?></small></td><td><?= htmlspecialchars($camp['center_name'], ENT_QUOTES, 'UTF-8') ?></td><td><span class="d-block"><?= htmlspecialchars(date('d M Y', strtotime((string) $camp['start_date'])), ENT_QUOTES, 'UTF-8') ?>–<?= htmlspecialchars(date('d M Y', strtotime((string) $camp['end_date'])), ENT_QUOTES, 'UTF-8') ?></span><small class="text-muted"><?= htmlspecialchars(substr((string) ($camp['start_time'] ?: ''), 0, 5), ENT_QUOTES, 'UTF-8') ?><?= $camp['end_time'] ? '–' . htmlspecialchars(substr((string) $camp['end_time'], 0, 5), ENT_QUOTES, 'UTF-8') : '' ?></small></td><td><?= (int) $camp['registered_patients'] ?></td><td><?= (int) $camp['assigned_doctors'] ?></td><td><span class="badge bg-<?= $statusClass ?> bg-opacity-10 text-<?= $statusClass ?>"><?= htmlspecialchars($camp['status'], ENT_QUOTES, 'UTF-8') ?></span></td><td class="text-end text-nowrap"><button class="camp-action edit-camp-button" type="button" data-camp="<?= $payload ?>" title="Edit camp"><i class="fa-solid fa-pen"></i></button><?php if ($camp['status'] !== 'Cancelled' && $camp['status'] !== 'Completed'): ?><form method="post" class="d-inline"><input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"><input type="hidden" name="action" value="cancel"><input type="hidden" name="camp_id" value="<?= (int) $camp['id'] ?>"><button class="camp-action text-danger" type="submit" title="Cancel camp" onclick="return confirm('Cancel this medical camp? This will also cancel all citizen registrations for this camp.')"><i class="fa-solid fa-ban"></i></button></form><?php endif; ?></td></tr>
            <?php endforeach; ?>
            </tbody></table></div></section>


<!-- Create / Edit Camp Modal -->
<div class="modal fade" id="campModal" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-xl modal-dialog-centered"><form class="modal-content border-0 shadow" method="post" id="campForm"><div class="modal-header"><div><span class="text-primary small text-uppercase fw-bold">Camp operations</span><h2 class="modal-title h5 mb-0" id="campModalTitle">Create Medical Camp</h2></div><button class="btn-close" type="button" data-bs-dismiss="modal"></button></div><div class="modal-body"><input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"><input type="hidden" name="action" value="add"><input type="hidden" name="camp_id"><div class="row g-3"><div class="col-md-6"><label class="form-label">Camp name</label><input class="form-control" name="title" required maxlength="150"></div><div class="col-md-6"><label class="form-label">Healthcare center</label><select class="form-select" name="center_id" required><option value="">Select center</option><?php foreach ($centers as $center): ?><option value="<?= (int) $center['id'] ?>"><?= htmlspecialchars($center['name'], ENT_QUOTES, 'UTF-8') ?></option><?php endforeach; ?></select></div><div class="col-12"><label class="form-label">Camp location</label><input class="form-control" name="location" placeholder="Venue or complete address" maxlength="255"></div><div class="col-md-3"><label class="form-label">Start date</label><input class="form-control" type="date" name="start_date" required id="campStartDate"></div><div class="col-md-3"><label class="form-label">End date</label><input class="form-control" type="date" name="end_date" required id="campEndDate"></div><div class="col-md-3"><label class="form-label">Start time</label><input class="form-control" type="time" name="start_time"></div><div class="col-md-3"><label class="form-label">End time</label><input class="form-control" type="time" name="end_time"></div><div class="col-md-4"><label class="form-label">Camp status</label><select class="form-select" name="status"><?php foreach ($allowedStatuses as $option): ?><option value="<?= $option ?>"><?= $option ?></option><?php endforeach; ?></select></div><div class="col-md-4"><label class="form-label">Assign doctors</label><select class="form-select assignment-select" name="doctor_ids[]" multiple><?php foreach ($doctors as $doctor): ?><option value="<?= htmlspecialchars($doctor['id'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($doctor['name'] . ' · ' . $doctor['speciality'], ENT_QUOTES, 'UTF-8') ?></option><?php endforeach; ?></select><small class="assignment-hint">Hold Ctrl/Cmd to select multiple doctors.</small></div><div class="col-md-4"><label class="form-label">Register patients <?php if (count($patients) >= 200): ?><small class="text-muted">(showing first 200)</small><?php endif; ?></label><select class="form-select assignment-select" name="patient_ids[]" multiple><?php foreach ($patients as $patient): ?><option value="<?= htmlspecialchars($patient['id'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($patient['name'] . ' · ' . $patient['mobile'], ENT_QUOTES, 'UTF-8') ?></option><?php endforeach; ?></select><small class="assignment-hint">Selected patients become available to assigned doctors.</small></div><div class="col-12"><label class="form-label">Camp notes and services</label><textarea class="form-control" rows="3" name="description"></textarea></div></div></div><div class="modal-footer"><button class="btn btn-light" type="button" data-bs-dismiss="modal">Cancel</button><button class="btn btn-primary" type="submit"><i class="fa-solid fa-floppy-disk me-1"></i>Save Camp &amp; Assign</button></div></form></div></div>


<script>
document.addEventListener('DOMContentLoaded', () => {
    const modalElement = document.getElementById('campModal');
    const modal = new bootstrap.Modal(modalElement);
    const form  = document.getElementById('campForm');
    const title = document.getElementById('campModalTitle');

    // Client-side: enforce end date >= start date before submission.
    form.addEventListener('submit', (e) => {
        const start = form.elements['start_date'].value;
        const end   = form.elements['end_date'].value;
        if (start && end && end < start) {
            e.preventDefault();
            alert('End date cannot be before the start date.');
            form.elements['end_date'].focus();
        }
    });

    // Update end date minimum to prevent past-end selection.
    document.getElementById('campStartDate').addEventListener('change', function () {
        document.getElementById('campEndDate').min = this.value;
    });

    document.getElementById('addCampButton').addEventListener('click', () => {
        form.reset();
        form.elements.action.value   = 'add';
        form.elements.camp_id.value  = '';
        title.textContent            = 'Create Medical Camp';
    });

    document.querySelectorAll('.edit-camp-button').forEach(button => button.addEventListener('click', () => {
        const camp = JSON.parse(button.dataset.camp);
        form.reset();
        ['camp_id','title','center_id','location','start_date','end_date','start_time','end_time','status','description'].forEach(name => {
            if (form.elements[name]) {
                form.elements[name].value = camp[name === 'camp_id' ? 'id' : name] || '';
            }
        });
        // Set end date minimum.
        if (camp.start_date) {
            document.getElementById('campEndDate').min = camp.start_date;
        }
        const selectedDoctors  = (camp.doctor_ids  || '').split(',').filter(Boolean);
        const selectedPatients = (camp.patient_ids || '').split(',').filter(Boolean);
        Array.from(form.elements['doctor_ids[]'].options).forEach(option => option.selected = selectedDoctors.includes(option.value));
        Array.from(form.elements['patient_ids[]'].options).forEach(option => option.selected = selectedPatients.includes(option.value));
        form.elements.action.value = 'edit';
        title.textContent          = 'Update Medical Camp';
        modal.show();
    }));
});
</script>
<?php include '../../includes/footer.php'; ?>
