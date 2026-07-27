        </div>
        <?php auth_render_footer(); ?>
    </main>
</div>

<div class="toast-container position-fixed bottom-0 end-0 p-4" style="z-index:1055">
    <div id="successToast" class="toast align-items-center border-0 shadow" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body fw-semibold d-flex align-items-center gap-2" id="toastMessage">
                <i class="fa-solid fa-circle-check fa-lg"></i>
                <span>The change is saved successfully.</span>
            </div>
            <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php if (basename(dirname((string) ($_SERVER['PHP_SELF'] ?? ''))) === 'reports'): ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="../../assets/js/charts.js"></script>
<?php endif; ?>
<script src="../../assets/js/dashboard.js"></script>
<script src="../../assets/js/superadmin.js?v=2"></script>
<script src="../../assets/js/clinical-overlay.js?v=1.3"></script>
<!-- Universal Language Selector + Dark Mode Toggle for every authenticated page -->
<?php if (!defined('HMCMS_PORTAL_SCRIPTS_LOADED')): ?>
<script src="../../assets/js/doctor-portal.js?v=20260724-3"></script>
<script src="../../assets/js/clinical/app-language.js"></script>
<?php endif; ?>
</body>
</html>

