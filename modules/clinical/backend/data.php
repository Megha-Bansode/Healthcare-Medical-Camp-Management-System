<?php
declare(strict_types=1);

require_once __DIR__ . '/database.php';
require_once __DIR__ . '/auth.php';
require_once dirname(__DIR__, 3) . '/includes/clinical_profile_sync.php';

function hmcm_format_date(?string $date): string
{
    if (!$date) {
        return '';
    }

    try {
        return (new DateTimeImmutable($date))->format('j M Y');
    } catch (Throwable) {
        return $date;
    }
}

function hmcm_age(string $dateOfBirth): int
{
    try {
        return (new DateTimeImmutable($dateOfBirth))->diff(new DateTimeImmutable('today'))->y;
    } catch (Throwable) {
        return 0;
    }
}

function hmcm_patient_directory(): array
{
    $database = hmcm_database();
    $role = clinical_normalized_role();
    $doctorId = '';

    if ($role === 'doctor') {
        try {
            $doctor = hmcm_current_doctor();
            $doctorId = (string) $doctor['id'];
        } catch (Throwable) {}
    }

    $sql = <<<'SQL'
        SELECT
            p.*,
            d.name AS doctor_name,
            c.name AS camp_name,
            latest.id AS diagnosis_id,
            latest.visit_date,
            latest.diagnosis,
            latest.symptoms,
            latest.severity,
            latest.followup_date
        FROM clinical_patients p
        LEFT JOIN clinical_doctors d ON d.id = p.assigned_doctor_id
        LEFT JOIN clinical_camps c ON c.id = p.camp_id
        LEFT JOIN clinical_diagnoses latest ON latest.id = (
            SELECT d2.id
            FROM clinical_diagnoses d2
            WHERE d2.patient_id = p.id
            ORDER BY d2.visit_date DESC, d2.id DESC
            LIMIT 1
        )
    SQL;

    if ($doctorId !== '') {
        $sql .= ' WHERE p.assigned_doctor_id = :doctor_id OR EXISTS (
            SELECT 1 FROM clinical_camp_assignments assigned_camp
            WHERE assigned_camp.camp_id = p.camp_id
              AND assigned_camp.doctor_id = :camp_doctor_id
        )';
        $sql .= ' ORDER BY p.id';
        $statement = $database->prepare($sql);
        $statement->execute(['doctor_id' => $doctorId, 'camp_doctor_id' => $doctorId]);
        $rows = $statement->fetchAll();
    } else {
        $sql .= ' ORDER BY p.id';
        $rows = $database->query($sql)->fetchAll();
    }

    return array_map('hmcm_map_patient', $rows);
}

function hmcm_current_doctor(): array
{
    $database = hmcm_database();
    $requestedId = trim((string) ($_SESSION['clinical_doctor_id'] ?? ''));
    $sessionUserId = (int) ($_SESSION['user_id'] ?? 0);

    if ($sessionUserId > 0 && hmcm_is_doctor_role((string) ($_SESSION['role'] ?? ''))) {
        hmcm_sync_clinical_doctor_profile(
            $database,
            $sessionUserId,
            (string) ($_SESSION['full_name'] ?? ''),
            (string) $_SESSION['role']
        );
    }

    if ($sessionUserId > 0) {
        $statement = $database->prepare(
            'SELECT id, name, speciality, registration_number AS registrationNumber
             FROM clinical_doctors WHERE user_id = :user_id AND active = 1 LIMIT 1'
        );
        $statement->execute(['user_id' => $sessionUserId]);
        $doctor = $statement->fetch();
        if ($doctor) {
            $_SESSION['clinical_doctor_id'] = $doctor['id'];
            return $doctor;
        }
    }

    if ($requestedId !== '') {
        $statement = $database->prepare(
            'SELECT id, name, speciality, registration_number AS registrationNumber
             FROM clinical_doctors WHERE id = :id AND active = 1 LIMIT 1'
        );
        $statement->execute(['id' => $requestedId]);
        $doctor = $statement->fetch();
        if ($doctor) {
            return $doctor;
        }
    }

    $sessionName = trim((string) ($_SESSION['full_name'] ?? ''));
    if ($sessionName !== '' && strcasecmp($sessionName, 'Doctor') !== 0) {
        $statement = $database->prepare(
            'SELECT id, name, speciality, registration_number AS registrationNumber
             FROM clinical_doctors
             WHERE active = 1 AND (LOWER(name) = LOWER(:name) OR LOWER(name) = LOWER(:doctor_name))
             LIMIT 1'
        );
        $statement->execute([
            'name' => $sessionName,
            'doctor_name' => 'Dr. ' . preg_replace('/^dr\.?\s*/i', '', $sessionName),
        ]);
        $doctor = $statement->fetch();
        if ($doctor) {
            if ($sessionUserId > 0) {
                $database->prepare('UPDATE clinical_doctors SET user_id = :user_id WHERE id = :id AND user_id IS NULL')
                    ->execute(['user_id' => $sessionUserId, 'id' => $doctor['id']]);
            }
            $_SESSION['clinical_doctor_id'] = $doctor['id'];
            return $doctor;
        }
    }

    $doctor = $database
        ->query(
            'SELECT id, name, speciality, registration_number AS registrationNumber
             FROM clinical_doctors WHERE active = 1 ORDER BY id LIMIT 1'
        )
        ->fetch();

    if (!$doctor) {
        throw new RuntimeException('No active clinical doctor profile is available.');
    }

    if ($sessionUserId > 0) {
        $database->prepare('UPDATE clinical_doctors SET user_id = :user_id WHERE id = :id AND user_id IS NULL')
            ->execute(['user_id' => $sessionUserId, 'id' => $doctor['id']]);
    }
    $_SESSION['clinical_doctor_id'] = $doctor['id'];
    return $doctor;
}

function hmcm_doctor_patients(string $doctorId): array
{
    $sql = <<<'SQL'
        SELECT
            p.*,
            d.name AS doctor_name,
            c.name AS camp_name,
            latest.id AS diagnosis_id,
            latest.visit_date,
            latest.diagnosis,
            latest.symptoms,
            latest.severity,
            latest.followup_date
        FROM clinical_patients p
        LEFT JOIN clinical_doctors d ON d.id = p.assigned_doctor_id
        LEFT JOIN clinical_camps c ON c.id = p.camp_id
        LEFT JOIN clinical_diagnoses latest ON latest.id = (
            SELECT d2.id FROM clinical_diagnoses d2
            WHERE d2.patient_id = p.id
            ORDER BY d2.visit_date DESC, d2.id DESC LIMIT 1
        )
        WHERE p.assigned_doctor_id = :doctor_id
           OR EXISTS (
                SELECT 1
                FROM clinical_camp_assignments assigned_camp
                WHERE assigned_camp.camp_id = p.camp_id
                  AND assigned_camp.doctor_id = :camp_doctor_id
           )
        ORDER BY latest.visit_date DESC, p.name
    SQL;
    $statement = hmcm_database()->prepare($sql);
    $statement->execute(['doctor_id' => $doctorId, 'camp_doctor_id' => $doctorId]);
    return array_map('hmcm_map_patient', $statement->fetchAll());
}

function hmcm_doctor_camps(string $doctorId): array
{
    $statement = hmcm_database()->prepare(<<<'SQL'
        SELECT c.id, c.name, c.location, c.camp_date AS campDate, c.status,
               a.duty_role AS dutyRole, a.shift_start AS shiftStart,
               a.shift_end AS shiftEnd, a.patient_capacity AS patientCapacity,
               a.notes, COUNT(DISTINCT p.id) AS registeredPatients
        FROM clinical_camp_assignments a
        JOIN clinical_camps c ON c.id = a.camp_id
        LEFT JOIN clinical_patients p ON p.camp_id = c.id
        WHERE a.doctor_id = :doctor_id
        GROUP BY c.id, c.name, c.location, c.camp_date, c.status, a.duty_role,
                 a.shift_start, a.shift_end, a.patient_capacity, a.notes
        ORDER BY c.camp_date DESC, c.name
    SQL);
    $statement->execute(['doctor_id' => $doctorId]);
    return $statement->fetchAll();
}

function hmcm_doctor_appointments(string $doctorId): array
{
    $statement = hmcm_database()->prepare(<<<'SQL'
        SELECT a.id, a.scheduled_at AS scheduledAt, a.consultation_type AS consultationType,
               a.status, a.priority, a.reason, p.id AS patientId, p.name AS patientName,
               p.gender, p.date_of_birth AS dateOfBirth, p.mobile, p.care_status AS careStatus,
               c.id AS campId, c.name AS campName, c.location AS campLocation
        FROM clinical_appointments a
        JOIN clinical_patients p ON p.id = a.patient_id
        LEFT JOIN clinical_camps c ON c.id = a.camp_id
        WHERE a.doctor_id = :doctor_id
        ORDER BY a.scheduled_at, a.id
    SQL);
    $statement->execute(['doctor_id' => $doctorId]);
    return array_map(static function (array $row): array {
        $row['patientAge'] = hmcm_age((string) $row['dateOfBirth']);
        return $row;
    }, $statement->fetchAll());
}

function hmcm_map_patient(array $row): array
{
    $height = isset($row['height_cm']) ? (float) $row['height_cm'] : null;
    $weight = isset($row['weight_kg']) ? (float) $row['weight_kg'] : null;
    $bmi = $height && $weight ? round($weight / (($height / 100) ** 2), 1) : null;
    $status = (string) ($row['care_status'] ?? 'Healthy');
    $healthProfile = match ($status) {
        'Critical' => [
            'score' => 38,
            'label' => 'Critical care',
            'message' => 'Urgent clinical review and close monitoring required.',
            'tone' => 'danger',
        ],
        'Follow-up' => [
            'score' => 64,
            'label' => 'Needs follow-up',
            'message' => 'Active condition requires scheduled review and monitoring.',
            'tone' => 'warning',
        ],
        default => [
            'score' => 82,
            'label' => 'Stable',
            'message' => 'Vitals and current risk indicators are within the expected range.',
            'tone' => 'success',
        ],
    };

    return [
        'id' => (string) $row['id'],
        'name' => (string) $row['name'],
        'age' => hmcm_age((string) $row['date_of_birth']),
        'dateOfBirth' => (string) $row['date_of_birth'],
        'gender' => (string) $row['gender'],
        'bloodGroup' => (string) ($row['blood_group'] ?? ''),
        'mobile' => (string) ($row['mobile'] ?? ''),
        'emergency' => (string) ($row['emergency_contact'] ?? ''),
        'height' => $height,
        'weight' => $weight,
        'bmi' => $bmi,
        'allergy' => (string) ($row['allergy'] ?? 'None known'),
        'chronic' => (string) ($row['chronic_conditions'] ?? 'None reported'),
        'status' => $status,
        'healthScore' => $healthProfile['score'],
        'healthLabel' => $healthProfile['label'],
        'healthMessage' => $healthProfile['message'],
        'healthTone' => $healthProfile['tone'],
        'doctorId' => (string) ($row['assigned_doctor_id'] ?? ''),
        'doctor' => (string) ($row['doctor_name'] ?? ''),
        'campId' => (string) ($row['camp_id'] ?? ''),
        'camp' => (string) ($row['camp_name'] ?? 'Walk-in / OPD'),
        'diagnosisId' => isset($row['diagnosis_id']) ? (int) $row['diagnosis_id'] : null,
        'diagnosis' => (string) ($row['diagnosis'] ?? 'No diagnosis recorded'),
        'symptoms' => (string) ($row['symptoms'] ?? 'No active symptoms recorded.'),
        'severity' => (string) ($row['severity'] ?? 'Mild'),
        'visitDate' => (string) ($row['visit_date'] ?? ''),
        'visit' => hmcm_format_date($row['visit_date'] ?? null),
        'followupDate' => (string) ($row['followup_date'] ?? ''),
    ];
}

function hmcm_doctors(): array
{
    return hmcm_database()
        ->query('SELECT id, name, speciality, registration_number AS registrationNumber FROM clinical_doctors WHERE active = 1 ORDER BY name')
        ->fetchAll();
}

function hmcm_camps(): array
{
    return hmcm_database()
        ->query('SELECT id, name, location, camp_date AS campDate, status FROM clinical_camps ORDER BY camp_date DESC, name')
        ->fetchAll();
}

function hmcm_medicines(): array
{
    $rows = hmcm_database()
        ->query('SELECT id, name, strength, stock_quantity, unit, reorder_level FROM clinical_medicines WHERE active = 1 ORDER BY name, strength')
        ->fetchAll();

    return array_map(static fn(array $row): array => [
        'id' => (int) $row['id'],
        'name' => (string) $row['name'],
        'strength' => (string) $row['strength'],
        'stock' => (int) $row['stock_quantity'],
        'unit' => (string) $row['unit'],
        'reorderLevel' => (int) $row['reorder_level'],
        'stockStatus' => (int) $row['stock_quantity'] <= (int) $row['reorder_level'] ? 'Low stock' : 'In stock',
    ], $rows);
}

function hmcm_doctor_has_access_to_patient(string $patientId): bool
{
    $role = clinical_normalized_role();
    if ($role !== 'doctor') {
        return true;
    }
    try {
        $doctor = hmcm_current_doctor();
        $loggedInDoctorId = (string) $doctor['id'];
    } catch (Throwable) {
        return false;
    }

    $database = hmcm_database();
    $stmt = $database->prepare('
        SELECT COUNT(*) FROM clinical_patients p
        WHERE p.id = :patient_id
          AND (
              p.assigned_doctor_id = :doctor_id
              OR EXISTS (
                  SELECT 1 FROM clinical_camp_assignments assigned_camp
                  WHERE assigned_camp.camp_id = p.camp_id
                    AND assigned_camp.doctor_id = :camp_doctor_id
              )
          )
    ');
    $stmt->execute([
        'patient_id' => $patientId,
        'doctor_id' => $loggedInDoctorId,
        'camp_doctor_id' => $loggedInDoctorId
    ]);
    return ((int) $stmt->fetchColumn()) > 0;
}

function hmcm_diagnosis_history(string $patientId): array
{
    if (!hmcm_doctor_has_access_to_patient($patientId)) {
        return [];
    }

    $statement = hmcm_database()->prepare(<<<'SQL'
        SELECT d.*, clinical_doctors.name AS doctor_name, clinical_camps.name AS camp_name,
               EXISTS(SELECT 1 FROM clinical_prescriptions p WHERE p.diagnosis_id = d.id) AS has_prescription,
               (SELECT p.id FROM clinical_prescriptions p WHERE p.diagnosis_id = d.id ORDER BY p.id DESC LIMIT 1) AS prescription_id
        FROM clinical_diagnoses d
        JOIN clinical_doctors ON clinical_doctors.id = d.doctor_id
        LEFT JOIN clinical_camps ON clinical_camps.id = d.camp_id
        WHERE d.patient_id = :patient_id
        ORDER BY d.visit_date DESC, d.id DESC
    SQL);
    $statement->execute(['patient_id' => $patientId]);

    return array_map('hmcm_map_diagnosis', $statement->fetchAll());
}

function hmcm_map_diagnosis(array $row): array
{
    return [
        'id' => (int) $row['id'],
        'patientId' => (string) $row['patient_id'],
        'doctorId' => (string) $row['doctor_id'],
        'doctor' => (string) ($row['doctor_name'] ?? ''),
        'campId' => (string) ($row['camp_id'] ?? ''),
        'camp' => (string) ($row['camp_name'] ?? 'Walk-in / OPD'),
        'visitDate' => (string) $row['visit_date'],
        'visit' => hmcm_format_date((string) $row['visit_date']),
        'chiefComplaint' => (string) ($row['chief_complaint'] ?? ''),
        'diseaseCategory' => (string) ($row['disease_category'] ?? ''),
        'symptoms' => (string) $row['symptoms'],
        'clinicalFindings' => (string) ($row['clinical_findings'] ?? ''),
        'diagnosis' => (string) $row['diagnosis'],
        'severity' => (string) $row['severity'],
        'bloodPressure' => (string) ($row['blood_pressure'] ?? ''),
        'pulse' => (string) ($row['pulse'] ?? ''),
        'temperature' => (string) ($row['temperature'] ?? ''),
        'spo2' => (string) ($row['spo2'] ?? ''),
        'respiratoryRate' => (string) ($row['respiratory_rate'] ?? ''),
        'height' => isset($row['height_cm']) ? (float) $row['height_cm'] : null,
        'weight' => isset($row['weight_kg']) ? (float) $row['weight_kg'] : null,
        'bmi' => isset($row['bmi']) ? (float) $row['bmi'] : null,
        'treatmentPlan' => (string) ($row['treatment_plan'] ?? ''),
        'advice' => (string) ($row['advice'] ?? ''),
        'followupDate' => (string) ($row['followup_date'] ?? ''),
        'hasPrescription' => (bool) ($row['has_prescription'] ?? false),
        'prescriptionId' => isset($row['prescription_id']) ? (int) $row['prescription_id'] : null,
    ];
}

function hmcm_prescription_history(string $patientId): array
{
    if (!hmcm_doctor_has_access_to_patient($patientId)) {
        return [];
    }

    $statement = hmcm_database()->prepare(<<<'SQL'
        SELECT p.*, d.diagnosis, clinical_doctors.name AS doctor_name, clinical_doctors.speciality
        FROM clinical_prescriptions p
        JOIN clinical_diagnoses d ON d.id = p.diagnosis_id
        JOIN clinical_doctors ON clinical_doctors.id = p.doctor_id
        WHERE p.patient_id = :patient_id
        ORDER BY p.prescribed_at DESC, p.id DESC
    SQL);
    $statement->execute(['patient_id' => $patientId]);

    return array_map('hmcm_map_prescription_summary', $statement->fetchAll());
}

function hmcm_map_prescription_summary(array $row): array
{
    return [
        'id' => (int) $row['id'],
        'number' => (string) $row['prescription_number'],
        'patientId' => (string) $row['patient_id'],
        'diagnosisId' => (int) $row['diagnosis_id'],
        'diagnosis' => (string) ($row['diagnosis'] ?? ''),
        'doctorId' => (string) $row['doctor_id'],
        'doctor' => (string) ($row['doctor_name'] ?? ''),
        'speciality' => (string) ($row['speciality'] ?? ''),
        'prescribedAt' => (string) $row['prescribed_at'],
        'date' => hmcm_format_date((string) $row['prescribed_at']),
        'generalInstructions' => (string) ($row['general_instructions'] ?? ''),
        'dietAdvice' => (string) ($row['diet_advice'] ?? ''),
        'followupDate' => (string) ($row['followup_date'] ?? ''),
    ];
}

function hmcm_prescription(int $prescriptionId): ?array
{
    $statement = hmcm_database()->prepare(<<<'SQL'
        SELECT p.*, d.diagnosis, d.clinical_findings, d.severity,
               clinical_doctors.name AS doctor_name, clinical_doctors.speciality,
               clinical_doctors.registration_number,
               clinical_patients.name AS patient_name, clinical_patients.date_of_birth,
               clinical_patients.gender, clinical_patients.mobile, clinical_patients.allergy
        FROM clinical_prescriptions p
        JOIN clinical_diagnoses d ON d.id = p.diagnosis_id
        JOIN clinical_doctors ON clinical_doctors.id = p.doctor_id
        JOIN clinical_patients ON clinical_patients.id = p.patient_id
        WHERE p.id = :id
    SQL);
    $statement->execute(['id' => $prescriptionId]);
    $row = $statement->fetch();

    if (!$row) {
        return null;
    }

    if (!hmcm_doctor_has_access_to_patient((string) $row['patient_id'])) {
        return null;
    }

    $prescription = hmcm_map_prescription_summary($row);
    $prescription['patient'] = [
        'id' => (string) $row['patient_id'],
        'name' => (string) $row['patient_name'],
        'age' => hmcm_age((string) $row['date_of_birth']),
        'gender' => (string) $row['gender'],
        'mobile' => (string) $row['mobile'],
        'allergy' => (string) ($row['allergy'] ?? 'None known'),
    ];
    $prescription['clinicalFindings'] = (string) ($row['clinical_findings'] ?? '');
    $prescription['severity'] = (string) ($row['severity'] ?? '');
    $prescription['registrationNumber'] = (string) ($row['registration_number'] ?? '');

    $items = hmcm_database()->prepare(<<<'SQL'
        SELECT id, medicine_id, medicine_name, strength, dosage, frequency,
               duration, route, instructions, sort_order
        FROM clinical_prescription_items
        WHERE prescription_id = :prescription_id
        ORDER BY sort_order, id
    SQL);
    $items->execute(['prescription_id' => $prescriptionId]);
    $prescription['items'] = array_map(static fn(array $item): array => [
        'id' => (int) $item['id'],
        'medicineId' => isset($item['medicine_id']) ? (int) $item['medicine_id'] : null,
        'name' => (string) $item['medicine_name'],
        'strength' => (string) ($item['strength'] ?? ''),
        'dosage' => (string) $item['dosage'],
        'frequency' => (string) $item['frequency'],
        'duration' => (string) $item['duration'],
        'route' => (string) $item['route'],
        'instructions' => (string) ($item['instructions'] ?? ''),
    ], $items->fetchAll());

    return $prescription;
}

function hmcm_latest_prescription(string $patientId): ?array
{
    $statement = hmcm_database()->prepare(
        'SELECT id FROM clinical_prescriptions WHERE patient_id = :patient_id ORDER BY prescribed_at DESC, id DESC LIMIT 1'
    );
    $statement->execute(['patient_id' => $patientId]);
    $id = $statement->fetchColumn();

    return $id === false ? null : hmcm_prescription((int) $id);
}

function hmcm_patient_bundle(string $patientId): ?array
{
    $patient = null;
    foreach (hmcm_patient_directory() as $candidate) {
        if ($candidate['id'] === $patientId) {
            $patient = $candidate;
            break;
        }
    }

    if (!$patient) {
        return null;
    }

    $diagnoses = hmcm_diagnosis_history($patientId);
    $prescriptions = hmcm_prescription_history($patientId);

    return [
        'patient' => $patient,
        'latestDiagnosis' => $diagnoses[0] ?? null,
        'diagnoses' => $diagnoses,
        'prescriptions' => $prescriptions,
    ];
}

function hmcm_dashboard_stats(): array
{
    $database = hmcm_database();
    $today = (new DateTimeImmutable('today'))->format('Y-m-d');
    $patientStatement = $database->prepare('SELECT COUNT(DISTINCT patient_id) FROM clinical_diagnoses WHERE visit_date = :today');
    $patientStatement->execute(['today' => $today]);
    $prescriptionStatement = $database->prepare('SELECT COUNT(*) FROM clinical_prescriptions WHERE date(prescribed_at) = :today');
    $prescriptionStatement->execute(['today' => $today]);
    $followupStatement = $database->prepare('SELECT COUNT(*) FROM clinical_diagnoses WHERE followup_date >= :today');
    $followupStatement->execute(['today' => $today]);

    return [
        'todayPatients' => (int) $patientStatement->fetchColumn(),
        'todayPrescriptions' => (int) $prescriptionStatement->fetchColumn(),
        'pendingFollowups' => (int) $followupStatement->fetchColumn(),
        'criticalCases' => (int) $database->query("SELECT COUNT(*) FROM clinical_patients WHERE care_status = 'Critical'")->fetchColumn(),
        'medicineAlerts' => (int) $database->query('SELECT COUNT(*) FROM clinical_medicines WHERE active = 1 AND stock_quantity <= reorder_level')->fetchColumn(),
    ];
}

function hmcm_save_diagnosis(array $payload): array
{
    foreach (['patient_id', 'doctor_id', 'visit_date', 'symptoms', 'diagnosis'] as $required) {
        if (trim((string) ($payload[$required] ?? '')) === '') {
            throw new InvalidArgumentException("{$required} is required.");
        }
    }

    $patientId = trim((string) $payload['patient_id']);
    $doctorId = trim((string) $payload['doctor_id']);
    $visitDate = trim((string) $payload['visit_date']);
    $followupDate = trim((string) ($payload['followup_date'] ?? ''));

    // 1. Authorization check
    if (!hmcm_doctor_has_access_to_patient($patientId)) {
        throw new InvalidArgumentException('Unauthorized: You do not have access to this patient.');
    }

    $role = clinical_normalized_role();
    if ($role === 'doctor') {
        try {
            $doctor = hmcm_current_doctor();
            $loggedInDoctorId = (string) $doctor['id'];
        } catch (Throwable) {
            $loggedInDoctorId = '';
        }
        if ($loggedInDoctorId !== '' && $doctorId !== $loggedInDoctorId) {
            throw new InvalidArgumentException("Unauthorized: Cannot record diagnosis under another doctor's ID.");
        }
    }

    // 2. Date validation
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $visitDate)) {
        throw new InvalidArgumentException('Invalid visit date format (YYYY-MM-DD).');
    }
    [$y, $m, $d] = array_map('intval', explode('-', $visitDate));
    if (!checkdate($m, $d, $y)) {
        throw new InvalidArgumentException('Invalid visit date.');
    }
    if ($visitDate > date('Y-m-d')) {
        throw new InvalidArgumentException('Visit date cannot be in the future.');
    }

    if ($followupDate !== '') {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $followupDate)) {
            throw new InvalidArgumentException('Invalid follow-up date format (YYYY-MM-DD).');
        }
        [$fy, $fm, $fd] = array_map('intval', explode('-', $followupDate));
        if (!checkdate($fm, $fd, $fy)) {
            throw new InvalidArgumentException('Invalid follow-up date.');
        }
        if ($followupDate < $visitDate) {
            throw new InvalidArgumentException('Follow-up date cannot be before the visit date.');
        }
    }

    $database = hmcm_database();

    // 3. Duplicate prevention check
    $dupCheck = $database->prepare('
        SELECT id FROM clinical_diagnoses
        WHERE patient_id = :patient_id
          AND doctor_id = :doctor_id
          AND visit_date = :visit_date
          AND diagnosis = :diagnosis
        LIMIT 1
    ');
    $dupCheck->execute([
        'patient_id' => $patientId,
        'doctor_id' => $doctorId,
        'visit_date' => $visitDate,
        'diagnosis' => trim((string) $payload['diagnosis']),
    ]);
    if ($dupCheck->fetchColumn()) {
        throw new InvalidArgumentException('A diagnosis with the same details has already been recorded for this patient visit.');
    }

    $database->beginTransaction();
    try {
        $statement = $database->prepare(<<<'SQL'
            INSERT INTO clinical_diagnoses (
                patient_id, doctor_id, camp_id, visit_date, chief_complaint,
                disease_category, symptoms, clinical_findings, diagnosis, severity,
                blood_pressure, pulse, temperature, spo2, respiratory_rate,
                height_cm, weight_kg, bmi, treatment_plan, advice, followup_date
            ) VALUES (
                :patient_id, :doctor_id, NULLIF(:camp_id, ''), :visit_date, :chief_complaint,
                :disease_category, :symptoms, :clinical_findings, :diagnosis, :severity,
                :blood_pressure, :pulse, :temperature, :spo2, :respiratory_rate,
                NULLIF(:height, ''), NULLIF(:weight, ''), NULLIF(:bmi, ''), :treatment_plan,
                :advice, NULLIF(:followup_date, '')
            )
        SQL);
        $statement->execute([
            'patient_id' => $patientId,
            'doctor_id' => $doctorId,
            'camp_id' => trim((string) ($payload['camp_id'] ?? '')),
            'visit_date' => $visitDate,
            'chief_complaint' => trim((string) ($payload['chief_complaint'] ?? '')),
            'disease_category' => trim((string) ($payload['disease_category'] ?? '')),
            'symptoms' => trim((string) $payload['symptoms']),
            'clinical_findings' => trim((string) ($payload['clinical_findings'] ?? '')),
            'diagnosis' => trim((string) $payload['diagnosis']),
            'severity' => trim((string) ($payload['severity'] ?? 'Mild')),
            'blood_pressure' => trim((string) ($payload['blood_pressure'] ?? '')),
            'pulse' => trim((string) ($payload['pulse'] ?? '')),
            'temperature' => trim((string) ($payload['temperature'] ?? '')),
            'spo2' => trim((string) ($payload['spo2'] ?? '')),
            'respiratory_rate' => trim((string) ($payload['respiratory_rate'] ?? '')),
            'height' => trim((string) ($payload['height'] ?? '')),
            'weight' => trim((string) ($payload['weight'] ?? '')),
            'bmi' => trim((string) ($payload['bmi'] ?? '')),
            'treatment_plan' => trim((string) ($payload['treatment_plan'] ?? '')),
            'advice' => trim((string) ($payload['advice'] ?? '')),
            'followup_date' => $followupDate !== '' ? $followupDate : null,
        ]);

        $diagnosisId = (int) $database->lastInsertId();

        $severity = trim((string) ($payload['severity'] ?? 'Mild'));
        $status = $severity === 'Severe' ? 'Critical' : ($severity === 'Moderate' ? 'Follow-up' : 'Healthy');
        $patientUpdate = $database->prepare(<<<'SQL'
            UPDATE clinical_patients
            SET assigned_doctor_id = :doctor_id,
                camp_id = COALESCE(NULLIF(:camp_id, ''), camp_id),
                height_cm = COALESCE(NULLIF(:height, ''), height_cm),
                weight_kg = COALESCE(NULLIF(:weight, ''), weight_kg),
                care_status = :care_status
            WHERE id = :patient_id
        SQL);
        $patientUpdate->execute([
            'doctor_id' => $doctorId,
            'camp_id' => trim((string) ($payload['camp_id'] ?? '')),
            'height' => trim((string) ($payload['height'] ?? '')),
            'weight' => trim((string) ($payload['weight'] ?? '')),
            'care_status' => $status,
            'patient_id' => $patientId,
        ]);

        // 4. Automatically complete active appointments for this patient and doctor
        $updateAppt = $database->prepare('
            UPDATE clinical_appointments
            SET status = "Completed"
            WHERE patient_id = :patient_id
              AND doctor_id = :doctor_id
              AND status IN ("Scheduled", "Checked in")
        ');
        $updateAppt->execute([
            'patient_id' => $patientId,
            'doctor_id' => $doctorId,
        ]);

        // 5. Activity log auditing
        $pdoUserId = (int) ($_SESSION['user_id'] ?? 0);
        if ($pdoUserId > 0) {
            $logStmt = $database->prepare("
                INSERT INTO activity_logs (user_id, action_type, title, description)
                VALUES (:user_id, 'diagnosis_created', :title, :description)
            ");
            $logStmt->execute([
                'user_id' => $pdoUserId,
                'title' => 'Diagnosis recorded',
                'description' => 'Recorded diagnosis "' . trim((string) $payload['diagnosis']) . '" for patient ID ' . $patientId . '.',
            ]);
        }

        $database->commit();
    } catch (Throwable $error) {
        $database->rollBack();
        throw $error;
    }

    return [
        'diagnosisId' => $diagnosisId,
        'bundle' => hmcm_patient_bundle($patientId),
    ];
}

function hmcm_estimate_qty(string $frequency, string $duration): int
{
    $freqFactor = 1;
    if (preg_match('/(\d+)-(\d+)-(\d+)/', $frequency, $matches)) {
        $freqFactor = (int)$matches[1] + (int)$matches[2] + (int)$matches[3];
    } elseif (preg_match('/(\d+)\s*times/i', $frequency, $matches)) {
        $freqFactor = (int)$matches[1];
    } elseif (strcasecmp($frequency, 'SOS') === 0 || strcasecmp($frequency, 'As needed') === 0) {
        $freqFactor = 1;
    }

    $days = 1;
    if (preg_match('/(\d+)\s*day/i', $duration, $matches)) {
        $days = (int)$matches[1];
    } elseif (preg_match('/(\d+)\s*week/i', $duration, $matches)) {
        $days = (int)$matches[1] * 7;
    } elseif (preg_match('/(\d+)\s*month/i', $duration, $matches)) {
        $days = (int)$matches[1] * 30;
    }

    return max(1, $freqFactor * $days);
}

function hmcm_save_prescription(array $payload): array
{
    foreach (['patient_id', 'diagnosis_id', 'doctor_id'] as $required) {
        if (trim((string) ($payload[$required] ?? '')) === '') {
            throw new InvalidArgumentException("{$required} is required.");
        }
    }

    $patientId = trim((string) $payload['patient_id']);
    $diagnosisId = (int) $payload['diagnosis_id'];
    $doctorId = trim((string) $payload['doctor_id']);

    // 1. Authorization check
    if (!hmcm_doctor_has_access_to_patient($patientId)) {
        throw new InvalidArgumentException('Unauthorized: You do not have access to this patient.');
    }

    $role = clinical_normalized_role();
    if ($role === 'doctor') {
        try {
            $doctor = hmcm_current_doctor();
            $loggedInDoctorId = (string) $doctor['id'];
        } catch (Throwable) {
            $loggedInDoctorId = '';
        }
        if ($loggedInDoctorId !== '' && $doctorId !== $loggedInDoctorId) {
            throw new InvalidArgumentException("Unauthorized: Cannot record prescription under another doctor's ID.");
        }
    }

    $database = hmcm_database();

    // 2. Patient / Doctor existence validation
    $patientCheck = $database->prepare('SELECT COUNT(*) FROM clinical_patients WHERE id = ?');
    $patientCheck->execute([$patientId]);
    if (((int) $patientCheck->fetchColumn()) === 0) {
        throw new InvalidArgumentException('Patient record not found.');
    }

    $doctorCheck = $database->prepare('SELECT COUNT(*) FROM clinical_doctors WHERE id = ? AND active = 1');
    $doctorCheck->execute([$doctorId]);
    if (((int) $doctorCheck->fetchColumn()) === 0) {
        throw new InvalidArgumentException('Doctor record not found or inactive.');
    }

    // 3. Diagnosis ownership check
    $stmt = $database->prepare('SELECT patient_id FROM clinical_diagnoses WHERE id = :id');
    $stmt->execute(['id' => $diagnosisId]);
    $diagPatientId = $stmt->fetchColumn();
    if ($diagPatientId !== $patientId) {
        throw new InvalidArgumentException('Invalid diagnosis reference for this patient.');
    }

    // 4. Duplicate prevention check
    $dupCheck = $database->prepare('SELECT id FROM clinical_prescriptions WHERE diagnosis_id = :diagnosis_id LIMIT 1');
    $dupCheck->execute(['diagnosis_id' => $diagnosisId]);
    if ($dupCheck->fetchColumn()) {
        throw new InvalidArgumentException('A prescription has already been saved for this diagnosis.');
    }

    $items = $payload['items'] ?? [];
    if (!is_array($items) || count($items) === 0) {
        throw new InvalidArgumentException('At least one medicine is required.');
    }

    $database->beginTransaction();
    try {
        $sequence = (int) $database->query('SELECT COALESCE(MAX(id), 0) + 1 FROM clinical_prescriptions')->fetchColumn();
        $patientSuffix = preg_replace('/\D+/', '', $patientId);
        $number = sprintf('RX-%s-%s-%03d', date('Ymd'), substr($patientSuffix ?: '000', -3), $sequence);
        $prescribedAt = (new DateTimeImmutable())->format('Y-m-d H:i:s');

        $statement = $database->prepare(<<<'SQL'
            INSERT INTO clinical_prescriptions (
                prescription_number, patient_id, diagnosis_id, doctor_id,
                prescribed_at, general_instructions, diet_advice, followup_date
            ) VALUES (
                :number, :patient_id, :diagnosis_id, :doctor_id,
                :prescribed_at, :general_instructions, :diet_advice,
                NULLIF(:followup_date, '')
            )
        SQL);
        $statement->execute([
            'number' => $number,
            'patient_id' => $patientId,
            'diagnosis_id' => $diagnosisId,
            'doctor_id' => $doctorId,
            'prescribed_at' => $prescribedAt,
            'general_instructions' => trim((string) ($payload['general_instructions'] ?? '')),
            'diet_advice' => trim((string) ($payload['diet_advice'] ?? '')),
            'followup_date' => trim((string) ($payload['followup_date'] ?? '')),
        ]);
        $prescriptionId = (int) $database->lastInsertId();

        $medicineLookup = $database->prepare(
            'SELECT id FROM clinical_medicines WHERE lower(name) = lower(:name) AND lower(strength) = lower(:strength) LIMIT 1'
        );
        $itemStatement = $database->prepare(<<<'SQL'
            INSERT INTO clinical_prescription_items (
                prescription_id, medicine_id, medicine_name, strength, dosage,
                frequency, duration, route, instructions, sort_order
            ) VALUES (
                :prescription_id, :medicine_id, :medicine_name, :strength, :dosage,
                :frequency, :duration, :route, :instructions, :sort_order
            )
        SQL);

        $updateStock = $database->prepare('
            UPDATE clinical_medicines
            SET stock_quantity = GREATEST(0, stock_quantity - :qty)
            WHERE id = :id
        ');

        foreach (array_values($items) as $index => $item) {
            $name = trim((string) ($item['name'] ?? ''));
            if ($name === '') {
                throw new InvalidArgumentException('Every medicine row requires a medicine name.');
            }
            $strength = trim((string) ($item['strength'] ?? ''));
            $medicineLookup->execute(['name' => $name, 'strength' => $strength]);
            $medicineId = $medicineLookup->fetchColumn();

            $itemStatement->execute([
                'prescription_id' => $prescriptionId,
                'medicine_id' => $medicineId === false ? null : (int) $medicineId,
                'medicine_name' => $name,
                'strength' => $strength,
                'dosage' => trim((string) ($item['dosage'] ?? '')),
                'frequency' => trim((string) ($item['frequency'] ?? '')),
                'duration' => trim((string) ($item['duration'] ?? '')),
                'route' => trim((string) ($item['route'] ?? 'Oral')),
                'instructions' => trim((string) ($item['instructions'] ?? '')),
                'sort_order' => $index + 1,
            ]);

            // 5. Inventory integration: decrement stock
            if ($medicineId !== false && $medicineId !== null) {
                $qty = hmcm_estimate_qty(trim((string)($item['frequency'] ?? '')), trim((string)($item['duration'] ?? '')));
                $updateStock->execute(['qty' => $qty, 'id' => (int) $medicineId]);
            }
        }

        // 6. Activity log auditing
        $pdoUserId = (int) ($_SESSION['user_id'] ?? 0);
        if ($pdoUserId > 0) {
            $logStmt = $database->prepare("
                INSERT INTO activity_logs (user_id, action_type, title, description)
                VALUES (:user_id, 'prescription_created', :title, :description)
            ");
            $logStmt->execute([
                'user_id' => $pdoUserId,
                'title' => 'Prescription created',
                'description' => 'Created prescription ' . $number . ' for patient ID ' . $patientId . '.',
            ]);
        }

        $database->commit();
    } catch (Throwable $error) {
        $database->rollBack();
        throw $error;
    }

    return [
        'prescription' => hmcm_prescription($prescriptionId),
        'history' => hmcm_prescription_history($patientId),
    ];
}

function hmcm_page_data(string $page): array
{
    $patients = hmcm_patient_directory();
    $requestedPatient = trim((string) ($_GET['patient'] ?? ''));
    $selectedPatientId = $requestedPatient !== '' ? $requestedPatient : ($patients[0]['id'] ?? '');
    $bundle = $selectedPatientId !== '' ? hmcm_patient_bundle($selectedPatientId) : null;

    if (!$bundle && isset($patients[0])) {
        $selectedPatientId = $patients[0]['id'];
        $bundle = hmcm_patient_bundle($selectedPatientId);
    }

    $requestedPrescription = filter_input(INPUT_GET, 'prescription', FILTER_VALIDATE_INT);
    $prescription = $requestedPrescription
        ? hmcm_prescription((int) $requestedPrescription)
        : ($selectedPatientId !== '' ? hmcm_latest_prescription($selectedPatientId) : null);

    return [
        'page' => $page,
        'patients' => $patients,
        'selectedPatient' => $bundle,
        'latestPrescription' => $prescription,
        'doctors' => hmcm_doctors(),
        'camps' => hmcm_camps(),
        'medicines' => hmcm_medicines(),
        'stats' => hmcm_dashboard_stats(),
        'csrfToken' => hmcm_csrf_token(),
        'apiBase' => '../../api/clinical',
    ];
}

function hmcm_start_session(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_name('HMCMS_SESSION');
        session_start();
    }
}

function hmcm_csrf_token(): string
{
    hmcm_start_session();
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(24));
    }

    return (string) $_SESSION['csrf_token'];
}

function hmcm_verify_csrf(): void
{
    hmcm_start_session();
    $provided = (string) ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    $expected = (string) ($_SESSION['csrf_token'] ?? '');
    if ($provided === '' || $expected === '' || !hash_equals($expected, $provided)) {
        hmcm_json_response(['success' => false, 'message' => 'Your session expired. Refresh the page and try again.'], 419);
    }
}

function hmcm_json_body(): array
{
    $raw = file_get_contents('php://input');
    $payload = json_decode($raw ?: '{}', true);
    if (!is_array($payload)) {
        hmcm_json_response(['success' => false, 'message' => 'The request body must be valid JSON.'], 400);
    }

    return $payload;
}

function hmcm_json_response(array $payload, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=UTF-8');
    header('Cache-Control: no-store');
    echo json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}
