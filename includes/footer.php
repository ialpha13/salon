    <footer class="site-footer">
        <div class="container">
            <div class="footer-main">
                <div class="footer-about">
                    <div class="footer-brand-block">
                        <a class="footer-brand logo-brand" href="index.php" aria-label="Salon home">
                            <img src="assets/images/salonlogo.png" alt="Salon logo" class="site-logo footer-logo">
                        </a>
                        <div class="footer-brand-copy">
                            <p class="footer-text">
                                Calm cuts, soft color, and healthy hair with a quiet modern touch.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="footer-column">
                    <h3 class="footer-title">About</h3>
                    <ul class="footer-links">
                        <li><a href="index.php">Homepage</a></li>
                        <li><a href="about.php">Our story</a></li>
                        <li><a href="gallery.php">Gallery</a></li>
                        <li><a href="team.php">Team</a></li>
                    </ul>
                </div>

                <div class="footer-column">
                    <h3 class="footer-title">Services</h3>
                    <ul class="footer-links">
                        <li><a href="services.php">Cuts</a></li>
                        <li><a href="services.php">Color</a></li>
                        <li><a href="services.php">Treatments</a></li>
                        <li><a href="contact.php">Contact</a></li>
                    </ul>
                </div>

                <div class="footer-column">
                    <h3 class="footer-title">Follow Us</h3>
                    <div class="social-links">
                        <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook"></i></a>
                        <a href="#" aria-label="Twitter"><i class="fa-brands fa-twitter"></i></a>
                        <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                    </div>
                </div>
            </div>

            <div class="footer-bottom">
                <p class="mb-0">&copy; <?php echo date('Y'); ?> Salon</p>
            </div>
        </div>
    </footer>

    <div class="floating-actions" aria-label="Quick contact actions">
        <a href="https://wa.me/16254562240" class="floating-btn whatsapp-btn" aria-label="Chat on WhatsApp">
            <i class="fa-brands fa-whatsapp"></i>
        </a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/navbar.js"></script>
    <script src="assets/js/global.js"></script>
    <script src="assets/js/footer.js"></script>
    <?php foreach (($extraJs ?? []) as $jsFile): ?>
        <script src="<?php echo htmlspecialchars($jsFile, ENT_QUOTES, 'UTF-8'); ?>"></script>
    <?php endforeach; ?>
</body>
</html>
