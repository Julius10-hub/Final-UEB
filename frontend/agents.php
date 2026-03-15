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
    <section class="hero" style="background: linear-gradient(135deg, rgba(17, 42, 102, 0.7) 0%, rgba(30, 91, 168, 0.7) 100%), url('gallery/agent2.jpg') center/cover no-repeat;">
        <div class="hero-particles" id="particles"></div>
        <div class="hero-container">
            <div class="hero-content">
                <h1>
                Agents 
                </h1>
                <p class="hero-description">
                        Join our network of education agents and earn commissions by referring students to partner schools.
                </p>
                  <div class="hero-buttons">
                        <a href="#register" class="btn btn-primary">
                            Register as Agent <i class="fas fa-arrow-right"></i>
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
                        <h3>Tahfidh/Islami</h3>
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

        <div class="container-fluid" style="margin-top: 40px;">
            <!-- Agent Registration Section -->
            <div class="registration-section">
     
    <div style="max-width: 880px; width: 100%; background: #113b64; border-radius: 28px; box-shadow: 0 25px 45px -12px #ffffff; overflow: hidden; margin: 0 auto;">
        <div style="background: linear-gradient(145deg, #0a2f49, #0d2a47); color: white; padding: 2rem 2.5rem;">
            <h1 style="font-weight: 600; font-size: 2rem; margin-bottom: 0.25rem;">📋 Agent Application Form</h1>
            <p style="opacity: 0.8; color: white;">Please fill in your details accurately</p>
        </div>
        <div class="gform-embed" style="padding: 2rem;">
            <iframe src="https://docs.google.com/forms/d/e/1FAIpQLSdh3a1zoYP26Ed1NkzC_WgcSMBLPp2-Bl2TvTdQ0L8Fg6CMqg/viewform?usp=header" 
                    width="100%" 
                    height="1800" 
                    frameborder="0" 
                    marginheight="0" 
                    marginwidth="0"
                    style="border-radius: 12px;">
                Loading…
            </iframe>
            <div class="gform-actions">
                <a class="gform-open-link" href="https://docs.google.com/forms/d/e/1FAIpQLSdh3a1zoYP26Ed1NkzC_WgcSMBLPp2-Bl2TvTdQ0L8Fg6CMqg/viewform?usp=header" target="_blank" rel="noreferrer">
                    Open form in a new tab
                </a>
            </div>
        </div>
    </div>
                

                    <!-- Promo Code Generator -->
                    <div class="promo-generator">
                        <h4 style="color: var(--orange); margin-bottom: 20px;"><i class="fas fa-gift me-2"></i>Your
                            Promo Code</h4>
                        <div class="promo-code-display" onclick="copyPromoCode()">
                            <i class="fas fa-copy"></i>
                            <span id="promoCode">AGENT<span id="randomCode">JOHN25</span></span>
                        </div>
                        <p class="text-center mt-3" style="color: white;"><small>Click to copy • Share this code with students you
                                refer</small></p>
                    </div>

                    <div class="form-check mb-3">
                        <input type="checkbox" class="form-check-input" id="terms" required>
                        <label class="form-check-label" for="terms">
                            I agree to the <a href="terms-and-conditions.php" style="color: var(--orange);">Terms and Conditions</a> and
                            confirm that all information provided is accurate.
                        </label>
                    </div>
            </div>

            <!-- FAQ Section -->
            <div class="faq-section">
                <h3><i class="fas fa-question-circle me-2"></i>Frequently Asked Questions</h3>
                <div class="faq-item">
                    <div class="faq-question" data-bs-toggle="collapse" data-bs-target="#faq1">
                        <i class="fas fa-chevron-down"></i>
                        <span>How do I become an agent?</span>
                    </div>
                    <div class="collapse show" id="faq1">
                        <div class="faq-answer">
                            Fill out the registration form above with your details. Once submitted, our team will review
                            your application within 2-3 business days. Approved agents receive a confirmation email with
                            login credentials.
                        </div>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question collapsed" data-bs-toggle="collapse" data-bs-target="#faq2">
                        <i class="fas fa-chevron-down"></i>
                        <span>How are commissions calculated?</span>
                    </div>
                    <div class="collapse" id="faq2">
                        <div class="faq-answer">
                            Commissions are based on a tier system: 5% for 0-10 referrals, 7% for 11-25 referrals, 10%
                            for 26-50 referrals, and 12% for 51+ referrals. Commission is calculated based on tuition
                            fees paid by referred students.
                        </div>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question collapsed" data-bs-toggle="collapse" data-bs-target="#faq3">
                        <i class="fas fa-chevron-down"></i>
                        <span>When do I get paid?</span>
                    </div>
                    <div class="collapse" id="faq3">
                        <div class="faq-answer">
                            Commissions are paid monthly on the 15th. Payments are made via MTN Mobile Money or bank
                            transfer. You need a minimum of UGX 80,000 to receive payment.
                        </div>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question collapsed" data-bs-toggle="collapse" data-bs-target="#faq4">
                        <i class="fas fa-chevron-down"></i>
                        <span>Can I track my referrals?</span>
                    </div>
                    <div class="collapse" id="faq4">
                        <div class="faq-answer">
                            Yes! Once registered, you'll have access to a personalized dashboard where you can track all
                            referrals, commissions, and performance metrics in real-time.
                        </div>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question collapsed" data-bs-toggle="collapse" data-bs-target="#faq5">
                        <i class="fas fa-chevron-down"></i>
                        <span>What schools can I refer students to?</span>
                    </div>
                    <div class="collapse" id="faq5">
                        <div class="faq-answer">
                            Our network includes over 85 partner schools across all levels - from Kindergarten to
                            University, including technical institutes and Tahfidh schools. You can refer students to
                            any of our verified partner institutions.
                        </div>
                    </div>
                </div>
            </div>

            <!-- Call to Action -->
            <div
                style="background: linear-gradient(135deg, var(--orange), #e08e0b); border-radius: 30px; padding: 40px; margin: 50px 0; text-align: center; color: var(--deep-blue);">
                <h3 style="font-size: 2rem; font-weight: 800; margin-bottom: 20px;">Ready to Start Earning?</h3>
                <p style="font-size: 1.2rem; margin-bottom: 30px;">Join our network of successful agents and earn
                    commissions while helping students find the perfect school.</p>
                <a href="#agentRegistrationForm" onclick="scrollToForm()"
                    style="background: var(--deep-blue); color: white; padding: 15px 40px; border-radius: 50px; text-decoration: none; font-weight: 600; display: inline-block;">
                    <i class="fas fa-user-plus me-2"></i>Register Now
                </a>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <?php include __DIR__ . '/partials/footer.php'; ?>
    <?php if (false) { ?>
    <?php } ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
</body>

</html>


