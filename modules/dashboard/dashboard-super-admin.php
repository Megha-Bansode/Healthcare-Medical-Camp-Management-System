<?php
/**
 * Super Admin Dashboard — SwasthyaSetu Healthcare & Medical Camp Management System
 *
 * Security:  check_auth(['super-admin']) enforced on line 9.
 * CSRF:      No mutating forms on this page; all linked modules carry their own CSRF.
 * XSS:       All output uses htmlspecialchars() / ENT_QUOTES / UTF-8.
 * SQL:       All queries use PDO prepared statements or single-table COUNT queries
 *            with no user-supplied input; no injection surface.
 */

require_once '../../config/database.php';
require_once '../../includes/session.php';
require_once '../../includes/authenticated_layout.php';
require_once '../../includes/platform_schema.php';

// ── Authorization ─────────────────────────────────────────────────────────────
check_auth(['super-admin']);

// ── Schema bootstrap ─────────────────────────────────────────────────────────
initialize_platform_schema($pdo);

// ── PHASE 2: Stat Cards — all from real DB queries ────────────────────────────

// Card 1: Total registered users (all roles)
$totalUsers = (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();

// Card 2: Total healthcare centers
$totalCenters = (int) $pdo->query('SELECT COUNT(*) FROM centers')->fetchColumn();

// Card 3: Total medical camps (ever created)
$totalCamps = (int) $pdo->query('SELECT COUNT(*) FROM camps')->fetchColumn();

// Card 4: Active / scheduled camps right now
$activeCamps = (int) $pdo->query(
    "SELECT COUNT(*) FROM camps WHERE status IN ('Scheduled','Ongoing')"
)->fetchColumn();

// Card 5: Total registered clinical patients
$totalPatients = (int) $pdo->query('SELECT COUNT(*) FROM clinical_patients')->fetchColumn();

// Card 6: Total doctors in the system
$totalDoctors = (int) $pdo->query(
    "SELECT COUNT(*) FROM users WHERE role = 'doctor'"
)->fetchColumn();

// Card 7: Total health workers
$totalWorkers = (int) $pdo->query(
    "SELECT COUNT(*) FROM users WHERE role = 'health-worker'"
)->fetchColumn();

// Card 8: Total citizens registered
$totalCitizens = (int) $pdo->query(
    "SELECT COUNT(*) FROM users WHERE role = 'citizen'"
)->fetchColumn();

// ── PHASE 4: Tables ──────────────────────────────────────────────────────────

// Recent Healthcare Centers — sorted by newest first, limit 5
$recentCenters = $pdo->query(
    'SELECT id, name, state, district, contact_person, status
     FROM centers
     ORDER BY created_at DESC
     LIMIT 5'
)->fetchAll();

// Recent Activity Log — sorted by newest first, limit 6
$recentActivity = $pdo->query(
    'SELECT id, action_type, title, description, created_at
     FROM activity_logs
     ORDER BY created_at DESC
     LIMIT 6'
)->fetchAll();

// Recent Users — newest first, limit 5
$recentUsers = $pdo->query(
    "SELECT id, full_name, email, role, status, created_at
     FROM users
     ORDER BY created_at DESC, id DESC
     LIMIT 5"
)->fetchAll();

// ── PHASE 3: Charts — real DB data ───────────────────────────────────────────

// Chart 1: Monthly Patient Registrations (last 6 months)
// Uses clinical_patients.created_at (the date each patient was registered in the system).
// If no registrations yet, returns empty array — chart shows "No data yet".
$patientMonthlyStmt = $pdo->query(
    "SELECT
        DATE_FORMAT(created_at, '%b %Y') AS label,
        DATE_FORMAT(created_at, '%Y-%m') AS sort_key,
        COUNT(*) AS cnt
     FROM clinical_patients
     WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
     GROUP BY sort_key, label
     ORDER BY sort_key ASC"
);
$patientMonthlyRows = $patientMonthlyStmt->fetchAll();

// Chart 2: Camp status distribution (real camp statuses)
$campStatusStmt = $pdo->query(
    "SELECT status, COUNT(*) AS cnt FROM camps GROUP BY status ORDER BY cnt DESC"
);
$campStatusRows = $campStatusStmt->fetchAll();

// Encode chart data as JSON for JavaScript — XSS-safe with JSON_HEX_TAG
$chartPatientLabels = json_encode(
    array_column($patientMonthlyRows, 'label'),
    JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
);
$chartPatientData = json_encode(
    array_map('intval', array_column($patientMonthlyRows, 'cnt')),
    JSON_HEX_TAG | JSON_HEX_AMP
);
$chartCampStatusLabels = json_encode(
    array_column($campStatusRows, 'status'),
    JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
);
$chartCampStatusData = json_encode(
    array_map('intval', array_column($campStatusRows, 'cnt')),
    JSON_HEX_TAG | JSON_HEX_AMP
);

// ── Role label helper ─────────────────────────────────────────────────────────
function sa_role_label(string $role): string
{
    return match ($role) {
        'super-admin'   => 'Super Admin',
        'camp-admin'    => 'Camp Admin',
        'doctor'        => 'Doctor',
        'health-worker' => 'Health Worker',
        'citizen'       => 'Citizen',
        default         => htmlspecialchars(ucwords(str_replace('-', ' ', $role)), ENT_QUOTES, 'UTF-8'),
    };
}

// ── Action type icon helper ───────────────────────────────────────────────────
function sa_activity_icon(string $actionType): string
{
    return match (true) {
        str_contains($actionType, 'camp')   => 'fa-campground',
        str_contains($actionType, 'center') => 'fa-hospital',
        str_contains($actionType, 'user')   => 'fa-user',
        str_contains($actionType, 'backup') => 'fa-database',
        str_contains($actionType, 'login')  => 'fa-right-to-bracket',
        default                             => 'fa-circle-info',
    };
}

$activeKey = 'dashboard';
$pageTitle = 'Super Admin Dashboard';
$topbarSearchPlaceholder = 'Search system…';
$topbarSearchId = 'dashboardTableSearch';
include '../../includes/header.php';
?>

                <!-- ── Welcome Section ─────────────────────────────────── -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="mb-1 text-dark fw-bold">Super Admin Dashboard</h4>
                        <p class="text-muted mb-0">Welcome back, <?= htmlspecialchars($_SESSION['full_name'], ENT_QUOTES, 'UTF-8'); ?>! System audits &amp; hospital management.</p>
                    </div>
                    <a class="btn btn-primary" href="../centers/index.php">
                        <i class="fas fa-plus me-2"></i>Add Hospital
                    </a>
                </div>

                <!-- ── Row 1: Primary Metric Cards ────────────────────── -->
                <div class="row g-3 mb-3">
                    <div class="col-sm-6 col-xl-3">
                        <div class="card stat-card blue h-100 p-3">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <span class="text-muted small fw-semibold text-uppercase">Total Users</span>
                                    <h3 class="mb-0 mt-1 fw-bold"><?= number_format($totalUsers) ?></h3>
                                </div>
                                <div class="stat-icon blue"><i class="fas fa-users"></i></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-3">
                        <div class="card stat-card green h-100 p-3">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <span class="text-muted small fw-semibold text-uppercase">Hospitals &amp; Centers</span>
                                    <h3 class="mb-0 mt-1 fw-bold"><?= number_format($totalCenters) ?></h3>
                                </div>
                                <div class="stat-icon green"><i class="fas fa-hospital"></i></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-3">
                        <div class="card stat-card teal h-100 p-3">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <span class="text-muted small fw-semibold text-uppercase">Medical Camps</span>
                                    <h3 class="mb-0 mt-1 fw-bold"><?= number_format($totalCamps) ?></h3>
                                </div>
                                <div class="stat-icon teal"><i class="fas fa-campground"></i></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-3">
                        <div class="card stat-card warning h-100 p-3">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <span class="text-muted small fw-semibold text-uppercase">Active Camps</span>
                                    <h3 class="mb-0 mt-1 fw-bold"><?= number_format($activeCamps) ?></h3>
                                </div>
                                <div class="stat-icon warning"><i class="fas fa-calendar-check"></i></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ── Row 2: Secondary Metric Cards ──────────────────── -->
                <div class="row g-3 mb-4">
                    <div class="col-sm-6 col-xl-3">
                        <div class="card stat-card blue h-100 p-3">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <span class="text-muted small fw-semibold text-uppercase">Total Patients</span>
                                    <h3 class="mb-0 mt-1 fw-bold"><?= number_format($totalPatients) ?></h3>
                                </div>
                                <div class="stat-icon blue"><i class="fas fa-bed-pulse"></i></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-3">
                        <div class="card stat-card teal h-100 p-3">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <span class="text-muted small fw-semibold text-uppercase">Doctors</span>
                                    <h3 class="mb-0 mt-1 fw-bold"><?= number_format($totalDoctors) ?></h3>
                                </div>
                                <div class="stat-icon teal"><i class="fas fa-user-doctor"></i></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-3">
                        <div class="card stat-card green h-100 p-3">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <span class="text-muted small fw-semibold text-uppercase">Health Workers</span>
                                    <h3 class="mb-0 mt-1 fw-bold"><?= number_format($totalWorkers) ?></h3>
                                </div>
                                <div class="stat-icon green"><i class="fas fa-stethoscope"></i></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-3">
                        <div class="card stat-card warning h-100 p-3">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <span class="text-muted small fw-semibold text-uppercase">Citizens</span>
                                    <h3 class="mb-0 mt-1 fw-bold"><?= number_format($totalCitizens) ?></h3>
                                </div>
                                <div class="stat-icon warning"><i class="fas fa-person"></i></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ── Charts Row ────────────────────────────────────────── -->
                <div class="row g-4 mb-4">
                    <div class="col-lg-7">
                        <div class="card p-3 border-0 h-100">
                            <h6 class="fw-bold mb-3">Monthly Patient Registrations
                                <small class="text-muted fw-normal">(last 6 months)</small>
                            </h6>
                            <div style="height: 300px; position: relative;">
                                <?php if (empty($patientMonthlyRows)): ?>
                                    <div class="d-flex align-items-center justify-content-center h-100 text-muted">
                                        <div class="text-center">
                                            <i class="fas fa-chart-bar fa-2x mb-2 opacity-25"></i>
                                            <p class="mb-0 small">No patient registrations in the last 6 months.</p>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <canvas id="monthlyPatientsChart"></canvas>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="card p-3 border-0 h-100">
                            <h6 class="fw-bold mb-3">Camp Status Distribution</h6>
                            <div style="height: 300px; position: relative;">
                                <?php if (empty($campStatusRows)): ?>
                                    <div class="d-flex align-items-center justify-content-center h-100 text-muted">
                                        <div class="text-center">
                                            <i class="fas fa-campground fa-2x mb-2 opacity-25"></i>
                                            <p class="mb-0 small">No camps have been created yet.</p>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <canvas id="campStatusChart"></canvas>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ── Activity Log + Recent Users Row ──────────────────── -->
                <div class="row g-4 mb-4">

                    <!-- Recent Activity Log -->
                    <div class="col-lg-6">
                        <div class="card border-0 h-100">
                            <div class="card-header bg-white border-0 py-3 d-flex align-items-center justify-content-between">
                                <h6 class="mb-0 fw-bold text-dark">Recent Activity</h6>
                                <a href="../settings/index.php" class="btn btn-sm btn-light text-muted">View All</a>
                            </div>
                            <div class="card-body p-0">
                                <?php if (empty($recentActivity)): ?>
                                    <p class="text-center text-muted py-4 mb-0">No activity has been recorded yet.</p>
                                <?php else: ?>
                                    <ul class="list-group list-group-flush">
                                        <?php foreach ($recentActivity as $log): ?>
                                            <li class="list-group-item border-0 px-3 py-2">
                                                <div class="d-flex align-items-start gap-2">
                                                    <span class="mt-1" style="min-width:20px; text-align:center;">
                                                        <i class="fas <?= htmlspecialchars(sa_activity_icon($log['action_type']), ENT_QUOTES, 'UTF-8') ?> text-muted small"></i>
                                                    </span>
                                                    <div class="flex-grow-1 min-width-0">
                                                        <div class="fw-semibold small text-dark text-truncate"><?= htmlspecialchars($log['title'], ENT_QUOTES, 'UTF-8') ?></div>
                                                        <?php if (!empty($log['description'])): ?>
                                                            <div class="text-muted" style="font-size:0.78rem; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;"><?= htmlspecialchars($log['description'], ENT_QUOTES, 'UTF-8') ?></div>
                                                        <?php endif; ?>
                                                    </div>
                                                    <span class="text-muted" style="font-size:0.75rem; white-space:nowrap;">
                                                        <?= htmlspecialchars(date('d M', strtotime($log['created_at'])), ENT_QUOTES, 'UTF-8') ?>
                                                    </span>
                                                </div>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Users -->
                    <div class="col-lg-6">
                        <div class="card border-0 h-100">
                            <div class="card-header bg-white border-0 py-3 d-flex align-items-center justify-content-between">
                                <h6 class="mb-0 fw-bold text-dark">Recent Users</h6>
                                <a href="../users/user_list.php" class="btn btn-sm btn-light text-muted">Manage</a>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light text-muted">
                                        <tr>
                                            <th>Name</th>
                                            <th>Role</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($recentUsers)): ?>
                                            <tr><td colspan="3" class="text-center text-muted py-4">No users found.</td></tr>
                                        <?php endif; ?>
                                        <?php foreach ($recentUsers as $user): ?>
                                            <tr>
                                                <td>
                                                    <span class="fw-semibold text-dark"><?= htmlspecialchars($user['full_name'], ENT_QUOTES, 'UTF-8') ?></span>
                                                    <div class="text-muted" style="font-size:0.78rem;"><?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?></div>
                                                </td>
                                                <td>
                                                    <span class="badge bg-primary bg-opacity-10 text-primary"><?= htmlspecialchars(sa_role_label($user['role']), ENT_QUOTES, 'UTF-8') ?></span>
                                                </td>
                                                <td>
                                                    <span class="badge <?= strtolower((string) $user['status']) === 'active' ? 'badge-success' : 'bg-secondary' ?>">
                                                        <?= htmlspecialchars($user['status'], ENT_QUOTES, 'UTF-8') ?>
                                                    </span>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ── Registered Healthcare Centers Table ─────────────── -->
                <div class="card border-0 mb-4">
                    <div class="card-header bg-white border-0 py-3 d-flex align-items-center justify-content-between">
                        <h6 class="mb-0 fw-bold text-dark">Registered Healthcare Centers</h6>
                        <a href="../centers/index.php" class="btn btn-sm btn-light text-muted">Manage</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="dashboardTableSearch">
                            <thead class="table-light text-muted">
                                <tr>
                                    <th>Center Name</th>
                                    <th>Location</th>
                                    <th>Contact Person</th>
                                    <th>Status</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($recentCenters === []): ?>
                                    <tr><td colspan="5" class="text-center text-muted py-4">No hospitals or healthcare centers registered.</td></tr>
                                <?php endif; ?>
                                <?php foreach ($recentCenters as $center): ?>
                                    <tr>
                                        <td><span class="fw-semibold text-dark"><?= htmlspecialchars($center['name'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                        <td><?= htmlspecialchars(trim((string) $center['district'] . ', ' . (string) $center['state'], ' ,'), ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars((string) ($center['contact_person'] ?: 'Not assigned'), ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><span class="badge <?= strtolower((string) $center['status']) === 'active' ? 'badge-success' : 'bg-secondary' ?>"><?= htmlspecialchars($center['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                        <td class="text-end"><a class="btn btn-sm btn-light" href="../centers/index.php"><i class="fa-solid fa-arrow-up-right-from-square"></i></a></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<?php include '../../includes/footer.php'; ?>
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        // ── Chart 1: Monthly Patient Registrations (real DB data) ──────────────
        const patientLabels = <?= $chartPatientLabels ?>;
        const patientData   = <?= $chartPatientData ?>;
        const isDark = () => document.documentElement.dataset.clinicalTheme === 'dark';
        const chartTextColor = () => isDark() ? '#94a3b8' : '#64748b';
        const chartGridColor = () => isDark() ? 'rgba(255,255,255,0.08)' : 'rgba(0,0,0,0.05)';

        const patientCanvas = document.getElementById('monthlyPatientsChart');
        if (patientCanvas && patientLabels.length > 0) {
            new Chart(patientCanvas.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: patientLabels,
                    datasets: [{
                        label: 'Patients Registered',
                        data: patientData,
                        backgroundColor: '#0ea5c9',
                        borderRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: { callbacks: { label: ctx => ' ' + ctx.parsed.y + ' patients' } }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { precision: 0, color: chartTextColor() },
                            grid: { color: chartGridColor() }
                        },
                        x: {
                            ticks: { color: chartTextColor() },
                            grid: { display: false }
                        }
                    }
                }
            });
        }

        // ── Chart 2: Camp Status Distribution (real DB data) ───────────────────
        const campLabels = <?= $chartCampStatusLabels ?>;
        const campData   = <?= $chartCampStatusData ?>;
        const campCanvas = document.getElementById('campStatusChart');
        if (campCanvas && campLabels.length > 0) {
            new Chart(campCanvas.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: campLabels,
                    datasets: [{
                        data: campData,
                        backgroundColor: ['#0ea5c9', '#3b82f6', '#f59e0b', '#ef4444', '#10b981'],
                        borderWidth: 2,
                        borderColor: isDark() ? '#0f172a' : '#ffffff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { padding: 16, font: { size: 12 }, color: chartTextColor() }
                        },
                        tooltip: {
                            callbacks: {
                                label: ctx => ' ' + ctx.label + ': ' + ctx.parsed + ' camps'
                            }
                        }
                    },
                    cutout: '60%'
                }
            });
        }
    });
    </script>
</body>
</html>
