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
    <style>
        html, body {
            margin: 0;
            padding: 0;
        }
        html {
            background-color: var(--deep-blue);
        }
    </style>

</head>
<body>

<?php include __DIR__ . '/partials/navbar.php'; ?>
<br>
<br>
<br>


    <!-- Hero Section -->
    <section class="hero" style="background: linear-gradient(135deg, rgba(17, 42, 102, 0.7) 0%, rgba(30, 91, 168, 0.7) 100%), url('gallery/pri 5.jpg') center/cover no-repeat;">
        <div class="hero-particles" id="particles"></div>
        <div class="hero-container">
            <div class="hero-content">
                <h1>
                    About EduBridge
                </h1>
                <p class="hero-description">
                    Learn about our mission to empower students and educators through innovative digital solutions.
                </p>
                <div class="hero-buttons">
                    <a href="schools.php" class="btn btn-primary">
                        Explore Schools <i class="fas fa-arrow-right"></i>
                    </a>
                    <a href="contact.php" class="btn btn-outline-light">
                        Get in Touch <i class="fas fa-envelope"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>


        <!-- Quick Access Section -->
        <section class="quick-access">
            <div class="section-header">
                <h2>Find Your <span>Path</span></h2>
            </div>
            <div class="quick-grid">
                <div class="quick-card">
                    <h3>Kindergarten</h3>
                    <p>Ages 3-5 • 50+ Schools</p>
                </div>
                <div class="quick-card">
                    <h3>Tahfidh</h3>
                    <p>Islamic Studies • 5+ Schools</p>
                </div>
                <div class="quick-card">
                    <h3>Primary</h3>
                    <p>Grade 1-6 • 120+ Schools</p>
                </div>
                <div class="quick-card">
                    <h3>Secondary</h3>
                    <p>Form 1-4 • 85+ Schools</p>
                </div>
                <div class="quick-card">
                    <h3>Technical</h3>
                    <p>Vocational • 30+ Institutes</p>
                </div>
                <div class="quick-card">
                    <h3>University</h3>
                    <p>Bachelor's+ • 25+ Universities</p>
                </div>
            </div>
        </section>

            <!-- Mission, Vision, Values Section -->
            <section class="about-section">
                <div class="container-fluid">
                    <div class="section-intro">
                        <h2>Our Purpose & Direction</h2>
                        <p>At EduBridge, we're guided by a clear mission and a compelling vision for the future of
                            education in Uganda and beyond.</p>
                    </div>

                    <div class="row g-4">
                        <div class="col-lg-4">
                            <div class="mvv-card">
                                <h3>
                                    Mission
                                </h3>
                                <p>To empower students and schools with modern, accessible digital services that
                                    simplify school discovery, applications, bursaries, and learning resources.</p>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="mvv-card">
                                <h3>
                                    Vision
                                </h3>
                                <p>To be the trusted national platform for education services, improving outcomes
                                    through transparency, partnerships, and innovation.</p>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="mvv-card">
                                <h3>
                                    Impact
                                </h3>
                                <p>Creating tangible change by removing barriers to education, fostering transparency,
                                    and building partnerships that strengthen the entire education ecosystem.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <style>
                /* Impact stats styling */
                .impact-stats-section {
                    padding: 50px 0 30px;
                    background: linear-gradient(180deg, rgba(17,42,102,0.03), rgba(30,91,168,0.02));
                    margin-top: 30px;
                }

                .stats-content {
                    position: relative;
                    z-index: 2;
                    max-width: 1100px;
                    margin: 0 auto;
                    text-align: center;
                    padding: 30px 20px;
                }

                .stats-header h2 {
                    font-size: 2rem;
                    color: var(--deep-blue, #112a66);
                    margin-bottom: 6px;
                }

                .stats-header p {
                    color: #51668f;
                    margin-bottom: 24px;
                }

                .stats-grid {
                    display: grid;
                    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
                    gap: 18px;
                    align-items: stretch;
                }

                .stat-card {
                    background: white;
                    padding: 18px 16px;
                    border-radius: 14px;
                    box-shadow: 0 8px 30px rgba(17,42,102,0.06);
                    display: flex;
                    gap: 14px;
                    align-items: center;
                    transition: transform 0.35s ease, box-shadow 0.35s ease;
                }

                .stat-card:hover {
                    transform: translateY(-8px);
                    box-shadow: 0 20px 50px rgba(17,42,102,0.12);
                }

                .stat-icon {
                    width: 68px;
                    height: 68px;
                    border-radius: 12px;
                    background: linear-gradient(135deg, rgba(243,156,18,0.12), rgba(30,91,168,0.06));
                    display:flex;
                    align-items:center;
                    justify-content:center;
                    font-size: 28px;
                    color: var(--orange, #f39c12);
                    flex-shrink:0;
                }

                .stat-content {
                    text-align: left;
                    width: 100%;
                }

                .stat-number {
                    font-size: 1.6rem;
                    font-weight: 800;
                    color: var(--deep-blue, #112a66);
                    margin: 0;
                }

                .stat-label {
                    margin: 4px 0 8px;
                    color: #6b7b98;
                    font-size: 0.9rem;
                }

                .stat-bar {
                    height: 8px;
                    background: rgba(17,42,102,0.06);
                    border-radius: 6px;
                    overflow: hidden;
                }

                .stat-fill {
                    height: 100%;
                    background: linear-gradient(90deg, var(--orange, #f39c12), #e08e0b);
                    width: 0%;
                    transition: width 1.4s cubic-bezier(.2,.9,.2,1);
                }

                /* Background decorative blur */
                .stats-background { position: absolute; inset: 0; z-index:1; pointer-events:none; }
                .stats-blur { position: absolute; width: 60%; height: 120%; right: -10%; top: -10%; background: radial-gradient(circle at 30% 30%, rgba(243,156,18,0.12), transparent 30%); filter: blur(48px); }

                @media (max-width: 700px) {
                    .stat-card { flex-direction: row; gap: 12px; }
                    .stat-icon { width: 56px; height: 56px; font-size: 22px; }
                }
            </style>

            <script>
                // Animated counter and progress fill when visible
                (function() {
                    function animateStats() {
                        const counters = document.querySelectorAll('.stat-number');
                        counters.forEach(counter => {
                            const target = +counter.getAttribute('data-target');
                            const duration = 1500;
                            const start = 0;
                            const startTime = performance.now();

                            function step(now) {
                                const progress = Math.min((now - startTime) / duration, 1);
                                const value = Math.floor(progress * (target - start) + start);
                                counter.textContent = value.toLocaleString();
                                if (progress < 1) requestAnimationFrame(step);
                            }

                            requestAnimationFrame(step);
                        });

                        // Animate stat-fill widths
                        document.querySelectorAll('.stat-fill').forEach(fill => {
                            const w = fill.style.width || fill.getAttribute('data-width') || '60%';
                            // small timeout to allow CSS transitions
                            setTimeout(() => { fill.style.width = w; }, 120);
                        });
                    }

                    // Use IntersectionObserver to trigger when visible
                    const el = document.querySelector('.impact-stats-section');
                    if (!el) return;
                    const obs = new IntersectionObserver((entries, observer) => {
                        entries.forEach(entry => {
                            if (entry.isIntersecting) {
                                animateStats();
                                observer.disconnect();
                            }
                        });
                    }, { threshold: 0.3 });

                    obs.observe(el);
                })();
            </script>
            <!-- Eye-Catching Impact Statistics Section -->
            <section class="impact-stats-section">
                <div class="container-fluid">
                    <div class="stats-background">
                        <div class="stats-blur"></div>
                    </div>
                    <div class="stats-content">
                        <div class="stats-header">
                            <h2>Our Impact</h2>
                            <p>Transforming education across Africa through technology and partnerships</p>
                        </div>
                        <div class="stats-grid">
                            <div class="stat-card" data-aos="fade-up" data-aos-delay="0">
                                <div class="stat-icon">
                                    <img src="gallery/school.jpg" alt="Schools" style="width: 100%; height: 100%; object-fit: cover; border-radius: 12px;">
                                </div>
                                <div class="stat-content">
                                    <h3 class="stat-number" data-target="500">0</h3>
                                    <p class="stat-label">Schools Partnered</p>
                                    <div class="stat-bar">
                                        <div class="stat-fill" style="width: 85%;"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="stat-card" data-aos="fade-up" data-aos-delay="100">
                                <div class="stat-icon">
                                    <img src="gallery/student2.jpg" alt="Schools" style="width: 100%; height: 100%; object-fit: cover; border-radius: 12px;">
                                </div>
                                <div class="stat-content">
                                    <h3 class="stat-number" data-target="50000">0</h3>
                                    <p class="stat-label">Active Students</p>
                                    <div class="stat-bar">
                                        <div class="stat-fill" style="width: 92%;"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="stat-card" data-aos="fade-up" data-aos-delay="200">
                                <div class="stat-icon">
                                    <img src="gallery/lib.jpg" alt="Schools" style="width: 100%; height: 100%; object-fit: cover; border-radius: 12px;">
                                </div>
                                <div class="stat-content">
                                    <h3 class="stat-number" data-target="25">0</h3>
                                    <p class="stat-label">Million Bursaries Disbursed</p>
                                    <div class="stat-bar">
                                        <div class="stat-fill" style="width: 78%;"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="stat-card" data-aos="fade-up" data-aos-delay="300">
                                <div class="stat-icon">
                                    <img src="gallery/agent2.jpg" alt="Schools" style="width: 100%; height: 100%; object-fit: cover; border-radius: 12px;">
                                </div>
                                <div class="stat-content">
                                    <h3 class="stat-number" data-target="200">0</h3>
                                    <p class="stat-label">Education Agents</p>
                                    <div class="stat-bar">
                                        <div class="stat-fill" style="width: 88%;"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

<!-- Core Values Section -->
<section class="about-section alt-bg">
    <div class="container">
        <div class="section-intro">
            <h2>Our Core Values</h2>
            <p>These principles guide every decision we make and every service we provide.</p>
        </div>

        <div class="values-grid">

            <div class="value-item">
                <div class="value-icon">
                    <img src="gallery/value.jpg" alt="Access" />
                </div>
                <h4>Access</h4>
                <p>Removing barriers for learners to discover quality educational opportunities.</p>
            </div>

            <div class="value-item">
                <div class="value-icon">
                    <img src="gallery/value.jpg" alt="Quality" />
                </div>
                <h4>Quality</h4>
                <p>Curating reliable institutions and trusted resources for learning.</p>
            </div>

            <div class="value-item">
                <div class="value-icon">
                    <img src="gallery/value.jpg" alt="Integrity" />
                </div>
                <h4>Integrity</h4>
                <p>Securing user data and maintaining transparent processes across our platform.</p>
            </div>

            <div class="value-item">
                <div class="value-icon">
                    <img src="gallery/value.jpg" alt="Collaboration" />
                </div>
                <h4>Collaboration</h4>
                <p>Partnering with schools, agents, and communities to strengthen education.</p>
            </div>

        </div>
    </div>
</section>

            <!-- What We Do Section -->
            <section class="about-section">
                <div class="container-fluid">
                    <div class="stats-content">
                        <div class="stats-header">
                            <h2>What We Do</h2>
                            <p>EduBridge provides comprehensive services to transform educational access and outcomes</p>
                        </div>

                        <div class="features-grid">
                        <div class="feature-block" data-aos="fade-up" data-aos-delay="0">
                            <div class="feature-icon"><img src="gallery/edu 1.jpg" alt="School Discovery"></div>
                            <div class="feature-content">
                                <h4>School Discovery</h4>
                                <p>Curated listings of schools across pre-school to university levels, helping students
                                    and parents find institutions that match their needs.</p>
                            </div>
                        </div>
                        <div class="feature-block" data-aos="fade-up" data-aos-delay="100">
                            <div class="feature-icon"><img src="gallery/edu 1.jpg" alt="Application Support"></div>
                            <div class="feature-content">
                                <h4>Application Support</h4>
                                <p>Simplified application processes and guidance for students applying to schools and
                                    institutions.</p>
                            </div>
                        </div>
                        <div class="feature-block" data-aos="fade-up" data-aos-delay="200">
                            <div class="feature-icon"><img src="gallery/edu 1.jpg" alt="Bursary Programs"></div>
                            <div class="feature-content">
                                <h4>Bursary Programs</h4>
                                <p>Access to dedicated bursary opportunities and financial support programs for
                                    deserving students.</p>
                            </div>
                        </div>
                        <div class="feature-block" data-aos="fade-up" data-aos-delay="300">
                            <div class="feature-icon"><img src="gallery/edu 1.jpg" alt="E-Library Resources"></div>
                            <div class="feature-content">
                                <h4>E-Library Resources</h4>
                                <p>Extensive collection of past papers, study guides, and learning materials for
                                    academic excellence.</p>
                            </div>
                        </div>
                        <div class="feature-block" data-aos="fade-up" data-aos-delay="400">
                            <div class="feature-icon"><img src="gallery/edu 1.jpg" alt="Activities & Events"></div>
                            <div class="feature-content">
                                <h4>Activities & Events</h4>
                                <p>Educational activities, webinars, and events that enhance learning and engagement.</p>
                            </div>
                        </div>
                        <div class="feature-block" data-aos="fade-up" data-aos-delay="500">
                            <div class="feature-icon"><img src="gallery/edu 1.jpg" alt="Agent Network"></div>
                            <div class="feature-content">
                                <h4>Agent Network</h4>
                                <p>Partnership opportunities with education agents who help connect students to
                                    opportunities.</p>
                            </div>
                        </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Leadership Section -->
            <section class="about-section alt-bg">
                <div class="container-fluid">
                    <div class="section-intro">
                        <h2>Our Leadership Team</h2>
                        <p>Meet the visionary professionals driving EduBridge's mission to transform education across Africa.</p>
                    </div>

                    <div class="leadership-grid">
                        <div class="team-card" data-aos="fade-up" data-aos-delay="0">
                            <div class="team-card-image-wrapper">
                                <img src="gallery/umar.jpeg" alt="umar - CEO" class="team-card-image">
                                <div class="team-image-overlay"></div>
                                <div class="team-role-badge">CEO</div>
                                <div class="team-accent-line"></div>
                            </div>
                            <div class="team-card-content">
                                <h4>Hafidh buliggwanga Umar Ssemakula</h4>
                                <p class="role"> Director Uganda Education Bridge</p>
                                <div class="team-card-social">
                                    <a href="#" title="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                                </div>
                            </div>
                        </div>

                        <div class="team-card" data-aos="fade-up" data-aos-delay="100">
                            <div class="team-card-image-wrapper">
                                <img src="gallery/alhad.jpeg" alt="Sarah Mwangi - COO" class="team-card-image">
                                <div class="team-image-overlay"></div>
                                <div class="team-role-badge">COO</div>
                                <div class="team-accent-line"></div>
                            </div>
                            <div class="team-card-content">
                                <h4>Mohamad Alhaad.</h4>
                                <p class="role">Chief Operating Officer</p>
                                <div class="team-card-social">
                                    <a href="#" title="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                                </div>
                            </div>
                        </div>

                        <div class="team-card" data-aos="fade-up" data-aos-delay="200">
                            <div class="team-card-image-wrapper">
                                <img src="gallery/tr.jpeg" alt="David Kipchoge - CTO" class="team-card-image">
                                <div class="team-image-overlay"></div>
                                <div class="team-role-badge">CTO</div>
                                <div class="team-accent-line"></div>
                            </div>
                            <div class="team-card-content">
                                <h4>Mohamad Alhaad.</h4>
                                <p class="role">Director Sultan Islamic Primary school Zirobwe</p>
                                <div class="team-card-social">
                                    <a href="#" title="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                                </div>
                            </div>
                        </div>

                        <div class="team-card" data-aos="fade-up" data-aos-delay="300">
                            <div class="team-card-image-wrapper">
                                <img src="gallery/mg.jpeg" alt="Margaret Otieno - CMO" class="team-card-image">
                                <div class="team-image-overlay"></div>
                                <div class="team-role-badge">CMO</div>
                                <div class="team-accent-line"></div>
                            </div>
                            <div class="team-card-content">
                                <h4>Ssebugenyi Muhamed</h4>
                                <p class="role">Chief Marketing Officer</p>
                                <div class="team-card-social">
                                    <a href="#" title="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                                </div>
                            </div>
                        </div>
                </div>
            </div>
            </section>

            <!-- Partners -->
        <div class="full-width-section">
            <div class="partners-section">
                <div class="section-header">
                    <h2><i class="fas fa-handshake me-2"></i>Our Partners</h2>
                </div>

                <!-- Continuous marquee only -->
                <div class="marquee-container">
                    <div class="marquee">
                        <div class="marquee-content">
                            <div class="marquee-item">
                                <img src="gallery/logo2.png" alt="logo2" class="sponsor-logo">
                            </div>
                            <div class="marquee-item">
                                <img src="gallery/logo.jpeg" alt="logo" class="sponsor-logo">
                            </div>
                            <!-- Duplicated for seamless loop -->
                            <div class="marquee-item">
                                <img src="gallery/logo2.png" alt="logo2" class="sponsor-logo">
                            </div>
                            <div class="marquee-item">
                                <img src="gallery/logo.jpeg" alt="logo" class="sponsor-logo">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

            <!-- CTA Section -->
            <div
                style="background: linear-gradient(135deg, var(--gold), gold); border-radius: 30px; padding: 40px; margin: 50px 0; text-align: center; color: dark blue;">
                <h3 style="font-size: 2rem; font-weight: 800; margin-bottom: 20px; color: white;">Ready to Transform Education?</h3>
                <p style="font-size: 1.2rem; margin-bottom: 30px; color: white;">Join thousands of students, parents, and educators already using EduBridge to access quality
                        education and opportunities.</p>
                <div class="cta-buttons">
                        <a href="schools.php" class="btn btn-light-about">Explore Schools</a>
                        <a href="contact.php" class="btn btn-outline-light">Get in Touch</a>
                    </div>
            </div>

    <!-- Footer (exactly as provided) -->
    <?php include __DIR__ . '/partials/footer.php'; ?>
    <?php if (false) { ?>
    <?php } ?>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        <script>
            // Add scroll effect to navbar
            window.addEventListener('scroll', function () {
                const navbar = document.getElementById('mainNav');
                if (window.scrollY > 50) {
                    navbar.classList.add('scrolled');
                } else {
                    navbar.classList.remove('scrolled');
                }
            });
        </script>

        <!-- AOS (Animate On Scroll) Library -->
        <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
        <script>
            AOS.init({
                duration: 800,
                once: true,
                easing: 'ease-out-cubic'
            });
        </script>

        <!-- Value Items Interactive Script -->
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const valueItems = document.querySelectorAll('.value-item');
                
                // Add data-aos attributes for animation on scroll
                valueItems.forEach((item, index) => {
                    item.setAttribute('data-aos', 'fade-up');
                    item.setAttribute('data-aos-delay', index * 100);
                });
                
                // Icon pulse animation on hover
                valueItems.forEach(item => {
                    const icon = item.querySelector('.value-icon');
                    
                    item.addEventListener('mouseenter', function() {
                        if (icon) {
                            icon.style.animation = 'iconPulse 0.6s ease-out';
                        }
                    });
                    
                    item.addEventListener('mouseleave', function() {
                        if (icon) {
                            icon.style.animation = 'none';
                        }
                    });
                    
                    // Add click event for additional interactivity
                    item.addEventListener('click', function() {
                        const title = this.querySelector('h4').textContent;
                        console.log('Value item clicked: ' + title);
                        this.style.animation = 'iconBounce 0.6s ease-out';
                        setTimeout(() => {
                            this.style.animation = 'none';
                        }, 600);
                    });
                });
            });
        </script>

        <!-- Animation Keyframes -->
        <style>
            @keyframes iconPulse {
                0% {
                    box-shadow: 0 8px 24px rgba(243, 156, 18, 0.25);
                }
                50% {
                    box-shadow: 0 12px 40px rgba(243, 156, 18, 0.4);
                }
                100% {
                    box-shadow: 0 12px 36px rgba(243, 156, 18, 0.35);
                }
            }

            @keyframes iconBounce {
                0%, 100% {
                    transform: scale(1.15) rotate(8deg);
                }
                50% {
                    transform: scale(1.25) rotate(16deg);
                }
            }

            /* Professional Leadership Team Image Styling */
            .leadership-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
                gap: 1.25rem;
                margin-top: 1.5rem;
            }

            .team-card-image-wrapper {
                position: relative;
                width: 100%;
                height: 220px;
                overflow: hidden;
                background: linear-gradient(135deg, rgba(30, 91, 168, 0.08), rgba(243, 156, 18, 0.04));
            }

            .team-card-image {
                width: 100%;
                height: 100%;
                object-fit: cover;
                display: block;
                transition: 
                    transform 0.7s cubic-bezier(0.24, 0.46, 0.45, 0.94),
                    filter 0.7s ease;
            }

            .team-card:hover .team-card-image {
                transform: scale(1.06);
                filter: brightness(0.98) contrast(1.05);
            }

            .team-image-overlay {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: 
                    linear-gradient(135deg, 
                        rgba(17, 42, 102, 0) 0%, 
                        rgba(17, 42, 102, 0.15) 50%,
                        rgba(17, 42, 102, 0.25) 100%);
                opacity: 0;
                transition: opacity 0.5s cubic-bezier(0.24, 0.46, 0.45, 0.94);
                pointer-events: none;
            }

            .team-card:hover .team-image-overlay {
                opacity: 1;
            }

            .team-role-badge {
                position: absolute;
                top: 16px;
                right: 16px;
                background: linear-gradient(135deg, var(--orange, #f39c12), #e08e0b);
                color: white;
                padding: 10px 18px;
                border-radius: 12px;
                font-weight: 800;
                font-size: 0.75rem;
                text-transform: uppercase;
                letter-spacing: 1.2px;
                box-shadow: 
                    0 4px 12px rgba(243, 156, 18, 0.25),
                    0 8px 24px rgba(243, 156, 18, 0.15);
                transition: all 0.5s cubic-bezier(0.24, 0.46, 0.45, 0.94);
                z-index: 20;
                backdrop-filter: blur(10px);
            }

            .team-card:hover .team-role-badge {
                transform: translateY(-8px) scale(1.05);
                box-shadow: 
                    0 8px 20px rgba(243, 156, 18, 0.35),
                    0 16px 40px rgba(243, 156, 18, 0.2);
            }

            .team-accent-line {
                position: absolute;
                bottom: 0;
                left: 0;
                width: 0;
                height: 3px;
                background: linear-gradient(90deg, var(--orange, #f39c12), #e08e0b, transparent);
                transition: width 0.6s cubic-bezier(0.24, 0.46, 0.45, 0.94);
            }

            .team-card:hover .team-accent-line {
                width: 100%;
            }

            /* Enhance team card styling */
            .team-card {
                background: white;
                border-radius: 18px;
                padding: 0;
                overflow: hidden;
                box-shadow: 
                    0 2px 8px rgba(17, 42, 102, 0.04),
                    0 8px 24px rgba(17, 42, 102, 0.08),
                    0 16px 48px rgba(17, 42, 102, 0.09);
                transition: all 0.5s cubic-bezier(0.24, 0.46, 0.45, 0.94);
                border: 1px solid rgba(243, 156, 18, 0.08);
                position: relative;
            }

            .team-card::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                height: 4px;
                background: linear-gradient(90deg, var(--orange, #f39c12), #e08e0b);
                opacity: 0;
                transition: opacity 0.5s ease;
                z-index: 10;
            }

            .team-card:hover {
                box-shadow: 
                    0 6px 20px rgba(17, 42, 102, 0.08),
                    0 20px 60px rgba(17, 42, 102, 0.15),
                    0 40px 100px rgba(243, 156, 18, 0.08);
                transform: translateY(-8px);
                border-color: rgba(243, 156, 18, 0.25);
            }

            .team-card:hover::before {
                opacity: 1;
            }

            .team-card-content {
                padding: 18px;
                background: white;
            }

            .team-card h4 {
                color: var(--deep-blue, #112a66);
                font-weight: 800;
                font-size: 1.05rem;
                margin: 0 0 6px 0;
                transition: all 0.4s ease;
                letter-spacing: -0.5px;
                line-height: 1.3;
            }

            .team-card:hover h4 {
                color: var(--orange, #f39c12);
            }

            .team-card .role {
                color: var(--orange, #f39c12);
                font-weight: 700;
                font-size: 0.75rem;
                margin: 0 0 10px 0;
                text-transform: uppercase;
                letter-spacing: 1px;
                transition: color 0.4s ease;
            }

            .team-card:hover .team-card .role {
                color: var(--deep-blue, #112a66);
            }

            .team-card-content p:last-of-type {
                color: #5a6f8f;
                line-height: 1.7;
                margin: 0 0 14px 0;
                font-size: 0.86rem;
                transition: color 0.4s ease;
            }

            .team-card:hover .team-card-content p:last-of-type {
                color: #51668f;
            }

            .team-card-social {
                display: flex;
                gap: 10px;
                margin-top: 14px;
                padding-top: 12px;
                border-top: 1px solid rgba(243, 156, 18, 0.1);
            }

            .team-card-social a {
                width: 34px;
                height: 34px;
                border-radius: 50%;
                background: linear-gradient(135deg, 
                    rgba(243, 156, 18, 0.08), 
                    rgba(30, 91, 168, 0.08));
                color: var(--deep-blue, #112a66);
                display: flex;
                align-items: center;
                justify-content: center;
                transition: all 0.4s cubic-bezier(0.24, 0.46, 0.45, 0.94);
                border: 1.5px solid rgba(243, 156, 18, 0.15);
                text-decoration: none;
                font-size: 0.78rem;
                position: relative;
                overflow: hidden;
            }

            .team-card-social a::before {
                content: '';
                position: absolute;
                top: 50%;
                left: 50%;
                width: 0;
                height: 0;
                border-radius: 50%;
                background: var(--orange, #f39c12);
                transform: translate(-50%, -50%);
                transition: width 0.5s ease, height 0.5s ease;
                z-index: -1;
            }

            .team-card-social a:hover::before {
                width: 100%;
                height: 100%;
            }

            .team-card-social a:hover {
                color: white;
                border-color: var(--orange, #f39c12);
                transform: translateY(-6px);
                box-shadow: 
                    0 8px 24px rgba(243, 156, 18, 0.3),
                    0 12px 36px rgba(243, 156, 18, 0.15);
            }

            /* Responsive adjustments */
            @media (max-width: 768px) {
                .team-card-image-wrapper {
                    height: 200px;
                }

                .team-card-content {
                    padding: 16px;
                }

                .team-card h4 {
                    font-size: 1rem;
                }

                .team-role-badge {
                    font-size: 0.7rem;
                    padding: 8px 14px;
                }
            }

            @media (max-width: 576px) {
                .team-card-image-wrapper {
                    height: 180px;
                    border-radius: 16px;
                }

                .team-card {
                    border-radius: 16px;
                }

                .team-card-content {
                    padding: 16px;
                }

                .team-card h4 {
                    font-size: 1rem;
                    margin-bottom: 4px;
                }

                .team-card-content p:last-of-type {
                    font-size: 0.85rem;
                    margin-bottom: 12px;
                }

                .team-card-social {
                    gap: 8px;
                }

                .team-card-social a {
                    width: 32px;
                    height: 32px;
                    font-size: 0.8rem;
                }
            }
        </style>

        <script src="script.js"></script>
        <script src='https://cdn.jotfor.ms/agent/embedjs/019cc2d1b9e77d99aa80384ffe64c9487eff/embed.js'></script>
    </body>

</html>
