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
    hmcm_json_response(['success' => true, 'medicines' => hmcm_medicines()]);
} catch (Throwable $error) {
    hmcm_json_response(['success' => false, 'message' => 'Medicine inventory could not be loaded.'], 500);
}
