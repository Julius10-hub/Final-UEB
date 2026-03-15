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
    <style>
        /* Hide JotForm logo/branding */
        .jotform-footer,
        .form-footer,
        [data-footer-logo],
        .poweredBy {
            display: none !important;
        }
    </style>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/@emailjs/browser@4/dist/email.min.js">
    </script>
    <script type="text/javascript">
        (function () {
            emailjs.init({
                publicKey: "1Eo0OwXu0pYdT88OH",
            });
        })();
    </script>
    <script src="js/script.js"></script>
</head>
<body>

<?php include __DIR__ . '/partials/navbar.php'; ?>


    <!-- Hero Section -->
    <section class="hero"
        style="background: linear-gradient(135deg, rgba(17, 42, 102, 0.7) 0%, rgba(30, 91, 168, 0.7) 100%), url('gallery/ishamic.jpg') center/cover no-repeat;">
        <div class="hero-particles" id="particles"></div>
        <div class="hero-container">
            <div class="hero-content">
                <h1>
                    Bursaries EduBridge                    
                </h1>
                <p class="hero-description">
                    Unlock your educational potential with our comprehensive financial support programs. We're committed
                    to making quality education accessible to all deserving students.
                </p>
                <div class="hero-buttons">
                    <a href="#bursaries" class="btn btn-primary">
                        Apply Now <i class="fas fa-arrow-right"></i>
                    </a>
                    <a href="contact.php" class="btn btn-outline-light">
                        Learn More <i class="fas fa-envelope"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>
    <!-- Main Content -->
          <!-- Quick Access Section -->
        <section class="quick-access">
            <div class="section-header">
                <p class="section-subtitle">Quick Access</p>
                <h2 class="section-title">Find Your <span>Path</span></h2>
                <p>Explore educational opportunities at every level</p>
            </div>
            <div class="quick-grid">
                <div class="quick-card">
                    <h3>Kindergarten</h3>
                    <p>Ages 3-5 • 50+ Schools</p>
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
                    <h3>Tahfidh</h3>
                    <p>Islamic Studies • 20+ Centers</p>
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

    <div class="container">

        <!-- Bursary Types Grid -->
        <div class="bursary-grid">
            <!-- Half Bursary Card -->
            <div class="bursary-card">
                <div class="bursary-header">
                    <i class="fas fa-star"></i>
                    <h3>Partial Bursary</h3>
                </div>
                <div class="bursary-amount">
                    UGX 50,000
                </div>
            </div>

            <!-- Full Bursary Card -->
            <div class="bursary-card">
                <div class="bursary-header">
                    <i class="fas fa-crown"></i>
                    <h3>Agents Bursary</h3>
                </div>
                <div class="bursary-amount">
                    UGX 200,000
                </div>
            </div>

            <!-- Special Needs Bursary -->
            <div class="bursary-card">
                <div class="bursary-header">
                    <i class="fas fa-heart"></i>
                    <h3>Special Needs</h3>
                </div>
                <div class="bursary-amount">
                    UGX 100,000
                </div>
            </div>
        </div>

        <!-- Application Form -->


    <iframe
      id="JotFormIFrame-260622492410045"
      title="Bursary Application Form"
      onload="window.parent.scrollTo(0,0)"
      allowtransparency="true"
      allow="geolocation; microphone; camera; fullscreen; payment"
      src="https://form.jotform.com/260622492410045"
      frameborder="0"
      style="min-width:100%;max-width:100%;height:539px;border:none;"
      scrolling="no"
    >
    </iframe>
    <script src='https://cdn.jotfor.ms/s/umd/latest/for-form-embed-handler.js'></script>
    <script>window.jotformEmbedHandler("iframe[id='JotFormIFrame-260622492410045']", "https://form.jotform.com/")</script>
    
        <!-- Testimonials -->
        <div class="testimonials-section">
            <h3 style="text-align: center; color: var(white); font-weight: 700; margin-bottom: 40px;">
            Success Stories</h3>
        </div>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="testimonial-card">
                        <p>"The full bursary I received through EduPortal changed my life. I'm now in my final year
                            of medicine at Makerere University, with dreams of becoming a surgeon."</p>
                        <div class="testimonial-author">
                            <img src="https://via.placeholder.com/50x50/0a2c4e/ffffff?text=MK" alt="Mary">
                            <div>
                                <h5>Mary Kemunto</h5>
                                <p>Medical Student, UoN</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="testimonial-card">
                        <p>"As a student with a physical disability, the Special Needs bursary provided not just
                            funds but also assistive technology that made learning accessible. Grateful!"</p>
                        <div class="testimonial-author">
                            <img src="https://via.placeholder.com/50x50/0a2c4e/ffffff?text=JO" alt="James">
                            <div>
                                <h5>James Otieno</h5>
                                <p>Engineering Student</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="testimonial-card">
                        <p>"The half bursary helped me complete my secondary education with excellent grades. Now
                            I'm mentoring other students to apply for the same opportunity."</p>
                        <div class="testimonial-author">
                            <img src="https://via.placeholder.com/50x50/0a2c4e/ffffff?text=AW" alt="Aisha">
                            <div>
                                <h5>Aisha Wanjiku</h5>
                                <p>University Scholar</p>
                            </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- FAQ Section -->
        <div class="faq-section">
            <h3><i class="fas fa-question-circle me-2"></i>Frequently Asked Questions</h3>
            <div class="faq-item">
                <div class="faq-question" data-bs-toggle="collapse" data-bs-target="#faq1">
                    <i class="fas fa-chevron-down"></i>
                    <span>Who is eligible to apply for bursaries?</span>
                </div>
                <div class="collapse show" id="faq1">
                    <div class="faq-answer">
                        Ugandan students enrolled in recognized educational institutions from Kindergarten to
                        University level are eligible. Specific requirements vary by bursary type, including
                        academic performance and financial need.
                    </div>
                </div>
            </div>
            <div class="faq-item">
                <div class="faq-question collapsed" data-bs-toggle="collapse" data-bs-target="#faq2">
                    <i class="fas fa-chevron-down"></i>
                    <span>What documents do I need to apply?</span>
                </div>
                <div class="collapse" id="faq2">
                    <div class="faq-answer">
                        You'll need: Birth Certificate or ID, latest academic report cards, recommendation letter
                        from your school, passport-sized photo, and a written statement of need. Additional
                        documents may be requested based on your situation.
                    </div>
                </div>
            </div>
            <div class="faq-item">
                <div class="faq-question collapsed" data-bs-toggle="collapse" data-bs-target="#faq3">
                    <i class="fas fa-chevron-down"></i>
                    <span>How long does the application process take?</span>
                </div>
                <div class="collapse" id="faq3">
                    <div class="faq-answer">
                        Applications are reviewed within 2-3 weeks. Shortlisted candidates may be called for an
                        interview. Final decisions are communicated via email and SMS within 30 days of application
                        deadline.
                    </div>
                </div>
            </div>
            <div class="faq-item">
                <div class="faq-question collapsed" data-bs-toggle="collapse" data-bs-target="#faq4">
                    <i class="fas fa-chevron-down"></i>
                    <span>Can I apply for multiple bursaries?</span>
                </div>
                <div class="collapse" id="faq4">
                    <div class="faq-answer">
                        You may only apply for one bursary per academic year. Choose the one that best matches your
                        needs and qualifications. Multiple applications will be automatically disqualified.
                    </div>
                </div>
            </div>
            <div class="faq-item">
                <div class="faq-question collapsed" data-bs-toggle="collapse" data-bs-target="#faq5">
                    <i class="fas fa-chevron-down"></i>
                    <span>How is the bursary money disbursed?</span>
                </div>
                <div class="collapse" id="faq5">
                    <div class="faq-answer">
                        Funds are disbursed directly to the educational institution on behalf of the student,
                        ensuring they are used for tuition and approved educational expenses. Book allowances are
                        provided as vouchers.
                    </div>
                </div>
            </div>
        </div>

        <!-- Emergency Contact Banner -->
        <div
            style="background: linear-gradient(135deg, var(--orange), #e08e0b); border-radius: 20px; padding: 30px; margin-top: 50px; color: var(--deep-blue);">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h4 style="font-weight: 700;"><i class="fas fa-phone-alt me-2"></i>Need Urgent Assistance?</h4>
                    <p class="mb-0">Our bursary support team is here to help. Contact us for any questions or
                        assistance with your application.</p>
                </div>
                <div class="col-md-4 text-md-end">
                    <a href="tel:+256700123456"
                        style="background: var(--deep-blue); color: white; padding: 15px 30px; border-radius: 50px; text-decoration: none; font-weight: 600; display: inline-block;">
                        <i class="fas fa-headset me-2"></i>Call Support
                    </a>
                </div>
            </div>
        </div>
    </div>
    </main>
    <!-- Footer -->
    <?php include __DIR__ . '/partials/footer.php'; ?>
    <script src='https://cdn.jotfor.ms/agent/embedjs/019cc2d1b9e77d99aa80384ffe64c9487eff/embed.js'></script>
    <?php if (false) { ?>
    <?php } ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        <script>
        // Form submission handler — delegate to sendmail()
        document.getElementById('bursaryForm')?.addEventListener('submit', function (e) {
            e.preventDefault();
            sendmail();
        });

        // Login form handler
        document.getElementById('loginForm')?.addEventListener('submit', function (e) {
            e.preventDefault();
            alert('Login functionality would be implemented here.');
            bootstrap.Modal.getInstance(document.getElementById('adminModal')).hide();
        });

        // Apply now buttons
        function applyNow(type) {
            let message = '';
            switch (type) {
                case 'half':
                    message = 'You are applying for Half Bursary (2,000,000 UGX). Please scroll down to the application form.';
                    break;
                case 'full':
                    message = 'You are applying for Full Bursary (8,000,000 UGX). Please scroll down to the application form.';
                    break;
                case 'special':
                    message = 'You are applying for Special Needs Bursary (6,000,000 UGX). Please scroll down to the application form.';
                    break;
            }
            alert(message);
            document.getElementById('bursary').value = type;
            document.querySelector('.form-container').scrollIntoView({ behavior: 'smooth' });
        }

        // File upload display
        document.getElementById('fileInput')?.addEventListener('change', function (e) {
            const fileCount = this.files.length;
            const uploadArea = document.querySelector('.file-upload p');
            if (fileCount > 0) {
                uploadArea.innerHTML = `<i class="fas fa-check-circle me-2"></i>${fileCount} file(s) selected`;
            } else {
                uploadArea.innerHTML = 'Click to upload or drag and drop';
            }
        });

        // Navbar scroll effect
        window.addEventListener('scroll', function () {
            const nav = document.getElementById('mainNav');
            if (window.scrollY > 100) {
                nav.style.background = 'rgba(10, 44, 78, 0.98)';
                nav.style.backdropFilter = 'blur(10px)';
            } else {
                nav.style.background = 'rgba(10, 44, 78, 0.95)';
            }
        });

        // Active navigation highlight
        const currentLocation = window.location.pathname;
        const navLinks = document.querySelectorAll('.nav-link');
        navLinks.forEach(link => {
            if (link.getAttribute('href') === 'bursaries.php') {
                link.classList.add('active');
            }
        });
    </script>
</body>

</html>
