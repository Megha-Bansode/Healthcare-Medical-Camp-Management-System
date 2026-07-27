<?php
declare(strict_types=1);

$pageTitle = 'SwasthyaSetu | Healthcare & Medical Camps';
$activePublicPage = 'home';

$upcomingCamps = [
    [
        'date' => '2026-07-25',
        'name' => 'Camp Sunshine Health Drive',
        'location' => 'Community Hall, Sector 4',
        'services' => 'General medicine, paediatrics and blood tests',
        'status' => 'Registration open',
    ],
    [
        'date' => '2026-08-02',
        'name' => 'Eastside Community Eye Camp',
        'location' => 'East District Civic Center',
        'services' => 'Vision screening and ophthalmology consultation',
        'status' => 'Upcoming',
    ],
    [
        'date' => '2026-08-12',
        'name' => 'Maternal & Child Health Camp',
        'location' => 'North Suburb Healthcare Clinic',
        'services' => 'Maternal health, nutrition and immunisation guidance',
        'status' => 'Upcoming',
    ],
];

$announcements = [
    ['icon' => 'fa-droplet', 'tag' => 'Seasonal care', 'title' => 'Stay protected during the monsoon', 'copy' => 'Use safe drinking water, prevent stagnant-water collection, and seek care for persistent fever.'],
    ['icon' => 'fa-heart-pulse', 'tag' => 'Preventive health', 'title' => 'Know your blood pressure', 'copy' => 'Adults should include regular blood-pressure checks in their preventive healthcare routine.'],
    ['icon' => 'fa-syringe', 'tag' => 'Family health', 'title' => 'Keep vaccination records current', 'copy' => 'Bring your family vaccination records to the next camp for a quick review by the care team.'],
];

require __DIR__ . '/includes/public_header.php';
?>
<main id="mainContent">
    <section class="public-hero" aria-labelledby="heroTitle">
        <div class="public-shell public-hero-grid">
            <div class="public-hero-copy public-reveal">
                <span class="public-kicker"><i class="fa-solid fa-heart-pulse"></i> Healthcare that reaches everyone</span>
                <h1 id="heroTitle">Connecting communities to better care.</h1>
                <p>SwasthyaSetu brings medical camps, patient registration, trusted health information, and coordinated clinical services into one accessible platform.</p>
                <div class="public-hero-actions">
                    <a class="public-button public-button-primary" href="modules/authentication/register.php"><i class="fa-solid fa-user-plus"></i> Register as a patient</a>
                    <a class="public-button public-button-light" href="#upcoming-camps">Explore medical camps <i class="fa-solid fa-arrow-down"></i></a>
                </div>
                <div class="public-trust-row" aria-label="Service highlights">
                    <span><i class="fa-solid fa-shield-heart"></i> Secure records</span>
                    <span><i class="fa-solid fa-user-doctor"></i> Qualified care teams</span>
                    <span><i class="fa-solid fa-location-dot"></i> Community focused</span>
                </div>
            </div>
            <div class="public-hero-visual public-reveal" aria-hidden="true">
                <div class="public-orbit"><i class="fa-solid fa-plus"></i></div>
                <img src="assets/images/clinical/medical-hero.png" alt="">
                <div class="public-floating-card is-top"><i class="fa-solid fa-calendar-check"></i><span><strong>Upcoming camps</strong><small>Find care near you</small></span></div>
                <div class="public-floating-card is-bottom"><i class="fa-solid fa-stethoscope"></i><span><strong>Connected care</strong><small>From screening to follow-up</small></span></div>
            </div>
        </div>
    </section>

    <section class="public-section" id="about">
        <div class="public-shell public-about-grid">
            <div class="public-section-heading public-reveal">
                <span class="public-kicker"><i class="fa-solid fa-hand-holding-medical"></i> About our healthcare services</span>
                <h2>Care designed around people and communities.</h2>
                <p>Our healthcare network supports preventive screenings, general consultations, specialist referrals, prescriptions, and continued follow-up through medical camps and connected health centres.</p>
                <a class="public-text-link" href="#services">Explore our services <i class="fa-solid fa-arrow-right"></i></a>
            </div>
            <div class="public-about-card public-reveal">
                <img src="assets/images/clinical/community-care-scene.png" alt="Healthcare professionals supporting a community medical camp">
                <div><strong>One connected care journey</strong><span>Registration · Screening · Consultation · Follow-up</span></div>
            </div>
        </div>
    </section>

    <section class="public-section public-section-tint" id="services">
        <div class="public-shell">
            <div class="public-section-heading public-section-heading-center public-reveal">
                <span class="public-kicker"><i class="fa-solid fa-sparkles"></i> Healthcare services</span>
                <h2>Essential support, closer to home.</h2>
                <p>Access coordinated care before, during, and after a community medical camp.</p>
            </div>
            <div class="public-service-grid">
                <article class="public-card public-reveal"><span class="public-card-icon is-blue"><i class="fa-solid fa-stethoscope"></i></span><h3>Doctor consultations</h3><p>General and focused clinical consultations supported by organized patient history.</p></article>
                <article class="public-card public-reveal"><span class="public-card-icon is-mint"><i class="fa-solid fa-notes-medical"></i></span><h3>Preventive screening</h3><p>Community screening for common health risks, vitals, and early warning signs.</p></article>
                <article class="public-card public-reveal"><span class="public-card-icon is-coral"><i class="fa-solid fa-file-prescription"></i></span><h3>Continuity of care</h3><p>Diagnosis, prescription, and follow-up information connected to the patient record.</p></article>
                <article class="public-card public-reveal"><span class="public-card-icon is-amber"><i class="fa-solid fa-people-roof"></i></span><h3>Family health support</h3><p>Awareness, maternal care, child wellness, and practical community health guidance.</p></article>
            </div>
        </div>
    </section>

    <section class="public-section" id="upcoming-camps">
        <div class="public-shell">
            <div class="public-section-heading public-heading-row public-reveal">
                <div><span class="public-kicker"><i class="fa-solid fa-tent"></i> Upcoming medical camps</span><h2>Find your next community care day.</h2></div>
                <a class="public-button public-button-outline" href="modules/authentication/register.php">Register for care <i class="fa-solid fa-arrow-right"></i></a>
            </div>
            <div class="public-camp-grid">
                <?php foreach ($upcomingCamps as $camp): $date = new DateTimeImmutable($camp['date']); ?>
                    <article class="public-camp-card public-reveal" data-camp-id="<?= htmlspecialchars(strtolower(str_replace(' ', '-', $camp['name'])), ENT_QUOTES, 'UTF-8') ?>">
                        <time datetime="<?= htmlspecialchars($camp['date'], ENT_QUOTES, 'UTF-8') ?>"><small><?= strtoupper($date->format('M')) ?></small><strong><?= $date->format('d') ?></strong><span><?= $date->format('Y') ?></span></time>
                        <div class="public-camp-copy"><span class="public-status"><?= htmlspecialchars($camp['status'], ENT_QUOTES, 'UTF-8') ?></span><h3><?= htmlspecialchars($camp['name'], ENT_QUOTES, 'UTF-8') ?></h3><p><i class="fa-solid fa-location-dot"></i> <?= htmlspecialchars($camp['location'], ENT_QUOTES, 'UTF-8') ?></p><span><?= htmlspecialchars($camp['services'], ENT_QUOTES, 'UTF-8') ?></span></div>
                        <a href="modules/authentication/register.php" aria-label="Register for <?= htmlspecialchars($camp['name'], ENT_QUOTES, 'UTF-8') ?>"><i class="fa-solid fa-arrow-up-right-from-square"></i></a>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="public-section public-section-dark" id="awareness">
        <div class="public-shell">
            <div class="public-section-heading public-section-heading-center public-reveal">
                <span class="public-kicker is-light"><i class="fa-solid fa-bullhorn"></i> Health awareness announcements</span>
                <h2>Small actions make healthier communities.</h2>
                <p>Timely, practical guidance from the SwasthyaSetu care network.</p>
            </div>
            <div class="public-awareness-grid">
                <?php foreach ($announcements as $announcement): ?>
                    <article class="public-awareness-card public-reveal"><i class="fa-solid <?= htmlspecialchars($announcement['icon'], ENT_QUOTES, 'UTF-8') ?>"></i><span><?= htmlspecialchars($announcement['tag'], ENT_QUOTES, 'UTF-8') ?></span><h3><?= htmlspecialchars($announcement['title'], ENT_QUOTES, 'UTF-8') ?></h3><p><?= htmlspecialchars($announcement['copy'], ENT_QUOTES, 'UTF-8') ?></p></article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="public-section" id="registration">
        <div class="public-shell public-registration-card public-reveal">
            <div><span class="public-kicker"><i class="fa-solid fa-id-card"></i> Online patient registration</span><h2>Register once. Arrive better prepared.</h2><p>Create your patient account before visiting a medical camp. Your information will be ready for the care team, helping make check-in and consultation more efficient.</p><div class="public-registration-points"><span><i class="fa-solid fa-check"></i> Faster camp check-in</span><span><i class="fa-solid fa-check"></i> Connected medical history</span><span><i class="fa-solid fa-check"></i> Easier follow-up care</span></div></div>
            <div class="public-registration-action"><span class="public-card-icon is-blue"><i class="fa-solid fa-user-plus"></i></span><strong>New to SwasthyaSetu?</strong><p>Start your patient registration online.</p><a class="public-button public-button-primary" href="modules/authentication/register.php">Register now <i class="fa-solid fa-arrow-right"></i></a><small>Already registered? <a href="modules/authentication/login.php">Sign in</a></small></div>
        </div>
    </section>

    <section class="public-section public-section-tint" id="contact">
        <div class="public-shell public-contact-grid">
            <div class="public-emergency-card public-reveal"><span class="public-emergency-icon"><i class="fa-solid fa-phone-volume"></i></span><div><span class="public-kicker">Emergency helpline</span><h2>Help when you need it.</h2><p>For urgent coordination with the SwasthyaSetu clinical support desk, call our 24-hour helpline.</p><a href="tel:+911140002199">+91 11 4000 2199</a><small>For life-threatening emergencies, contact your local emergency service immediately.</small></div></div>
            <div class="public-contact-card public-reveal"><span class="public-kicker"><i class="fa-solid fa-address-book"></i> Contact information</span><h2>Connect with our care team.</h2><ul><li><i class="fa-solid fa-location-dot"></i><span><strong>SwasthyaSetu Clinical Centre</strong>45 Wellness Avenue, New Delhi, India</span></li><li><i class="fa-solid fa-phone"></i><span><strong>General enquiries</strong><a href="tel:+911140002100">+91 11 4000 2100</a></span></li><li><i class="fa-solid fa-envelope"></i><span><strong>Email</strong><a href="mailto:care@swasthyasetu.example">care@swasthyasetu.example</a></span></li></ul></div>
        </div>
    </section>
</main>
<?php require __DIR__ . '/includes/public_footer.php'; ?>
