<?php
declare(strict_types=1);

require_once dirname(__DIR__, 3) . '/includes/session.php';

function clinical_allowed_roles(): array
{
    return ['super-admin', 'camp-admin', 'doctor', 'health-worker'];
}

function clinical_normalized_role(): string
{
    return str_replace('_', '-', (string) ($_SESSION['role'] ?? ''));
}

function clinical_require_page_auth(): void
{
    if (!is_logged_in()) {
        header('Location: ../authentication/login.php?msg=please_login');
        exit();
    }

    if (!in_array(clinical_normalized_role(), clinical_allowed_roles(), true)) {
        header('Location: ../dashboard/dashboard.php');
        exit();
    }
}

function clinical_require_api_auth(): void
{
    if (!is_logged_in()) {
        hmcm_json_response([
            'success' => false,
            'message' => 'Please sign in to continue.',
        ], 401);
    }

    if (!in_array(clinical_normalized_role(), clinical_allowed_roles(), true)) {
        hmcm_json_response([
            'success' => false,
            'message' => 'Your account does not have access to clinical records.',
        ], 403);
    }
}
