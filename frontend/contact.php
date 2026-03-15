<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edu Bridge - School Management System</title>
    <meta name="description"
        content="EduBridge — connecting students and schools with a clear, modern visual identity inspired by leading university sites.">
    <!-- Google Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&family=Roboto:wght@300;400;500;700&display=swap"
        rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- AOS Animation Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- External CSS (embedded for completeness) -->
    <link rel="stylesheet" href="styles/style.css">
    <link rel="stylesheet" href="styles/main.css">
    <link rel="stylesheet" href="styles/navbar.css">
    <link rel="stylesheet" href="styles/home.css">
</head>
<body>

<?php include __DIR__ . '/partials/navbar.php'; ?>

    <!-- Hero Section -->
    <section class="hero" style="background: linear-gradient(135deg, rgba(17, 42, 102, 0.7) 0%, rgba(30, 91, 168, 0.7) 100%), url('gallery/contact.jpg') center/cover no-repeat;">
        <div class="hero-particles" id="particles"></div>
        <div class="hero-container">
            <div class="hero-content">
            <h1 id="contactHeroTitle">Contact Us</h1>
                <p class="hero-description">
We're here to help — reach out about schools, bursaries, or support.
                </p>
                <div class="hero-buttons">
                    <a href="#contact" class="btn btn-primary">
                        Send a Message <i class="fas fa-arrow-right"></i>
                    </a>
                    <a href="tel:+256755381419" class="btn btn-outline-light">
                        Call Us <i class="fas fa-phone"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="contact-hero" id="contact-hero" aria-labelledby="contactHeroTitle" data-aos="fade-down" style="display: none;">
        <div class="container-fluid">
            <h1 id="contactHeroTitle">Contact Us</h1>
            <p class="muted">We're here to help — reach out about schools, bursaries, or support.</p>
        </div>
    </section>

    <!-- Quick Access Section -->
    <section class="quick-access">
        <div class="container">
            <div class="section-header">
                <p class="section-subtitle">Quick Access</p>
                <h2 class="section-title">Find Your <span>Path</span></h2>
            </div>
            <div class="quick-grid">
                <a href="schools.php?level=kindergarten" class="quick-card">
                    <h3>Kindergarten</h3>
                    <p>Ages 3-5 • 50+ Schools</p>
                </a>
                <a href="schools.php?level=nursery" class="quick-card">
                    <h3>Nursery</h3>
                    <p>Ages 2-4 • 45+ Schools</p>
                </a>
                <a href="schools.php?level=primary" class="quick-card">
                    <h3>Primary</h3>
                    <p>Grade 1-6 • 120+ Schools</p>
                </a>
                <a href="schools.php?level=secondary" class="quick-card">
                    <h3>Secondary</h3>
                    <p>Form 1-4 • 85+ Schools</p>
                </a>
                <a href="schools.php?level=technical" class="quick-card">
                    <h3>Technical</h3>
                    <p>Vocational • 30+ Institutes</p>
                </a>
                <a href="schools.php?level=university" class="quick-card">
                    <h3>University</h3>
                    <p>Bachelor's+ • 25+ Universities</p>
                </a>
            </div>
        </div>
    </section>

    <main class="contact-container">
        <section id="contact" class="section-padding">
            <h2 class="contact-section-title">Get in Touch with us</h2>

            <div class="social-links">
                <a href="https://www.facebook.com/profile.php?id=61576191012566#"><i class="fab fa-facebook-f"></i>
                </a>
                <a
                    href="https://l.facebook.com/l.php?u=https%3A%2F%2Fyoutube.com%2F%40ugandaeducationbridge%3Ffbclid%3DIwZXh0bgNhZW0CMTAAYnJpZBEwTHQ1QXBUblRxcDBsQW5wQ3NydGMGYXBwX2lkEDIyMjAzOTE3ODgyMDA4OTIAAR6eoaUGVau149glyugeYF45Zx0q7eqSu0NgAKxlJ7wy33MsLiXp2TxdnnrrtA_aem_GiejR9YaLmEhqxVXOuhVYg&h=ASVhg88P_51A2yAsLvok5TY9hwC-9W5WHG7NmhB5lxywET_mfgmMKt1kbAd_OWKjZf5Fksf0HBP41duSEX-5zYuucaIoAgZXjzcyU_3HQZJUwB5pFdrdnjIdg6luIQpWuNXm">
                    <i class="fab fa-youtube"></i>
                </a>
                <a href="https://www.instagram.com/ugandaeducationbridge/"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-linkedin-in"></i></a>
            </div>
            <div class="contact-grid" data-aos="fade-up" data-aos-delay="120">
                <div class="contact-left">

                    <a href="#map" class="contact-info-link" aria-label="View map location">
                        <div class="contact-info-card contact-card-visit" role="button" aria-labelledby="visitTitle">
                            <div class="icon-wrap" aria-hidden="true">
                                <div class="icon-gradient"><i class="fas fa-map-marker-alt"></i></div>
                            </div>
                            <div class="contact-details">
                                <h5 id="visitTitle">Visit Us</h5>
                                <p class="mb-1">123 Education Lane, Kampala, Uganda</p>
                                <div class="contact-actions">
                                    <a class="contact-link"
                                        href="https://www.google.com/maps/dir/?api=1&destination=123+Education+Lane+Kampala"
                                        target="_blank" rel="noopener">Get directions</a>
                                </div>
                            </div>
                        </div>
                    </a>

                    <div class="contact-info-card contact-card-call" aria-labelledby="callTitle">
                        <div class="icon-wrap" aria-hidden="true">
                            <div class="icon-gradient"><i class="fas fa-phone"></i>
                            </div>

                        </div>
                        <div class="contact-details">
                            <h5 id="callTitle">Call Us</h5>
                            <p class="mb-1">256 755 381419</p>
                            <div class="contact-actions">
                                <a class="contact-link" href="tel:+256755381419">Call now</a>
                                <a class="contact-link" href="sms:+256755381419">Text</a>
                            </div>
                        </div>
                    </div>

                    <div class="contact-info-card contact-card-email" aria-labelledby="emailTitle">
                        <div class="icon-wrap" aria-hidden="true">
                            <div class="icon-gradient"><i class="fas fa-envelope"></i></div>
                        </div>
                        <div class="contact-details">
                            <h5 id="emailTitle">Email Us</h5>
                            <p class="mb-1">ugandaeducationbridge@gmail.com<br>support@eduportal.com</p>
                            <div class="contact-actions">
                                <a class="contact-link" href="mailto:ugandaeducationbridge@gmail.com">Send email</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="contact-right">
                    <div class="contact-form" data-aos="fade-left" data-aos-delay="180">
                        <form id="contactForm" action="#" method="post" aria-label="Contact form">
                            <div class="row gx-3">
                                <p><strong>Welcome to the Uganda Education Bridge</strong></p>
                                <div class="col-md-6">
                                    <input type="text" id="contactName" name="name" placeholder="Full name" required
                                        aria-label="Full name">
                                </div>
                                <div class="col-md-6">
                                    <input type="email" id="contactEmail" name="email" placeholder="Email address"
                                        required aria-label="Email address">
                                </div>
                            </div>
                            <input type="text" id="contactSubject" name="subject" placeholder="Subject"
                                aria-label="Subject">
                            <textarea id="contactMessage" name="message" placeholder="How can we help?" required
                                aria-label="Message" maxlength="800"></textarea>
                            <div class="msg-counter" id="msgCounter">0/800</div>
                            <div class="text-end">
                                <button type="submit" class="btn-submit" id="contactSubmit" disabled>Send
                                    Message</button>
                            </div>
                            <div id="contactResponse" aria-live="polite" style="margin-top:8px; font-weight:600"></div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
                <div style="text-align:center; margin-top:12px; display: flex; gap: 12px; flex-wrap: wrap; justify-content: center; align-items: center;">
            <a href="suggestion.php" class="btn btn-primary" aria-label="Give us feedback">
                <i class="fas fa-lightbulb me-2" aria-hidden="true"></i>
                Share Suggestions
            </a>
        </div>
    </main>

    <section class="map-section" style="padding: 56px 24px; background: #f7f9fc;">
        <div class="container-fluid" style="max-width: var(--container-max);">
            <div class="contact-info-card contact-map-card" data-aos="zoom-in" data-aos-delay="120">
                <div id="map" class="map-container" aria-label="Map showing EduBridge office location">
                    <iframe class="map-frame" title="EduBridge location map" loading="lazy"
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1994.1234567890123!2d32.58252031612345!3d0.3475965123456789!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x177db8f0c0c0c0c1%3A0xabcdefabcdefabcd!2sKampala%2C%20Uganda!5e0!3m2!1sen!2sus!4v1600000000000"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>

                    <div class="map-overlay" role="group" aria-label="Office address and directions">
                        <div>
                            <h5>Our Office</h5>
                            <p>123 Education Lane, Kampala, Uganda</p>
                            <a href="https://www.google.com/maps/dir/?api=1&destination=123+Education+Lane+Kampala"
                                target="_blank" rel="noopener" class="btn btn-sm btn-outline-primary"
                                aria-label="Get directions to EduBridge">Get directions</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>



                <a href="index.php" class="btn-back-home visible-btn back-bg" aria-label="Back to home">
                <i class="fas fa-arrow-left" aria-hidden="true"></i>
                Back to Home
            </a>

    <!-- Footer -->
    <?php include __DIR__ . '/partials/footer.php'; ?>
    <?php if (false) { ?>
    <?php } ?>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Small interactive enhacements: tooltips, message counter, and live validation
        document.addEventListener('DOMContentLoaded', function () {
            // Initialize Bootstrap tooltips for any element with data-bs-toggle="tooltip"
            try {
                var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
                tooltipTriggerList.forEach(function (el) { new bootstrap.Tooltip(el); });
            } catch (e) { /* bootstrap not available */ }

            // Add tooltip titles to social links if missing
            document.querySelectorAll('.social-links a').forEach(function (a) {
                if (!a.getAttribute('title')) {
                    var text = a.querySelector('i') ? a.querySelector('i').className.replace('fab fa-', '') : a.textContent.trim();
                    a.setAttribute('title', text.charAt(0).toUpperCase() + text.slice(1));
                }
                a.setAttribute('data-bs-toggle', 'tooltip');
            });

            // Message counter and enable/disable submit
            var nameEl = document.getElementById('contactName');
            var emailEl = document.getElementById('contactEmail');
            var messageEl = document.getElementById('contactMessage');
            var submitBtn = document.getElementById('contactSubmit');
            var counter = document.getElementById('msgCounter');
            var maxLen = messageEl ? (messageEl.maxLength || 800) : 800;

            function validEmail(v) { return /\S+@\S+\.\S+/.test(v); }
            function updateState() {
                var valid = nameEl && nameEl.value.trim() && emailEl && validEmail(emailEl.value) && messageEl && messageEl.value.trim();
                if (submitBtn) submitBtn.disabled = !valid;
            }
            if (messageEl) {
                messageEl.addEventListener('input', function () {
                    counter.textContent = messageEl.value.length + '/' + maxLen;
                    updateState();
                });
            }
            [nameEl, emailEl].forEach(function (el) { if (el) el.addEventListener('input', updateState); });
            updateState();
        });
    </script>

    <script>
        (function () {
            // Subscription
            const sform = document.getElementById('subscribeForm');
            const semail = document.getElementById('subscribeEmail');
            const smsg = document.getElementById('subscribeMessage');
            function validEmail(e) { return /\S+@\S+\.\S+/.test(e); }
            if (sform) {
                sform.addEventListener('submit', function (ev) {
                    ev.preventDefault();
                    const val = semail.value.trim();
                    if (!validEmail(val)) {
                        smsg.textContent = 'Please enter a valid email.';
                        smsg.style.color = '#d9534f';
                        return;
                    }
                    smsg.style.color = 'var(--deep-blue)';
                    smsg.textContent = 'Thanks — you are subscribed!';
                    semail.value = '';
                    fetch('subscribe.php', {
                        method: 'POST', headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                        body: 'email=' + encodeURIComponent(val)
                    }).catch(() => { });
                });
            }

            // Contact form AJAX submit
            const cform = document.getElementById('contactForm');
            const cresp = document.getElementById('contactResponse');
            if (cform) {
                cform.addEventListener('submit', async function (ev) {
                    ev.preventDefault();
                    const name = document.getElementById('contactName').value.trim();
                    const email = document.getElementById('contactEmail').value.trim();
                    const subject = document.getElementById('contactSubject').value.trim();
                    const message = document.getElementById('contactMessage').value.trim();
                    if (!name || !email || !message) {
                        cresp.textContent = 'Please fill name, email and message.';
                        cresp.style.color = '#d9534f';
                        return;
                    }
                    cresp.style.color = 'var(--deep-blue)';
                    cresp.textContent = 'Sending...';
                    try {
                        const res = await fetch('contact_submit.php', {
                            method: 'POST', headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                            body: 'name=' + encodeURIComponent(name) + '&email=' + encodeURIComponent(email) + '&subject=' + encodeURIComponent(subject) + '&message=' + encodeURIComponent(message)
                        });
                        if (res.ok) {
                            const data = await res.json();
                            cresp.textContent = data.status || 'Message sent — thank you!';
                            cform.reset();
                        } else {
                            cresp.textContent = 'Failed to send message. Please try again later.';
                            cresp.style.color = '#d9534f';
                        }
                    } catch (e) {
                        cresp.textContent = 'Failed to send message. Please try again later.';
                        cresp.style.color = '#d9534f';
                    }
                });
            }



            /* Back to top and smooth scroll */
            const backToTop = document.getElementById('backToTop');
            function toggleBackToTop() {
                if (!backToTop) return;
                if (window.scrollY > 300) backToTop.classList.add('show'); else backToTop.classList.remove('show');
            }
            window.addEventListener('scroll', toggleBackToTop);
            if (backToTop) { backToTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' })); }

            /* Smooth scroll for local anchors */
            document.querySelectorAll('a[href^="#"]').forEach(a => {
                a.addEventListener('click', function (e) {
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) { e.preventDefault(); target.scrollIntoView({ behavior: 'smooth', block: 'start' }); }
                });
            });

            /* Nice success animation hooks */
            function flash(el) { if (!el) return; el.classList.remove('flash-success'); void el.offsetWidth; el.classList.add('flash-success'); setTimeout(() => el.classList.remove('flash-success'), 1200); }

            // attach small animation after subscription success
            if (sform) {
                const originalSsubmit = sform.querySelector('button[type="submit"]');
                sform.addEventListener('submit', function () {
                    setTimeout(() => flash(smsg), 80);
                });
            }

            // add flash on contact success
            if (cform) {
                const originalHandler = cform.onsubmit; // not used
                // we detect success when cresp text contains 'ok' or 'Message sent'
                const observer = new MutationObserver(function (muts) {
                    muts.forEach(m => {
                        if (m.type === 'childList' && cresp.textContent && /ok|Message sent|thank you/i.test(cresp.textContent)) flash(cresp);
                    });
                });
                if (cresp) observer.observe(cresp, { childList: true, subtree: true });
            }
        })();
    </script>
    <!-- AOS animation library -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS && AOS.init({ duration: 800, once: true, easing: 'ease-out-cubic' });
    </script>
    <script>
        (function () {
            // Footer: create floating particles if a container exists
            function createParticles() {
                const particlesContainer = document.getElementById('particles');
                if (!particlesContainer) return;
                for (let i = 0; i < 20; i++) {
                    const particle = document.createElement('div');
                    particle.className = 'particle';
                    const size = Math.random() * 100 + 50;
                    particle.style.width = size + 'px';
                    particle.style.height = size + 'px';
                    particle.style.left = Math.random() * 100 + '%';
                    particle.style.top = Math.random() * 100 + '%';
                    particle.style.animationDuration = (Math.random() * 10 + 10) + 's';
                    particle.style.animationDelay = (Math.random() * 5) + 's';
                    particlesContainer.appendChild(particle);
                }
            }

            // Navbar scroll effect (gentle background change)
            (function () {
                const nav = document.querySelector('nav');
                if (!nav) return;
                window.addEventListener('scroll', function () {
                    if (window.scrollY > 100) nav.style.background = 'rgba(10, 44, 78, 0.98)';
                    else nav.style.background = 'rgba(10, 44, 78, 0.95)';
                });
            })();

            // Initialize particles safely
            try { createParticles(); } catch (e) { /* ignore */ }

            // Counter animation for stats (runs if .stat-number elements exist)
            function animateStats() {
                const stats = document.querySelectorAll('.stat-number');
                if (!stats || stats.length === 0) return;
                stats.forEach(stat => {
                    const raw = stat.innerText || '0';
                    const target = parseInt(raw.replace('+', '').replace('K', '000')) || 0;
                    let current = 0;
                    const increment = Math.max(1, target / 50);
                    const timer = setInterval(() => {
                        current += increment;
                        if (current >= target) {
                            stat.innerText = target + '+';
                            clearInterval(timer);
                        } else {
                            stat.innerText = Math.floor(current) + '+';
                        }
                    }, 30);
                });
            }

            // Intersection Observer for reveal animations (guarded selectors)
            (function () {
                const selectorList = ['.quick-card', '.school-card', '.ej-card', '.testimonial-card'];
                const els = selectorList.map(s => Array.from(document.querySelectorAll(s))).flat();
                if (els.length === 0) return;
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.style.opacity = 1;
                            entry.target.style.transform = 'translateY(0)';
                        }
                    });
                });
                els.forEach(el => {
                    el.style.opacity = 0;
                    el.style.transform = 'translateY(20px)';
                    el.style.transition = 'all 0.6s';
                    observer.observe(el);
                });
            })();

            // Run stats animation if hero-stats is present
            (function () {
                const hero = document.querySelector('.hero-stats');
                if (!hero) return;
                const heroObserver = new IntersectionObserver((entries) => {
                    entries.forEach(entry => { if (entry.isIntersecting) animateStats(); });
                });
                heroObserver.observe(hero);
            })();
        })();
    </script>
    <script src="script.js"></script>
</body>

</html>
