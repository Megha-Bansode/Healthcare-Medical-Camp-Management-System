<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/modules/clinical/backend/data.php';
require_once dirname(__DIR__, 2) . '/modules/clinical/backend/auth.php';

clinical_require_api_auth();
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

try {
    if ($method === 'GET') {
        $patientId = trim((string) ($_GET['patient'] ?? ''));
        if ($patientId === '') {
            hmcm_json_response(['success' => false, 'message' => 'patient is required.'], 422);
        }
        hmcm_json_response(['success' => true, 'diagnoses' => hmcm_diagnosis_history($patientId)]);
    }

    if ($method === 'POST') {
        hmcm_verify_csrf();
        $result = hmcm_save_diagnosis(hmcm_json_body());
        hmcm_json_response([
            'success' => true,
            'message' => 'Diagnosis saved successfully.',
            'data' => $result,
        ], 201);
    }

    header('Allow: GET, POST');
    hmcm_json_response(['success' => false, 'message' => 'Method not allowed.'], 405);
} catch (InvalidArgumentException $error) {
    hmcm_json_response(['success' => false, 'message' => $error->getMessage()], 422);
} catch (Throwable $error) {
    hmcm_json_response(['success' => false, 'message' => 'The diagnosis could not be saved.'], 500);
}
