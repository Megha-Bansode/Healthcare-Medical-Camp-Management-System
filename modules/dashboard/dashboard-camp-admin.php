<?php
require_once '../../config/database.php';
require_once '../../includes/session.php';
require_once '../../includes/authenticated_layout.php';
require_once '../../includes/platform_schema.php';
check_auth(['camp-admin']);
initialize_platform_schema($pdo);
$campSummary = $pdo->query(
    "SELECT COUNT(*) AS total,
            SUM(status = 'Scheduled') AS upcoming,
            SUM(status = 'Ongoing') AS ongoing,
            SUM(status = 'Completed') AS completed,
            COALESCE(SUM(registered_patients), 0) AS registered_patients,
            COALESCE(SUM(assigned_doctors), 0) AS assigned_doctors
     FROM camps"
)->fetch();

$activeKey = 'dashboard';
$pageTitle = 'Camp Admin Dashboard';
$topbarSearchPlaceholder = 'Search camp operations…';
$topbarSearchId = 'campDashboardSearch';
include '../../includes/header.php';
?>

                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
                    <div>
                        <h4 class="mb-1 text-dark fw-bold">Camp Operations Dashboard</h4>
                        <p class="text-muted mb-0">Welcome back, <?= htmlspecialchars($_SESSION['full_name']); ?>!</p>
                    </div>
                    <a class="btn btn-primary" href="../camps/index.php"><i class="fa-solid fa-plus me-2"></i>Create Medical Camp</a>
                </div>

                <!-- Stats Grid -->
                <div class="row g-3 mb-4">
                    <div class="col-sm-6 col-xl-3">
                        <div class="card stat-card blue h-100 p-3">
                            <span class="text-muted small text-uppercase">Total Camps</span>
                            <h3 class="mb-0 mt-1 fw-bold"><?= (int) ($campSummary['total'] ?? 0) ?></h3>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-3">
                        <div class="card stat-card green h-100 p-3">
                            <span class="text-muted small text-uppercase">Upcoming Camps</span>
                            <h3 class="mb-0 mt-1 fw-bold"><?= (int) ($campSummary['upcoming'] ?? 0) ?></h3>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-3">
                        <div class="card stat-card teal h-100 p-3">
                            <span class="text-muted small text-uppercase">Ongoing Camps</span>
                            <h3 class="mb-0 mt-1 fw-bold"><?= (int) ($campSummary['ongoing'] ?? 0) ?></h3>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-3">
                        <div class="card stat-card warning h-100 p-3">
                            <span class="text-muted small text-uppercase">Completed Camps</span>
                            <h3 class="mb-0 mt-1 fw-bold"><?= (int) ($campSummary['completed'] ?? 0) ?></h3>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-3">
                        <div class="card stat-card blue h-100 p-3">
                            <span class="text-muted small text-uppercase">Registered Patients</span>
                            <h3 class="mb-0 mt-1 fw-bold"><?= number_format((int) ($campSummary['registered_patients'] ?? 0)) ?></h3>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-3">
                        <div class="card stat-card green h-100 p-3">
                            <span class="text-muted small text-uppercase">Assigned Doctors</span>
                            <h3 class="mb-0 mt-1 fw-bold"><?= (int) ($campSummary['assigned_doctors'] ?? 0) ?></h3>
                        </div>
                    </div>
                </div>
<?php include '../../includes/footer.php'; ?>
