<?php
$pageTitle = 'Team';
$pageDescription = 'Meet the Lumiere Salon artists who care for every cut, color, treatment, and finish.';
$bodyClass = 'team-page';
$activePage = 'team';
$extraCss = ['assets/css/team.css'];

$artists = [
    [
        'number' => '01',
        'image' => 'assets/images/artiststeam/teammember1.png',
        'name' => 'Emma Caldwell',
        'role' => 'Creative Director',
        'description' => 'Specializes in lived-in color, precision cuts, and effortless styling that lasts.',
    ],
    [
        'number' => '02',
        'image' => 'assets/images/artiststeam/teammember3.png',
        'name' => 'Sophia Martinez',
        'role' => 'Color Specialist',
        'description' => 'Expert in dimensional color, balayage, and soft color transformations.',
    ],
    [
        'number' => '03',
        'image' => 'assets/images/artiststeam/teammember2.png',
        'name' => 'Lily Anderson',
        'role' => 'Styling Expert',
        'description' => 'Passionate about blowouts, texture styling, and polished bridal looks.',
    ],
    [
        'number' => '04',
        'image' => 'assets/images/artiststeam/teammember4.png',
        'name' => 'Ava Thompson',
        'role' => 'Hair Care Specialist',
        'description' => 'Focuses on scalp health, treatments, and long-term hair wellness.',
    ],
];

include __DIR__ . '/includes/header.php';
?>

<main class="team-shell">
    <section class="team-hero">
        <div class="container">
            <div class="team-hero-grid">
                <div class="team-hero-copy reveal">
                    <h1>People who<br>care about<br>how you feel.</h1>
                    <p>Behind every beautiful result is a team that listens, learns, and genuinely cares.</p>
                    <a href="#artists" class="team-link-btn">
                        <span>Meet The Artists</span>
                        <i class="fa-solid fa-arrow-right-long"></i>
                    </a>
                </div>

                <div class="team-hero-visual reveal reveal-delay-1">
                    <div class="team-card-scatter" aria-label="Salon team hairstyle cards">
                        <figure class="hero-card hero-card-large">
                            <div class="hero-card-image">
                                <img src="assets/images/artiststeam/teammember1.png" alt="Elegant brunette salon style">
                            </div>
                            <figcaption>Precision Cut</figcaption>
                        </figure>
                        <figure class="hero-card hero-card-tall">
                            <div class="hero-card-image">
                                <img src="assets/images/artiststeam/teammember3.png" alt="Soft blonde salon cut">
                            </div>
                            <figcaption>Natural Movement</figcaption>
                        </figure>
                        <figure class="hero-card hero-card-square">
                            <div class="hero-card-image">
                                <img src="assets/images/artiststeam/teammember2.png" alt="Dimensional wavy haircut">
                            </div>
                            <figcaption>Texture & Shape</figcaption>
                        </figure>
                        <figure class="hero-card hero-card-wide">
                            <div class="hero-card-image">
                                <img src="assets/images/artiststeam/teammember4.png" alt="Textured salon finish">
                            </div>
                            <figcaption>Healthy Shine</figcaption>
                        </figure>
                    </div>
                    <div class="team-round-seal" aria-hidden="true">
                        <span>Passion</span>
                        <i class="fa-solid fa-seedling"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="team-collective">
        <div class="container">
            <div class="collective-grid">
                <div class="collective-copy reveal">
                    <h2>More than a team.<br>We're a <em>creative</em><br>collective.</h2>
                    <span class="team-rule" aria-hidden="true"></span>
                    <p>
                        Different backgrounds. Different strengths. One shared mission: to help you look and feel your absolute best.
                    </p>
                    <p class="team-script">That's the Salon difference.</p>
                    <a href="about.php" class="team-link-btn team-link-btn-dark">
                        <span>Our Philosophy</span>
                        <i class="fa-solid fa-arrow-right-long"></i>
                    </a>
                </div>

                <div class="collective-media reveal reveal-delay-1">
                    <div class="collective-steps">
                        <span>01<br><small>Listen</small></span>
                        <span>02<br><small>Plan</small></span>
                        <span>03<br><small>Create</small></span>
                        <span>04<br><small>Care</small></span>
                    </div>
                    <img src="assets/images/gallery/gallery2.png" alt="Warm salon interior">
                </div>
            </div>
        </div>
    </section>

    <section class="team-artists" id="artists">
        <div class="container">
            <div class="artists-heading reveal">
                <span>Meet The Artists</span>
                <i aria-hidden="true"></i>
            </div>

            <div class="artists-layout">
                <div class="artists-side-label" aria-hidden="true">
                    <span>The Salon Team</span>
                    <div>
                        <button type="button" aria-label="Previous artist"><i class="fa-solid fa-arrow-left"></i></button>
                        <button type="button" aria-label="Next artist"><i class="fa-solid fa-arrow-right"></i></button>
                    </div>
                </div>

                <div class="artists-grid">
                    <?php foreach ($artists as $artist): ?>
                        <article class="artist-card reveal">
                            <div class="artist-number"><?= htmlspecialchars($artist['number'], ENT_QUOTES, 'UTF-8'); ?></div>
                            <span class="artist-slash" aria-hidden="true"></span>
                            <div class="artist-photo">
                                <img src="<?= htmlspecialchars($artist['image'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?= htmlspecialchars($artist['name'], ENT_QUOTES, 'UTF-8'); ?>">
                            </div>
                            <div class="artist-copy">
                                <h3><?= htmlspecialchars($artist['name'], ENT_QUOTES, 'UTF-8'); ?></h3>
                                <p class="artist-role"><?= htmlspecialchars($artist['role'], ENT_QUOTES, 'UTF-8'); ?></p>
                                <p><?= htmlspecialchars($artist['description'], ENT_QUOTES, 'UTF-8'); ?></p>
                                <a href="contact.php">
                                    <span>View Profile</span>
                                    <i class="fa-solid fa-plus"></i>
                                </a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <section class="team-promise">
        <div class="promise-image reveal">
            <img src="assets/images/gallery/gallery2.png" alt="Salon chairs in warm light">
        </div>
        <div class="promise-copy reveal reveal-delay-1">
            <span aria-hidden="true">&ldquo;</span>
            <h2>We don't just do hair.<br>We build relationships.</h2>
            <p>- Our Promise</p>
        </div>
        <div class="promise-cta reveal reveal-delay-2">
            <span class="promise-line" aria-hidden="true"></span>
            <i class="fa-solid fa-seedling"></i>
            <h2>Ready to sit in<br>our chair?</h2>
            <a href="contact.php" class="team-link-btn team-link-btn-dark">
                <span>Book Your Appointment</span>
                <i class="fa-solid fa-arrow-right-long"></i>
            </a>
        </div>
    </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
