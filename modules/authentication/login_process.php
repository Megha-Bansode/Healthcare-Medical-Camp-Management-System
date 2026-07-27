<?php
/**
 * Healthcare & Medical Camp Management System (HMCMS)
 * login_process.php — DECOMMISSIONED
 *
 * This file is NOT used by the login flow.
 * Login is handled via AJAX POST to api/login_api.php from login.php.
 *
 * This file previously had critical bugs:
 *   1. Mapped role slugs to display names ('super-admin' → 'Super Admin')
 *      then queried the DB using those display names, which do not match
 *      the stored role values ('super-admin', 'camp-admin', etc.).
 *   2. Reverse-mapped back from display names, breaking session role storage.
 *   3. Exposed raw database exception messages to the client.
 *
 * It has been decommissioned. All authentication goes through api/login_api.php.
 * Any direct access to this file receives a 410 Gone response.
 */

header('Content-Type: application/json');
http_response_code(410); // 410 Gone
echo json_encode([
    'success' => false,
    'message' => 'This endpoint is no longer available.',
]);
exit();
