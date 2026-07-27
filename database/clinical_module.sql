CREATE TABLE IF NOT EXISTS `clinical_doctors` (
    `id` VARCHAR(20) PRIMARY KEY,
    `user_id` INT DEFAULT NULL,
    `name` VARCHAR(120) NOT NULL,
    `speciality` VARCHAR(120) NOT NULL,
    `registration_number` VARCHAR(80) NOT NULL UNIQUE,
    `mobile` VARCHAR(30) DEFAULT NULL,
    `active` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `uq_clinical_doctor_user` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `clinical_camps` (
    `id` VARCHAR(20) PRIMARY KEY,
    `name` VARCHAR(160) NOT NULL,
    `location` VARCHAR(255) NOT NULL,
    `camp_date` DATE NOT NULL,
    `status` VARCHAR(40) NOT NULL DEFAULT 'Scheduled',
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `clinical_camp_assignments` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `camp_id` VARCHAR(20) NOT NULL,
    `doctor_id` VARCHAR(20) NOT NULL,
    `duty_role` VARCHAR(100) NOT NULL DEFAULT 'Consulting Doctor',
    `shift_start` TIME DEFAULT NULL,
    `shift_end` TIME DEFAULT NULL,
    `patient_capacity` INT NOT NULL DEFAULT 0,
    `notes` TEXT DEFAULT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `uq_clinical_camp_doctor` (`camp_id`, `doctor_id`),
    KEY `idx_clinical_assignment_doctor` (`doctor_id`),
    CONSTRAINT `fk_clinical_assignment_camp`
        FOREIGN KEY (`camp_id`) REFERENCES `clinical_camps` (`id`),
    CONSTRAINT `fk_clinical_assignment_doctor`
        FOREIGN KEY (`doctor_id`) REFERENCES `clinical_doctors` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `clinical_patients` (
    `id` VARCHAR(20) PRIMARY KEY,
    `user_id` INT DEFAULT NULL,
    `name` VARCHAR(120) NOT NULL,
    `date_of_birth` DATE NOT NULL,
    `gender` VARCHAR(30) NOT NULL,
    `blood_group` VARCHAR(10) DEFAULT NULL,
    `mobile` VARCHAR(30) NOT NULL UNIQUE,
    `emergency_contact` VARCHAR(180) DEFAULT NULL,
    `height_cm` DECIMAL(6,2) DEFAULT NULL,
    `weight_kg` DECIMAL(6,2) DEFAULT NULL,
    `allergy` TEXT DEFAULT NULL,
    `chronic_conditions` TEXT DEFAULT NULL,
    `care_status` VARCHAR(30) NOT NULL DEFAULT 'Healthy',
    `assigned_doctor_id` VARCHAR(20) DEFAULT NULL,
    `camp_id` VARCHAR(20) DEFAULT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `uq_clinical_patient_user` (`user_id`),
    CONSTRAINT `fk_clinical_patient_doctor`
        FOREIGN KEY (`assigned_doctor_id`) REFERENCES `clinical_doctors` (`id`),
    CONSTRAINT `fk_clinical_patient_camp`
        FOREIGN KEY (`camp_id`) REFERENCES `clinical_camps` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `clinical_appointments` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `patient_id` VARCHAR(20) NOT NULL,
    `doctor_id` VARCHAR(20) NOT NULL,
    `camp_id` VARCHAR(20) DEFAULT NULL,
    `scheduled_at` DATETIME NOT NULL,
    `consultation_type` VARCHAR(80) NOT NULL DEFAULT 'General consultation',
    `status` VARCHAR(30) NOT NULL DEFAULT 'Scheduled',
    `priority` VARCHAR(20) NOT NULL DEFAULT 'Routine',
    `reason` TEXT DEFAULT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY `idx_clinical_appointment_doctor_time` (`doctor_id`, `scheduled_at`),
    KEY `idx_clinical_appointment_patient` (`patient_id`),
    CONSTRAINT `fk_clinical_appointment_patient`
        FOREIGN KEY (`patient_id`) REFERENCES `clinical_patients` (`id`),
    CONSTRAINT `fk_clinical_appointment_doctor`
        FOREIGN KEY (`doctor_id`) REFERENCES `clinical_doctors` (`id`),
    CONSTRAINT `fk_clinical_appointment_camp`
        FOREIGN KEY (`camp_id`) REFERENCES `clinical_camps` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `clinical_diagnoses` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `patient_id` VARCHAR(20) NOT NULL,
    `doctor_id` VARCHAR(20) NOT NULL,
    `camp_id` VARCHAR(20) DEFAULT NULL,
    `visit_date` DATE NOT NULL,
    `chief_complaint` TEXT DEFAULT NULL,
    `disease_category` VARCHAR(100) DEFAULT NULL,
    `symptoms` TEXT NOT NULL,
    `clinical_findings` TEXT DEFAULT NULL,
    `diagnosis` TEXT NOT NULL,
    `severity` VARCHAR(20) NOT NULL DEFAULT 'Mild',
    `blood_pressure` VARCHAR(30) DEFAULT NULL,
    `pulse` VARCHAR(30) DEFAULT NULL,
    `temperature` VARCHAR(30) DEFAULT NULL,
    `spo2` VARCHAR(30) DEFAULT NULL,
    `respiratory_rate` VARCHAR(30) DEFAULT NULL,
    `height_cm` DECIMAL(6,2) DEFAULT NULL,
    `weight_kg` DECIMAL(6,2) DEFAULT NULL,
    `bmi` DECIMAL(5,2) DEFAULT NULL,
    `treatment_plan` TEXT DEFAULT NULL,
    `advice` TEXT DEFAULT NULL,
    `followup_date` DATE DEFAULT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY `idx_clinical_diagnoses_patient_visit` (`patient_id`, `visit_date`),
    CONSTRAINT `fk_clinical_diagnosis_patient`
        FOREIGN KEY (`patient_id`) REFERENCES `clinical_patients` (`id`),
    CONSTRAINT `fk_clinical_diagnosis_doctor`
        FOREIGN KEY (`doctor_id`) REFERENCES `clinical_doctors` (`id`),
    CONSTRAINT `fk_clinical_diagnosis_camp`
        FOREIGN KEY (`camp_id`) REFERENCES `clinical_camps` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `clinical_medicines` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(150) NOT NULL,
    `strength` VARCHAR(80) NOT NULL,
    `stock_quantity` INT NOT NULL DEFAULT 0,
    `unit` VARCHAR(40) NOT NULL DEFAULT 'units',
    `reorder_level` INT NOT NULL DEFAULT 20,
    `active` TINYINT(1) NOT NULL DEFAULT 1,
    UNIQUE KEY `uq_clinical_medicine` (`name`, `strength`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `clinical_prescriptions` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `prescription_number` VARCHAR(80) NOT NULL UNIQUE,
    `patient_id` VARCHAR(20) NOT NULL,
    `diagnosis_id` INT NOT NULL,
    `doctor_id` VARCHAR(20) NOT NULL,
    `prescribed_at` DATETIME NOT NULL,
    `general_instructions` TEXT DEFAULT NULL,
    `diet_advice` TEXT DEFAULT NULL,
    `followup_date` DATE DEFAULT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY `idx_clinical_prescriptions_patient_date` (`patient_id`, `prescribed_at`),
    CONSTRAINT `fk_clinical_prescription_patient`
        FOREIGN KEY (`patient_id`) REFERENCES `clinical_patients` (`id`),
    CONSTRAINT `fk_clinical_prescription_diagnosis`
        FOREIGN KEY (`diagnosis_id`) REFERENCES `clinical_diagnoses` (`id`),
    CONSTRAINT `fk_clinical_prescription_doctor`
        FOREIGN KEY (`doctor_id`) REFERENCES `clinical_doctors` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `clinical_prescription_items` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `prescription_id` INT NOT NULL,
    `medicine_id` INT DEFAULT NULL,
    `medicine_name` VARCHAR(150) NOT NULL,
    `strength` VARCHAR(80) DEFAULT NULL,
    `dosage` VARCHAR(80) NOT NULL,
    `frequency` VARCHAR(80) NOT NULL,
    `duration` VARCHAR(80) NOT NULL,
    `route` VARCHAR(50) NOT NULL DEFAULT 'Oral',
    `instructions` TEXT DEFAULT NULL,
    `sort_order` INT NOT NULL DEFAULT 0,
    KEY `idx_clinical_items_prescription` (`prescription_id`, `sort_order`),
    CONSTRAINT `fk_clinical_item_prescription`
        FOREIGN KEY (`prescription_id`) REFERENCES `clinical_prescriptions` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_clinical_item_medicine`
        FOREIGN KEY (`medicine_id`) REFERENCES `clinical_medicines` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
