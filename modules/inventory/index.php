<?php
declare(strict_types=1);
require_once '../../config/database.php';
require_once '../../includes/session.php';
require_once '../../includes/resource_schema.php';
require_once '../../includes/resource_page.php';
check_auth(['camp-admin','super-admin']);
initialize_camp_resource_schema($pdo);
$_SESSION['csrf_token']??=bin2hex(random_bytes(32));$message=$error='';

if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!hash_equals((string)$_SESSION['csrf_token'],(string)($_POST['csrf_token']??'')))exit('Security validation failed.');
 $action=(string)($_POST['action']??'');$id=filter_var($_POST['medicine_id']??null,FILTER_VALIDATE_INT);
 try{
  if(in_array($action,['add','edit'],true)){
   $name=trim((string)($_POST['medicine_name']??''));$category=trim((string)($_POST['category']??''));$quantity=max(0,(int)($_POST['stock_quantity']??0));
   if($name===''||$category==='')throw new RuntimeException('Medicine name and category are required.');
   $status=$quantity===0?'Out of Stock':($quantity<=10?'Low Stock':'In Stock');
   $values=['name'=>$name,'category'=>$category,'quantity'=>$quantity,'supplier'=>trim((string)($_POST['supplier']??'')),'expiry'=>trim((string)($_POST['expiry_date']??'')),'status'=>$status];
   if($action==='add'){
    $pdo->prepare('INSERT INTO medicines(medicine_name,category,stock_quantity,supplier,expiry_date,status) VALUES(:name,:category,:quantity,NULLIF(:supplier,""),NULLIF(:expiry,""),:status)')->execute($values);
    $message='Medicine added to inventory.';
   }elseif($id){
    $values['id']=$id;$pdo->prepare('UPDATE medicines SET medicine_name=:name,category=:category,stock_quantity=:quantity,supplier=NULLIF(:supplier,""),expiry_date=NULLIF(:expiry,""),status=:status WHERE id=:id')->execute($values);
    $message='Medicine inventory updated.';
   }
  }elseif($action==='delete'&&$id){$pdo->prepare('DELETE FROM medicines WHERE id=:id')->execute(['id'=>$id]);$message='Medicine removed from inventory.';}
 }catch(Throwable $exception){$error=$exception->getMessage();}
}
$q=trim((string)($_GET['q']??''));$statusFilter=trim((string)($_GET['status']??''));$categoryFilter=trim((string)($_GET['category']??''));
$where=[];$params=[];if($q!==''){$where[]='(medicine_name LIKE :q OR supplier LIKE :q)';$params['q']='%'.$q.'%';}if($statusFilter!==''){$where[]='status=:status';$params['status']=$statusFilter;}if($categoryFilter!==''){$where[]='category=:category';$params['category']=$categoryFilter;}
$sql='SELECT * FROM medicines'.($where?' WHERE '.implode(' AND ',$where):'').' ORDER BY medicine_name';$stmt=$pdo->prepare($sql);$stmt->execute($params);$medicines=$stmt->fetchAll();
$categories=$pdo->query('SELECT DISTINCT category FROM medicines ORDER BY category')->fetchAll(PDO::FETCH_COLUMN);
$summary=$pdo->query("SELECT COUNT(*) total,COALESCE(SUM(stock_quantity),0) units,SUM(status='Low Stock') low_stock,SUM(status='Out of Stock') out_stock FROM medicines")->fetch();
resource_page_head('Medicine Inventory');resource_page_start('inventory','Medicine Inventory','Track stock, suppliers, expiry dates, and replenishment status.','<button class="btn btn-primary" id="addMedicine" data-bs-toggle="modal" data-bs-target="#medicineModal"><i class="fa-solid fa-plus me-2"></i>Add Medicine</button>');
?>
<?php if($message):?><div class="alert alert-success border-0 shadow-sm"><?=resource_escape($message)?></div><?php endif;?><?php if($error):?><div class="alert alert-danger"><?=resource_escape($error)?></div><?php endif;?>
<div class="row g-3 mb-4"><?php foreach([['Medicines',(int)($summary['total']??0),'blue'],['Stock units',(int)($summary['units']??0),'teal'],['Low stock',(int)($summary['low_stock']??0),'warning'],['Out of stock',(int)($summary['out_stock']??0),'red']]as[$label,$value,$tone]):?><div class="col-sm-6 col-xl-3"><div class="card resource-metric shadow-sm p-3"><small class="text-muted text-uppercase fw-semibold"><?=resource_escape($label)?></small><h3 class="mb-0"><?=$value?></h3></div></div><?php endforeach;?></div>
<form class="card resource-card mb-4" method="get"><div class="card-body row g-3 align-items-end"><div class="col-lg-5"><label class="form-label">Search inventory</label><input class="form-control" name="q" value="<?=resource_escape($q)?>" placeholder="Medicine or supplier…"></div><div class="col-md-3"><label class="form-label">Category</label><select class="form-select" name="category"><option value="">All categories</option><?php foreach($categories as $category):?><option <?=$categoryFilter===$category?'selected':''?>><?=resource_escape($category)?></option><?php endforeach;?></select></div><div class="col-md-2"><label class="form-label">Status</label><select class="form-select" name="status"><option value="">All</option><?php foreach(['In Stock','Low Stock','Out of Stock']as $option):?><option <?=$statusFilter===$option?'selected':''?>><?=$option?></option><?php endforeach;?></select></div><div class="col-md-2"><button class="btn btn-primary w-100">Filter</button></div></div></form>
<section class="card resource-card"><div class="table-responsive"><table class="table align-middle mb-0"><thead class="table-light"><tr><th>Medicine</th><th>Category</th><th>Stock</th><th>Supplier</th><th>Expiry</th><th>Status</th><th></th></tr></thead><tbody><?php if(!$medicines):?><tr><td colspan="7" class="text-center text-muted py-5">No medicines found.</td></tr><?php endif;?><?php foreach($medicines as $medicine):$payload=resource_escape(json_encode($medicine,JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_TAG|JSON_HEX_AMP));?><tr><td><strong><?=resource_escape($medicine['medicine_name'])?></strong></td><td><?=resource_escape($medicine['category'])?></td><td><strong><?=(int)$medicine['stock_quantity']?></strong></td><td><?=resource_escape($medicine['supplier']?:'—')?></td><td><?=resource_escape($medicine['expiry_date']?:'—')?></td><td><span class="badge bg-primary bg-opacity-10 text-primary"><?=resource_escape($medicine['status'])?></span></td><td class="text-nowrap"><button class="resource-action edit-medicine" data-medicine="<?=$payload?>" title="Edit"><i class="fa-solid fa-pen"></i></button><form method="post" class="d-inline"><input type="hidden" name="csrf_token" value="<?=resource_escape($_SESSION['csrf_token'])?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="medicine_id" value="<?=(int)$medicine['id']?>"><button class="resource-action text-danger" onclick="return confirm('Remove this medicine?')"><i class="fa-solid fa-trash"></i></button></form></td></tr><?php endforeach;?></tbody></table></div></section>
<div class="modal fade" id="medicineModal" tabindex="-1"><div class="modal-dialog modal-lg modal-dialog-centered"><form class="modal-content border-0 shadow" method="post" id="medicineForm"><div class="modal-header"><h2 class="modal-title h5" id="medicineTitle">Add Medicine</h2><button class="btn-close" data-bs-dismiss="modal" type="button"></button></div><div class="modal-body"><input type="hidden" name="csrf_token" value="<?=resource_escape($_SESSION['csrf_token'])?>"><input type="hidden" name="action" value="add"><input type="hidden" name="medicine_id"><div class="row g-3"><div class="col-md-6"><label class="form-label">Medicine name</label><input class="form-control" name="medicine_name" required></div><div class="col-md-6"><label class="form-label">Category</label><input class="form-control" name="category" required></div><div class="col-md-4"><label class="form-label">Stock quantity</label><input class="form-control" type="number" min="0" name="stock_quantity" required></div><div class="col-md-4"><label class="form-label">Supplier</label><input class="form-control" name="supplier"></div><div class="col-md-4"><label class="form-label">Expiry date</label><input class="form-control" type="date" name="expiry_date"></div></div></div><div class="modal-footer"><button class="btn btn-light" data-bs-dismiss="modal" type="button">Cancel</button><button class="btn btn-primary">Save Medicine</button></div></form></div></div>
<script>
document.addEventListener('DOMContentLoaded',()=>{const form=document.getElementById('medicineForm'),modal=new bootstrap.Modal('#medicineModal'),title=document.getElementById('medicineTitle');document.getElementById('addMedicine').addEventListener('click',()=>{form.reset();form.elements.action.value='add';form.elements.medicine_id.value='';title.textContent='Add Medicine'});document.querySelectorAll('.edit-medicine').forEach(button=>button.addEventListener('click',()=>{const item=JSON.parse(button.dataset.medicine);form.reset();['medicine_id','medicine_name','category','stock_quantity','supplier','expiry_date'].forEach(name=>form.elements[name].value=item[name==='medicine_id'?'id':name]||'');form.elements.action.value='edit';title.textContent='Update Medicine';modal.show()}))});
</script>
<?php resource_page_end();?>
