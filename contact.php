<?php
$pageTitle = 'Contact';
$pageDescription = 'Contact Lumiere Salon to book an appointment, ask a question, or find our studio.';
$bodyClass = 'contact-page';
$activePage = 'contact';
$extraCss = ['assets/css/contact.css'];
$extraJs = ['assets/js/contact.js'];

include __DIR__ . '/includes/header.php';
?>

<main>
    <section class="contact-hero">
        <div class="container">
            <div class="contact-hero-grid">
                <div class="contact-hero-copy reveal">
                    <h1>We'd Love to<br>hear from you</h1>
                    <p>Have a question, want to book an appointment, or just want to say hello? We're here for you.</p>
                </div>

                <div class="contact-hero-art reveal reveal-delay-1">
                    <div class="contact-portrait">
                        <img src="assets/images/hero/herocontact.webp" alt="Editorial salon hairstyle portrait">
                    </div>
                    <div class="leaf-spray leaf-spray-one" aria-hidden="true">
                        <i class="fa-solid fa-leaf"></i>
                        <i class="fa-solid fa-leaf"></i>
                        <i class="fa-solid fa-leaf"></i>
                    </div>
                    <div class="leaf-spray leaf-spray-two" aria-hidden="true">
                        <i class="fa-solid fa-leaf"></i>
                        <i class="fa-solid fa-leaf"></i>
                        <i class="fa-solid fa-leaf"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="contact-form-section">
        <div class="container">
            <div class="contact-form-grid">
                <div class="contact-details reveal">
                    <h2>Let's Connect</h2>
                    <div class="contact-detail-item">
                        <span class="detail-icon"><i class="fa-solid fa-location-dot"></i></span>
                        <div>
                            <h3>Visit Us</h3>
                            <p>123 Beauty Street, Suite 100<br>New York, NY 10001, USA</p>
                        </div>
                    </div>
                    <div class="contact-detail-item">
                        <span class="detail-icon"><i class="fa-solid fa-phone"></i></span>
                        <div>
                            <h3>Call Us</h3>
                            <p><a href="tel:+16254562240">+1 625 456 2240</a></p>
                        </div>
                    </div>
                    <div class="contact-detail-item">
                        <span class="detail-icon"><i class="fa-regular fa-envelope"></i></span>
                        <div>
                            <h3>Email Us</h3>
                            <p><a href="mailto:hello@salon.com">hello@salon.com</a></p>
                        </div>
                    </div>
                    <div class="contact-detail-item">
                        <span class="detail-icon"><i class="fa-regular fa-clock"></i></span>
                        <div>
                            <h3>Opening Hours</h3>
                            <p>Mon - Fri: 9:00 AM - 7:00 PM<br>Sat: 9:00 AM - 5:00 PM<br>Sun: Closed</p>
                        </div>
                    </div>
                </div>

                <div class="message-panel reveal reveal-delay-1">
                    <span class="vertical-contact" aria-hidden="true">Contact</span>
                    <h2>Send Us a Message</h2>
                    <form class="contact-form" id="contact-form" action="send_contact.php" method="post" novalidate>
                        <div class="form-row">
                            <label>
                                <span>Your Name</span>
                                <input type="text" name="name" placeholder="Your Name" required>
                            </label>
                            <label>
                                <span>Your Email</span>
                                <input type="email" name="email" placeholder="Your Email" required>
                            </label>
                        </div>
                        <label>
                            <span>Phone Number</span>
                            <input type="tel" name="phone" placeholder="Phone Number">
                        </label>
                        <label>
                            <span>Your Message</span>
                            <textarea name="message" rows="7" placeholder="Your Message" required></textarea>
                        </label>
                        <button type="submit" class="send-message-btn">
                            <span>Send Message</span>
                            <i class="fa-solid fa-arrow-right-long"></i>
                        </button>
                        <p class="form-note" role="status" aria-live="polite"></p>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <section class="contact-social-band">
        <div class="container">
            <div class="contact-social-band-inner reveal">
                <div class="contact-hero-strip" aria-label="Quick contact links">
                    <a href="https://wa.me/16254562240" target="_blank" rel="noopener" aria-label="Chat on WhatsApp">
                        <i class="fa-brands fa-whatsapp"></i>
                        <span>WhatsApp</span>
                    </a>
                    <a href="#" aria-label="Visit our Facebook page">
                        <i class="fa-brands fa-facebook-f"></i>
                        <span>Facebook</span>
                    </a>
                    <a href="#" aria-label="Visit our Instagram page">
                        <i class="fa-brands fa-instagram"></i>
                        <span>Instagram</span>
                    </a>
                    <a href="mailto:hello@salon.com" aria-label="Email the salon">
                        <i class="fa-regular fa-envelope"></i>
                        <span>Email</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="map-section">
        <div class="container-fluid px-0">
            <div class="map-layout">
                <div class="map-panel reveal">
                    <iframe
                        title="Map to Lumiere Salon"
                        src="https://www.google.com/maps?q=123%20Beauty%20Street%20New%20York%20NY&output=embed"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                    <div class="map-card">
                        <h3>Salon Studio</h3>
                        <p>123 Beauty Street, Suite 100<br>New York, NY 10001, USA</p>
                        <a href="https://www.google.com/maps/search/?api=1&query=123%20Beauty%20Street%20New%20York%20NY" target="_blank" rel="noopener">
                            View larger map <i class="fa-solid fa-arrow-up-right-from-square"></i>
                        </a>
                    </div>
                    <span class="map-pin"><i class="fa-solid fa-location-dot"></i></span>
                    <div class="map-controls" aria-hidden="true">
                        <span>+</span>
                        <span>-</span>
                    </div>
                </div>

                <aside class="directions-card reveal reveal-delay-1">
                    <span class="directions-icon"><i class="fa-solid fa-location-dot"></i></span>
                    <h2>Find Us Easily</h2>
                    <span class="directions-line"></span>
                    <p>Conveniently located in the heart of the city. We can't wait to welcome you to our salon!</p>
                    <a class="directions-btn" href="https://www.google.com/maps/search/?api=1&query=123%20Beauty%20Street%20New%20York%20NY" target="_blank" rel="noopener">
                        <span>Get Directions</span>
                        <i class="fa-solid fa-arrow-right-long"></i>
                    </a>
                </aside>
            </div>
        </div>
    </section>

</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
