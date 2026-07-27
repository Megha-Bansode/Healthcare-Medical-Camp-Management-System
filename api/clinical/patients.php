<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/modules/clinical/backend/data.php';
require_once dirname(__DIR__, 2) . '/modules/clinical/backend/auth.php';

clinical_require_api_auth();

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
    header('Allow: GET');
    hmcm_json_response(['success' => false, 'message' => 'Method not allowed.'], 405);
}

try {
    $patientId = trim((string) ($_GET['id'] ?? ''));
    if ($patientId === '') {
        hmcm_json_response(['success' => true, 'patients' => hmcm_patient_directory()]);
    }

    $bundle = hmcm_patient_bundle($patientId);
    if (!$bundle) {
        hmcm_json_response(['success' => false, 'message' => 'Patient not found.'], 404);
    }

    hmcm_json_response(['success' => true, 'data' => $bundle]);
} catch (Throwable $error) {
    hmcm_json_response(['success' => false, 'message' => 'Patient data could not be loaded.'], 500);
}
