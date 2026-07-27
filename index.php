<?php
declare(strict_types=1);

$pageTitle = 'SwasthyaSetu | Healthcare & Medical Camps';
$activePublicPage = 'home';

$upcomingCamps = [
    ['date' => '2026-07-25', 'name' => 'Camp Sunshine Health Drive', 'location' => 'Community Hall, Sector 4', 'city' => 'New Delhi', 'category' => 'General Health', 'services' => 'General medicine, paediatrics and blood tests', 'status' => 'Registration open', 'slots' => 42],
    ['date' => '2026-08-02', 'name' => 'Eastside Community Eye Camp', 'location' => 'East District Civic Center', 'city' => 'New Delhi', 'category' => 'Eye Care', 'services' => 'Vision screening and ophthalmology consultation', 'status' => 'Upcoming', 'slots' => 28],
    ['date' => '2026-08-12', 'name' => 'Maternal & Child Health Camp', 'location' => 'North Suburb Healthcare Clinic', 'city' => 'Gurugram', 'category' => 'Family Health', 'services' => 'Maternal health, nutrition and immunisation guidance', 'status' => 'Upcoming', 'slots' => 35],
];

$services = [
    ['icon' => 'fa-stethoscope', 'title' => 'General Medicine', 'copy' => 'Primary consultations, screening, and coordinated referrals.'],
    ['icon' => 'fa-tooth', 'title' => 'Dental Care', 'copy' => 'Oral health checks, preventive guidance, and specialist support.'],
    ['icon' => 'fa-eye', 'title' => 'Eye Checkup', 'copy' => 'Vision screening and ophthalmology consultations close to home.'],
    ['icon' => 'fa-venus', 'title' => "Women's Health", 'copy' => 'Respectful preventive, maternal, and reproductive healthcare.'],
    ['icon' => 'fa-child-reaching', 'title' => 'Child Care', 'copy' => 'Paediatric screening, nutrition guidance, and growth monitoring.'],
    ['icon' => 'fa-syringe', 'title' => 'Vaccination', 'copy' => 'Immunisation support and vaccination record reviews.'],
    ['icon' => 'fa-heart-pulse', 'title' => 'Cardiology', 'copy' => 'Blood pressure, heart-risk screening, and specialist referrals.'],
    ['icon' => 'fa-bone', 'title' => 'Orthopedics', 'copy' => 'Mobility assessment, pain consultation, and recovery guidance.'],
];

$announcements = [
    ['icon' => 'fa-droplet', 'tag' => 'Seasonal care', 'date' => '22 Jul 2026', 'title' => 'Stay protected during the monsoon', 'copy' => 'Use safe drinking water, prevent stagnant-water collection, and seek care for persistent fever.'],
    ['icon' => 'fa-heart-pulse', 'tag' => 'Preventive health', 'date' => '18 Jul 2026', 'title' => 'Know your blood pressure', 'copy' => 'Adults should include regular blood-pressure checks in their preventive healthcare routine.'],
    ['icon' => 'fa-syringe', 'tag' => 'Family health', 'date' => '12 Jul 2026', 'title' => 'Keep vaccination records current', 'copy' => 'Bring your family vaccination records to the next camp for a quick review by the care team.'],
];

require __DIR__ . '/includes/public_header.php';
?>
<main id="mainContent">
    <section class="public-hero" aria-labelledby="heroTitle">
        <div class="public-shell public-hero-grid">
            <div class="public-hero-copy public-reveal">
                <span class="public-kicker"><i class="fa-solid fa-heart-pulse"></i> Healthcare that reaches everyone</span>
                <h1 id="heroTitle">Connecting communities to <span>better healthcare.</span></h1>
                <p>SwasthyaSetu connects people with trusted medical camps, verified care teams, secure health records, and continued clinical support—all in one accessible platform.</p>
                <div class="public-hero-actions">
                    <a class="public-button public-button-primary" href="modules/authentication/register.php"><i class="fa-solid fa-user-plus"></i> Register as a patient</a>
                    <a class="public-button public-button-light" href="#upcoming-camps">Explore medical camps <i class="fa-solid fa-arrow-down"></i></a>
                </div>
                <div class="public-trust-row" aria-label="SwasthyaSetu trust indicators">
                    <span><i class="fa-solid fa-shield-halved"></i> Secure medical records</span>
                    <span><i class="fa-solid fa-user-doctor"></i> Verified doctors</span>
                    <span><i class="fa-solid fa-landmark"></i> Government supported</span>
                    <span><i class="fa-solid fa-people-group"></i> Community healthcare</span>
                </div>
            </div>
            <div class="public-hero-visual public-reveal">
                <div class="public-hero-image is-photo"><img src="assets/images/clinical/community-medical-camp-hero.webp" alt="Doctors providing healthcare and medicine support at a community medical camp"></div>
                <div class="public-floating-card is-camp"><i class="fa-solid fa-calendar-check"></i><span><strong>Upcoming camp</strong><small>25 July · Sector 4</small></span></div>
                <div class="public-floating-card is-patients"><i class="fa-solid fa-users"></i><span><strong>3,250+</strong><small>Patients registered</small></span></div>
                <div class="public-floating-card is-doctors"><i class="fa-solid fa-user-doctor"></i><span><strong>48 doctors</strong><small>Available in network</small></span></div>
                <div class="public-floating-card is-reports"><i class="fa-solid fa-file-waveform"></i><span><strong>Digital reports</strong><small>Secure & accessible</small></span></div>
            </div>
        </div>
    </section>

    <section class="public-partners" aria-labelledby="partnersTitle">
        <div class="public-shell">
            <p id="partnersTitle">Trusted by institutions committed to community care</p>
            <div class="public-partner-row">
                <span><i class="fa-solid fa-building-columns"></i> Government Hospitals</span>
                <span><i class="fa-solid fa-handshake-angle"></i> Healthcare NGOs</span>
                <span><i class="fa-solid fa-hospital"></i> Healthcare Partners</span>
                <span><i class="fa-solid fa-graduation-cap"></i> Medical Colleges</span>
                <span><i class="fa-solid fa-people-roof"></i> Community Organizations</span>
            </div>
        </div>
    </section>

    <section class="public-section public-about-section" id="about">
        <div class="public-shell public-about-grid">
            <div class="public-about-card public-reveal">
                <img src="assets/images/clinical/community-care-scene.png" alt="Healthcare professionals supporting a community medical camp">
                <div><strong>Care that stays connected</strong><span>Registration · Screening · Consultation · Follow-up</span></div>
            </div>
            <div class="public-section-heading public-reveal">
                <span class="public-kicker"><i class="fa-solid fa-hand-holding-medical"></i> About SwasthyaSetu</span>
                <h2>Healthcare access designed around real communities.</h2>
                <p>We bring healthcare organizations, qualified professionals, and patients together so every camp visit feels organized, transparent, and human—from first registration to follow-up care.</p>
                <div class="public-check-grid"><span><i class="fa-solid fa-check"></i> Verified care teams</span><span><i class="fa-solid fa-check"></i> Organized camp operations</span><span><i class="fa-solid fa-check"></i> Secure patient information</span><span><i class="fa-solid fa-check"></i> Continued care access</span></div>
                <a class="public-text-link" href="#services">Explore our services <i class="fa-solid fa-arrow-right"></i></a>
            </div>
        </div>
    </section>

    <section class="public-section" id="why-us">
        <div class="public-shell">
            <div class="public-section-heading public-section-heading-center public-reveal"><span class="public-kicker"><i class="fa-solid fa-shield-heart"></i> Why choose SwasthyaSetu</span><h2>One trusted platform for every step of community care.</h2><p>Purpose-built tools help patients and care teams spend less time coordinating and more time focused on health.</p></div>
            <div class="public-feature-grid">
                <article class="public-card public-reveal"><span class="public-card-icon is-blue"><i class="fa-solid fa-tents"></i></span><h3>Medical Camps</h3><p>Discover nearby camps, available services, dates, and locations with confidence.</p><span class="public-card-number">01</span></article>
                <article class="public-card public-reveal"><span class="public-card-icon is-mint"><i class="fa-solid fa-user-doctor"></i></span><h3>Doctors</h3><p>Qualified clinicians are organized around every camp and community need.</p><span class="public-card-number">02</span></article>
                <article class="public-card public-reveal"><span class="public-card-icon is-coral"><i class="fa-solid fa-notes-medical"></i></span><h3>Digital Records</h3><p>Keep essential consultation and medical history securely connected.</p><span class="public-card-number">03</span></article>
                <article class="public-card public-reveal"><span class="public-card-icon is-blue"><i class="fa-solid fa-capsules"></i></span><h3>Medicine Distribution</h3><p>Support transparent inventory planning and medicine availability at camps.</p><span class="public-card-number">04</span></article>
                <article class="public-card public-reveal"><span class="public-card-icon is-mint"><i class="fa-solid fa-heart-pulse"></i></span><h3>Health Awareness</h3><p>Share timely preventive guidance that helps communities stay healthier.</p><span class="public-card-number">05</span></article>
                <article class="public-card public-reveal"><span class="public-card-icon is-coral"><i class="fa-solid fa-user-plus"></i></span><h3>Online Registration</h3><p>Register before arrival for a faster and more efficient camp check-in.</p><span class="public-card-number">06</span></article>
            </div>
        </div>
    </section>

    <section class="public-section public-camps-section" id="upcoming-camps">
        <div class="public-shell">
            <div class="public-section-heading public-heading-row public-reveal"><div><span class="public-kicker"><i class="fa-solid fa-location-dot"></i> Upcoming medical camps</span><h2>Find quality care near you.</h2><p>Search upcoming community camps by location, date, or service category.</p></div><a class="public-button public-button-outline" href="modules/authentication/register.php">Register for care <i class="fa-solid fa-arrow-right"></i></a></div>
            <div class="public-camp-filters public-reveal" role="search" aria-label="Filter medical camps">
                <label class="public-search-field"><i class="fa-solid fa-magnifying-glass"></i><span class="public-sr-only">Search camps</span><input id="campSearch" type="search" placeholder="Search camp or location"></label>
                <label><span class="public-sr-only">City</span><select id="campCity"><option value="">All cities</option><option>New Delhi</option><option>Gurugram</option></select></label>
                <label><span class="public-sr-only">Date</span><input id="campDate" type="date" aria-label="Camp date"></label>
                <label><span class="public-sr-only">Category</span><select id="campCategory"><option value="">All categories</option><option>General Health</option><option>Eye Care</option><option>Family Health</option></select></label>
                <button id="campFilterReset" type="button">Clear</button>
            </div>
            <div class="public-camp-grid" id="campGrid">
                <?php foreach ($upcomingCamps as $index => $camp): $date = new DateTimeImmutable($camp['date']); ?>
                    <article class="public-camp-card public-reveal" data-search="<?= htmlspecialchars(strtolower($camp['name'] . ' ' . $camp['location'] . ' ' . $camp['services']), ENT_QUOTES, 'UTF-8') ?>" data-city="<?= htmlspecialchars($camp['city'], ENT_QUOTES, 'UTF-8') ?>" data-date="<?= htmlspecialchars($camp['date'], ENT_QUOTES, 'UTF-8') ?>" data-category="<?= htmlspecialchars($camp['category'], ENT_QUOTES, 'UTF-8') ?>">
                        <div class="public-camp-image is-<?= $index + 1 ?>"><span><i class="fa-solid <?= ['fa-stethoscope', 'fa-eye', 'fa-children'][$index] ?>"></i></span><em><?= htmlspecialchars($camp['category'], ENT_QUOTES, 'UTF-8') ?></em></div>
                        <div class="public-camp-copy">
                            <div class="public-camp-meta"><span class="public-status"><?= htmlspecialchars($camp['status'], ENT_QUOTES, 'UTF-8') ?></span><span><i class="fa-regular fa-calendar"></i> <?= $date->format('d M Y') ?></span></div>
                            <h3><?= htmlspecialchars($camp['name'], ENT_QUOTES, 'UTF-8') ?></h3>
                            <p><i class="fa-solid fa-location-dot"></i> <?= htmlspecialchars($camp['location'] . ', ' . $camp['city'], ENT_QUOTES, 'UTF-8') ?></p>
                            <p class="public-camp-services"><?= htmlspecialchars($camp['services'], ENT_QUOTES, 'UTF-8') ?></p>
                            <div class="public-camp-footer"><span><strong><?= $camp['slots'] ?></strong> slots available</span><a href="modules/authentication/register.php">Register <i class="fa-solid fa-arrow-right"></i></a></div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
            <p class="public-empty-state" id="campEmpty" hidden>No camps match your filters. Try clearing one or more selections.</p>
        </div>
    </section>

    <section class="public-section public-services-section" id="services">
        <div class="public-shell">
            <div class="public-section-heading public-section-heading-center public-reveal"><span class="public-kicker"><i class="fa-solid fa-briefcase-medical"></i> Healthcare services</span><h2>Complete care for every stage of life.</h2><p>Essential screening, consultation, and preventive services delivered by qualified professionals.</p></div>
            <div class="public-service-grid">
                <?php foreach ($services as $service): ?><article class="public-service-card public-reveal"><span><i class="fa-solid <?= htmlspecialchars($service['icon'], ENT_QUOTES, 'UTF-8') ?>"></i></span><div><h3><?= htmlspecialchars($service['title'], ENT_QUOTES, 'UTF-8') ?></h3><p><?= htmlspecialchars($service['copy'], ENT_QUOTES, 'UTF-8') ?></p></div><i class="fa-solid fa-arrow-up-right-from-square"></i></article><?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="public-section public-process-section" aria-labelledby="processTitle">
        <div class="public-shell">
            <div class="public-section-heading public-section-heading-center public-reveal"><span class="public-kicker"><i class="fa-solid fa-route"></i> How it works</span><h2 id="processTitle">From registration to report—in five simple steps.</h2></div>
            <ol class="public-process">
                <?php foreach ([['fa-user-plus','Register'],['fa-magnifying-glass-location','Choose Camp'],['fa-qrcode','Receive QR'],['fa-hospital-user','Visit Camp'],['fa-file-arrow-down','Download Report']] as $step => $item): ?>
                    <li class="public-reveal"><span><i class="fa-solid <?= $item[0] ?>"></i><em><?= $step + 1 ?></em></span><strong><?= $item[1] ?></strong></li>
                <?php endforeach; ?>
            </ol>
        </div>
    </section>

    <section class="public-stat-band" aria-label="SwasthyaSetu platform statistics">
        <div class="public-shell public-stat-grid">
            <div class="public-stat public-reveal"><i class="fa-solid fa-users"></i><strong data-public-count="3250">0</strong><span>Patients Registered</span></div>
            <div class="public-stat public-reveal"><i class="fa-solid fa-user-doctor"></i><strong data-public-count="48">0</strong><span>Doctors</span></div>
            <div class="public-stat public-reveal"><i class="fa-solid fa-tents"></i><strong data-public-count="84">0</strong><span>Medical Camps</span></div>
            <div class="public-stat public-reveal"><i class="fa-solid fa-city"></i><strong data-public-count="12">0</strong><span>Cities Covered</span></div>
            <div class="public-stat public-reveal"><i class="fa-solid fa-face-smile"></i><strong data-public-count="96">0</strong><span>Patient Satisfaction</span></div>
        </div>
    </section>

    <section class="public-section public-awareness-section" id="awareness">
        <div class="public-shell">
            <div class="public-section-heading public-heading-row public-reveal"><div><span class="public-kicker"><i class="fa-solid fa-bullhorn"></i> Health awareness</span><h2>Clear guidance for healthier communities.</h2></div><a class="public-text-link" href="#awareness">View health resources <i class="fa-solid fa-arrow-right"></i></a></div>
            <div class="public-awareness-grid">
                <?php foreach ($announcements as $index => $announcement): ?>
                    <article class="public-awareness-card public-reveal"><div class="public-awareness-image is-<?= $index + 1 ?>"><i class="fa-solid <?= htmlspecialchars($announcement['icon'], ENT_QUOTES, 'UTF-8') ?>"></i></div><div><span><?= htmlspecialchars($announcement['tag'], ENT_QUOTES, 'UTF-8') ?></span><time><?= htmlspecialchars($announcement['date'], ENT_QUOTES, 'UTF-8') ?></time><h3><?= htmlspecialchars($announcement['title'], ENT_QUOTES, 'UTF-8') ?></h3><p><?= htmlspecialchars($announcement['copy'], ENT_QUOTES, 'UTF-8') ?></p><a href="#contact">Read more <i class="fa-solid fa-arrow-right"></i></a></div></article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="public-section public-registration-section" id="registration">
        <div class="public-shell public-registration-card public-reveal">
            <div><span class="public-kicker"><i class="fa-solid fa-id-card"></i> Online patient registration</span><h2>Register once. Arrive better prepared.</h2><p>Create your patient account before visiting a medical camp. Your information will be ready for the care team, helping make check-in and consultation more efficient.</p><div class="public-registration-points"><span><i class="fa-solid fa-check"></i> Faster camp check-in</span><span><i class="fa-solid fa-check"></i> Connected medical history</span><span><i class="fa-solid fa-check"></i> Easier follow-up care</span></div></div>
            <div class="public-registration-action"><span class="public-card-icon is-blue"><i class="fa-solid fa-user-plus"></i></span><strong>New to SwasthyaSetu?</strong><p>Start your secure patient registration online.</p><a class="public-button public-button-primary" href="modules/authentication/register.php">Register now <i class="fa-solid fa-arrow-right"></i></a><small>Already registered? <a href="modules/authentication/login.php">Sign in</a></small></div>
        </div>
    </section>

    <section class="public-section public-testimonial-section" aria-labelledby="testimonialTitle">
        <div class="public-shell">
            <div class="public-section-heading public-section-heading-center public-reveal"><span class="public-kicker"><i class="fa-solid fa-quote-left"></i> Voices from our community</span><h2 id="testimonialTitle">Trusted by the people who make care possible.</h2></div>
            <div class="public-testimonial-grid">
                <article class="public-testimonial public-reveal"><div class="public-stars">★★★★★</div><blockquote>“Registration was simple, and I knew exactly where to go and what to bring. The entire camp experience felt organized and caring.”</blockquote><footer><span>AS</span><div><strong>Anita Sharma</strong><small>Patient</small></div></footer></article>
                <article class="public-testimonial is-featured public-reveal"><div class="public-stars">★★★★★</div><blockquote>“SwasthyaSetu gives our clinical team the patient context we need before consultation, so we can focus on better decisions and follow-up.”</blockquote><footer><span>RM</span><div><strong>Dr. Rohan Mehta</strong><small>Medical Camp Doctor</small></div></footer></article>
                <article class="public-testimonial public-reveal"><div class="public-stars">★★★★★</div><blockquote>“Patient verification and attendance are much clearer. Our team can help more people without losing the human touch.”</blockquote><footer><span>PK</span><div><strong>Priya Kumar</strong><small>Health Worker</small></div></footer></article>
            </div>
        </div>
    </section>

    <section class="public-emergency-band" aria-label="Emergency contacts">
        <div class="public-shell public-emergency-inner public-reveal"><span class="public-emergency-icon"><i class="fa-solid fa-truck-medical"></i></span><div><small>24/7 emergency coordination</small><h2>Need urgent medical assistance?</h2><p>For life-threatening emergencies, contact your local emergency service immediately.</p></div><div class="public-emergency-numbers"><a href="tel:108"><small>Emergency</small><strong>108</strong></a><a href="tel:102"><small>Women’s helpline</small><strong>102</strong></a><a href="tel:+911140002199"><small>General helpline</small><strong>+91 11 4000 2199</strong></a></div><a class="public-button public-emergency-call" href="tel:108"><i class="fa-solid fa-phone"></i> Call now</a></div>
    </section>

    <section class="public-section public-contact-section" id="contact">
        <div class="public-shell">
            <div class="public-section-heading public-section-heading-center public-reveal"><span class="public-kicker"><i class="fa-solid fa-address-book"></i> Contact information</span><h2>We’re here to help you find care.</h2><p>Speak with our coordination team or visit the SwasthyaSetu Clinical Centre.</p></div>
            <div class="public-contact-layout">
                <div class="public-map-card public-reveal"><iframe title="Map showing SwasthyaSetu Clinical Centre in New Delhi" src="https://www.google.com/maps?q=New%20Delhi%2C%20India&output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe><div><strong>SwasthyaSetu Clinical Centre</strong><span>45 Wellness Avenue, New Delhi, India</span></div></div>
                <div class="public-contact-card public-reveal"><div class="public-contact-details"><a href="tel:+911140002100"><i class="fa-solid fa-phone"></i><span><small>Phone</small>+91 11 4000 2100</span></a><a href="mailto:care@swasthyasetu.example"><i class="fa-solid fa-envelope"></i><span><small>Email</small>care@swasthyasetu.example</span></a><span><i class="fa-regular fa-clock"></i><span><small>Working hours</small>Mon–Fri, 9 AM–7 PM</span></span></div><form id="publicContactForm"><div><label>Name<input name="name" autocomplete="name" required placeholder="Your full name"></label><label>Email<input type="email" name="email" autocomplete="email" required placeholder="you@example.com"></label></div><label>How can we help?<textarea name="message" required rows="4" placeholder="Tell us what you need help with"></textarea></label><button class="public-button public-button-primary" type="submit">Send enquiry <i class="fa-solid fa-paper-plane"></i></button><p class="public-form-status" role="status" aria-live="polite"></p></form></div>
            </div>
        </div>
    </section>
</main>
<?php require __DIR__ . '/includes/public_footer.php'; ?>
