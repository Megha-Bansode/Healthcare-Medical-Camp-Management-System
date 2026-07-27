<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/clinical/backend/auth.php';
require_once dirname(__DIR__) . '/patients/portal_components.php';
require_once dirname(__DIR__, 2) . '/includes/db.php';

clinical_require_page_auth();

$dateRange = (string) ($_GET['date_range'] ?? '30');
$centerId = filter_var($_GET['center'] ?? null, FILTER_VALIDATE_INT) ?: 0;
$reportType = in_array(($_GET['report_type'] ?? ''), ['overview', 'patients', 'medicines'], true)
    ? (string) $_GET['report_type']
    : 'overview';
$allowedRanges = ['7', '30', '90', 'year'];
if (!in_array($dateRange, $allowedRanges, true)) {
    $dateRange = '30';
}

$conditions = [$dateRange === 'year' ? 'YEAR(c.start_date) = YEAR(CURDATE())' : 'c.start_date >= DATE_SUB(CURDATE(), INTERVAL ' . (int) $dateRange . ' DAY)'];
$parameters = [];
if ($centerId > 0) {
    $conditions[] = 'c.center_id = :center_id';
    $parameters['center_id'] = $centerId;
}
$statement = $pdo->prepare(
    "SELECT DATE_FORMAT(c.start_date, '%Y-%m') AS period_key,
            DATE_FORMAT(c.start_date, '%M %Y') AS period_label,
            COUNT(*) AS camps_count,
            COALESCE(SUM(c.patients_treated), 0) AS patient_count,
            ROUND(100 * SUM(c.status = 'Completed') / COUNT(*)) AS success_rate
     FROM camps c
     WHERE " . implode(' AND ', $conditions) . "
     GROUP BY period_key, period_label
     ORDER BY period_key DESC"
);
$statement->execute($parameters);
$reportRows = $statement->fetchAll();
$centers = $pdo->query("SELECT id, name FROM centers WHERE status = 'Active' ORDER BY name")->fetchAll();
$totalCamps = array_sum(array_column($reportRows, 'camps_count'));
$totalPatients = array_sum(array_column($reportRows, 'patient_count'));
$medicineUnits = 0;
$successRate = $reportRows === [] ? 0 : (int) round(array_sum(array_column($reportRows, 'success_rate')) / count($reportRows));

$activeKey = 'reports';
$pageTitle = 'Reports';
$htmlClass = 'neo-ui clinical-motion-mode';
$bodyClass = 'portal-page operations-portal-page reports-portal-page';
$extraStylesHtml = '
<link href="../../assets/css/clinical/diagnosis.css" rel="stylesheet">
<link href="../../assets/css/clinical/macos-neo.css" rel="stylesheet">
<link href="../../assets/css/operations-portal.css" rel="stylesheet">';
include '../../includes/header.php';
?>
                <div class="page-heading portal-page-heading">
                    <div>
                        <span class="portal-eyebrow">
                            <i class="fa-solid fa-chart-simple" aria-hidden="true"></i>
                            Operational intelligence
                        </span>
                        <h1>Analytics &amp; Reports</h1>
                        <p class="breadcrumb">
                            <a href="../dashboard/dashboard.php">Dashboard</a>
                            <i class="fa-solid fa-chevron-right mx-1 small" aria-hidden="true"></i>
                            Reports
                        </p>
                    </div>
                    <div class="portal-heading-actions">
                        <button class="btn subtle-btn" id="exportPdfBtn" type="button">
                            <i class="fa-solid fa-file-pdf" aria-hidden="true"></i>
                            Export PDF
                        </button>
                        <button class="btn btn-primary" id="exportCsvBtn" type="button">
                            <i class="fa-solid fa-file-csv" aria-hidden="true"></i>
                            Export CSV
                        </button>
                    </div>
                </div>

                <section class="portal-hero operations-hero reports-hero portal-reveal" aria-labelledby="reportsHeroTitle">
                    <div class="portal-hero-copy">
                        <span class="portal-hero-kicker">
                            <i class="fa-solid fa-chart-line" aria-hidden="true"></i>
                            Connected outcomes
                        </span>
                        <h2 id="reportsHeroTitle">Turn camp activity into clearer decisions.</h2>
                        <p>
                            Review patient outreach, camp performance, medicine distribution,
                            and monthly success trends in one focused reporting workspace.
                        </p>
                        <div class="portal-hero-actions">
                            <a href="#reportBreakdown" class="portal-hero-link">
                                Review detailed data
                                <i class="fa-solid fa-arrow-down" aria-hidden="true"></i>
                            </a>
                            <span><i class="fa-solid fa-shield-heart" aria-hidden="true"></i> Export-ready summaries</span>
                        </div>
                    </div>
                    <div class="portal-hero-visual" aria-hidden="true">
                        <span class="operations-orbit-icon reports-orbit-icon">
                            <i class="fa-solid fa-chart-pie"></i>
                        </span>
                        <img src="../../assets/images/clinical/medical-care-motion.webp" alt="">
                    </div>
                </section>

                <section class="portal-metrics" aria-label="Latest reporting summary">
                    <article class="card portal-metric portal-reveal">
                        <span class="portal-metric-icon is-blue">
                            <i class="fa-solid fa-tent" aria-hidden="true"></i>
                        </span>
                        <span class="portal-metric-copy">
                            <small>Camps conducted</small>
                            <strong><?= portal_escape((string) $totalCamps) ?></strong>
                            <span>Selected reporting period</span>
                        </span>
                        <i class="fa-solid fa-arrow-trend-up portal-metric-arrow" aria-hidden="true"></i>
                    </article>

                    <article class="card portal-metric portal-reveal">
                        <span class="portal-metric-icon is-mint">
                            <i class="fa-solid fa-user-group" aria-hidden="true"></i>
                        </span>
                        <span class="portal-metric-copy">
                            <small>Patients registered</small>
                            <strong><?= portal_escape(number_format($totalPatients)) ?></strong>
                            <span>Selected reporting period</span>
                        </span>
                        <i class="fa-solid fa-heart-pulse portal-metric-arrow" aria-hidden="true"></i>
                    </article>

                    <article class="card portal-metric portal-reveal">
                        <span class="portal-metric-icon is-amber">
                            <i class="fa-solid fa-capsules" aria-hidden="true"></i>
                        </span>
                        <span class="portal-metric-copy">
                            <small>Medicines dispatched</small>
                            <strong><?= portal_escape(number_format($medicineUnits)) ?></strong>
                            <span>Recorded units distributed</span>
                        </span>
                        <i class="fa-solid fa-boxes-stacked portal-metric-arrow" aria-hidden="true"></i>
                    </article>

                    <article class="card portal-metric portal-reveal">
                        <span class="portal-metric-icon is-coral">
                            <i class="fa-solid fa-bullseye" aria-hidden="true"></i>
                        </span>
                        <span class="portal-metric-copy">
                            <small>Success rate</small>
                            <strong><?= portal_escape((string) $successRate) ?>%</strong>
                            <span>Average completion rate</span>
                        </span>
                        <i class="fa-solid fa-award portal-metric-arrow" aria-hidden="true"></i>
                    </article>
                </section>

                <section class="card section-card operations-section operations-filter-section portal-reveal">
                    <div class="section-title operations-section-heading">
                        <div>
                            <span class="portal-eyebrow">
                                <i class="fa-solid fa-sliders" aria-hidden="true"></i>
                                Report controls
                            </span>
                            <h2>Filter report view</h2>
                            <span class="section-note">Choose a period, healthcare center, and reporting focus.</span>
                        </div>
                    </div>
                    <form class="operations-filter-grid">
                        <label>
                            <span>Date range</span>
                            <select class="form-select" name="date_range">
                                <option value="7" <?= $dateRange === '7' ? 'selected' : '' ?>>Last 7 days</option>
                                <option value="30" <?= $dateRange === '30' ? 'selected' : '' ?>>Last 30 days</option>
                                <option value="90" <?= $dateRange === '90' ? 'selected' : '' ?>>Last 3 months</option>
                                <option value="year" <?= $dateRange === 'year' ? 'selected' : '' ?>>This year</option>
                            </select>
                        </label>
                        <label>
                            <span>Healthcare center</span>
                            <select class="form-select" name="center">
                                <option value="">All centers</option>
                                <?php foreach ($centers as $center): ?><option value="<?= (int) $center['id'] ?>" <?= $centerId === (int) $center['id'] ? 'selected' : '' ?>><?= portal_escape($center['name']) ?></option><?php endforeach; ?>
                            </select>
                        </label>
                        <label>
                            <span>Report type</span>
                            <select class="form-select" name="report_type">
                                <option value="overview" <?= $reportType === 'overview' ? 'selected' : '' ?>>General overview</option>
                                <option value="patients" <?= $reportType === 'patients' ? 'selected' : '' ?>>Patient outreach</option>
                                <option value="medicines" <?= $reportType === 'medicines' ? 'selected' : '' ?>>Medicine utilization</option>
                            </select>
                        </label>
                        <button type="submit" class="btn btn-primary">
                            <i class="fa-solid fa-filter" aria-hidden="true"></i>
                            Apply filters
                        </button>
                    </form>
                </section>

                <section class="reports-workspace">
                    <article class="card section-card operations-section reports-chart-card portal-reveal">
                        <div class="section-title operations-section-heading">
                            <div>
                                <span class="portal-eyebrow">
                                    <i class="fa-solid fa-chart-column" aria-hidden="true"></i>
                                    Seven-month view
                                </span>
                                <h2>Camp performance &amp; patient outreach</h2>
                                <span class="section-note">A comparative view of treatments and camps conducted.</span>
                            </div>
                            <span class="operations-data-badge">
                                <i class="fa-solid fa-circle" aria-hidden="true"></i>
                                Updated monthly
                            </span>
                        </div>
                        <div class="reports-chart-wrap">
                            <canvas id="performanceChart"></canvas>
                        </div>
                    </article>

                    <article class="card section-card operations-section reports-insight-card portal-reveal">
                        <div class="section-title operations-section-heading">
                            <div>
                                <span class="portal-eyebrow">
                                    <i class="fa-solid fa-lightbulb" aria-hidden="true"></i>
                                    Snapshot
                                </span>
                                <h2>Latest insights</h2>
                            </div>
                        </div>
                        <div class="reports-insights">
                            <div>
                                <span class="is-mint"><i class="fa-solid fa-arrow-trend-up"></i></span>
                                <p><strong>9.7% outreach growth</strong><small>Compared with June 2026</small></p>
                            </div>
                            <div>
                                <span class="is-blue"><i class="fa-solid fa-people-group"></i></span>
                                <p><strong>155 patients per camp</strong><small>Average for July 2026</small></p>
                            </div>
                            <div>
                                <span class="is-amber"><i class="fa-solid fa-box-open"></i></span>
                                <p><strong>2.5 units per patient</strong><small>Medicine distribution ratio</small></p>
                            </div>
                        </div>
                        <a class="reports-camp-link" href="../monitoring/index.php">
                            Open medical camps
                            <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                        </a>
                    </article>
                </section>

                <section class="card section-card operations-section reports-table-card portal-reveal" id="reportBreakdown">
                    <div class="section-title operations-section-heading">
                        <div>
                            <span class="portal-eyebrow">
                                <i class="fa-solid fa-table-list" aria-hidden="true"></i>
                                Monthly breakdown
                            </span>
                            <h2>Detailed report data</h2>
                            <span class="section-note">The same records are used for PDF and CSV exports.</span>
                        </div>
                        <span class="operations-data-badge">
                            <i class="fa-solid fa-file-export" aria-hidden="true"></i>
                            Export enabled
                        </span>
                    </div>
                    <div class="table-responsive">
                        <table class="table portal-table reports-table" id="reportsTable">
                            <thead>
                                <tr>
                                    <th scope="col">Month</th>
                                    <th scope="col">Camps conducted</th>
                                    <th scope="col">Patients registered</th>
                                    <th scope="col">Medicines dispatched</th>
                                    <th scope="col">Success rate</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($reportRows === []): ?><tr><td colspan="5" class="text-center py-4">No report data matches the selected filters.</td></tr><?php endif; ?>
                                <?php foreach ($reportRows as $row): ?>
                                    <tr>
                                        <td><strong class="portal-cell-title"><?= portal_escape($row['period_label']) ?></strong></td>
                                        <td><?= portal_escape($row['camps_count']) ?></td>
                                        <td><?= portal_escape(number_format((int) $row['patient_count'])) ?></td>
                                        <td>0 units</td>
                                        <td><span class="portal-status <?= (int) $row['success_rate'] >= 90 ? 'is-completed' : 'is-planned' ?>"><?= portal_escape($row['success_rate']) ?>%</span></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </section>



    <?php
    $chartRows = array_reverse($reportRows);
    $chartSeries = [
        'labels' => array_map(static fn(array $row): string => (string) $row['period_label'], $chartRows),
        'patients' => array_map(static fn(array $row): int => (int) $row['patient_count'], $chartRows),
        'camps' => array_map(static fn(array $row): int => (int) $row['camps_count'], $chartRows),
    ];
    ?>
    <script>window.HMCMS_REPORT_SERIES = <?= json_encode($chartSeries, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;</script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.31/jspdf.plugin.autotable.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const table = document.getElementById('reportsTable');

            document.getElementById('exportCsvBtn')?.addEventListener('click', () => {
                const lines = [...table.querySelectorAll('tr')].map((row) =>
                    [...row.querySelectorAll('th, td')]
                        .map((cell) => `"${cell.innerText.replace(/"/g, '""').replace(/(\r\n|\n|\r)/gm, ' ').trim()}"`)
                        .join(',')
                );
                const blob = new Blob([`${lines.join('\r\n')}\r\n`], { type: 'text/csv;charset=utf-8;' });
                const link = document.createElement('a');
                const url = URL.createObjectURL(blob);

                link.href = url;
                link.download = 'hmcms_report.csv';
                link.hidden = true;
                document.body.appendChild(link);
                link.click();
                link.remove();
                URL.revokeObjectURL(url);
            });

            document.getElementById('exportPdfBtn')?.addEventListener('click', () => {
                if (!window.jspdf?.jsPDF) {
                    window.portalNotify?.('PDF tools are still loading. Please try again.');
                    return;
                }

                const { jsPDF } = window.jspdf;
                const documentPdf = new jsPDF('p', 'pt', 'a4');

                documentPdf.setFontSize(18);
                documentPdf.text('HMCMS - Analytics & Reports', 40, 40);
                documentPdf.setFontSize(10);
                documentPdf.setTextColor(100);
                documentPdf.text(`Exported on: ${new Date().toLocaleString()}`, 40, 60);
                documentPdf.autoTable({
                    html: '#reportsTable',
                    startY: 80,
                    theme: 'grid',
                    styles: { fontSize: 10, cellPadding: 6 },
                    headStyles: { fillColor: [14, 165, 201], textColor: 255 },
                    alternateRowStyles: { fillColor: [234, 246, 251] },
                });
                documentPdf.save('hmcms_report.pdf');
            });
        });
    </script>
<?php
portal_render_scripts();
include '../../includes/footer.php';
?>
