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
</head>
<body>

<?php include __DIR__ . '/partials/navbar.php'; ?>


    <!-- Hero Section -->
    <section class="hero" style="background: linear-gradient(135deg, rgba(17, 42, 102, 0.7) 0%, rgba(30, 91, 168, 0.7) 100%), url('gallery/uni 1.jpg') center/cover no-repeat;">
        <div class="hero-particles" id="particles"></div>
        <div class="hero-container">
            <div class="hero-content">
                    <h1>
Our Activities
                    </h1>
                    <p class="hero-description">
                        Discover educational activities, webinars, and events that enhance learning and engagement for students at all levels.
                    </p>
                    <div class="hero-buttons">
                        <a href="market.php" class="btn btn-outline-light">
                            Market_Item <i class="fas fa-shopping-cart"></i>
                        </a>
                        <a href="contact.php" class="btn btn-outline-light">
                            Conact Us <i class="fas fa-phone"></i>
                        </a>
                    </div>
            </div>
        </div>
    </section>

        <!-- header -->
    <div class="header-flags">
        <div class="uganda-strip">
            <span class="strip-black"></span><span class="strip-yellow"></span><span class="strip-red"></span>
        </div>
        <h1><i class="fas fa-bridge"></i> Uganda Education Bridge <i class="fas fa-hands"></i></h1>
    </div>
    
    <!-- Events (DB-backed) -->
    <section class="events-jobs" id="activities">
        <div class="section-header">
            <h2><span>Events</span></h2>
            <p>Explore educational events</p>
        </div>

        <div class="events-grid" id="eventsGrid"></div>
        <p id="eventsEmpty" class="text-center" style="margin-top: 16px;">Loading events...</p>
    </section>

    <!-- Jobs (DB-backed) -->
    <section class="events-jobs">
        <div class="section-header">
            <h2><span>Job Openings</span></h2>
            <p>Explore educational career opportunities</p>
        </div>

        <div class="jobs-grid" id="jobsGrid"></div>
        <p id="jobsEmpty" class="text-center" style="margin-top: 16px;">Loading jobs...</p>
    </section>

        <!-- Quick Access Categories -->

<div class="page">




</div>

    <!-- Back to top (required by inline JS on this page) -->
    <button id="backToTop" class="back-to-top" type="button" aria-label="Back to top">
        <i class="fas fa-arrow-up" aria-hidden="true"></i>
    </button>

    <!-- Footer (matched to schools.php, full width) -->
    <?php include __DIR__ . '/partials/footer.php'; ?>
    <?php if (false) { ?>
    <?php } ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 800, once: true });

        // Back to Top
        (function () {
            const backToTop = document.getElementById('backToTop');
            if (!backToTop) return;

            window.addEventListener('scroll', () => {
                backToTop.classList.toggle('show', window.scrollY > 300);
            }, { passive: true });

            backToTop.addEventListener('click', () => {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        })();

        // Events (load from DB via connect.php)
        (function () {
            const grid = document.getElementById('eventsGrid');
            const empty = document.getElementById('eventsEmpty');
            if (!grid) return;

            function parseYmd(ymd) {
                const s = String(ymd || '').trim();
                const m = /^(\d{4})-(\d{2})-(\d{2})$/.exec(s);
                if (!m) return null;
                const y = Number(m[1]);
                const mo = Number(m[2]);
                const d = Number(m[3]);
                if (!Number.isFinite(y) || !Number.isFinite(mo) || !Number.isFinite(d)) return null;
                return new Date(y, mo - 1, d);
            }

            function monthLabel(d) {
                try {
                    return d.toLocaleString('en-US', { month: 'short' }).toUpperCase();
                } catch {
                    return '';
                }
            }

            function pad2(n) {
                return String(n).padStart(2, '0');
            }

            function formatTime(t) {
                const s = String(t || '').trim();
                if (!s) return '';
                const m = /^(\d{1,2}):(\d{2})(?::\d{2})?$/.exec(s);
                if (!m) return s;
                let hh = Number(m[1]);
                const mm = Number(m[2]);
                if (!Number.isFinite(hh) || !Number.isFinite(mm)) return s;
                const ampm = hh >= 12 ? 'PM' : 'AM';
                hh = hh % 12;
                if (hh === 0) hh = 12;
                return `${hh}:${pad2(mm)} ${ampm}`;
            }

            function resolveImage(src) {
                const s = String(src || '').trim();
                if (!s) return 'gallery/student1.jpg';
                if (/^https?:\/\//i.test(s)) return s;
                return s;
            }

            function safeText(value) {
                return String(value ?? '').trim();
            }

            function renderEventCard(ev) {
                const card = document.createElement('div');
                card.className = 'event-card';

                const imgWrap = document.createElement('div');
                imgWrap.className = 'event-image';
                const img = document.createElement('img');
                img.src = resolveImage(ev?.event_image);
                img.alt = safeText(ev?.event_name) || 'Event';
                imgWrap.appendChild(img);

                const dateWrap = document.createElement('div');
                dateWrap.className = 'event-date';
                const dt = parseYmd(ev?.event_date);
                const day = document.createElement('div');
                day.className = 'event-day';
                day.textContent = dt ? String(dt.getDate()) : '--';
                const mon = document.createElement('div');
                mon.className = 'event-month';
                mon.textContent = dt ? monthLabel(dt) : '';
                dateWrap.appendChild(day);
                dateWrap.appendChild(mon);

                const title = document.createElement('h3');
                title.className = 'event-title';
                title.textContent = safeText(ev?.event_name) || 'Event';

                const details = document.createElement('div');
                details.className = 'event-details';

                const start = safeText(ev?.start_time);
                const end = safeText(ev?.end_time);
                const timeText = [formatTime(start), formatTime(end)].filter(Boolean).join(' - ');
                if (timeText) {
                    const p = document.createElement('p');
                    p.innerHTML = '<i class="fas fa-clock"></i> ';
                    p.appendChild(document.createTextNode(timeText));
                    details.appendChild(p);
                }

                const venue = safeText(ev?.venue);
                const loc = safeText(ev?.location);
                const district = safeText(ev?.district);
                const country = safeText(ev?.country);
                const placeParts = [];
                if (venue) placeParts.push(venue);
                else if (loc) placeParts.push(loc);
                if (district) placeParts.push(district);
                if (country) placeParts.push(country);
                const place = placeParts.filter(Boolean).join(', ');
                if (place) {
                    const p = document.createElement('p');
                    p.innerHTML = '<i class="fas fa-map-marker-alt"></i> ';
                    p.appendChild(document.createTextNode(place));
                    details.appendChild(p);
                }

                const desc = safeText(ev?.event_description);
                if (desc) {
                    const p = document.createElement('p');
                    p.innerHTML = '<i class="fas fa-info-circle"></i> ';
                    p.appendChild(document.createTextNode(desc));
                    details.appendChild(p);
                }

                const email = safeText(ev?.organizer_email);
                if (email) {
                    const p = document.createElement('p');
                    p.innerHTML = '<i class="fas fa-envelope"></i> ';
                    p.appendChild(document.createTextNode(email));
                    details.appendChild(p);
                }

                const phone = safeText(ev?.organizer_phone);
                if (phone) {
                    const p = document.createElement('p');
                    p.innerHTML = '<i class="fas fa-phone"></i> ';
                    p.appendChild(document.createTextNode(phone));
                    details.appendChild(p);
                }

                const status = safeText(ev?.status);
                if (status) {
                    const p = document.createElement('p');
                    p.innerHTML = '<i class="fas fa-tag"></i> ';
                    p.appendChild(document.createTextNode(status));
                    details.appendChild(p);
                }

                const link = document.createElement('a');
                link.className = 'event-link';
                link.href = 'contact.php';
                link.innerHTML = 'Learn More <i class="fas fa-arrow-right"></i>';

                card.appendChild(imgWrap);
                card.appendChild(dateWrap);
                card.appendChild(title);
                card.appendChild(details);
                card.appendChild(link);

                return card;
            }

            async function loadEvents() {
                try {
                    grid.innerHTML = '';
                    if (empty) {
                        empty.textContent = 'Loading events...';
                        empty.style.display = 'block';
                    }

                    const res = await fetch('connect.php?type=events', { cache: 'no-store' });
                    const data = await res.json();
                    const events = Array.isArray(data?.events) ? data.events : [];

                    // Stable ordering: newest first (then date)
                    events.sort((a, b) => {
                        const ad = parseYmd(a?.event_date);
                        const bd = parseYmd(b?.event_date);
                        const at = ad ? ad.getTime() : 0;
                        const bt = bd ? bd.getTime() : 0;
                        if (bt !== at) return bt - at;
                        return Number(b?.event_id || 0) - Number(a?.event_id || 0);
                    });

                    if (events.length === 0) {
                        if (empty) {
                            empty.textContent = 'No events found.';
                            empty.style.display = 'block';
                        }
                        return;
                    }

                    if (empty) empty.style.display = 'none';

                    const frag = document.createDocumentFragment();
                    for (const ev of events) {
                        frag.appendChild(renderEventCard(ev));
                    }
                    grid.appendChild(frag);
                } catch (e) {
                    console.error('Failed to load events', e);
                    grid.innerHTML = '';
                    if (empty) {
                        empty.textContent = 'Failed to load events.';
                        empty.style.display = 'block';
                    }
                }
            }

            loadEvents();
        })();

        // Jobs (load from DB via connect.php)
        (function () {
            const grid = document.getElementById('jobsGrid');
            const empty = document.getElementById('jobsEmpty');
            if (!grid) return;

            function safeText(value) {
                return String(value ?? '').trim();
            }

            function resolveImage(src) {
                const s = String(src || '').trim();
                if (!s) return 'gallery/student2.jpg';
                if (/^https?:\/\//i.test(s)) return s;
                return s;
            }

            function parseYmd(ymd) {
                const s = String(ymd || '').trim();
                const m = /^(\d{4})-(\d{2})-(\d{2})$/.exec(s);
                if (!m) return null;
                const y = Number(m[1]);
                const mo = Number(m[2]);
                const d = Number(m[3]);
                if (!Number.isFinite(y) || !Number.isFinite(mo) || !Number.isFinite(d)) return null;
                return new Date(y, mo - 1, d);
            }

            function formatDeadline(raw) {
                const s = String(raw || '').trim();
                if (!s) return '';
                const ymd = s.slice(0, 10);
                const d = parseYmd(ymd) || new Date(s);
                if (!d || Number.isNaN(d.getTime())) return s;
                return d.toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' });
            }

            function renderJobCard(job) {
                const card = document.createElement('div');
                card.className = 'job-card';

                const imgWrap = document.createElement('div');
                imgWrap.className = 'job-image';
                const img = document.createElement('img');
                img.src = resolveImage(job?.job_image);
                img.alt = safeText(job?.job_title) || 'Job';
                imgWrap.appendChild(img);

                const title = document.createElement('h3');
                title.className = 'job-title';
                title.textContent = safeText(job?.job_title) || 'Job Opening';

                const company = document.createElement('p');
                company.className = 'job-company';
                company.innerHTML = '<i class="fas fa-school"></i> ';
                company.appendChild(document.createTextNode(safeText(job?.organization) || 'Organization'));

                const details = document.createElement('div');
                details.className = 'job-details';

                const status = safeText(job?.status);
                if (status) {
                    const p = document.createElement('p');
                    const span = document.createElement('span');
                    span.className = 'job-type';
                    span.textContent = status;
                    p.appendChild(span);
                    details.appendChild(p);
                }

                const deadline = formatDeadline(job?.application_deadline);
                if (deadline) {
                    const p = document.createElement('p');
                    p.innerHTML = '<i class="fas fa-calendar-alt"></i> Deadline: ';
                    p.appendChild(document.createTextNode(deadline));
                    details.appendChild(p);
                }

                const loc = safeText(job?.location);
                const district = safeText(job?.district);
                const country = safeText(job?.country);
                const place = [loc, district, country].filter(Boolean).join(', ');
                if (place) {
                    const p = document.createElement('p');
                    p.innerHTML = '<i class="fas fa-map-marker-alt"></i> ';
                    p.appendChild(document.createTextNode(place));
                    details.appendChild(p);
                }

                const experience = safeText(job?.experience_level);
                if (experience) {
                    const p = document.createElement('p');
                    p.innerHTML = '<i class="fas fa-briefcase"></i> Experience: ';
                    p.appendChild(document.createTextNode(experience));
                    details.appendChild(p);
                }

                const education = safeText(job?.education_level);
                if (education) {
                    const p = document.createElement('p');
                    p.innerHTML = '<i class="fas fa-graduation-cap"></i> Education: ';
                    p.appendChild(document.createTextNode(education));
                    details.appendChild(p);
                }

                const salaryPeriod = safeText(job?.salary_period);
                if (salaryPeriod) {
                    const p = document.createElement('p');
                    p.innerHTML = '<i class="fas fa-money-bill-wave"></i> Salary Period: ';
                    p.appendChild(document.createTextNode(salaryPeriod));
                    details.appendChild(p);
                }

                const contactPerson = safeText(job?.contact_person);
                if (contactPerson) {
                    const p = document.createElement('p');
                    p.innerHTML = '<i class="fas fa-user"></i> Contact: ';
                    p.appendChild(document.createTextNode(contactPerson));
                    details.appendChild(p);
                }

                const contactEmail = safeText(job?.contact_email);
                if (contactEmail) {
                    const p = document.createElement('p');
                    p.innerHTML = '<i class="fas fa-envelope"></i> ';
                    p.appendChild(document.createTextNode(contactEmail));
                    details.appendChild(p);
                }

                const contactPhone = safeText(job?.contact_phone);
                if (contactPhone) {
                    const p = document.createElement('p');
                    p.innerHTML = '<i class="fas fa-phone"></i> ';
                    p.appendChild(document.createTextNode(contactPhone));
                    details.appendChild(p);
                }

                const link = document.createElement('a');
                link.className = 'job-link';
                const appUrl = safeText(job?.application_url);
                if (appUrl) {
                    link.href = appUrl;
                    link.target = '_blank';
                    link.rel = 'noopener';
                    link.innerHTML = 'Apply <i class="fas fa-arrow-right"></i>';
                } else if (contactEmail) {
                    link.href = `mailto:${contactEmail}`;
                    link.innerHTML = 'Email to Apply <i class="fas fa-arrow-right"></i>';
                } else {
                    link.href = 'contact.php';
                    link.innerHTML = 'View Job <i class="fas fa-arrow-right"></i>';
                }

                card.appendChild(imgWrap);
                card.appendChild(title);
                card.appendChild(company);
                card.appendChild(details);
                card.appendChild(link);

                return card;
            }

            async function loadJobs() {
                try {
                    grid.innerHTML = '';
                    if (empty) {
                        empty.textContent = 'Loading jobs...';
                        empty.style.display = 'block';
                    }

                    const res = await fetch('connect.php?type=jobs', { cache: 'no-store' });
                    const data = await res.json();
                    const jobs = Array.isArray(data?.jobs) ? data.jobs : [];

                    // Stable ordering: newest first (then deadline)
                    jobs.sort((a, b) => {
                        const ad = String(a?.application_deadline || '').slice(0, 10);
                        const bd = String(b?.application_deadline || '').slice(0, 10);
                        const at = parseYmd(ad)?.getTime() ?? 0;
                        const bt = parseYmd(bd)?.getTime() ?? 0;
                        if (bt !== at) return bt - at;
                        return Number(b?.job_id || 0) - Number(a?.job_id || 0);
                    });

                    if (jobs.length === 0) {
                        if (empty) {
                            empty.textContent = 'No jobs found.';
                            empty.style.display = 'block';
                        }
                        return;
                    }

                    if (empty) empty.style.display = 'none';

                    const frag = document.createDocumentFragment();
                    for (const job of jobs) {
                        frag.appendChild(renderJobCard(job));
                    }
                    grid.appendChild(frag);
                } catch (e) {
                    console.error('Failed to load jobs', e);
                    grid.innerHTML = '';
                    if (empty) {
                        empty.textContent = 'Failed to load jobs.';
                        empty.style.display = 'block';
                    }
                }
            }

            loadJobs();
        })();

        // Login Form
        document.getElementById('loginForm')?.addEventListener('submit', (e) => {
            e.preventDefault();
            alert('Login demo');
            bootstrap.Modal.getInstance(document.getElementById('adminModal')).hide();
        });

        // Newsletter
        document.querySelector('.newsletter-form')?.addEventListener('submit', (e) => {
            e.preventDefault();
            alert('Thank you for subscribing!');
            e.target.reset();
        });

        // Navbar scroll
        window.addEventListener('scroll', () => {
            document.getElementById('mainNav').style.background = window.scrollY > 100 ? 'rgba(10, 44, 78, 0.98)' : 'rgba(10, 44, 78, 0.95)';
        });

        // ═══════════════════════════════════════════════════════════
        // ACTIVITIES PAGE INTERACTIVITY
        // ═══════════════════════════════════════════════════════════

        // Level chips filtering
        document.querySelectorAll('.level-chips .chip').forEach(chip => {
            chip.addEventListener('click', function() {
                // Remove active state from all chips
                document.querySelectorAll('.level-chips .chip').forEach(c => {
                    c.style.opacity = '0.6';
                });
                
                // Set active state on clicked chip
                this.style.opacity = '1';
                
                // Optional: scroll to corresponding level block
                const levelName = this.textContent.trim().split(' ')[1];
                console.log('Navigating to level:', levelName);
            });
        });

        // Smooth fade-in animation for level blocks
        const levelBlocks = document.querySelectorAll('.level-block');
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -100px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        levelBlocks.forEach(block => {
            block.style.opacity = '0';
            block.style.transform = 'translateY(20px)';
            block.style.transition = 'all 0.6s cubic-bezier(0.4, 0, 0.2, 1)';
            observer.observe(block);
        });

        // Animate school cards on scroll
        const schoolCards = document.querySelectorAll('.school-card');
        schoolCards.forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = `all 0.6s cubic-bezier(0.4, 0, 0.2, 1) ${index * 0.1}s`;
            
            const cardObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                        cardObserver.unobserve(entry.target);
                    }
                });
            }, observerOptions);
            
            cardObserver.observe(card);
        });

        // Highlight navigation for activities page
        const navLinks = document.querySelectorAll('.nav-link');
        navLinks.forEach(link => {
            if (link.getAttribute('href') === 'activities.php') {
                link.classList.add('active');
            } else {
                link.classList.remove('active');
            }
        });

        // Add click handlers to level chips for filtering
        const allChips = document.querySelectorAll('.chip');
        allChips.forEach(chip => {
            chip.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-3px) scale(1.02)';
            });
            chip.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0) scale(1)';
            });
        });

        // Smooth scroll to activity section
        const viewActivitiesBtn = document.querySelector('a[href="#activities"]');
        if (viewActivitiesBtn) {
            viewActivitiesBtn.addEventListener('click', (e) => {
                e.preventDefault();
                const activitiesSection = document.querySelector('.bridge-grid');
                if (activitiesSection) {
                    activitiesSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        }

        // Lazy load badge icons
        const badges = document.querySelectorAll('.badge-sm');
        badges.forEach((badge, index) => {
            badge.style.animation = `fadeInUp 0.5s ease ${index * 0.05}s backwards`;
        });

        // Add fadeInUp keyframe animation
        if (!document.querySelector('style[data-activities]')) {
            const style = document.createElement('style');
            style.setAttribute('data-activities', 'true');
            style.textContent = `
                @keyframes fadeInUp {
                    from {
                        opacity: 0;
                        transform: translateY(10px);
                    }
                    to {
                        opacity: 1;
                        transform: translateY(0);
                    }
                }

                @keyframes ripple {
                    from {
                        opacity: 1;
                        transform: scale(0);
                    }
                    to {
                        opacity: 0;
                        transform: scale(1);
                    }
                }

                @keyframes glow {
                    0%, 100% {
                        box-shadow: 0 0 10px rgba(255, 255, 255, 0.5);
                    }
                    50% {
                        box-shadow: 0 0 20px rgba(255, 122, 24, 0.8);
                    }
                }

                @keyframes pulse-scale {
                    0%, 100% { transform: scale(1); }
                    50% { transform: scale(1.05); }
                }

                @keyframes slideIn {
                    from {
                        transform: translateX(-20px);
                        opacity: 0;
                    }
                    to {
                        transform: translateX(0);
                        opacity: 1;
                    }
                }

                .cta-btn-primary, .cta-btn-outline {
                    position: relative;
                    overflow: hidden;
                    transition: all 0.3s ease;
                }

                .cta-btn-primary .ripple, .cta-btn-outline .ripple {
                    position: absolute;
                    border-radius: 50%;
                    background: rgba(255, 255, 255, 0.7);
                    transform: scale(0);
                    animation: ripple 0.6s ease-out;
                    pointer-events: none;
                }

                .cta-btn-loading {
                    pointer-events: none;
                    opacity: 0.7;
                }

                .button-tooltip {
                    position: absolute;
                    background: rgba(0, 0, 0, 0.9);
                    color: white;
                    padding: 8px 12px;
                    border-radius: 6px;
                    font-size: 12px;
                    white-space: nowrap;
                    bottom: 100%;
                    left: 50%;
                    transform: translateX(-50%) translateY(-10px);
                    opacity: 0;
                    pointer-events: none;
                    transition: all 0.3s ease;
                    z-index: 1000;
                }

                .button-tooltip.show {
                    opacity: 1;
                    transform: translateX(-50%) translateY(0);
                }

                .cta-btn-primary:hover, .cta-btn-outline:hover {
                    box-shadow: 0 8px 24px rgba(255, 122, 24, 0.3);
                }
            `;
            document.head.appendChild(style);
        }

        // ═══════════════════════════════════════════════════════════
        // ENHANCED CTA BUTTONS INTERACTIVITY (Activities Page)
        // ═══════════════════════════════════════════════════════════
        (function() {
            const ctaButtons = document.querySelectorAll('.cta-btn-primary, .cta-btn-outline');
            const ctaSection = document.querySelector('.cta-section');
            
            // Analytics tracking
            let ctaStats = {
                exploreSchools: { clicks: 0, lastClick: null, clickTimes: [] },
                contactUs: { clicks: 0, lastClick: null, clickTimes: [] }
            };

            // Prevent double clicks
            let clickDebounce = {};

            ctaButtons.forEach(button => {
                // Initialize button
                button.style.position = 'relative';
                const buttonId = button.textContent.includes('Explore') ? 'exploreSchools' : 'contactUs';

                // Add tooltip
                const tooltip = document.createElement('div');
                tooltip.className = 'button-tooltip';
                tooltip.textContent = buttonId === 'exploreSchools' ? 
                    'Browse all available schools' : 'Get in touch with us';
                button.appendChild(tooltip);

                // Enhanced click handler
                button.addEventListener('click', function(e) {
                    // Prevent double-click spam
                    if (clickDebounce[buttonId]) return;
                    clickDebounce[buttonId] = true;
                    setTimeout(() => { clickDebounce[buttonId] = false; }, 1000);

                    // Update analytics
                    const now = new Date();
                    ctaStats[buttonId].clicks++;
                    ctaStats[buttonId].lastClick = now;
                    ctaStats[buttonId].clickTimes.push(now.getTime());

                    console.log(`✨ ${buttonId === 'exploreSchools' ? 'Explore Schools' : 'Contact Us'} clicked`);
                    console.log(`📊 Total clicks: ${ctaStats[buttonId].clicks}`);
                    console.log(`⏱️ Last clicked: ${now.toLocaleTimeString()}`);

                    // Create enhanced ripple effect
                    const ripple = document.createElement('span');
                    ripple.className = 'ripple';
                    const rect = this.getBoundingClientRect();
                    const size = Math.max(rect.width, rect.height);
                    const x = e.clientX - rect.left - size / 2;
                    const y = e.clientY - rect.top - size / 2;
                    
                    ripple.style.width = ripple.style.height = size + 'px';
                    ripple.style.left = x + 'px';
                    ripple.style.top = y + 'px';
                    
                    this.appendChild(ripple);
                    setTimeout(() => ripple.remove(), 600);

                    // Scale feedback
                    this.style.transform = 'scale(0.95)';
                    setTimeout(() => {
                        this.style.transform = 'scale(1)';
                    }, 100);

                    // Loading state
                    const originalText = this.textContent;
                    this.classList.add('cta-btn-loading');
                    this.textContent = '⏳ Loading...';

                    // Simulate processing time before navigation
                    setTimeout(() => {
                        this.classList.remove('cta-btn-loading');
                        this.textContent = originalText;
                        
                        // Navigate with smooth scroll
                        const targetUrl = buttonId === 'exploreSchools' ? 'schools.php' : 'contact.php';
                        window.location.href = targetUrl;
                    }, 600);
                });

                // Enhanced hover effects
                button.addEventListener('mouseenter', function() {
                    this.style.transition = 'all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1)';
                    this.style.transform = 'translateY(-3px)';
                    
                    // Show tooltip
                    const tip = this.querySelector('.button-tooltip');
                    if (tip) tip.classList.add('show');

                    // Add glow effect
                    this.style.boxShadow = '0 12px 28px rgba(255, 122, 24, 0.4)';
                });

                button.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                    
                    // Hide tooltip
                    const tip = this.querySelector('.button-tooltip');
                    if (tip) tip.classList.remove('show');
                    
                    this.style.boxShadow = 'none';
                });

                // Focus state for accessibility
                button.addEventListener('focus', function() {
                    this.style.outline = '2px solid rgba(255, 122, 24, 0.8)';
                    this.style.outlineOffset = '2px';
                    this.style.boxShadow = '0 0 15px rgba(255, 122, 24, 0.5)';
                });

                button.addEventListener('blur', function() {
                    this.style.outline = 'none';
                    this.style.boxShadow = 'none';
                });

                // Enhanced keyboard accessibility
                button.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        this.click();
                    }
                    // Add keyboard navigation feedback
                    if (e.key === 'Tab') {
                        console.log(`⌨️ Tab navigated to: ${buttonId === 'exploreSchools' ? 'Explore Schools' : 'Contact Us'}`);
                    }
                });
            });

            // CTA Section scroll animation with enhanced effects
            if (ctaSection) {
                const ctaObserver = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('visible');
                            
                            const heading = entry.target.querySelector('h2');
                            const paragraph = entry.target.querySelector('p');
                            const buttons = entry.target.querySelectorAll('button');
                            
                            // Animate heading
                            if (heading) {
                                heading.style.animation = 'fadeInUp 0.8s ease forwards';
                            }
                            
                            // Animate paragraph
                            if (paragraph) {
                                paragraph.style.animation = 'fadeInUp 1s ease 0.2s forwards';
                                paragraph.style.opacity = '0';
                            }
                            
                            // Animate buttons with stagger
                            buttons.forEach((btn, idx) => {
                                btn.style.animation = `slideIn 0.6s cubic-bezier(0.34, 1.56, 0.64, 1) ${0.4 + (idx * 0.15)}s forwards`;
                                btn.style.opacity = '0';
                            });
                        }
                    });
                }, { threshold: 0.3 });
                
                ctaObserver.observe(ctaSection);
            }

            // Analytics summary (log to console after 5 seconds)
            setTimeout(() => {
                console.log('📈 CTA Analytics Summary:');
                console.log(`Explore Schools: ${ctaStats.exploreSchools.clicks} clicks`);
                console.log(`Contact Us: ${ctaStats.contactUs.clicks} clicks`);
            }, 5000);

            // Expose stats to window for debugging
            window.ctaStats = ctaStats;
        })();
    </script>

    <script src='https://cdn.jotfor.ms/agent/embedjs/019cc2d1b9e77d99aa80384ffe64c9487eff/embed.js'></script>
</body>
</html>
