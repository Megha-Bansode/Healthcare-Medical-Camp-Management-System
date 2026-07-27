<?php
declare(strict_types=1);

require_once '../../config/database.php';
require_once '../../includes/session.php';
require_once '../../includes/authenticated_layout.php';
check_auth(['super-admin']);

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$query = trim((string) ($_GET['q'] ?? ''));
$role = str_replace('_', '-', trim((string) ($_GET['role'] ?? '')));
$status = trim((string) ($_GET['status'] ?? ''));
$allowedRoles = ['super-admin', 'camp-admin', 'doctor', 'health-worker', 'citizen'];
$allowedStatuses = ['Active', 'Inactive'];
if (!in_array($role, $allowedRoles, true)) {
    $role = '';
}
if (!in_array($status, $allowedStatuses, true)) {
    $status = '';
}

$conditions = [];
$parameters = [];
if ($query !== '') {
    $conditions[] = '(full_name LIKE :query OR email LIKE :query OR username LIKE :query OR phone LIKE :query)';
    $parameters['query'] = '%' . $query . '%';
}
if ($role !== '') {
    $conditions[] = 'role = :role';
    $parameters['role'] = $role;
}
if ($status !== '') {
    $conditions[] = 'status = :status';
    $parameters['status'] = $status;
}

$sql = 'SELECT id, full_name, email, username, phone, role, status, created_at FROM users';
if ($conditions !== []) {
    $sql .= ' WHERE ' . implode(' AND ', $conditions);
}
$sql .= ' ORDER BY created_at DESC, id DESC';
$statement = $pdo->prepare($sql);
$statement->execute($parameters);
$users = $statement->fetchAll();

$summary = $pdo->query(
    "SELECT COUNT(*) AS total,
            SUM(status = 'Active') AS active_count,
            SUM(role = 'doctor') AS doctor_count,
            SUM(role = 'health-worker') AS worker_count
     FROM users"
)->fetch();

$messages = [
    'created' => 'User created successfully.',
    'updated' => 'User details updated successfully.',
    'activated' => 'User account activated successfully.',
    'deactivated' => 'User account deactivated successfully.',
];
$errors = [
    'csrf' => 'Security validation failed. Please try again.',
    'invalid' => 'Please provide valid information in all required fields.',
    'duplicate' => 'That email address or username is already registered.',
    'database' => 'The user record could not be saved.',
    'self_status' => 'You cannot deactivate your own signed-in account.',
];
$notice = $messages[(string) ($_GET['msg'] ?? '')] ?? '';
$errorNotice = $errors[(string) ($_GET['error'] ?? '')] ?? '';

function user_role_label(string $role): string
{
    return match (str_replace('_', '-', $role)) {
        'super-admin' => 'Super Admin',
        'camp-admin' => 'Camp Admin',
        'health-worker' => 'Health Worker',
        'doctor' => 'Doctor',
        default => 'Citizen / Patient',
    };
}
$activeKey = 'users';
$pageTitle = 'User Management';
$topbarSearchPlaceholder = 'Search users…';
$topbarSearchId = 'userManagementTopSearch';
$bodyClass = 'user-management-page';
$extraStylesHtml = '
    <style>
        .user-management-page .content-body { padding-bottom: 48px; }
        .user-avatar { display:grid; width:42px; height:42px; place-items:center; border-radius:13px; color:#087eaa; font-weight:800; background:#eaf6fb; }
        .user-table-card { overflow:hidden; border:0; border-radius:20px; box-shadow:0 16px 38px rgba(15,23,42,.07); }
        .user-table-card tbody tr { transition:background .25s ease, transform .25s ease; }
        .user-table-card tbody tr:hover { background:#f7fcfe; }
        .user-filter-card { border:0; border-radius:20px; box-shadow:0 12px 32px rgba(15,23,42,.06); }
        .user-action { display:inline-grid; width:35px; height:35px; place-items:center; border:1px solid #dceaf0; border-radius:11px; background:#fff; }
        .user-action:hover { color:#087eaa; border-color:#8dd9f0; transform:translateY(-2px); }
        .user-metric { border:0; border-radius:18px; transition:transform .35s cubic-bezier(.16,1,.3,1), box-shadow .35s ease; }
        .user-metric:hover { transform:translateY(-5px); box-shadow:0 16px 36px rgba(15,23,42,.1)!important; }
        @media (max-width: 767px) { .user-page-heading { align-items:flex-start!important; flex-direction:column; gap:14px; } }
    </style>';
include '../../includes/header.php';
?>
            <div class="d-flex align-items-center justify-content-between mb-4 user-page-heading">
                <div><h1 class="h3 fw-bold mb-1">User Management</h1><p class="text-muted mb-0">Create, review, update, activate, and deactivate system accounts.</p></div>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addUserModal"><i class="fa-solid fa-user-plus me-2"></i>Add User</button>
            </div>

            <?php if ($notice): ?><div class="alert alert-success border-0 shadow-sm"><i class="fa-solid fa-circle-check me-2"></i><?= htmlspecialchars($notice, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
            <?php if ($errorNotice): ?><div class="alert alert-danger border-0 shadow-sm"><i class="fa-solid fa-triangle-exclamation me-2"></i><?= htmlspecialchars($errorNotice, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>

            <div class="row g-3 mb-4">
                <?php foreach ([
                    ['Total users', (int) ($summary['total'] ?? 0), 'fa-users', 'blue'],
                    ['Active users', (int) ($summary['active_count'] ?? 0), 'fa-user-check', 'green'],
                    ['Doctors', (int) ($summary['doctor_count'] ?? 0), 'fa-user-doctor', 'teal'],
                    ['Health workers', (int) ($summary['worker_count'] ?? 0), 'fa-user-nurse', 'warning'],
                ] as [$label, $value, $icon, $tone]): ?>
                    <div class="col-sm-6 col-xl-3"><article class="card user-metric shadow-sm h-100 p-3"><div class="d-flex justify-content-between align-items-center"><div><span class="text-muted small text-uppercase fw-semibold"><?= $label ?></span><h3 class="mb-0 mt-1 fw-bold"><?= $value ?></h3></div><div class="stat-icon <?= $tone ?>"><i class="fa-solid <?= $icon ?>"></i></div></div></article></div>
                <?php endforeach; ?>
            </div>

            <form class="card user-filter-card mb-4" method="get">
                <div class="card-body"><div class="row g-3 align-items-end">
                    <div class="col-lg-5"><label class="form-label" for="userSearch">Search users</label><div class="input-group"><span class="input-group-text bg-white border-end-0"><i class="fa-solid fa-magnifying-glass"></i></span><input class="form-control border-start-0" id="userSearch" name="q" value="<?= htmlspecialchars($query, ENT_QUOTES, 'UTF-8') ?>" placeholder="Name, email, username or phone…"></div></div>
                    <div class="col-sm-6 col-lg-2"><label class="form-label" for="roleFilter">Role</label><select class="form-select" id="roleFilter" name="role"><option value="">All roles</option><?php foreach ($allowedRoles as $option): ?><option value="<?= $option ?>" <?= $role === $option ? 'selected' : '' ?>><?= user_role_label($option) ?></option><?php endforeach; ?></select></div>
                    <div class="col-sm-6 col-lg-2"><label class="form-label" for="statusFilter">Status</label><select class="form-select" id="statusFilter" name="status"><option value="">All statuses</option><?php foreach ($allowedStatuses as $option): ?><option value="<?= $option ?>" <?= $status === $option ? 'selected' : '' ?>><?= $option ?></option><?php endforeach; ?></select></div>
                    <div class="col-lg-3 d-flex gap-2"><button class="btn btn-primary flex-fill" type="submit"><i class="fa-solid fa-filter me-1"></i>Filter</button><a class="btn btn-outline-secondary" href="user_list.php">Clear</a></div>
                </div></div>
            </form>

            <section class="card user-table-card">
                <div class="card-header bg-white border-0 py-3 d-flex justify-content-between"><h2 class="h6 fw-bold mb-0">System users</h2><span class="text-muted small"><?= count($users) ?> result<?= count($users) === 1 ? '' : 's' ?></span></div>
                <div class="table-responsive"><table class="table align-middle mb-0"><thead class="table-light"><tr><th>User</th><th>Role</th><th>Contact</th><th>Status</th><th>Created</th><th class="text-end">Actions</th></tr></thead><tbody>
                <?php if ($users === []): ?><tr><td colspan="6" class="text-center text-muted py-5">No users match the selected filters.</td></tr><?php endif; ?>
                <?php foreach ($users as $user):
                    $payload = htmlspecialchars((string) json_encode($user, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP), ENT_QUOTES, 'UTF-8');
                    $initials = strtoupper(substr((string) $user['full_name'], 0, 1));
                ?>
                    <tr><td><div class="d-flex align-items-center gap-3"><span class="user-avatar"><?= htmlspecialchars($initials, ENT_QUOTES, 'UTF-8') ?></span><span><strong class="d-block"><?= htmlspecialchars($user['full_name'], ENT_QUOTES, 'UTF-8') ?></strong><small class="text-muted">@<?= htmlspecialchars($user['username'], ENT_QUOTES, 'UTF-8') ?></small></span></div></td><td><?= htmlspecialchars(user_role_label($user['role']), ENT_QUOTES, 'UTF-8') ?></td><td><span class="d-block"><?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?></span><small class="text-muted"><?= htmlspecialchars((string) ($user['phone'] ?: 'No phone'), ENT_QUOTES, 'UTF-8') ?></small></td><td><span class="badge <?= $user['status'] === 'Active' ? 'bg-success' : 'bg-secondary' ?> bg-opacity-10 <?= $user['status'] === 'Active' ? 'text-success' : 'text-secondary' ?>"><?= htmlspecialchars($user['status'], ENT_QUOTES, 'UTF-8') ?></span></td><td><?= htmlspecialchars(date('d M Y', strtotime((string) $user['created_at'])), ENT_QUOTES, 'UTF-8') ?></td><td class="text-end text-nowrap">
                        <button class="user-action btn-view-user" type="button" data-user="<?= $payload ?>" title="View"><i class="fa-regular fa-eye"></i></button>
                        <button class="user-action btn-edit-user" type="button" data-user="<?= $payload ?>" title="Edit"><i class="fa-solid fa-pen"></i></button>
                        <form action="delete_user.php" method="post" class="d-inline"><input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"><input type="hidden" name="user_id" value="<?= (int) $user['id'] ?>"><input type="hidden" name="status" value="<?= $user['status'] === 'Active' ? 'Inactive' : 'Active' ?>"><button class="user-action <?= $user['status'] === 'Active' ? 'text-danger' : 'text-success' ?>" type="submit" title="<?= $user['status'] === 'Active' ? 'Deactivate' : 'Activate' ?>" onclick="return confirm('Change this user account status?')"><i class="fa-solid <?= $user['status'] === 'Active' ? 'fa-user-slash' : 'fa-user-check' ?>"></i></button></form>
                    </td></tr>
                <?php endforeach; ?>
                </tbody></table></div>
            </section>
        </div>
        <?php auth_render_footer(); ?>
    </main>
</div>

<?php
$roleOptions = '';
foreach ($allowedRoles as $option) {
    $roleOptions .= '<option value="' . $option . '">' . htmlspecialchars(user_role_label($option), ENT_QUOTES, 'UTF-8') . '</option>';
}
?>
<div class="modal fade" id="addUserModal" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-lg modal-dialog-centered"><form class="modal-content border-0 shadow" action="add_user.php" method="post"><div class="modal-header"><h2 class="modal-title h5">Add New User</h2><button class="btn-close" data-bs-dismiss="modal" type="button"></button></div><div class="modal-body"><input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"><div class="row g-3"><div class="col-md-6"><label class="form-label">Full name</label><input class="form-control" name="full_name" required></div><div class="col-md-6"><label class="form-label">Email</label><input class="form-control" type="email" name="email" required></div><div class="col-md-6"><label class="form-label">Username</label><input class="form-control" name="username" required></div><div class="col-md-6"><label class="form-label">Phone</label><input class="form-control" name="phone"></div><div class="col-md-6"><label class="form-label">Role</label><select class="form-select" name="role" required><?= $roleOptions ?></select></div><div class="col-md-6"><label class="form-label">Temporary password</label><input class="form-control" type="password" name="password" minlength="8" required></div></div></div><div class="modal-footer"><button class="btn btn-light" type="button" data-bs-dismiss="modal">Cancel</button><button class="btn btn-primary" type="submit"><i class="fa-solid fa-user-plus me-1"></i>Create User</button></div></form></div></div>

<div class="modal fade" id="editUserModal" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-lg modal-dialog-centered"><form class="modal-content border-0 shadow" action="edit_user.php" method="post" id="editUserForm"><div class="modal-header"><h2 class="modal-title h5">Edit User</h2><button class="btn-close" data-bs-dismiss="modal" type="button"></button></div><div class="modal-body"><input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"><input type="hidden" name="user_id"><div class="row g-3"><div class="col-md-6"><label class="form-label">Full name</label><input class="form-control" name="full_name" required></div><div class="col-md-6"><label class="form-label">Email</label><input class="form-control" type="email" name="email" required></div><div class="col-md-6"><label class="form-label">Username</label><input class="form-control" name="username" required></div><div class="col-md-6"><label class="form-label">Phone</label><input class="form-control" name="phone"></div><div class="col-md-6"><label class="form-label">Role</label><select class="form-select" name="role" required><?= $roleOptions ?></select></div></div></div><div class="modal-footer"><button class="btn btn-light" type="button" data-bs-dismiss="modal">Cancel</button><button class="btn btn-primary" type="submit">Save Changes</button></div></form></div></div>

<div class="modal fade" id="viewUserModal" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><div class="modal-content border-0 shadow"><div class="modal-header"><h2 class="modal-title h5">User Details</h2><button class="btn-close" data-bs-dismiss="modal" type="button"></button></div><div class="modal-body" id="viewUserContent"></div><div class="modal-footer"><button class="btn btn-light" data-bs-dismiss="modal" type="button">Close</button></div></div></div></div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const editModal = new bootstrap.Modal(document.getElementById('editUserModal'));
    const viewModal = new bootstrap.Modal(document.getElementById('viewUserModal'));
    document.querySelectorAll('.btn-edit-user').forEach(button => button.addEventListener('click', () => {
        const user = JSON.parse(button.dataset.user);
        const form = document.getElementById('editUserForm');
        ['user_id', 'full_name', 'email', 'username', 'phone', 'role'].forEach(name => { form.elements[name].value = user[name] || ''; });
        editModal.show();
    }));
    document.querySelectorAll('.btn-view-user').forEach(button => button.addEventListener('click', () => {
        const user = JSON.parse(button.dataset.user);
        const safe = value => { const node = document.createElement('span'); node.textContent = value || 'Not recorded'; return node.innerHTML; };
        document.getElementById('viewUserContent').innerHTML = `<div class="text-center mb-4"><span class="user-avatar mx-auto mb-2"><i class="fa-solid fa-user"></i></span><h3 class="h5">${safe(user.full_name)}</h3><span class="badge bg-primary bg-opacity-10 text-primary">${safe(user.role.replaceAll('-', ' '))}</span></div><dl class="row mb-0"><dt class="col-4">Username</dt><dd class="col-8">@${safe(user.username)}</dd><dt class="col-4">Email</dt><dd class="col-8">${safe(user.email)}</dd><dt class="col-4">Phone</dt><dd class="col-8">${safe(user.phone)}</dd><dt class="col-4">Status</dt><dd class="col-8">${safe(user.status)}</dd><dt class="col-4">Created</dt><dd class="col-8">${safe(user.created_at)}</dd></dl>`;
        viewModal.show();
    }));
});
</script>
<?php include '../../includes/footer.php'; ?>
