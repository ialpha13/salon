<?php
$pageTitle = 'Luxury Hair Salon Homepage';
$pageDescription = 'Salon is a premium hair studio for precision cuts, soft color, healthy hair, and calm modern beauty experiences.';
$bodyClass = 'home-page';
$activePage = 'home';
$extraCss = ['assets/css/home.css'];
$extraJs = ['assets/js/home.js'];

include __DIR__ . '/includes/header.php';
?>

<main>
    <section class="hero-section d-flex align-items-center position-relative overflow-hidden" id="home">
        <div class="hero-ambient" aria-hidden="true">
            <span class="hero-glow hero-glow-one"></span>
            <span class="hero-glow hero-glow-two"></span>
            <span class="hero-glow hero-glow-three"></span>
            <span class="hero-spark hero-spark-one"></span>
            <span class="hero-spark hero-spark-two"></span>
            <span class="hero-spark hero-spark-three"></span>
        </div>
        <span class="petal petal-one" aria-hidden="true"></span>
        <span class="petal petal-two" aria-hidden="true"></span>
        <span class="petal petal-three" aria-hidden="true"></span>
        <span class="petal petal-four" aria-hidden="true"></span>

        <div class="container hero-collage">
            <div class="hero-copy reveal">
                <p class="hero-kicker">Modern color, cuts &amp; care</p>
                <h1 class="hero-title mb-0">
                    <span>Fall in love</span>
                    <span>with your hair</span>
                    <span>again</span>
                </h1>
                <div class="hero-actions">
                    <a href="services.php" class="hero-book-btn">Explore Services</a>
                </div>
            </div>

            <div class="hero-main-portrait reveal reveal-delay-1">
                <span class="portrait-outline" aria-hidden="true"></span>
                <span class="portrait-shine" aria-hidden="true"></span>
                <img src="assets/images/hero/salonheroimg2.webp" alt="Editorial portrait of a premium hair salon styling session">
            </div>

            <div class="hero-orbit" aria-hidden="true">
                <span class="orbit-ring"></span>
                <span class="orbit-dot orbit-dot-one"></span>
                <span class="orbit-dot orbit-dot-two"></span>
                <span class="orbit-photo orbit-photo-one">
                    <img src="assets/images/hero/salonheroimg1.webp" alt="">
                </span>
                <span class="orbit-photo orbit-photo-two">
                    <img src="assets/images/secondsection.webp" alt="">
                </span>
            </div>

            <form class="hero-booking-form reveal reveal-delay-2" action="contact.php" method="post">
                <p class="hero-form-kicker">Book Your Visit</p>
                <div class="hero-form-grid">
                    <label class="hero-form-field">
                        <span class="visually-hidden">Name</span>
                        <input type="text" name="name" placeholder="Name" autocomplete="name">
                    </label>
                    <label class="hero-form-field">
                        <span class="visually-hidden">Email</span>
                        <input type="email" name="email" placeholder="Email" autocomplete="email">
                    </label>
                    <label class="hero-form-field">
                        <span class="visually-hidden">Phone</span>
                        <input type="tel" name="phone" placeholder="Phone" autocomplete="tel">
                    </label>
                    <label class="hero-form-field hero-form-field-full">
                        <span class="visually-hidden">Message</span>
                        <textarea name="message" rows="3" placeholder="Tell us what you're looking for"></textarea>
                    </label>
                </div>
                <button type="submit" class="hero-form-btn">Book Now</button>
            </form>

            <div class="hero-stat reveal reveal-delay-3">
                <span class="stat-number">14</span>
                <span class="stat-label">Years of haircare<br>knowledge</span>
            </div>

            <div class="hero-scroll-cue" aria-hidden="true">
                <span></span>
            </div>
        </div>
    </section>

    <section class="intro-section lab-section">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-5 offset-lg-1">
                    <div class="lab-copy reveal">
                        <span class="lab-mark" aria-hidden="true">
                            <i class="fa-solid fa-clover"></i>
                        </span>
                        <div>
                            <h2>Hair Care Lab<br>by Salon</h2>
                            <p>
                                At Salon, we believe beautiful hair starts with confidence, education, and personalized care. Our stylists help you understand your hair, your routine, and the treatments that keep it healthy between visits.
                            </p>
                            <a href="about.php" class="lab-button hero-form-btn">See More</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="lab-video reveal reveal-delay-1">
                        <span class="lab-video-ring" aria-hidden="true"></span>
                        <img src="assets/images/secondsection.webp" alt="Salon haircare video preview">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="services-section questions-section" id="services">
        <div class="container">
            <div class="questions-copy reveal">
                <div class="question-dots" aria-hidden="true">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
                <p>
                    Are you looking to resolve your scalp issues?
                    <span class="inline-leaf" aria-hidden="true"></span>
                    Do you want to grow
                    <span class="inline-hair inline-hair-one">
                        <img src="assets/images/hero/salonheroimg1.webp" alt="">
                    </span>
                    longer hair? Thicker strands? More strands overall?
                    Those are important questions
                    <span class="inline-hair inline-hair-two">
                        <img src="assets/images/hero/salonheroimg2.webp" alt="">
                    </span>
                    we'll answer to lay the foundation for the rest of your journey.
                </p>
            </div>
        </div>
    </section>

    <section class="gallery-section lookbook-section" id="gallery">
        <div class="container">
            <div class="lookbook-header">
                <div class="lookbook-title reveal">
                    <p class="lookbook-eyebrow">Our Lookbook</p>
                </div>
                <div class="lookbook-note reveal reveal-delay-1">
                    <a href="#gallery" class="lookbook-button">Gallery</a>
                </div>
            </div>

            <div class="lookbook-wall reveal reveal-delay-1">
                <article class="look-card look-card-large">
                    <img src="assets/images/gallery/gallery1.png" alt="Soft golden dimensional balayage">
                </article>
                <article class="look-card look-card-small look-card-tl">
                    <img src="assets/images/hero/salonheroimg1.webp" alt="Warm brunette gloss hairstyle">
                </article>
                <article class="look-card look-card-small look-card-tr">
                    <img src="assets/images/gallery/gallery2.png" alt="Loose editorial blonde waves">
                </article>
                <article class="look-card look-card-small look-card-ml">
                    <img src="assets/images/hero/salonheroimg2.webp" alt="Face framing layered cut">
                </article>
                <article class="look-card look-card-small look-card-mr">
                    <img src="assets/images/secondsection.webp" alt="Dimensional blonde waves salon transformation">
                </article>
                <article class="look-card look-card-small look-card-bl">
                    <img src="assets/images/gallery/8.png" alt="Soft blonde salon finish">
                </article>
                <article class="look-card look-card-small look-card-br">
                    <img src="assets/images/gallery/6.png" alt="Long glossy waves hairstyle">
                </article>
            </div>
        </div>
    </section>

    <section class="experience-section section-padding">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-5 reveal">
                    <p class="eyebrow mb-3">The Experience</p>
                    <h2 class="section-title mb-4">A Calm, Elevated Salon Experience</h2>
                    <p class="section-text">
                        We pair technical detail with a quiet studio rhythm, so every visit feels thoughtful from consultation to final finish.
                    </p>
                </div>
                <div class="col-lg-7">
                    <div class="experience-list">
                        <div class="experience-item reveal reveal-delay-1">
                            <i class="fa-solid fa-comments"></i>
                            <div>
                                <h3>Personal Consultations</h3>
                                <p>Your stylist maps the appointment around your hair history, routine, and desired maintenance.</p>
                            </div>
                        </div>
                        <div class="experience-item reveal reveal-delay-2">
                            <i class="fa-solid fa-leaf"></i>
                            <div>
                                <h3>Premium Hair Products</h3>
                                <p>Professional care formulas support shine, softness, and long-lasting color health.</p>
                            </div>
                        </div>
                        <div class="experience-item reveal reveal-delay-3">
                            <i class="fa-solid fa-spa"></i>
                            <div>
                                <h3>Relaxed Studio Atmosphere</h3>
                                <p>A light-filled, minimal space designed to feel polished, calm, and beautifully unhurried.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="google-reviews-section">
        <div class="container">
            <div class="reviews-header reveal">
                <div>
                    <p class="reviews-eyebrow">Client Notes</p>
                    <h2>Loved on Google,<br>remembered in the chair.</h2>
                </div>
                <div class="google-rating-card">
                    <span class="google-mark">G</span>
                    <div>
                        <div class="review-stars" aria-label="Five star rating">
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                        </div>
                        <strong>4.9 Google rating</strong>
                        <p>Based on 180+ salon visits</p>
                    </div>
                </div>
            </div>

            <div class="reviews-grid">
                <article class="review-card reveal">
                    <div class="review-card-top">
                        <div class="review-avatar">AM</div>
                        <div>
                            <h3>Amina R.</h3>
                            <span>Dimensional color</span>
                        </div>
                    </div>
                    <div class="review-stars" aria-hidden="true">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                    </div>
                    <p>"The consultation felt thoughtful from the first minute. My color looks soft, expensive, and still completely like me."</p>
                </article>

                <article class="review-card review-card-featured reveal reveal-delay-1">
                    <div class="review-card-top">
                        <div class="review-avatar">SK</div>
                        <div>
                            <h3>Sara K.</h3>
                            <span>Cut &amp; styling</span>
                        </div>
                    </div>
                    <div class="review-stars" aria-hidden="true">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                    </div>
                    <p>"I finally have layers that move beautifully without needing a full salon routine every morning. Calm space, kind team, perfect finish."</p>
                </article>

                <article class="review-card reveal reveal-delay-2">
                    <div class="review-card-top">
                        <div class="review-avatar">NL</div>
                        <div>
                            <h3>Nadia L.</h3>
                            <span>Hair treatment</span>
                        </div>
                    </div>
                    <div class="review-stars" aria-hidden="true">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                    </div>
                    <p>"My hair felt stronger immediately, and the aftercare advice was simple enough to actually follow. I already booked my next visit."</p>
                </article>
            </div>
        </div>
    </section>

</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
