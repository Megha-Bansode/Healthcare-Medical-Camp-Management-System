<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/modules/clinical/backend/data.php';
require_once dirname(__DIR__, 2) . '/modules/clinical/backend/auth.php';

clinical_require_api_auth();
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

try {
    if ($method === 'GET') {
        $prescriptionId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if ($prescriptionId) {
            $prescription = hmcm_prescription((int) $prescriptionId);
            if (!$prescription) {
                hmcm_json_response(['success' => false, 'message' => 'Prescription not found.'], 404);
            }
            hmcm_json_response(['success' => true, 'prescription' => $prescription]);
        }

        $patientId = trim((string) ($_GET['patient'] ?? ''));
        if ($patientId === '') {
            hmcm_json_response(['success' => false, 'message' => 'patient or id is required.'], 422);
        }
        hmcm_json_response([
            'success' => true,
            'prescriptions' => hmcm_prescription_history($patientId),
            'latest' => hmcm_latest_prescription($patientId),
        ]);
    }

    if ($method === 'POST') {
        hmcm_verify_csrf();
        $result = hmcm_save_prescription(hmcm_json_body());
        hmcm_json_response([
            'success' => true,
            'message' => 'Prescription saved successfully.',
            'data' => $result,
        ], 201);
    }

    header('Allow: GET, POST');
    hmcm_json_response(['success' => false, 'message' => 'Method not allowed.'], 405);
} catch (InvalidArgumentException $error) {
    hmcm_json_response(['success' => false, 'message' => $error->getMessage()], 422);
} catch (Throwable $error) {
    hmcm_json_response(['success' => false, 'message' => 'The prescription could not be saved.'], 500);
}
