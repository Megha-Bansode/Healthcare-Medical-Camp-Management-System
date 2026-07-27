<?php
declare(strict_types=1);

require_once '../../config/database.php';
require_once '../../includes/session.php';
require_once '../../includes/platform_schema.php';
require_once '../../includes/resource_schema.php';
require_once '../../includes/resource_page.php';
check_auth(['camp-admin', 'super-admin']);
initialize_platform_schema($pdo);
initialize_camp_resource_schema($pdo);
$_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));
$message = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals((string)$_SESSION['csrf_token'], (string)($_POST['csrf_token'] ?? ''))) exit('Security validation failed.');
    $action = (string)($_POST['action'] ?? '');
    $campId = filter_var($_POST['camp_id'] ?? null, FILTER_VALIDATE_INT);
    $userId = filter_var($_POST['user_id'] ?? null, FILTER_VALIDATE_INT);
    try {
        if ($action === 'save' && $campId && $userId) {
            $pdo->prepare(
                'INSERT INTO camp_worker_assignments (camp_id,user_id,duty_role,shift_start,shift_end,notes)
                 VALUES (:camp_id,:user_id,:duty_role,NULLIF(:shift_start,""),NULLIF(:shift_end,""),:notes)
                 ON DUPLICATE KEY UPDATE duty_role=VALUES(duty_role),shift_start=VALUES(shift_start),shift_end=VALUES(shift_end),notes=VALUES(notes)'
            )->execute([
                'camp_id'=>$campId,'user_id'=>$userId,
                'duty_role'=>trim((string)($_POST['duty_role']??'')) ?: 'Camp Support',
                'shift_start'=>trim((string)($_POST['shift_start']??'')),
                'shift_end'=>trim((string)($_POST['shift_end']??'')),
                'notes'=>trim((string)($_POST['notes']??'')),
            ]);
            $message = 'Health worker allocation saved.';
        } elseif ($action === 'remove' && $campId && $userId) {
            $pdo->prepare('DELETE FROM camp_worker_assignments WHERE camp_id=:camp_id AND user_id=:user_id')->execute(['camp_id'=>$campId,'user_id'=>$userId]);
            $message = 'Health worker removed from the camp.';
        }
    } catch (Throwable $exception) {$error=$exception->getMessage();}
}

$q=trim((string)($_GET['q']??'')); $campFilter=(int)($_GET['camp']??0);
$where=[];$params=[];
if($q!==''){$where[]='(u.full_name LIKE :q OR c.title LIKE :q OR a.duty_role LIKE :q)';$params['q']='%'.$q.'%';}
if($campFilter){$where[]='c.id=:camp';$params['camp']=$campFilter;}
$sql='SELECT a.*,u.full_name,u.phone,c.title,c.location,c.start_date,c.status FROM camp_worker_assignments a JOIN users u ON u.id=a.user_id JOIN camps c ON c.id=a.camp_id';
if($where)$sql.=' WHERE '.implode(' AND ',$where);
$sql.=' ORDER BY c.start_date DESC,u.full_name';
$stmt=$pdo->prepare($sql);$stmt->execute($params);$allocations=$stmt->fetchAll();
$workers=array_values(array_filter($pdo->query('SELECT id,full_name,phone,role FROM users ORDER BY full_name')->fetchAll(),static fn($u)=>in_array(strtolower(str_replace(['_',' '],'-',trim((string)$u['role']))),['health-worker','staff','volunteer'],true)));
$camps=$pdo->query("SELECT id,title,start_date FROM camps WHERE status<>'Cancelled' ORDER BY start_date DESC")->fetchAll();

resource_page_head('Health Worker Allocation');
resource_page_start('workers','Health Worker Allocation','Allocate field staff, define responsibilities, and coordinate camp shifts.','<button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#workerModal"><i class="fa-solid fa-user-plus me-2"></i>Allocate Worker</button>');
?>
<?php if($message):?><div class="alert alert-success border-0 shadow-sm"><?=resource_escape($message)?></div><?php endif;?><?php if($error):?><div class="alert alert-danger"><?=resource_escape($error)?></div><?php endif;?>
<div class="row g-3 mb-4"><div class="col-md-4"><div class="card resource-metric shadow-sm p-3"><small class="text-muted text-uppercase">Total allocations</small><h3><?=count($allocations)?></h3></div></div><div class="col-md-4"><div class="card resource-metric shadow-sm p-3"><small class="text-muted text-uppercase">Available workers</small><h3><?=count($workers)?></h3></div></div><div class="col-md-4"><div class="card resource-metric shadow-sm p-3"><small class="text-muted text-uppercase">Covered camps</small><h3><?=count(array_unique(array_column($allocations,'camp_id')))?></h3></div></div></div>
<form method="get" class="card resource-card mb-4"><div class="card-body row g-3 align-items-end"><div class="col-md-7"><label class="form-label">Search allocations</label><input class="form-control" name="q" value="<?=resource_escape($q)?>" placeholder="Worker, camp or responsibility…"></div><div class="col-md-3"><label class="form-label">Camp</label><select class="form-select" name="camp"><option value="">All camps</option><?php foreach($camps as $camp):?><option value="<?=(int)$camp['id']?>" <?=$campFilter===(int)$camp['id']?'selected':''?>><?=resource_escape($camp['title'])?></option><?php endforeach;?></select></div><div class="col-md-2"><button class="btn btn-primary w-100">Filter</button></div></div></form>
<section class="card resource-card"><div class="table-responsive"><table class="table align-middle mb-0"><thead class="table-light"><tr><th>Health worker</th><th>Camp</th><th>Responsibility</th><th>Shift</th><th>Notes</th><th></th></tr></thead><tbody><?php if(!$allocations):?><tr><td colspan="6" class="text-center text-muted py-5">No worker allocations found.</td></tr><?php endif;?><?php foreach($allocations as $row):?><tr><td><strong><?=resource_escape($row['full_name'])?></strong><small class="d-block text-muted"><?=resource_escape($row['phone'])?></small></td><td><strong><?=resource_escape($row['title'])?></strong><small class="d-block text-muted"><?=resource_escape($row['start_date'])?></small></td><td><?=resource_escape($row['duty_role'])?></td><td><?=resource_escape(substr((string)$row['shift_start'],0,5))?>–<?=resource_escape(substr((string)$row['shift_end'],0,5))?></td><td><?=resource_escape($row['notes'])?></td><td><form method="post"><input type="hidden" name="csrf_token" value="<?=resource_escape($_SESSION['csrf_token'])?>"><input type="hidden" name="action" value="remove"><input type="hidden" name="camp_id" value="<?=(int)$row['camp_id']?>"><input type="hidden" name="user_id" value="<?=(int)$row['user_id']?>"><button class="resource-action text-danger"><i class="fa-solid fa-user-minus"></i></button></form></td></tr><?php endforeach;?></tbody></table></div></section>
<div class="modal fade" id="workerModal" tabindex="-1"><div class="modal-dialog modal-lg modal-dialog-centered"><form class="modal-content border-0 shadow" method="post"><div class="modal-header"><h2 class="modal-title h5">Allocate Health Worker</h2><button class="btn-close" data-bs-dismiss="modal" type="button"></button></div><div class="modal-body"><input type="hidden" name="csrf_token" value="<?=resource_escape($_SESSION['csrf_token'])?>"><input type="hidden" name="action" value="save"><div class="row g-3"><div class="col-md-6"><label class="form-label">Camp</label><select class="form-select" name="camp_id" required><option value="">Select camp</option><?php foreach($camps as $camp):?><option value="<?=(int)$camp['id']?>"><?=resource_escape($camp['title'].' · '.$camp['start_date'])?></option><?php endforeach;?></select></div><div class="col-md-6"><label class="form-label">Health worker</label><select class="form-select" name="user_id" required><option value="">Select worker</option><?php foreach($workers as $worker):?><option value="<?=(int)$worker['id']?>"><?=resource_escape($worker['full_name'])?></option><?php endforeach;?></select></div><div class="col-md-6"><label class="form-label">Responsibility</label><input class="form-control" name="duty_role" value="Registration Desk" required></div><div class="col-md-3"><label class="form-label">Shift start</label><input class="form-control" type="time" name="shift_start"></div><div class="col-md-3"><label class="form-label">Shift end</label><input class="form-control" type="time" name="shift_end"></div><div class="col-12"><label class="form-label">Instructions</label><textarea class="form-control" name="notes" rows="3"></textarea></div></div></div><div class="modal-footer"><button class="btn btn-light" data-bs-dismiss="modal" type="button">Cancel</button><button class="btn btn-primary">Save Allocation</button></div></form></div></div>
<?php resource_page_end();?>
