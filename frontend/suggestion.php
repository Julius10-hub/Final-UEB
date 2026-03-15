<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edu Bridge - Contact</title>
    <meta name="description" content="Contact EduBridge — questions about schools, bursaries, or support">
    <!-- Google Fonts & UI libraries to match the main site -->
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700;800&family=Roboto:wght@300;400;500;700&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="styles/style.css">
    <link rel="stylesheet" href="styles/main.css">
    <link rel="stylesheet" href="styles/navbar.css">
</head>
<body>

<?php include __DIR__ . '/partials/navbar.php'; ?>
    <iframe
      id="JotFormIFrame-260707144041043"
      title="Edu Bridge - Feedback & Suggestions"
      onload="window.parent.scrollTo(0,0)"
      allowtransparency="true"
      allow="geolocation; microphone; camera; fullscreen; payment"
      src="https://form.jotform.com/260707144041043"
      frameborder="0"
      style="min-width:100%;max-width:100%;height:539px;border:none;"
      scrolling="no"
    >
    </iframe>
    <script src='https://cdn.jotfor.ms/s/umd/latest/for-form-embed-handler.js'></script>
    <script>window.jotformEmbedHandler("iframe[id='JotFormIFrame-260707144041043']", "https://form.jotform.com/")</script>
        <!-- Footer -->
    <?php include __DIR__ . '/partials/footer.php'; ?>
    <?php if (false) { ?>
    <?php } ?>

    <script src="js/api.js"></script>
    <script src="js/navbar.js"></script>
    <script>
        // Character counter for feedback message
        const messageInput = document.getElementById('message');
        const charCount = document.getElementById('charCount');
        
        messageInput.addEventListener('input', (e) => {
            charCount.textContent = e.target.value.length;
            const count = e.target.value.length;
            
            if (count > 1700) {
                charCount.parentElement.classList.add('warning');
            } else {
                charCount.parentElement.classList.remove('warning');
            }
        });

        // Add emoji to message
        function addEmoji(emoji) {
            const textarea = document.getElementById('message');
            const start = textarea.selectionStart;
            const end = textarea.selectionEnd;
            const text = textarea.value;
            
            textarea.value = text.substring(0, start) + ' ' + emoji + ' ' + text.substring(end);
            textarea.selectionStart = textarea.selectionEnd = start + emoji.length + 2;
            
            // Update character count
            charCount.textContent = textarea.value.length;
            textarea.focus();
            
            // Trigger input event for validation
            textarea.dispatchEvent(new Event('input', { bubbles: true }));
        }

        // Form submission now sends the feedback via WhatsApp
        document.getElementById('suggestionForm').addEventListener('submit', (e) => {
            e.preventDefault();
            
            const name = document.getElementById('name').value.trim();
            const email = document.getElementById('email').value.trim();
            const message = document.getElementById('message').value.trim();
            const type = document.getElementById('type').value || 'General';
            const errorContainer = document.getElementById('errorContainer');
            
            errorContainer.innerHTML = '';
            errorContainer.style.display = 'none';

            // Basic validation
            if (!name || name.length < 2) {
                errorContainer.innerHTML = '<div class="form-error"><i class="fas fa-exclamation-circle"></i> Please enter a valid name</div>';
                errorContainer.style.display = 'block';
                return;
            }

            if (!email || !email.includes('@')) {
                errorContainer.innerHTML = '<div class="form-error"><i class="fas fa-exclamation-circle"></i> Please enter a valid email address</div>';
                errorContainer.style.display = 'block';
                return;
            }

            if (!message || message.length < 10) {
                errorContainer.innerHTML = '<div class="form-error"><i class="fas fa-exclamation-circle"></i> Please provide feedback (minimum 10 characters)</div>';
                errorContainer.style.display = 'block';
                return;
            }

            // Build WhatsApp link
            const waNumber = '256700420516';
            const text = `Name: ${name}\nEmail: ${email}\nType: ${type}\nFeedback: ${message}`;
            const waLink = `https://wa.me/${waNumber}?text=${encodeURIComponent(text)}`;

            // Open WhatsApp chat in new tab/window
            window.open(waLink, '_blank');

            // reset the form and counter
            e.target.reset();
            document.getElementById('charCount').textContent = '0';
        });

        // Clear button reset handler
        document.getElementById('suggestionForm').addEventListener('reset', () => {
            charCount.textContent = '0';
            document.getElementById('successContainer').innerHTML = '';
            document.getElementById('errorContainer').innerHTML = '';
        });

        // Real-time validation feedback
        const inputs = document.querySelectorAll('.form-input');
        inputs.forEach(input => {
            input.addEventListener('blur', function() {
                if (this.value && !this.checkValidity()) {
                    this.classList.add('error');
                } else {
                    this.classList.remove('error');
                }
            });

            input.addEventListener('input', function() {
                if (this.value && this.checkValidity()) {
                    this.classList.remove('error');
                }
            });
        });

        // Smooth scroll on page load
        window.addEventListener('load', () => {
            const form = document.getElementById('suggestionForm');
            if (form) {
                form.scrollIntoView({ behavior: 'smooth' });
            }
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
