INSERT IGNORE INTO `clinical_doctors` (`id`, `name`, `speciality`, `registration_number`, `mobile`) VALUES
('DR-001', 'Dr. Sharma', 'General Medicine', 'DMC-45821', '+91 98100 11001'),
('DR-002', 'Dr. Nair', 'Internal Medicine', 'DMC-47309', '+91 98100 11002'),
('DR-003', 'Dr. Iyer', 'Diabetology', 'DMC-51284', '+91 98100 11003'),
('DR-004', 'Dr. Mehta', 'Paediatrics', 'DMC-52991', '+91 98100 11004');

INSERT IGNORE INTO `clinical_camps` (`id`, `name`, `location`, `camp_date`, `status`) VALUES
('CAMP-24', 'SwasthyaSetu Community Camp', 'Dwarka Community Centre, New Delhi', '2026-07-20', 'Completed'),
('CAMP-25', 'Women Wellness Camp', 'Janakpuri Health Centre, New Delhi', '2026-07-20', 'Completed'),
('CAMP-26', 'Respiratory Health Camp', 'Rohini Sector 9, New Delhi', '2026-07-20', 'Completed'),
('CAMP-27', 'Diabetes Screening Camp', 'Vasant Kunj Community Hall, New Delhi', '2026-07-19', 'Completed'),
('CAMP-28', 'Child Wellness Camp', 'Najafgarh Primary School, New Delhi', '2026-07-22', 'In progress');

INSERT IGNORE INTO `clinical_camp_assignments`
    (`id`, `camp_id`, `doctor_id`, `duty_role`, `shift_start`, `shift_end`, `patient_capacity`, `notes`)
VALUES
(1, 'CAMP-24', 'DR-001', 'Lead Physician', '09:00:00', '15:00:00', 45, 'General medicine and triage supervision.'),
(2, 'CAMP-26', 'DR-001', 'Consulting Physician', '10:00:00', '16:00:00', 35, 'Respiratory screening and consultation desk.'),
(3, 'CAMP-25', 'DR-002', 'Consulting Physician', '09:30:00', '14:30:00', 40, 'Women wellness consultation desk.'),
(4, 'CAMP-27', 'DR-003', 'Specialist Physician', '08:30:00', '14:00:00', 32, 'Diabetes screening and high-risk reviews.'),
(5, 'CAMP-28', 'DR-004', 'Paediatrician', '09:00:00', '15:30:00', 38, 'Child wellness and preventive care.');

INSERT IGNORE INTO `clinical_patients` (
    `id`, `name`, `date_of_birth`, `gender`, `blood_group`, `mobile`,
    `emergency_contact`, `height_cm`, `weight_kg`, `allergy`,
    `chronic_conditions`, `care_status`, `assigned_doctor_id`, `camp_id`
) VALUES
('PT-10024', 'Rahul Sharma', '1994-04-18', 'Male', 'B+', '+91 98765 43210', 'Anita Sharma · +91 98765 43111', 174, 71, 'Penicillin', 'None reported', 'Healthy', 'DR-001', 'CAMP-24'),
('PT-10031', 'Sunita Kapoor', '1981-02-09', 'Female', 'A+', '+91 98111 24580', 'Rajesh Kapoor · +91 98111 24581', 160, 68, 'None known', 'Hypertension', 'Follow-up', 'DR-002', 'CAMP-25'),
('PT-10038', 'Arjun Kumar', '1997-01-27', 'Male', 'O+', '+91 99220 38117', 'Meena Kumar · +91 99220 38118', 178, 76, 'Dust', 'Seasonal asthma', 'Follow-up', 'DR-001', 'CAMP-26'),
('PT-10042', 'Priya Das', '1970-05-15', 'Female', 'AB+', '+91 97644 10229', 'Anil Das · +91 97644 10220', 155, 72, 'Sulfa drugs', 'Type 2 diabetes', 'Critical', 'DR-003', 'CAMP-27'),
('PT-10047', 'Meera Patil', '1988-11-04', 'Female', 'O-', '+91 98920 47841', 'Nitin Patil · +91 98920 47842', 163, 59, 'None known', 'None reported', 'Healthy', 'DR-002', 'CAMP-25'),
('PT-10053', 'Vikram Singh', '1968-08-21', 'Male', 'A-', '+91 98670 53118', 'Kavita Singh · +91 98670 53119', 171, 83, 'Aspirin', 'Hypertension', 'Follow-up', 'DR-003', 'CAMP-27'),
('PT-10058', 'Aarav Joshi', '2017-06-12', 'Male', 'B-', '+91 98202 58011', 'Rina Joshi · +91 98202 58012', 132, 31, 'None known', 'None reported', 'Healthy', 'DR-004', 'CAMP-28'),
('PT-10064', 'Fatima Khan', '1990-09-30', 'Female', 'B+', '+91 99870 64021', 'Imran Khan · +91 99870 64022', 158, 62, 'Ibuprofen', 'Migraine', 'Follow-up', 'DR-001', 'CAMP-24');

INSERT IGNORE INTO `clinical_appointments`
    (`id`, `patient_id`, `doctor_id`, `camp_id`, `scheduled_at`, `consultation_type`, `status`, `priority`, `reason`)
VALUES
(1, 'PT-10024', 'DR-001', 'CAMP-24', '2026-07-23 09:30:00', 'Follow-up consultation', 'Scheduled', 'Routine', 'Viral fever recovery review'),
(2, 'PT-10038', 'DR-001', 'CAMP-26', '2026-07-23 10:15:00', 'Respiratory review', 'Checked in', 'Urgent', 'Persistent cough and asthma monitoring'),
(3, 'PT-10064', 'DR-001', 'CAMP-24', '2026-07-23 11:00:00', 'Follow-up consultation', 'Scheduled', 'Routine', 'Migraine treatment review'),
(4, 'PT-10031', 'DR-002', 'CAMP-25', '2026-07-23 09:45:00', 'Blood pressure review', 'Scheduled', 'Urgent', 'Hypertension follow-up'),
(5, 'PT-10042', 'DR-003', 'CAMP-27', '2026-07-23 09:00:00', 'Diabetes review', 'Checked in', 'Critical', 'High glucose reassessment'),
(6, 'PT-10058', 'DR-004', 'CAMP-28', '2026-07-23 10:30:00', 'Child wellness', 'Scheduled', 'Routine', 'Preventive wellness consultation');

INSERT IGNORE INTO `clinical_medicines` (`id`, `name`, `strength`, `stock_quantity`, `unit`, `reorder_level`) VALUES
(1, 'Paracetamol', '500mg', 125, 'tablets', 40),
(2, 'Paracetamol', '650mg', 74, 'tablets', 30),
(3, 'Azithromycin', '250mg', 42, 'tablets', 20),
(4, 'Amoxicillin', '250mg', 18, 'capsules', 25),
(5, 'Cetirizine', '10mg', 93, 'tablets', 30),
(6, 'ORS', '1 sachet', 210, 'sachets', 60),
(7, 'Vitamin C', '500mg', 116, 'tablets', 35),
(8, 'Ibuprofen', '400mg', 56, 'tablets', 25),
(9, 'Amlodipine', '5mg', 67, 'tablets', 30),
(10, 'Metformin', '500mg', 88, 'tablets', 40),
(11, 'Salbutamol Inhaler', '100mcg', 24, 'inhalers', 15),
(12, 'Pantoprazole', '40mg', 63, 'tablets', 25);

INSERT IGNORE INTO `clinical_diagnoses` (
    `id`, `patient_id`, `doctor_id`, `camp_id`, `visit_date`,
    `chief_complaint`, `disease_category`, `symptoms`, `clinical_findings`,
    `diagnosis`, `severity`, `blood_pressure`, `pulse`, `temperature`,
    `spo2`, `respiratory_rate`, `height_cm`, `weight_kg`, `bmi`,
    `treatment_plan`, `advice`, `followup_date`
) VALUES
(1, 'PT-10024', 'DR-001', 'CAMP-24', '2026-07-20', 'Fever and body ache for two days', 'Infectious disease', 'Fever, fatigue, mild headache and body ache.', 'Mild fever; hydration adequate; no respiratory distress.', 'Viral Fever', 'Mild', '120/80', '78 bpm', '100.4 °F', '98%', '18/min', 174, 71, 23.5, 'Supportive treatment, hydration and antipyretics.', 'Rest, adequate fluids and return if fever persists beyond three days.', '2026-07-23'),
(2, 'PT-10024', 'DR-001', NULL, '2026-06-15', 'Sneezing and itchy eyes', 'General medicine', 'Sneezing, watery eyes and nasal irritation.', 'No wheeze or breathing difficulty.', 'Seasonal allergy', 'Mild', '118/78', '74 bpm', '98.6 °F', '99%', '16/min', 174, 70, 23.1, 'Oral antihistamine and allergen avoidance.', 'Avoid dust exposure and use a mask outdoors.', '2026-06-22'),
(3, 'PT-10024', 'DR-002', NULL, '2026-03-12', 'Upper abdominal discomfort', 'Gastrointestinal', 'Acidity, nausea and epigastric pain.', 'Mild epigastric tenderness.', 'Acute gastritis', 'Moderate', '122/82', '80 bpm', '98.4 °F', '98%', '17/min', 174, 72, 23.8, 'Acid suppression and diet modification.', 'Avoid spicy food and late meals.', '2026-03-19'),
(4, 'PT-10031', 'DR-002', 'CAMP-25', '2026-07-20', 'Headache and intermittent dizziness', 'General medicine', 'Occasional headache, dizziness and fatigue.', 'Blood pressure above target; no focal neurological deficit.', 'Hypertension follow-up', 'Moderate', '148/92', '82 bpm', '98.2 °F', '98%', '18/min', 160, 68, 26.6, 'Continue antihypertensive treatment and monitor BP.', 'Reduce salt intake and record morning BP daily.', '2026-07-27'),
(5, 'PT-10038', 'DR-001', 'CAMP-26', '2026-07-20', 'Cough and sore throat', 'Respiratory', 'Cough, sore throat and mild fever.', 'Mild pharyngeal congestion; lungs clear.', 'Acute respiratory infection', 'Mild', '124/80', '86 bpm', '99.8 °F', '97%', '20/min', 178, 76, 24.0, 'Symptomatic care and hydration.', 'Warm fluids, steam inhalation and return for breathing difficulty.', '2026-07-24'),
(6, 'PT-10042', 'DR-003', 'CAMP-27', '2026-07-19', 'High glucose reading', 'General medicine', 'Increased thirst, fatigue and frequent urination.', 'Random blood sugar 286 mg/dL; patient alert and oriented.', 'Diabetes review', 'Severe', '136/86', '88 bpm', '98.7 °F', '97%', '19/min', 155, 72, 30.0, 'Medication review and urgent fasting glucose/HbA1c testing.', 'Avoid sweetened drinks and seek urgent care for vomiting or confusion.', '2026-07-22'),
(7, 'PT-10047', 'DR-002', 'CAMP-25', '2026-07-20', 'Routine wellness review', 'General medicine', 'No active symptoms.', 'Vitals within expected range.', 'Preventive health review', 'Mild', '116/76', '72 bpm', '98.4 °F', '99%', '16/min', 163, 59, 22.2, 'Continue healthy lifestyle.', 'Annual screening and regular physical activity.', '2027-07-20'),
(8, 'PT-10053', 'DR-003', 'CAMP-27', '2026-07-19', 'Blood pressure review', 'General medicine', 'Mild morning headache.', 'BP above target; cardiovascular examination normal.', 'Uncontrolled hypertension', 'Moderate', '156/96', '84 bpm', '98.5 °F', '98%', '18/min', 171, 83, 28.4, 'Adjust medication after physician review.', 'Low-salt diet and twice-daily BP monitoring.', '2026-07-23'),
(9, 'PT-10058', 'DR-004', 'CAMP-28', '2026-07-22', 'Routine child wellness visit', 'General medicine', 'No active symptoms.', 'Growth appropriate for age; immunisation record reviewed.', 'Child wellness review', 'Mild', '102/66', '88 bpm', '98.3 °F', '99%', '20/min', 132, 31, 17.8, 'Routine preventive care.', 'Balanced diet, outdoor activity and vaccination follow-up.', '2027-01-22'),
(10, 'PT-10064', 'DR-001', 'CAMP-24', '2026-07-20', 'Recurring headache', 'General medicine', 'One-sided headache with light sensitivity.', 'Neurological screening normal; no red flags.', 'Migraine review', 'Moderate', '126/82', '76 bpm', '98.1 °F', '99%', '17/min', 158, 62, 24.8, 'Trigger management and physician-approved rescue therapy.', 'Maintain headache diary and regular sleep schedule.', '2026-08-03');

INSERT IGNORE INTO `clinical_prescriptions` (
    `id`, `prescription_number`, `patient_id`, `diagnosis_id`, `doctor_id`,
    `prescribed_at`, `general_instructions`, `diet_advice`, `followup_date`
) VALUES
(1, 'RX-2026-0720-024', 'PT-10024', 1, 'DR-001', '2026-07-20 10:05:00', 'Take medicines as directed and complete the course.', 'Drink plenty of fluids and have light, nutritious meals.', '2026-07-23'),
(2, 'RX-2026-0615-118', 'PT-10024', 2, 'DR-001', '2026-06-15 11:20:00', 'Take the antihistamine at night.', 'Maintain hydration and avoid known allergens.', '2026-06-22'),
(3, 'RX-2026-0312-086', 'PT-10024', 3, 'DR-002', '2026-03-12 15:40:00', 'Take medicines before breakfast.', 'Avoid spicy, oily food and late-night meals.', '2026-03-19'),
(4, 'RX-2026-0720-031', 'PT-10031', 4, 'DR-002', '2026-07-20 11:15:00', 'Continue medicines at the same time every day.', 'Limit salt and packaged food.', '2026-07-27'),
(5, 'RX-2026-0720-038', 'PT-10038', 5, 'DR-001', '2026-07-20 12:10:00', 'Complete the prescribed course.', 'Warm fluids and light meals.', '2026-07-24'),
(6, 'RX-2026-0719-042', 'PT-10042', 6, 'DR-003', '2026-07-19 09:35:00', 'Monitor glucose and do not skip meals.', 'Diabetic diet; avoid added sugar.', '2026-07-22');

INSERT IGNORE INTO `clinical_prescription_items` (
    `id`, `prescription_id`, `medicine_id`, `medicine_name`, `strength`,
    `dosage`, `frequency`, `duration`, `route`, `instructions`, `sort_order`
) VALUES
(1, 1, 1, 'Paracetamol', '500mg', '1-0-1', 'After Food', '3 Days', 'Oral', 'With water', 1),
(2, 1, 6, 'ORS', '1 sachet', 'SOS', 'After Food', '3 Days', 'Oral', 'As needed for hydration', 2),
(3, 1, 7, 'Vitamin C', '500mg', '0-1-0', 'After Food', '7 Days', 'Oral', 'After lunch', 3),
(4, 2, 5, 'Cetirizine', '10mg', '0-0-1', 'Night', '5 Days', 'Oral', 'May cause drowsiness', 1),
(5, 2, 1, 'Paracetamol', '500mg', 'SOS', 'After Food', '3 Days', 'Oral', 'Only if needed', 2),
(6, 3, 12, 'Pantoprazole', '40mg', '1-0-0', 'Before Food', '7 Days', 'Oral', 'Before breakfast', 1),
(7, 4, 9, 'Amlodipine', '5mg', '0-0-1', 'Night', '30 Days', 'Oral', 'Take at the same time daily', 1),
(8, 5, 1, 'Paracetamol', '500mg', '1-0-1', 'After Food', '3 Days', 'Oral', 'With water', 1),
(9, 5, 5, 'Cetirizine', '10mg', '0-0-1', 'Night', '5 Days', 'Oral', 'At bedtime', 2),
(10, 6, 10, 'Metformin', '500mg', '1-0-1', 'After Food', '30 Days', 'Oral', 'Do not skip meals', 1);
