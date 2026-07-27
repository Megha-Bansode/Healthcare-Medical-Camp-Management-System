<?php
require_once '../../config/database.php';
require_once '../../includes/session.php';
require_once '../../includes/authenticated_layout.php';
require_once '../../includes/platform_schema.php';
require_once '../../includes/resource_schema.php';
require_once '../../includes/health_worker_schema.php';
check_auth(['health-worker']);
initialize_platform_schema($pdo);
initialize_camp_resource_schema($pdo);
initialize_health_worker_schema($pdo);
$patientSummary = $pdo->query(
    "SELECT COUNT(*) registered,
            SUM(verification_status='Verified') verified,
            SUM(attendance_status='Present' AND attendance_date=CURDATE()) present
     FROM clinical_patients"
)->fetch();
$workerId = (int) ($_SESSION['user_id'] ?? 0);
$statement = $pdo->prepare('SELECT COUNT(*) FROM camp_worker_assignments WHERE user_id=:worker');
$statement->execute(['worker'=>$workerId]);
$assignedCamps = (int) $statement->fetchColumn();
$statement = $pdo->prepare('SELECT COUNT(*) FROM camp_assistance_tasks WHERE worker_id=:worker AND activity_date=CURDATE()');
$statement->execute(['worker'=>$workerId]);
$dailyActivities = (int) $statement->fetchColumn();
$statement = $pdo->prepare(
    'SELECT c.title,c.location,c.start_date,c.status,a.duty_role,a.shift_start,a.shift_end
     FROM camp_worker_assignments a JOIN camps c ON c.id=a.camp_id
     WHERE a.user_id=:worker ORDER BY c.start_date DESC LIMIT 5'
);
$statement->execute(['worker'=>$workerId]);
$workerCamps = $statement->fetchAll();

$activeKey = 'dashboard';
$pageTitle = 'Health Worker Dashboard';
$topbarSearchPlaceholder = 'Search patient files…';
$topbarSearchId = 'healthWorkerDashboardSearch';
include '../../includes/header.php';
?>
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="mb-1 text-dark fw-bold">Health Worker Field Desk</h4>
                        <p class="text-muted mb-0">Welcome back, <?= htmlspecialchars($_SESSION['full_name']); ?>!</p>
                    </div>
                </div>

                <!-- Stats Grid -->
                <div class="row g-3 mb-4">
                    <div class="col-sm-6 col-xl-3">
                        <div class="card stat-card blue h-100 p-3">
                            <span class="text-muted small text-uppercase">Total Registrations</span>
                            <h3 class="mb-0 mt-1 fw-bold"><?= (int) ($patientSummary['registered'] ?? 0) ?></h3>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-3">
                        <div class="card stat-card green h-100 p-3">
                            <span class="text-muted small text-uppercase">Verified Patients</span>
                            <h3 class="mb-0 mt-1 fw-bold"><?= (int) ($patientSummary['verified'] ?? 0) ?></h3>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-3">
                        <div class="card stat-card teal h-100 p-3">
                            <span class="text-muted small text-uppercase">Checked-In Patients</span>
                            <h3 class="mb-0 mt-1 fw-bold"><?= (int) ($patientSummary['present'] ?? 0) ?></h3>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-3">
                        <div class="card stat-card purple h-100 p-3">
                            <span class="text-muted small text-uppercase">Assigned Camps</span>
                            <h3 class="mb-0 mt-1 fw-bold"><?= $assignedCamps ?></h3>
                            <small class="text-muted"><?= $dailyActivities ?> activities today</small>
                        </div>
                    </div>
                </div>

                <div class="row g-4">
                    <div class="col-xl-8">
                        <section class="card border-0 shadow-sm h-100">
                            <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                                <h5 class="mb-0 fw-bold">Assigned Medical Camps</h5>
                                <a href="../camp-assistance/index.php" class="btn btn-sm btn-light">Manage activities</a>
                            </div>
                            <div class="table-responsive">
                                <table class="table align-middle mb-0">
                                    <thead class="table-light"><tr><th>Camp</th><th>Date</th><th>Responsibility</th><th>Shift</th><th>Status</th></tr></thead>
                                    <tbody>
                                    <?php if (!$workerCamps): ?><tr><td colspan="5" class="text-center text-muted py-4">No camps assigned yet.</td></tr><?php endif; ?>
                                    <?php foreach ($workerCamps as $camp): ?><tr>
                                        <td><strong><?= htmlspecialchars($camp['title'], ENT_QUOTES, 'UTF-8') ?></strong><small class="d-block text-muted"><?= htmlspecialchars((string)$camp['location'], ENT_QUOTES, 'UTF-8') ?></small></td>
                                        <td><?= htmlspecialchars((string)$camp['start_date'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars((string)$camp['duty_role'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars(substr((string)$camp['shift_start'],0,5), ENT_QUOTES, 'UTF-8') ?>–<?= htmlspecialchars(substr((string)$camp['shift_end'],0,5), ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><span class="badge bg-primary bg-opacity-10 text-primary"><?= htmlspecialchars((string)$camp['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                    </tr><?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </section>
                    </div>
                    <div class="col-xl-4">
                        <section class="card border-0 shadow-sm h-100 p-4">
                            <h5 class="fw-bold">Quick Actions</h5>
                            <div class="d-grid gap-2 mt-3">
                                <a class="btn btn-primary" href="../patient-registration/index.php"><i class="fa-solid fa-user-plus me-2"></i>Register Patient</a>
                                <a class="btn btn-light" href="../patient-verification/index.php"><i class="fa-solid fa-user-check me-2"></i>Verify Patients</a>
                                <a class="btn btn-light" href="../patient-attendance/index.php"><i class="fa-solid fa-clipboard-check me-2"></i>Mark Attendance</a>
                                <a class="btn btn-light" href="../patient-update/index.php"><i class="fa-solid fa-user-pen me-2"></i>Update Patient</a>
                            </div>
                        </section>
                    </div>
                </div>
<?php include '../../includes/footer.php'; ?>
