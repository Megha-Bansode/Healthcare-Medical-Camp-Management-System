<?php
require_once '../../config/database.php';
require_once '../../includes/session.php';
require_once '../../includes/authenticated_layout.php';
require_once '../../includes/citizen_services.php';
check_auth(['citizen']);
initialize_citizen_services($pdo);
$userId=(int)$_SESSION['user_id'];
$patient=citizen_patient_profile($pdo,$userId);
$statement=$pdo->prepare("SELECT COUNT(*) FROM citizen_camp_registrations WHERE user_id=:user AND status='Registered'");$statement->execute(['user'=>$userId]);$registeredCamps=(int)$statement->fetchColumn();
$statement=$pdo->prepare("SELECT COUNT(*) FROM clinical_appointments WHERE patient_id=:patient AND scheduled_at>=NOW() AND status NOT IN ('Completed','Cancelled')");$statement->execute(['patient'=>$patient['id']]);$upcomingAppointments=(int)$statement->fetchColumn();
$statement=$pdo->prepare('SELECT COUNT(*) FROM clinical_prescriptions WHERE patient_id=:patient');$statement->execute(['patient'=>$patient['id']]);$prescriptionCount=(int)$statement->fetchColumn();
$statement=$pdo->prepare("SELECT a.scheduled_at,a.status,a.reason,d.name doctor_name,c.name camp_name FROM clinical_appointments a JOIN clinical_doctors d ON d.id=a.doctor_id LEFT JOIN clinical_camps c ON c.id=a.camp_id WHERE a.patient_id=:patient AND a.scheduled_at>=NOW() ORDER BY a.scheduled_at LIMIT 5");$statement->execute(['patient'=>$patient['id']]);$appointments=$statement->fetchAll();

$activeKey = 'dashboard';
$pageTitle = 'Citizen Dashboard';
$topbarSearchPlaceholder = 'Search my records…';
$topbarSearchId = 'citizenDashboardSearch';
include '../../includes/header.php';
?>
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="mb-1 text-dark fw-bold">Citizen Healthcare Portal</h4>
                        <p class="text-muted mb-0">Welcome back, <?= htmlspecialchars($_SESSION['full_name']); ?>!</p>
                    </div>
                </div>

                <!-- Stats Grid -->
                <div class="row g-3 mb-4">
                    <div class="col-sm-6 col-xl-3">
                        <div class="card stat-card blue h-100 p-3">
                            <span class="text-muted small text-uppercase">Registered Camps</span>
                            <h3 class="mb-0 mt-1 fw-bold"><?= $registeredCamps ?></h3>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-3">
                        <div class="card stat-card green h-100 p-3">
                            <span class="text-muted small text-uppercase">Upcoming Appointments</span>
                            <h3 class="mb-0 mt-1 fw-bold"><?= $upcomingAppointments ?></h3>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-3">
                        <div class="card stat-card teal h-100 p-3">
                            <span class="text-muted small text-uppercase">Prescriptions</span>
                            <h3 class="mb-0 mt-1 fw-bold"><?= $prescriptionCount ?> Files</h3>
                        </div>
                    </div>
                </div>
                <div class="row g-4">
                    <div class="col-xl-8"><section class="card border-0 shadow-sm h-100"><div class="card-header bg-white border-0 py-3"><h5 class="mb-0 fw-bold">Upcoming Consultations</h5></div><div class="table-responsive"><table class="table align-middle mb-0"><thead class="table-light"><tr><th>Date & Time</th><th>Doctor</th><th>Camp</th><th>Status</th></tr></thead><tbody><?php if(!$appointments):?><tr><td colspan="4" class="text-center text-muted py-4">No upcoming appointments.</td></tr><?php endif;?><?php foreach($appointments as $appointment):?><tr><td><?=htmlspecialchars($appointment['scheduled_at'],ENT_QUOTES,'UTF-8')?></td><td><?=htmlspecialchars($appointment['doctor_name'],ENT_QUOTES,'UTF-8')?></td><td><?=htmlspecialchars($appointment['camp_name']?:'Clinic',ENT_QUOTES,'UTF-8')?></td><td><span class="badge bg-primary bg-opacity-10 text-primary"><?=htmlspecialchars($appointment['status'],ENT_QUOTES,'UTF-8')?></span></td></tr><?php endforeach;?></tbody></table></div></section></div>
                    <div class="col-xl-4"><section class="card border-0 shadow-sm h-100 p-4"><h5 class="fw-bold">Healthcare Services</h5><div class="d-grid gap-2 mt-3"><a class="btn btn-primary" href="../citizen-camps/index.php"><i class="fa-solid fa-tent me-2"></i>Register for Camp</a><a class="btn btn-light" href="../citizen-schedule/index.php"><i class="fa-solid fa-calendar-days me-2"></i>View Schedule</a><a class="btn btn-light" href="../citizen-prescriptions/index.php"><i class="fa-solid fa-file-arrow-down me-2"></i>Prescriptions</a><a class="btn btn-light" href="../citizen-history/index.php"><i class="fa-solid fa-notes-medical me-2"></i>Medical History</a><a class="btn btn-light" href="../citizen-notifications/index.php"><i class="fa-solid fa-bell me-2"></i>Notifications</a></div></section></div>
                </div>
<?php include '../../includes/footer.php'; ?>
