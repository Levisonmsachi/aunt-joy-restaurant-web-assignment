<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Aunt Joy's Restaurant</title>
    <link rel="stylesheet" href="../../public/assets/css/public-style.css">
    <link rel="stylesheet" href="../../public/assets/css/public-contact.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <!-- Leaflet Map Library -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>
</head>

<body>
    <!-- Header will be loaded dynamically -->
    <div id="header-container"></div>

    <main>
        <!-- Hero Section -->
        <section class="contact-hero">
            <div class="container">
                <div class="hero-layout">
                    <div class="hero-content">
                        <h1 class="hero-title">Get In Touch</h1>
                        <p class="hero-subtitle">We'd love to hear from you. Reach out to us for inquiries, feedback, or special requests.</p>
                        <div class="quick-contacts">
                            <div class="quick-contact-item">
                                <div class="quick-icon">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div>
                                    <p class="quick-label">Call Us</p>
                                    <p class="quick-value">+265 887 071 763</p>
                                </div>
                            </div>
                            <div class="quick-contact-item">
                                <div class="quick-icon">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <div>
                                    <p class="quick-label">Email Us</p>
                                    <p class="quick-value">hello@auntjoys.mw</p>
                                </div>
                            </div>
                            <div class="quick-contact-item">
                                <div class="quick-icon">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div>
                                    <p class="quick-label">Visit Us</p>
                                    <p class="quick-value">Mzuzu, Malawi</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Phone Call Section -->
                    <div class="hero-phone-section">
                        <div class="phone-call-card">
                            <div class="phone-icon-wrapper">
                                <i class="fas fa-phone-alt"></i>
                            </div>
                            <div class="phone-content">
                                <h3 class="phone-title">Call Us Directly</h3>
                                <p class="phone-subtitle">Speak with our team immediately for urgent inquiries or reservations</p>
                                <div class="phone-number">
                                    <a href="tel:+265887071763" class="phone-link">
                                        <i class="fas fa-phone"></i>
                                        +265 887 071 763
                                    </a>
                                </div>
                                <div class="phone-actions">
                                    <a href="tel:+265887071763" class="btn btn-primary btn-call">
                                        <i class="fas fa-phone"></i> Call Now
                                    </a>
                                    <a href="https://wa.me/265887071763" target="_blank" class="btn btn-secondary btn-whatsapp">
                                        <i class="fab fa-whatsapp"></i> WhatsApp
                                    </a>
                                </div>
                                <div class="phone-hours">
                                    <p><i class="far fa-clock"></i> Available: Mon-Sun, 8AM-10PM</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contact Form & Info Section -->
        <section class="contact-section">
            <div class="container">
                <h2 class="contact-section-title">Get In Touch With Us</h2>
                <p class="contact-section-subtitle">We're here to help and answer any questions you might have</p>

                <div class="contact-grid">
                    <!-- Contact Form -->
                    <div class="contact-form-wrapper">
                        <h2 class="form-title">Send us a Message</h2>
                        <p class="form-subtitle">Fill out the form below and we'll get back to you as soon as possible.</p>

                        <form class="contact-form" id="contactForm">
                            <div class="form-group">
                                <label for="fullName" class="form-label">Full Name</label>
                                <input type="text" id="fullName" name="fullName" class="form-input" placeholder="Your full name" required>
                                <span class="form-error" id="fullNameError"></span>
                            </div>

                            <div class="form-group">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" id="email" name="email" class="form-input" placeholder="your@email.com" required>
                                <span class="form-error" id="emailError"></span>
                            </div>

                            <div class="form-group">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input type="tel" id="phone" name="phone" class="form-input" placeholder="+265 9 XXX XXXX">
                                <span class="form-error" id="phoneError"></span>
                            </div>

                            <div class="form-group">
                                <label for="subject" class="form-label">Subject</label>
                                <select id="subject" name="subject" class="form-input" required>
                                    <option value="">Select a subject</option>
                                    <option value="inquiry">General Inquiry</option>
                                    <option value="catering">Catering Request</option>
                                    <option value="partnership">Partnership Opportunity</option>
                                    <option value="feedback">Feedback</option>
                                    <option value="complaint">Complaint</option>
                                    <option value="other">Other</option>
                                </select>
                                <span class="form-error" id="subjectError"></span>
                            </div>

                            <div class="form-group">
                                <label for="message" class="form-label">Message</label>
                                <textarea id="message" name="message" class="form-input form-textarea" placeholder="Your message here..." rows="6" required></textarea>
                                <span class="form-error" id="messageError"></span>
                                <span class="char-count"><span id="charCount">0</span>/500</span>
                            </div>

                            <div class="form-group checkbox">
                                <input type="checkbox" id="consent" name="consent" required>
                                <label for="consent" class="consent-label">I agree to the privacy policy and terms of service</label>
                                <span class="form-error" id="consentError"></span>
                            </div>

                            <button type="submit" class="btn btn-primary btn-large" id="submitBtn">
                                <i class="fas fa-paper-plane"></i> Send Message
                            </button>
                            <p class="form-success-message" id="successMessage" style="display: none;">
                                <i class="fas fa-check-circle"></i> Message sent successfully! We'll get back to you soon.
                            </p>
                        </form>
                    </div>

                    <!-- Contact Information -->
                    <div class="contact-info-wrapper">
                        <h2 class="info-title">Contact Information</h2>

                        <!-- Address -->
                        <div class="info-card">
                            <div class="info-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="info-content">
                                <h3>Address</h3>
                                <p>Mzuzu 2 Luwinga<br>Mzuzu, MW 02</p>
                                <a href="#" class="info-link">
                                    <i class="fas fa-directions"></i> Get Directions
                                </a>
                            </div>
                        </div>

                        <!-- Phone -->
                        <div class="info-card">
                            <div class="info-icon">
                                <i class="fas fa-phone-alt"></i>
                            </div>
                            <div class="info-content">
                                <h3>Phone</h3>
                                <p><a href="tel:+265123456789"><i class="fas fa-phone"></i> +265 887 071 763</a></p>
                                <p><a href="tel:+265987654321"><i class="fas fa-mobile-alt"></i> +265 996 758 863</a></p>
                                <p class="info-hours"><i class="far fa-clock"></i> Mon - Sun: 8:00 AM - 10:00 PM</p>
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="info-card">
                            <div class="info-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="info-content">
                                <h3>Email</h3>
                                <p><a href="mailto:hello@auntjoys.mw"><i class="far fa-envelope"></i> hello@auntjoys.mw</a></p>
                                <p><a href="mailto:orders@auntjoys.mw"><i class="fas fa-shopping-cart"></i> orders@auntjoys.mw</a></p>
                                <p class="info-response"><i class="fas fa-bolt"></i> Response time: 2-4 hours</p>
                            </div>
                        </div>

                        <!-- Hours -->
                        <div class="info-card">
                            <div class="info-icon">
                                <i class="far fa-clock"></i>
                            </div>
                            <div class="info-content">
                                <h3>Business Hours</h3>
                                <ul class="hours-list">
                                    <li><span>Monday - Friday:</span> <span>8:00 AM - 10:00 PM</span></li>
                                    <li><span>Saturday:</span> <span>10:00 AM - 11:00 PM</span></li>
                                    <li><span>Sunday:</span> <span>10:00 AM - 9:00 PM</span></li>
                                </ul>
                            </div>
                        </div>

                        <!-- Social Media -->
                        <div class="info-card">
                            <div class="info-icon">
                                <i class="fas fa-share-alt"></i>
                            </div>
                            <div class="info-content">
                                <h3>Follow Us</h3>
                                <div class="social-links">
                                    <a href="https://facebook.com/auntjoys" target="_blank" class="social-link facebook" aria-label="Facebook">
                                        <i class="fab fa-facebook-f"></i>
                                    </a>
                                    <a href="https://instagram.com/auntjoys" target="_blank" class="social-link instagram" aria-label="Instagram">
                                        <i class="fab fa-instagram"></i>
                                    </a>
                                    <a href="https://youtube.com/auntjoys" target="_blank" class="social-link youtube" aria-label="YouTube">
                                        <i class="fab fa-youtube"></i>
                                    </a>
                                    <a href="https://wa.me/265887071763" target="_blank" class="social-link whatsapp" aria-label="WhatsApp">
                                        <i class="fab fa-whatsapp"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Map Section -->
        <section class="map-section">
            <div class="container">
                <div class="map-header">
                    <h2 class="contact-section-title">Find Us Here</h2>
                    <p class="contact-section-subtitle">Visit our restaurant in the heart of Mzuzu</p>
                </div>
                <div class="map-container" id="mapContainer">
                    <div id="map"></div>
                    <div class="map-overlay">
                        <div class="map-info-card">
                            <div class="map-info-icon">
                                <i class="fas fa-utensils"></i>
                            </div>
                            <div class="map-info-content">
                                <h3>Aunt Joy's Kitchen</h3>
                                <p><i class="fas fa-map-marker-alt"></i> Mzuzu 2 Luwinga, Mzuzu</p>
                                <p><i class="fas fa-phone"></i> +265 1 234 567</p>
                                <p><i class="far fa-clock"></i> Open until 10:00 PM</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- FAQ Section -->
        <section class="faq-section">
            <div class="container">
                <h2 class="contact-section-title">Frequently Asked Questions</h2>
                <p class="contact-section-subtitle">Quick answers to common questions about our services</p>

                <div class="faq-grid">
                    <div class="faq-item">
                        <button class="faq-trigger" data-faq="1">
                            <span class="faq-question">
                                <i class="fas fa-shopping-cart"></i> How can I place an order?
                            </span>
                            <span class="faq-icon">
                                <i class="fas fa-plus"></i>
                            </span>
                        </button>
                        <div class="faq-content" id="faq1">
                            <p>You can place an order through our website by browsing the menu, adding items to your cart, and checking out. We also accept orders over the phone at +265 1 234 567.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <button class="faq-trigger" data-faq="2">
                            <span class="faq-question">
                                <i class="fas fa-truck"></i> What are your delivery times?
                            </span>
                            <span class="faq-icon">
                                <i class="fas fa-plus"></i>
                            </span>
                        </button>
                        <div class="faq-content" id="faq2">
                            <p>We guarantee delivery within 45 minutes during business hours. Orders placed during peak times may take up to 60 minutes. You'll receive real-time updates on your order status.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <button class="faq-trigger" data-faq="3">
                            <span class="faq-question">
                                <i class="fas fa-utensils"></i> Do you offer catering services?
                            </span>
                            <span class="faq-icon">
                                <i class="fas fa-plus"></i>
                            </span>
                        </button>
                        <div class="faq-content" id="faq3">
                            <p>Yes! We offer professional catering services for events, parties, and corporate functions. Please contact us at least 48 hours in advance to discuss your requirements.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <button class="faq-trigger" data-faq="4">
                            <span class="faq-question">
                                <i class="fas fa-credit-card"></i> What payment methods do you accept?
                            </span>
                            <span class="faq-icon">
                                <i class="fas fa-plus"></i>
                            </span>
                        </button>
                        <div class="faq-content" id="faq4">
                            <p>We accept cash on delivery, mobile money transfers (TNM Mpamba, Airtel Money), and online card payments. Choose your preferred method during checkout.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <button class="faq-trigger" data-faq="5">
                            <span class="faq-question">
                                <i class="fas fa-edit"></i> Can I modify my order after placing it?
                            </span>
                            <span class="faq-icon">
                                <i class="fas fa-plus"></i>
                            </span>
                        </button>
                        <div class="faq-content" id="faq5">
                            <p>You can modify your order within 5 minutes of placing it by contacting us immediately. After that, the order enters the preparation phase and cannot be changed.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <button class="faq-trigger" data-faq="6">
                            <span class="faq-question">
                                <i class="fas fa-leaf"></i> Do you have dietary options?
                            </span>
                            <span class="faq-icon">
                                <i class="fas fa-plus"></i>
                            </span>
                        </button>
                        <div class="faq-content" id="faq6">
                            <p>Yes, we offer vegetarian, vegan, gluten-free, and other dietary options. Please check our menu filters or contact us to discuss your specific dietary needs.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="cta-section">
            <div class="container">
                <div class="cta-content">
                    <h2>Still Have Questions?</h2>
                    <p>Our team is here to help. Reach out using any of the methods above, and we'll respond as quickly as possible.</p>
                    <a href="#contactForm" class="btn btn-primary btn-large">
                        <i class="fas fa-comments"></i> Contact Us Now
                    </a>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer will be loaded here dynamically -->
    <div id="footer-container"></div>

    <!-- JavaScript Files -->
    <script src="../../public/assets/js/main.js"></script>
    <script src="../../public/assets/js/public-contact.js"></script>
    <script src="../../public/assets/js/public-footer.js"></script>

    <!-- Load Components -->
    <script>
        // Load header component
        fetch('../partials/header.php')
            .then(response => response.text())
            .then(html => {
                document.getElementById('header-container').innerHTML = html;
                // Load header JS after header is injected
                const script = document.createElement('script');
                script.src = '../../public/assets/js/public-header.js';
                document.body.appendChild(script);
            })
            .catch(error => console.error('Error loading header:', error));

        // Load footer component
        fetch('../partials/footer.php')
            .then(response => response.text())
            .then(html => document.getElementById('footer-container').innerHTML = html)
            .catch(error => console.error('Error loading footer:', error));

        // Initialize map after page loads
        window.addEventListener('load', () => {
            initializeMzuzuMap();
        });

        /**
         * Initialize Mzuzu Map with Aunt Joy's location (just a fake location by LEVVIE-LIVVIE)
         */
        function initializeMzuzuMap() {
            // Mzuzu coordinates (approximate center)
            const mzuzuCoords = [-11.4659, 34.0192];

            // Restaurant location (example coordinates in Mzuzu)
            const restaurantLocation = [-11.4659, 34.0192];

            try {
                // Create map
                const map = L.map('map').setView(mzuzuCoords, 15);

                // Add OpenStreetMap tiles with a professional style
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '© OpenStreetMap contributors',
                    maxZoom: 19,
                    className: 'leaflet-tile'
                }).addTo(map);

                // Add custom marker for restaurant
                const restaurantMarker = L.marker(restaurantLocation, {
                    icon: L.divIcon({
                        className: 'restaurant-marker',
                        html: `
                            <div class="marker-content">
                                <div class="marker-icon">
                                    <i class="fas fa-utensils"></i>
                                </div>
                                <div class="marker-label">Aunt Joy's Kitchen</div>
                            </div>
                        `,
                        iconSize: [180, 70],
                        iconAnchor: [90, 70]
                    })
                }).addTo(map);

                // Add popup to marker
                restaurantMarker.bindPopup(`
                    <div class="map-popup">
                        <h4><i class="fas fa-utensils"></i> Aunt Joy's Kitchen</h4>
                        <p><i class="fas fa-map-marker-alt"></i> Mzuzu 2 Luwinga, Mzuzu</p>
                        <p><i class="fas fa-phone"></i> +265 887 071 763</p>
                        <p><i class="fas fa-envelope"></i> hello@auntjoys.mw</p>
                        <p><i class="far fa-clock"></i> Mon-Sun: 8AM-10PM</p>
                    </div>
                `, {
                    maxWidth: 280,
                    className: 'map-popup-style'
                });

                // Add click event to show popup by default
                restaurantMarker.openPopup();

                // Add a circle around the restaurant location
                L.circle(restaurantLocation, {
                    color: 'var(--primary-600)',
                    fillColor: 'var(--primary-100)',
                    fillOpacity: 0.3,
                    radius: 200
                }).addTo(map);

                // Make map responsive
                function resizeMap() {
                    map.invalidateSize();
                }

                window.addEventListener('resize', resizeMap);

                // Initial resize after a short delay
                setTimeout(resizeMap, 500);

            } catch (error) {
                console.error('Error initializing map:', error);
                // Fallback: Show a placeholder
                document.getElementById('map').innerHTML = `
                    <div class="map-placeholder">
                        <div class="map-content">
                            <div class="map-icon">
                                <i class="fas fa-map-marked-alt"></i>
                            </div>
                            <p>Aunt Joy's Kitchen Location</p>
                            <p class="map-subtext">Mzuzu 2 Luwinga, Mzuzu</p>
                            <p class="map-subtext">Map loading failed. Please refresh the page.</p>
                        </div>
                    </div>
                `;
            }
        }
    </script>
</body>

</html>