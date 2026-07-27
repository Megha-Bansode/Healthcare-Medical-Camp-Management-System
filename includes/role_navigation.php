<?php
declare(strict_types=1);

function hmcm_normalized_session_role(): string
{
    return str_replace('_', '-', (string) ($_SESSION['role'] ?? 'citizen'));
}

function hmcm_role_navigation(?string $role = null): array
{
    $role = str_replace('_', '-', $role ?? hmcm_normalized_session_role());

    $menus = [
        'super-admin' => [
            ['dashboard', '../dashboard/dashboard-super-admin.php', 'fa-th-large', 'Dashboard', 'dashboard'],
            ['users', '../users/user_list.php', 'fa-users-gear', 'Users', 'operations'],
            ['hospitals', '../centers/index.php', 'fa-house-medical', 'Hospitals', 'operations'],
            ['centers', '../centers/index.php', 'fa-hospital', 'Healthcare Centers', 'operations'],
            ['camps', '../camps/index.php', 'fa-tent', 'Medical Camps', 'operations'],
            ['analytics-camp', '../camp-statistics/index.php', 'fa-chart-column', 'Camp Statistics', 'analytics'],
            ['analytics-patient', '../patient-statistics/index.php', 'fa-chart-pie', 'Patient Statistics', 'analytics'],
            ['analytics-disease', '../disease-analysis/index.php', 'fa-virus', 'Disease Analysis', 'analytics'],
            ['analytics-medicine', '../medicine-utilization/index.php', 'fa-capsules', 'Medicine Utilization', 'analytics'],
            ['analytics-doctor', '../doctor-performance/index.php', 'fa-user-doctor', 'Doctor Performance', 'analytics'],
            ['analytics-attendance', '../camp-attendance/index.php', 'fa-clipboard-user', 'Camp Attendance Reports', 'analytics'],
            ['reports', '../reports/index.php', 'fa-file-lines', 'Reports', 'system'],
            ['monitoring', '../monitoring/index.php', 'fa-satellite-dish', 'Monitoring', 'system'],
            ['settings', '../settings/index.php', 'fa-gear', 'System Settings', 'system'],
        ],
        'camp-admin' => [
            ['dashboard', '../dashboard/dashboard-camp-admin.php', 'fa-th-large', 'Dashboard', 'dashboard'],
            ['camps', '../camps/index.php', 'fa-tent', 'Manage Camps', 'operations'],
            ['monitoring', '../monitoring/index.php', 'fa-satellite-dish', 'Camp Monitoring', 'operations'],
            ['scheduling', '../scheduling/index.php', 'fa-calendar-check', 'Doctor Scheduling', 'operations'],
            ['workers', '../workers/index.php', 'fa-people-group', 'Health Workers', 'operations'],
            ['inventory', '../inventory/index.php', 'fa-pills', 'Medicine Inventory', 'operations'],
            ['patients', '../patients/index.php', 'fa-users', 'Registered Patients', 'patients'],
            ['notifications', '../notifications/index.php', 'fa-bullhorn', 'Notifications', 'patients'],
            ['analytics-camp', '../camp-statistics/index.php', 'fa-chart-column', 'Camp Statistics', 'analytics'],
            ['analytics-patient', '../patient-statistics/index.php', 'fa-chart-pie', 'Patient Statistics', 'analytics'],
            ['analytics-disease', '../disease-analysis/index.php', 'fa-virus', 'Disease Analysis', 'analytics'],
            ['analytics-medicine', '../medicine-utilization/index.php', 'fa-capsules', 'Medicine Utilization', 'analytics'],
            ['analytics-doctor', '../doctor-performance/index.php', 'fa-user-doctor', 'Doctor Performance', 'analytics'],
            ['analytics-attendance', '../camp-attendance/index.php', 'fa-clipboard-user', 'Camp Attendance Reports', 'analytics'],
        ],
        'doctor' => [
            ['dashboard', '../dashboard/dashboard-doctor.php', 'fa-table-cells-large', 'Dashboard', 'dashboard'],
            ['camps', '../assigned-camps/index.php', 'fa-tent', 'Assigned Camps', 'care'],
            ['appointments', '../appointments/index.php', 'fa-clock', 'Appointments', 'care'],
            ['patients', '../patients/index.php', 'fa-users', 'Patients', 'care'],
            ['diagnosis', '../clinical/diagnosis.php', 'fa-stethoscope', 'Diagnosis', 'clinical'],
            ['generate', '../clinical/generate-prescription.php', 'fa-print', 'Generate Prescription', 'clinical'],
            ['prescriptions', '../clinical/prescription.php', 'fa-file-prescription', 'Prescriptions', 'clinical'],
            ['reports', '../reports/index.php', 'fa-chart-column', 'Reports', 'reporting'],
        ],
        'health-worker' => [
            ['dashboard', '../dashboard/dashboard-health-worker.php', 'fa-th-large', 'Dashboard', 'dashboard'],
            ['registration', '../patient-registration/index.php', 'fa-user-plus', 'Patient Registration', 'workflow'],
            ['verification', '../patient-verification/index.php', 'fa-user-check', 'Patient Verification', 'workflow'],
            ['attendance', '../patient-attendance/index.php', 'fa-clipboard-check', 'Patient Attendance', 'workflow'],
            ['assistance', '../camp-assistance/index.php', 'fa-hand-holding-medical', 'Camp Assistance', 'workflow'],
            ['patient-update', '../patient-update/index.php', 'fa-user-pen', 'Update Patient', 'workflow'],
        ],
        'citizen' => [
            ['dashboard', '../dashboard/dashboard-citizen.php', 'fa-th-large', 'Dashboard', 'dashboard'],
            ['camp-registration', '../citizen-camps/index.php', 'fa-tent-arrow-turn-left', 'Camp Registration', 'workflow'],
            ['camp-schedule', '../citizen-schedule/index.php', 'fa-calendar-days', 'Camp Schedule', 'workflow'],
            ['prescriptions', '../citizen-prescriptions/index.php', 'fa-file-arrow-down', 'Prescriptions', 'records'],
            ['history', '../citizen-history/index.php', 'fa-notes-medical', 'Medical History', 'records'],
            ['notifications', '../citizen-notifications/index.php', 'fa-bell', 'Notifications', 'records'],
        ],
    ];

    return $menus[$role] ?? $menus['citizen'];
}
