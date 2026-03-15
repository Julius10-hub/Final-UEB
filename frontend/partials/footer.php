<?php
// Shared site footer (kept in one place so all pages stay consistent).
?>

<footer>
    <div class="footer-waves">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320" preserveAspectRatio="none"
            style="width: 100%; height: 50px;">
            <path fill="#f39c12" fill-opacity="0.1"
                d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,154.7C960,171,1056,181,1152,170.7C1248,160,1344,128,1392,112L1440,96L1440,0L1392,0C1344,0,1248,0,1152,0C1056,0,960,0,864,0C768,0,672,0,576,0C480,0,384,0,288,0C192,0,96,0,48,0L0,0Z">
            </path>
        </svg>
    </div>

    <div class="footer-content">
        <div class="footer-section">
            <h3>eduBridge</h3>
            <p>Your trusted partner in education since 2020. We connect students with Uganda's finest educational
                institutions and resources.</p>
            <div class="social-links">
                <a href="https://www.facebook.com/profile.php?id=61576191012566#" aria-label="Facebook"><i
                        class="fab fa-facebook-f"></i></a>
                <a href="https://youtube.com/@ugandaeducationbridge" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
            </div>
        </div>

        <div class="footer-section">
            <h3>Quick Links</h3>
            <ul class="footer-links">
                <li><a href="index.php"><i class="fas fa-chevron-right"></i> Home</a></li>
                <li><a href="about.php"><i class="fas fa-chevron-right"></i> About Us</a></li>
                <li><a href="schools.php"><i class="fas fa-chevron-right"></i> Our Schools</a></li>
                <li><a href="activities.php"><i class="fas fa-chevron-right"></i> Activities</a></li>
            </ul>
        </div>

        <div class="footer-section">
            <h3>Contact Info</h3>
            <p><i class="fas fa-map-marker-alt"></i> Kampala, Uganda</p>
            <p><i class="fas fa-phone"></i> +256 755 381419</p>
            <p><i class="fas fa-envelope"></i>ugandaeducationbridge@gmail.com</p>
            <p><i class="fas fa-clock"></i> Mon-Fri: 8am - 6pm</p>
        </div>

        <div class="footer-section">
            <h3>Newsletter</h3>
            <p>Subscribe for updates on schools and opportunities</p>
            <form class="newsletter-form" onsubmit="event.preventDefault(); alert('Thank you for subscribing!');">
                <input type="email" placeholder="Your email" required>
                <button type="submit"><i class="fas fa-paper-plane"></i></button>
            </form>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="footer-bottom-content">
            <div class="footer-credit">
                Developed by <a href="https://ritebyte.vercel.app/" target="_blank" rel="noopener noreferrer">RiteByte</a>.
            </div>
            <div class="footer-bottom-links">
                <a href="privacy-policy.php">Privacy &amp; Security Policy</a>
            </div>
            <div class="footer-bottom-links">
                <a href="terms-and-conditions.php">Terms &amp; Conditions</a>
            </div>
        </div>
        <p>&copy; <?php echo date('Y'); ?> eduBridge. All rights reserved. | Designed with <i class="fas fa-heart"
                style="color: var(--orange);"></i> for education</p>
    </div>
</footer>
