<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/data.php';
require_once dirname(__DIR__, 2) . '/patients/portal_components.php';

function hmcm_render_view(string $viewPath, string $page): void
{
    clinical_require_page_auth();

    $html = is_file($viewPath) ? file_get_contents($viewPath) : false;
    if ($html === false) {
        http_response_code(500);
        exit('The requested clinical view is unavailable.');
    }

    try {
        $pageData = hmcm_page_data($page);
    } catch (Throwable $error) {
        http_response_code(500);
        exit('Clinical data could not be loaded: ' . htmlspecialchars($error->getMessage(), ENT_QUOTES, 'UTF-8'));
    }

    $activeNavigation = match ($page) {
        'diagnosis' => 'diagnosis',
        'prescription' => 'prescriptions',
        'generate-prescription' => 'generate',
        default => '',
    };
    ob_start();
    portal_render_sidebar($activeNavigation);
    $portalSidebar = (string) ob_get_clean();
    ob_start();
    portal_render_topbar();
    $portalTopbar = (string) ob_get_clean();
    ob_start();
    portal_render_footer();
    $portalFooter = (string) ob_get_clean();

    if ($page === 'generate-prescription') {
        $portalSidebar = str_replace(
            'class="app-sidebar role-aware-sidebar sidebar portal-sidebar diagnosis-sidebar"',
            'class="app-sidebar role-aware-sidebar sidebar portal-sidebar diagnosis-sidebar no-print"',
            $portalSidebar
        );
        $portalTopbar = str_replace(
            'class="topbar portal-topbar app-header authenticated-topbar"',
            'class="topbar portal-topbar app-header authenticated-topbar no-print"',
            $portalTopbar
        );
    }

    $html = strtr($html, [
        'href="../css/diagnosis.css"' => 'href="../../assets/css/clinical/diagnosis.css"',
        'href="../css/prescription.css"' => 'href="../../assets/css/clinical/prescription.css"',
        'href="../css/prescription-responsive.css"' => 'href="../../assets/css/clinical/prescription-responsive.css"',
        'href="../css/generate-prescription-responsive.css"' => 'href="../../assets/css/clinical/generate-prescription-responsive.css"',
        'href="../css/macos-neo.css"' => 'href="../../assets/css/clinical/macos-neo.css"',
        'src="../js/diagnosis.js"' => 'src="../../assets/js/clinical/diagnosis.js"',
        'src="../js/prescription.js"' => 'src="../../assets/js/clinical/prescription.js"',
        'src="../js/generatePrescription.js"' => 'src="../../assets/js/clinical/generatePrescription.js"',
        'src="../js/patient-search.js"' => 'src="../../assets/js/clinical/patient-search.js"',
        'src="../js/app-language.js"' => 'src="../../assets/js/clinical/app-language.js"',
        'href="diagnosis.html#patientListCard"' => 'href="../patients/index.php"',
        'href="#"><i class="fa-regular fa-clock"></i>Appointments' => 'href="../appointments/index.php"><i class="fa-regular fa-clock"></i>Appointments',
        'href="../monitoring/index.php"><i class="fa-solid fa-tent"></i>Medical Camps' => 'href="../assigned-camps/index.php"><i class="fa-solid fa-tent"></i>Assigned Camps',
        'href="#"><i class="fa-solid fa-user-doctor"></i>Doctors' => 'href="../dashboard/dashboard-doctor.php"><i class="fa-solid fa-user-doctor"></i>Doctors',
        'href="diagnosis.html' => 'href="diagnosis.php',
        'href="prescription.html' => 'href="prescription.php',
        'href="generate-prescription.html' => 'href="generate-prescription.php',
        '<strong>Admin Staff</strong>' => '<strong>' . htmlspecialchars((string) ($_SESSION['full_name'] ?? 'Clinical Staff'), ENT_QUOTES, 'UTF-8') . '</strong>',
        '<small class="text-secondary">Administrator</small>' => '<small class="text-secondary">' . htmlspecialchars(ucwords(str_replace('-', ' ', clinical_normalized_role())), ENT_QUOTES, 'UTF-8') . '</small>',
    ]);

    $html = preg_replace('/<aside\b[^>]*>.*?<\/aside>/s', $portalSidebar, $html, 1) ?? $html;
    $html = preg_replace('/<header\b[^>]*class="topbar[^"]*"[^>]*>.*?<\/header>/s', $portalTopbar, $html, 1) ?? $html;
    $html = preg_replace('/<\/main>/', $portalFooter . "\n</main>", $html, 1) ?? $html;
    $html = str_replace(
        '<link href="../../assets/css/clinical/macos-neo.css" rel="stylesheet" />',
        '<link href="../../assets/css/clinical/macos-neo.css" rel="stylesheet" />'
            . "\n    <link href=\"../../assets/css/style.css?v=1.9\" rel=\"stylesheet\" />"
            . "\n    <link href=\"../../assets/css/doctor-portal.css?v=20260724-8\" rel=\"stylesheet\" />"
            . "\n    <link href=\"../../assets/css/medservices-app.css?v=20260724-12\" rel=\"stylesheet\" />",
        $html
    );
    $html = preg_replace('/<html class="([^"]*)"/', '<html class="$1 clinical-motion-mode"', $html, 1) ?? $html;
    $html = preg_replace('/<body(?:\s+class="([^"]*)")?>/', '<body class="portal-page $1">', $html, 1) ?? $html;
    $html = str_replace(
        '</body>',
        "    <script src=\"../../assets/js/doctor-portal.js?v=20260724-3\"></script>\n  </body>",
        $html
    );

    $encodedData = json_encode(
        $pageData,
        JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
            | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
    );
    $bootstrap = "    <script>\n"
        . "      window.HMCMS_DATA={$encodedData};\n"
        . "      window.HMCMS_IMAGE_BASE='../../assets/images/clinical/';\n"
        . "      window.HMCMS_SCRIPT_BASE='../../assets/js/clinical/';\n"
        . "      window.HMCMS_DATA_BASE='../../assets/data/clinical/';\n"
        . "    </script>\n"
        . "    <script src=\"../../assets/js/clinical/php-data.js\"></script>\n";

    $html = preg_replace(
        '/(\s*<script src="\.\.\/\.\.\/assets\/js\/clinical\/[^"]+\.js"><\/script>)/',
        "\n{$bootstrap}$1",
        $html,
        1
    ) ?? $html;

    header('Content-Type: text/html; charset=UTF-8');
    header('Cache-Control: no-store');
    echo $html;
}
