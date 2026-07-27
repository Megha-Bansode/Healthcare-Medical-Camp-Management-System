<?php
declare(strict_types=1);
require_once '../../config/database.php';require_once '../../includes/session.php';require_once '../../includes/analytics_data.php';
check_auth(['super-admin','camp-admin']);initialize_analytics($pdo);$type=(string)($_GET['report']??'camp');if(!in_array($type,['camp','patient','disease','medicine','doctor','attendance'],true))$type='camp';$report=analytics_report($pdo,$type,analytics_filters());$format=(string)($_GET['format']??'excel');$filename=strtolower(str_replace(' ','-',$report['title'])).'-'.date('Ymd');
if($format==='excel'){
 header('Content-Type: application/vnd.ms-excel; charset=utf-8');header('Content-Disposition: attachment; filename="'.$filename.'.xls"');
 echo "<table border='1'><tr>";foreach($report['headers']as$header)echo '<th>'.htmlspecialchars($header,ENT_QUOTES,'UTF-8').'</th>';echo '</tr>';
 foreach($report['rows']as$row){echo '<tr>';foreach($report['headers']as$header)echo '<td>'.htmlspecialchars((string)$row[$header],ENT_QUOTES,'UTF-8').'</td>';echo '</tr>';}echo '</table>';exit;
}
function ex(mixed $v):string{return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
?><!doctype html><html><head><meta charset="utf-8"><title><?=ex($report['title'])?></title><style>body{font-family:Arial;color:#172554;margin:30px}h1{color:#087eaa}table{width:100%;border-collapse:collapse;font-size:12px}th,td{border:1px solid #cbd5e1;padding:8px;text-align:left}th{background:#e8f5f8}.actions{text-align:right}@media print{.actions{display:none}}</style></head><body><div class="actions"><button onclick="window.print()">Download / Save as PDF</button></div><h1><?=ex($report['title'])?></h1><p>Generated <?=date('d M Y, H:i')?></p><table><thead><tr><?php foreach($report['headers']as$header):?><th><?=ex($header)?></th><?php endforeach;?></tr></thead><tbody><?php foreach($report['rows']as$row):?><tr><?php foreach($report['headers']as$header):?><td><?=ex($row[$header])?></td><?php endforeach;?></tr><?php endforeach;?></tbody></table><script>window.addEventListener('load',()=>window.print())</script></body></html>
