<?php
$pageTitle = 'Services';
$pageDescription = 'Explore Lumiere Salon services for thoughtful haircuts, color, balayage, treatments, bridal styling, and finishing.';
$bodyClass = 'services-page';
$activePage = 'services';
$extraCss = ['assets/css/services.css'];
$extraJs = ['assets/js/services.js'];

$services = [
    [
        'number' => '01',
        'title' => 'Haircut & Styling',
        'description' => 'Precision cuts and personalized styling that enhance your natural beauty and fit your everyday life.',
        'icon' => 'fa-scissors',
        'image' => 'assets/images/gallery/gallery1.png',
    ],
    [
        'number' => '02',
        'title' => 'Hair Color',
        'description' => 'From subtle dimension to bold transformation, color crafted just for you.',
        'icon' => 'fa-wand-magic-sparkles',
        'image' => 'assets/images/hero/salonheroimg1.webp',
    ],
    [
        'number' => '03',
        'title' => 'Balayage & Highlights',
        'description' => 'Hand-painted techniques for seamless blends and natural-looking brightness.',
        'icon' => 'fa-star',
        'image' => 'assets/images/secondsection.webp',
    ],
    [
        'number' => '04',
        'title' => 'Treatments',
        'description' => 'Nourishing treatments that restore strength, shine, and health from within.',
        'icon' => 'fa-droplet',
        'image' => 'assets/images/hero/herocontact.webp',
    ],
    [
        'number' => '05',
        'title' => 'Bridal & Events',
        'description' => 'Elegant hairstyles for life\'s special moments, crafted to last all day.',
        'icon' => 'fa-spa',
        'image' => 'assets/images/artiststeam/teammember4.png',
    ],
    [
        'number' => '06',
        'title' => 'Blowouts & Finishing',
        'description' => 'Sleek blowouts and finishing touches that leave you feeling polished and confident.',
        'icon' => 'fa-wind',
        'image' => 'assets/images/hero/salonheroimg2.webp',
    ],
];

include __DIR__ . '/includes/header.php';
?>

<main class="services-shell">
    <section class="services-hero">
        <div class="container">
            <div class="services-hero-grid">
                <div class="services-hero-copy reveal">
                    <h1>Crafted<br>for your<br>best hair days.</h1>
                    <span class="services-title-line" aria-hidden="true"></span>
                    <p>
                        Every service at Lumiere Salon is thoughtfully designed around your hair, your lifestyle, and the results you want to feel every day.
                    </p>
                    <a href="#service-list" class="services-hero-btn">
                        <span>View All Services</span>
                        <i class="fa-solid fa-arrow-right-long"></i>
                    </a>
                </div>

                <div class="services-hero-collage reveal reveal-delay-1">
                    <div class="hero-collage-main">
                        <img src="assets/images/hero/teamherosection.png" alt="Elegant salon hairstyle">
                    </div>
                    <div class="hero-collage-small hero-collage-products">
                        <img src="assets/images/gallery/gallery2.png" alt="Salon hair care products">
                    </div>
                    <div class="hero-collage-small hero-collage-texture">
                        <img src="assets/images/secondsection.webp" alt="Soft dimensional hair texture">
                    </div>
                    <div class="hero-service-seal">
                        <span>Beauty Care For Hair</span>
                        <i class="fa-solid fa-leaf"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="services-index" id="service-list">
        <div class="container">
            <div class="services-index-head reveal">
                <span>Premium Hair Care</span>
                <i aria-hidden="true"></i>
                <span>Personalized. Precise. Beautiful.</span>
            </div>

            <div class="services-card-grid">
                <?php foreach ($services as $service): ?>
                    <article class="service-editorial-card reveal">
                        <div class="service-card-copy">
                            <span class="service-number"><?= htmlspecialchars($service['number'], ENT_QUOTES, 'UTF-8'); ?></span>
                            <span class="service-card-icon"><i class="fa-solid <?= htmlspecialchars($service['icon'], ENT_QUOTES, 'UTF-8'); ?>"></i></span>
                            <h2><?= htmlspecialchars($service['title'], ENT_QUOTES, 'UTF-8'); ?></h2>
                            <p><?= htmlspecialchars($service['description'], ENT_QUOTES, 'UTF-8'); ?></p>
                            <a href="contact.php">
                                <span>Explore</span>
                                <i class="fa-solid fa-arrow-right-long"></i>
                            </a>
                        </div>
                        <div class="service-card-image">
                            <img src="<?= htmlspecialchars($service['image'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?= htmlspecialchars($service['title'], ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="services-quote">
        <div class="container">
            <div class="quote-panel reveal">
                <div class="quote-copy">
                    <span>&ldquo;</span>
                    <p>They understood my hair better than anyone ever has.</p>
                    <small>- Jessica R.</small>
                </div>
                <img src="assets/images/gallery/gallery1.png" alt="Finished salon hair look">
            </div>
        </div>
    </section>

    <section class="services-final-cta">
        <div class="container">
            <div class="final-cta-grid reveal">
                <h2>Let's create<br>something beautiful.</h2>
                <div>
                    <p>Book your appointment and let our experts take care of the rest.</p>
                    <a href="contact.php" class="services-dark-btn">
                        <span>Book Your Appointment</span>
                        <i class="fa-solid fa-arrow-right-long"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
