<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
    
<link rel="stylesheet" href="assets/css/contact.css">
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="assets/js/contact.js" defer></script>
</head>
<body>
    <header class="contact-header">
    <h1>Contact Us</h1>
    <p>If you have any questions or need assistance, please feel free to contact us using the form below.</p>
    </header>
    
<main>
    <div class="contact-layout">
        <section class="contact-section">
            <form id="contactForm" action="" method="POST">
                <div class="form-group">
                    <label for="name">NAME</label>
                    <div class="field-wrapper">
                        <input type="text" id="name" name="name"
                               placeholder="Your name" required>
                        <small class="error-message" id="nameError"></small>
                    </div>
                </div>
                <div class="form-group">
                    <label for="email">EMAIL</label>
                    <div class="field-wrapper">
                        <input type="email" id="email" name="email"
                               placeholder="you@example.com" required>
                        <small class="error-message" id="emailError"></small>
                    </div>
                </div>

                <div class="form-group">
                    <label for="subject">SUBJECT</label>
                    <div class="field-wrapper">
                        <input type="text" id="subject" name="subject"
                               placeholder="Message subject" required>
                        <small class="error-message" id="subjectError"></small>
                    </div>
                </div>

                <div class="form-group">
                    <label for="message">MESSAGE</label>
                    <div class="field-wrapper">
                        <textarea id="message" name="message"
                                  rows="5"
                                  placeholder="Write your message here..."
                                  required></textarea>
                        <small class="error-message" id="messageError"></small>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" id="sendBtn">
                        Send Message
                    </button>
                </div>

            </form>

            <div id="formStatus" role="status" aria-live="polite"></div>

        </section>
        <section class="social-section">

            <span class="team-label">AI SECURITY</span>

            <h2>Conference Team</h2>

            <div class="contact-details">
                <p>info@aisecurity-conf.example</p>
                <p>Constantine, Algeria</p>
            </div>

            <div class="social-container">
                <h3>Follow us</h3>
                <div class="social-links">
                    <a href="https://www.linkedin.com/company/YOUR_PAGE"
                       target="_blank"
                       rel="noopener noreferrer">
                        LinkedIn
                    </a>

                    <a href="https://www.instagram.com/YOUR_PAGE"
                       target="_blank"
                       rel="noopener noreferrer">
                        Instagram
                    </a>

                    <a href="https://x.com/YOUR_PAGE"
                       target="_blank"
                       rel="noopener noreferrer">
                        X
                    </a>

                </div>

            </div>

        </section>

    </div>
</main>


<div id="successModal" class="modal-overlay">
    <div class="modal-content">
        <div class="success-icon">
            <span>&#10003;</span>
        </div>
        <h2>Message Sent!</h2>
        <h3>Thank You for Contacting Us</h3>
        <p>
            Your message has been successfully received.
            Our team will get back to you as soon as possible.
        </p>
        <button type="button" id="closeModal">
            Close
        </button>
    </div>
</div>
<footer class="contact-footer">
    <p>&copy; 2026 AI Security Conference. All Rights Reserved.</p>
</footer>

</body>
</html>