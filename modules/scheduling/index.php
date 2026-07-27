<?php
declare(strict_types=1);

require_once '../../config/database.php';
require_once '../../includes/session.php';
require_once '../../includes/platform_schema.php';
require_once '../../includes/clinical_profile_sync.php';
require_once '../../includes/resource_page.php';
check_auth(['camp-admin', 'super-admin']);
initialize_platform_schema($pdo);
hmcm_initialize_clinical_database($pdo);
$doctors = hmcm_doctor_account_profiles($pdo);

$_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals((string) $_SESSION['csrf_token'], (string) ($_POST['csrf_token'] ?? ''))) {
        exit('Security validation failed.');
    }
    $action = (string) ($_POST['action'] ?? '');
    $campId = filter_var($_POST['camp_id'] ?? null, FILTER_VALIDATE_INT);
    $doctorId = trim((string) ($_POST['doctor_id'] ?? ''));
    try {
        if ($action === 'save' && $campId && $doctorId !== '') {
            $campStatement = $pdo->prepare('SELECT id, title, location, start_date, status FROM camps WHERE id = :id');
            $campStatement->execute(['id' => $campId]);
            $camp = $campStatement->fetch();
            $doctorStatement = $pdo->prepare('SELECT id FROM clinical_doctors WHERE id = :id AND active = 1');
            $doctorStatement->execute(['id' => $doctorId]);
            if (!$camp || !$doctorStatement->fetch()) {
                throw new RuntimeException('Select a valid camp and doctor.');
            }
            $clinicalCampId = 'MC-' . $campId;
            $pdo->prepare(
                'INSERT INTO clinical_camps (id,name,location,camp_date,status)
                 VALUES (:id,:name,:location,:camp_date,:status)
                 ON DUPLICATE KEY UPDATE name=VALUES(name),location=VALUES(location),camp_date=VALUES(camp_date),status=VALUES(status)'
            )->execute([
                'id' => $clinicalCampId, 'name' => $camp['title'],
                'location' => $camp['location'] ?: 'Healthcare center',
                'camp_date' => $camp['start_date'], 'status' => $camp['status'],
            ]);
            $pdo->prepare(
                'INSERT INTO clinical_camp_assignments
                    (camp_id,doctor_id,duty_role,shift_start,shift_end,patient_capacity,notes)
                 VALUES (:camp_id,:doctor_id,:duty_role,NULLIF(:shift_start,""),NULLIF(:shift_end,""),:capacity,:notes)
                 ON DUPLICATE KEY UPDATE duty_role=VALUES(duty_role),shift_start=VALUES(shift_start),
                    shift_end=VALUES(shift_end),patient_capacity=VALUES(patient_capacity),notes=VALUES(notes)'
            )->execute([
                'camp_id' => $clinicalCampId, 'doctor_id' => $doctorId,
                'duty_role' => trim((string) ($_POST['duty_role'] ?? 'Consulting Doctor')) ?: 'Consulting Doctor',
                'shift_start' => trim((string) ($_POST['shift_start'] ?? '')),
                'shift_end' => trim((string) ($_POST['shift_end'] ?? '')),
                'capacity' => max(0, (int) ($_POST['patient_capacity'] ?? 0)),
                'notes' => trim((string) ($_POST['notes'] ?? '')),
            ]);
            $pdo->prepare(
                "UPDATE camps SET assigned_doctors=(SELECT COUNT(*) FROM clinical_camp_assignments WHERE camp_id=:clinical_id) WHERE id=:id"
            )->execute(['clinical_id' => $clinicalCampId, 'id' => $campId]);
            $message = 'Doctor schedule saved successfully.';
        } elseif ($action === 'remove' && $campId && $doctorId !== '') {
            $pdo->prepare('DELETE FROM clinical_camp_assignments WHERE camp_id=:camp_id AND doctor_id=:doctor_id')
                ->execute(['camp_id' => 'MC-' . $campId, 'doctor_id' => $doctorId]);
            $pdo->prepare(
                "UPDATE camps SET assigned_doctors=(SELECT COUNT(*) FROM clinical_camp_assignments WHERE camp_id=:clinical_id) WHERE id=:id"
            )->execute(['clinical_id' => 'MC-' . $campId, 'id' => $campId]);
            $message = 'Doctor removed from the camp schedule.';
        }
    } catch (Throwable $exception) {
        $error = $exception->getMessage();
    }
}

$query = trim((string) ($_GET['q'] ?? ''));
$status = trim((string) ($_GET['status'] ?? ''));
$params = [];
$where = [];
if ($query !== '') {
    $where[] = '(c.title LIKE :query OR d.name LIKE :query OR a.duty_role LIKE :query)';
    $params['query'] = '%' . $query . '%';
}
if ($status !== '') {
    $where[] = 'c.status = :status';
    $params['status'] = $status;
}
$sql = "SELECT a.*,c.id AS main_camp_id,c.title,c.location,c.start_date,c.status,d.name AS doctor_name,d.speciality
        FROM clinical_camp_assignments a
        JOIN clinical_camps cc ON cc.id=a.camp_id
        JOIN camps c ON a.camp_id=CONCAT('MC-',c.id)
        JOIN clinical_doctors d ON d.id=a.doctor_id";
if ($where) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}
$sql .= ' ORDER BY c.start_date DESC,d.name';
$statement = $pdo->prepare($sql);
$statement->execute($params);
$schedules = $statement->fetchAll();
$camps = $pdo->query("SELECT id,title,start_date,status FROM camps WHERE status <> 'Cancelled' ORDER BY start_date DESC")->fetchAll();
$summary = [
    'total' => count($schedules),
    'doctors' => count(array_unique(array_column($schedules, 'doctor_id'))),
    'upcoming' => count(array_filter($schedules, static fn($row) => $row['start_date'] >= date('Y-m-d'))),
];

resource_page_head('Doctor Scheduling');
resource_page_start('scheduling', 'Doctor Scheduling', 'Assign doctors, configure shifts, roles, and consultation capacity.', '<button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#scheduleModal"><i class="fa-solid fa-plus me-2"></i>Add Schedule</button>');
?>
<?php if ($message): ?><div class="alert alert-success border-0 shadow-sm"><?= resource_escape($message) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger border-0 shadow-sm"><?= resource_escape($error) ?></div><?php endif; ?>
<div class="row g-3 mb-4"><?php foreach ([['Schedules',$summary['total'],'fa-calendar-check','blue'],['Scheduled doctors',$summary['doctors'],'fa-user-doctor','teal'],['Upcoming shifts',$summary['upcoming'],'fa-clock','warning']] as [$label,$value,$icon,$tone]): ?><div class="col-md-4"><div class="card resource-metric shadow-sm p-3"><div class="d-flex justify-content-between align-items-center"><div><small class="text-muted text-uppercase fw-semibold"><?= resource_escape($label) ?></small><h3 class="mb-0"><?= $value ?></h3></div><div class="stat-icon <?= $tone ?>"><i class="fa-solid <?= $icon ?>"></i></div></div></div></div><?php endforeach; ?></div>
<form class="card resource-card mb-4" method="get"><div class="card-body row g-3 align-items-end"><div class="col-md-7"><label class="form-label">Search schedules</label><input class="form-control" name="q" value="<?= resource_escape($query) ?>" placeholder="Camp, doctor, speciality or duty role…"></div><div class="col-md-3"><label class="form-label">Camp status</label><select class="form-select" name="status"><option value="">All statuses</option><?php foreach (['Scheduled','Ongoing','Completed'] as $option): ?><option <?= $status===$option?'selected':'' ?>><?= $option ?></option><?php endforeach; ?></select></div><div class="col-md-2"><button class="btn btn-primary w-100">Filter</button></div></div></form>
<section class="card resource-card"><div class="table-responsive"><table class="table align-middle mb-0"><thead class="table-light"><tr><th>Doctor</th><th>Camp</th><th>Duty</th><th>Shift</th><th>Capacity</th><th>Status</th><th></th></tr></thead><tbody>
<?php if (!$schedules): ?><tr><td colspan="7" class="text-center text-muted py-5">No doctor schedules found.</td></tr><?php endif; ?>
<?php foreach ($schedules as $row): ?><tr><td><strong><?= resource_escape($row['doctor_name']) ?></strong><small class="d-block text-muted"><?= resource_escape($row['speciality']) ?></small></td><td><strong><?= resource_escape($row['title']) ?></strong><small class="d-block text-muted"><?= resource_escape($row['location']) ?></small></td><td><?= resource_escape($row['duty_role']) ?></td><td><?= resource_escape(substr((string)$row['shift_start'],0,5)) ?>–<?= resource_escape(substr((string)$row['shift_end'],0,5)) ?></td><td><?= (int)$row['patient_capacity'] ?></td><td><span class="badge bg-primary bg-opacity-10 text-primary"><?= resource_escape($row['status']) ?></span></td><td><form method="post"><input type="hidden" name="csrf_token" value="<?= resource_escape($_SESSION['csrf_token']) ?>"><input type="hidden" name="action" value="remove"><input type="hidden" name="camp_id" value="<?= (int)$row['main_camp_id'] ?>"><input type="hidden" name="doctor_id" value="<?= resource_escape($row['doctor_id']) ?>"><button class="resource-action text-danger" title="Remove"><i class="fa-solid fa-user-minus"></i></button></form></td></tr><?php endforeach; ?>
</tbody></table></div></section>
<div class="modal fade" id="scheduleModal" tabindex="-1"><div class="modal-dialog modal-lg modal-dialog-centered"><form method="post" class="modal-content border-0 shadow"><div class="modal-header"><h2 class="modal-title h5">Schedule Doctor</h2><button class="btn-close" data-bs-dismiss="modal" type="button"></button></div><div class="modal-body"><input type="hidden" name="csrf_token" value="<?= resource_escape($_SESSION['csrf_token']) ?>"><input type="hidden" name="action" value="save"><div class="row g-3"><div class="col-md-6"><label class="form-label">Medical camp</label><select class="form-select" name="camp_id" required><option value="">Select camp</option><?php foreach($camps as $camp): ?><option value="<?= (int)$camp['id'] ?>"><?= resource_escape($camp['title'].' · '.$camp['start_date']) ?></option><?php endforeach; ?></select></div><div class="col-md-6"><label class="form-label">Doctor</label><select class="form-select" name="doctor_id" required><option value="">Select doctor</option><?php foreach($doctors as $doctor): ?><option value="<?= resource_escape($doctor['id']) ?>"><?= resource_escape($doctor['name'].' · '.$doctor['speciality']) ?></option><?php endforeach; ?></select></div><div class="col-md-6"><label class="form-label">Duty role</label><input class="form-control" name="duty_role" value="Consulting Doctor" required></div><div class="col-md-3"><label class="form-label">Shift start</label><input class="form-control" type="time" name="shift_start"></div><div class="col-md-3"><label class="form-label">Shift end</label><input class="form-control" type="time" name="shift_end"></div><div class="col-md-4"><label class="form-label">Patient capacity</label><input class="form-control" type="number" min="0" name="patient_capacity" value="25"></div><div class="col-md-8"><label class="form-label">Instructions</label><input class="form-control" name="notes" placeholder="Desk, services, or preparation notes"></div></div></div><div class="modal-footer"><button class="btn btn-light" data-bs-dismiss="modal" type="button">Cancel</button><button class="btn btn-primary">Save Schedule</button></div></form></div></div>
<?php resource_page_end(); ?>
