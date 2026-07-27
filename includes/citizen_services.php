<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/modules/clinical/backend/database.php';
require_once __DIR__ . '/resource_schema.php';

function initialize_citizen_services(PDO $connection): void
{
    static $initialized = false;
    if ($initialized) return;
    hmcm_initialize_clinical_database($connection);
    initialize_camp_resource_schema($connection);
    $columns=$connection->query('DESCRIBE clinical_patients')->fetchAll(PDO::FETCH_COLUMN);
    if(!in_array('user_id',$columns,true)){
        $connection->exec('ALTER TABLE clinical_patients ADD COLUMN user_id INT DEFAULT NULL AFTER id');
        $connection->exec('ALTER TABLE clinical_patients ADD UNIQUE KEY uq_clinical_patient_user(user_id)');
    }
    $connection->exec(<<<'SQL'
      CREATE TABLE IF NOT EXISTS citizen_camp_registrations(
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        camp_id INT NOT NULL,
        clinical_patient_id VARCHAR(20) NOT NULL,
        status VARCHAR(20) NOT NULL DEFAULT 'Registered',
        registered_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY uq_citizen_camp(user_id,camp_id),
        KEY idx_citizen_patient(clinical_patient_id)
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    SQL);
    $initialized=true;
}

function citizen_patient_profile(PDO $connection,int $userId): array
{
    initialize_citizen_services($connection);
    $statement=$connection->prepare('SELECT * FROM clinical_patients WHERE user_id=:user_id LIMIT 1');
    $statement->execute(['user_id'=>$userId]);$profile=$statement->fetch();
    if($profile)return $profile;
    $statement=$connection->prepare('SELECT id,full_name,phone,gender,dob FROM users WHERE id=:id');
    $statement->execute(['id'=>$userId]);$user=$statement->fetch();
    if(!$user)throw new RuntimeException('Citizen account was not found.');
    if(!empty($user['phone'])){
        $statement=$connection->prepare('SELECT * FROM clinical_patients WHERE user_id IS NULL AND mobile=:mobile LIMIT 1');
        $statement->execute(['mobile'=>$user['phone']]);$profile=$statement->fetch();
    }
    if($profile){
        $connection->prepare('UPDATE clinical_patients SET user_id=:user_id WHERE id=:id')->execute(['user_id'=>$userId,'id'=>$profile['id']]);
    }else{
        $id='PT-U'.$userId;$mobile=trim((string)($user['phone']??'')) ?: 'USER-'.$userId;
        $connection->prepare('INSERT INTO clinical_patients(id,user_id,name,date_of_birth,gender,mobile,care_status) VALUES(:id,:user_id,:name,:dob,:gender,:mobile,"Healthy")')
          ->execute(['id'=>$id,'user_id'=>$userId,'name'=>$user['full_name']?:'Citizen '.$userId,'dob'=>$user['dob']?:'1990-01-01','gender'=>$user['gender']?:'Other','mobile'=>$mobile]);
    }
    $statement=$connection->prepare('SELECT * FROM clinical_patients WHERE user_id=:user_id LIMIT 1');$statement->execute(['user_id'=>$userId]);
    return $statement->fetch();
}
