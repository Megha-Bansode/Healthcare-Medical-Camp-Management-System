<?php
/**
 * Healthcare & Medical Camp Management System (HMCMS)
 * register_process.php — DECOMMISSIONED
 *
 * This file is NOT used by the registration flow.
 * Registration is handled directly by register.php (self-posting form).
 *
 * This file previously had critical bugs:
 *   1. Saved display-name role strings ('Staff', 'Patient') instead of system role slugs.
 *   2. Referenced a non-existent 'name' column in the INSERT query.
 *   3. Allowed public registration as super-admin and camp-admin.
 *
 * It has been decommissioned. All registration goes through register.php only.
 * Any direct access to this file is redirected to the login page.
 */

header('Content-Type: application/json');
http_response_code(410); // 410 Gone
echo json_encode([
    'success' => false,
    'message' => 'This endpoint is no longer available. Please use the registration form.',
]);
exit();
