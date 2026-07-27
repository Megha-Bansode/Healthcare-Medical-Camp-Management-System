<?php
declare(strict_types=1);

require_once __DIR__ . '/platform_schema.php';
require_once __DIR__ . '/health_worker_schema.php';
require_once __DIR__ . '/resource_schema.php';

function initialize_analytics(PDO $connection): void
{
    initialize_platform_schema($connection);
    initialize_health_worker_schema($connection);
    initialize_camp_resource_schema($connection);
}

function analytics_options(PDO $connection): array
{
    return [
        'camps'=>$connection->query('SELECT id,title FROM camps ORDER BY title')->fetchAll(),
        'centers'=>$connection->query('SELECT id,name FROM centers ORDER BY name')->fetchAll(),
        'doctors'=>$connection->query('SELECT id,name FROM clinical_doctors WHERE active=1 ORDER BY name')->fetchAll(),
        'diseases'=>$connection->query("SELECT DISTINCT COALESCE(NULLIF(disease_category,''),diagnosis) name FROM clinical_diagnoses ORDER BY name")->fetchAll(PDO::FETCH_COLUMN),
    ];
}

function analytics_filters(): array
{
    return [
        'q'=>trim((string)($_GET['q']??'')),
        'camp'=>(int)($_GET['camp']??0),
        'center'=>(int)($_GET['center']??0),
        'doctor'=>trim((string)($_GET['doctor']??'')),
        'disease'=>trim((string)($_GET['disease']??'')),
        'from'=>trim((string)($_GET['from']??'')),
        'to'=>trim((string)($_GET['to']??'')),
    ];
}

function analytics_report(PDO $db,string $type,array $f): array
{
    $definitions=[
        'camp'=>[
            'title'=>'Medical Camp Statistics','description'=>'Monitor camp volume, status, staffing, registrations, and treatment outcomes.',
            'sql'=>"SELECT c.title `Camp`,ce.name `Hospital / Center`,c.location `Location`,c.start_date `Start Date`,c.status `Status`,c.registered_patients `Registered Patients`,c.assigned_doctors `Assigned Doctors`,c.patients_treated `Patients Treated` FROM camps c JOIN centers ce ON ce.id=c.center_id",
            'date'=>'c.start_date','camp'=>'c.id','center'=>'c.center_id','search'=>['c.title','ce.name','c.location','c.status'],
        ],
        'patient'=>[
            'title'=>'Patient Statistics','description'=>'Analyze registrations, demographics, verification, attendance, and care status.',
            'sql'=>"SELECT p.name `Patient`,p.gender `Gender`,p.care_status `Care Status`,p.verification_status `Verification`,p.attendance_status `Attendance`,COALESCE(c.name,'Unassigned') `Camp`,p.created_at `Registered At` FROM clinical_patients p LEFT JOIN clinical_camps c ON c.id=p.camp_id",
            'date'=>'p.created_at','camp'=>"CAST(REPLACE(p.camp_id,'MC-','') AS UNSIGNED)",'doctor'=>'p.assigned_doctor_id','search'=>['p.name','p.id','p.mobile','p.care_status','c.name'],
        ],
        'disease'=>[
            'title'=>'Disease Analysis','description'=>'Track diagnosis prevalence, severity, affected patients, and clinical trends.',
            'sql'=>"SELECT COALESCE(NULLIF(d.disease_category,''),d.diagnosis) `Disease`,COUNT(*) `Cases`,COUNT(DISTINCT d.patient_id) `Patients`,SUM(d.severity='Severe') `Severe Cases`,MAX(d.visit_date) `Latest Visit` FROM clinical_diagnoses d LEFT JOIN clinical_camps c ON c.id=d.camp_id",
            'date'=>'d.visit_date','camp'=>"CAST(REPLACE(d.camp_id,'MC-','') AS UNSIGNED)",'doctor'=>'d.doctor_id','disease'=>"COALESCE(NULLIF(d.disease_category,''),d.diagnosis)",'search'=>['d.diagnosis','d.disease_category','d.symptoms'],'group'=>"COALESCE(NULLIF(d.disease_category,''),d.diagnosis)",
        ],
        'medicine'=>[
            'title'=>'Medicine Utilization','description'=>'Measure prescribing frequency, medicine demand, duration, and available stock.',
            'sql'=>"SELECT i.medicine_name `Medicine`,COALESCE(i.strength,'—') `Strength`,COUNT(*) `Times Prescribed`,COUNT(DISTINCT p.patient_id) `Patients`,COALESCE(m.stock_quantity,0) `Current Stock`,MAX(p.prescribed_at) `Last Used` FROM clinical_prescription_items i JOIN clinical_prescriptions p ON p.id=i.prescription_id LEFT JOIN clinical_medicines m ON m.id=i.medicine_id JOIN clinical_diagnoses d ON d.id=p.diagnosis_id",
            'date'=>'p.prescribed_at','camp'=>"CAST(REPLACE(d.camp_id,'MC-','') AS UNSIGNED)",'doctor'=>'p.doctor_id','disease'=>"COALESCE(NULLIF(d.disease_category,''),d.diagnosis)",'search'=>['i.medicine_name','i.strength'],'group'=>'i.medicine_name,i.strength,m.stock_quantity',
        ],
        'doctor'=>[
            'title'=>'Doctor Performance','description'=>'Compare consultations, unique patients, prescriptions, and camp participation.',
            'sql'=>"SELECT doc.name `Doctor`,doc.speciality `Speciality`,COUNT(DISTINCT d.id) `Consultations`,COUNT(DISTINCT d.patient_id) `Patients`,COUNT(DISTINCT p.id) `Prescriptions`,COUNT(DISTINCT a.camp_id) `Assigned Camps` FROM clinical_doctors doc LEFT JOIN clinical_diagnoses d ON d.doctor_id=doc.id LEFT JOIN clinical_prescriptions p ON p.doctor_id=doc.id LEFT JOIN clinical_camp_assignments a ON a.doctor_id=doc.id",
            'date'=>'d.visit_date','doctor'=>'doc.id','disease'=>"COALESCE(NULLIF(d.disease_category,''),d.diagnosis)",'search'=>['doc.name','doc.speciality'],'group'=>'doc.id,doc.name,doc.speciality',
        ],
        'attendance'=>[
            'title'=>'Camp Attendance Report','description'=>'Monitor verified registrations, attendance outcomes, and camp participation rates.',
            'sql'=>"SELECT COALESCE(c.name,'Unassigned') `Camp`,COUNT(*) `Registered`,SUM(p.verification_status='Verified') `Verified`,SUM(p.attendance_status='Present') `Present`,SUM(p.attendance_status='Absent') `Absent`,ROUND(100*SUM(p.attendance_status='Present')/NULLIF(COUNT(*),0),1) `Attendance Rate %` FROM clinical_patients p LEFT JOIN clinical_camps c ON c.id=p.camp_id",
            'date'=>'p.attendance_date','camp'=>"CAST(REPLACE(p.camp_id,'MC-','') AS UNSIGNED)",'doctor'=>'p.assigned_doctor_id','search'=>['c.name','p.name'],'group'=>'p.camp_id,c.name',
        ],
    ];
    $def=$definitions[$type]??$definitions['camp'];$where=[];$params=[];
    foreach(['camp','center','doctor','disease'] as $key){if(!empty($f[$key])&&!empty($def[$key])){$where[]=$def[$key].' = :'.$key;$params[$key]=$f[$key];}}
    if($f['from']!==''&&!empty($def['date'])){$where[]=$def['date'].' >= :from_date';$params['from_date']=$f['from'];}
    if($f['to']!==''&&!empty($def['date'])){$where[]=$def['date'].' <= :to_date';$params['to_date']=$f['to'].' 23:59:59';}
    if($f['q']!==''&&!empty($def['search'])){$parts=[];foreach($def['search'] as $index=>$column){$key='search_'.$index;$parts[]=$column.' LIKE :'.$key;$params[$key]='%'.$f['q'].'%';}$where[]='('.implode(' OR ',$parts).')';}
    $sql=$def['sql'].($where?' WHERE '.implode(' AND ',$where):'').(!empty($def['group'])?' GROUP BY '.$def['group']:'');
    $statement=$db->prepare($sql);$statement->execute($params);$rows=$statement->fetchAll();
    $headers=$rows?array_keys($rows[0]):[];
    $numeric=[];foreach($headers as $header){$sum=0;$found=false;foreach($rows as $row){if(is_numeric($row[$header])){$sum+=(float)$row[$header];$found=true;}}if($found)$numeric[$header]=$sum;}
    $kpis=[['Records',count($rows)]];foreach(array_slice($numeric,0,3,true) as $label=>$value)$kpis[]=[$label,round($value,1)];
    $chartLabels=[];$chartValues=[];foreach(array_slice($rows,0,10) as $index=>$row){$chartLabels[]=(string)($row[$headers[0]??'']??('Record '.($index+1)));$value=0;foreach(array_slice($row,1) as $candidate){if(is_numeric($candidate)){$value=(float)$candidate;break;}}$chartValues[]=$value;}
    return $def+['rows'=>$rows,'headers'=>$headers,'kpis'=>$kpis,'chartLabels'=>$chartLabels,'chartValues'=>$chartValues];
}
