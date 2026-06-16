<?php
$pageTitle = 'About';
$pageDescription = 'Discover the story, values, approach, and experience behind Lumiere Salon.';
$bodyClass = 'about-page';
$activePage = 'about';
$extraCss = ['assets/css/about.css'];
$extraJs = ['assets/js/about.js'];

$chapters = [
    [
        'number' => '01',
        'tab' => 'Our Story',
        'kicker' => 'Chapter 01',
        'title' => 'The Beginning',
        'script' => 'Est. 2012',
        'text' => 'What started as a small studio with big dreams has grown into a space where beauty, trust, and transformation come together.',
        'image' => 'assets/images/about/salon_interior.png',
        'alt' => 'Warm Lumiere Salon studio interior',
    ],
    [
        'number' => '02',
        'tab' => 'Our Values',
        'kicker' => 'Chapter 02',
        'title' => 'Care First',
        'script' => 'Listen. Shape. Shine.',
        'text' => 'Every appointment begins with understanding your lifestyle, your hair history, and the kind of confidence you want to carry out the door.',
        'image' => 'assets/images/about/hair_model.png',
        'alt' => 'Editorial hairstyle portrait',
    ],
    [
        'number' => '03',
        'tab' => 'Our Approach',
        'kicker' => 'Chapter 03',
        'title' => 'Crafted Slowly',
        'script' => 'Artistry in motion',
        'text' => 'We combine precise technique, thoughtful product choices, and a calm studio rhythm so your result feels polished, personal, and easy to wear.',
        'image' => 'assets/images/gallery/gallery2.png',
        'alt' => 'Salon styling station in warm light',
    ],
    [
        'number' => '04',
        'tab' => 'The Experience',
        'kicker' => 'Chapter 04',
        'title' => 'Leave Lighter',
        'script' => 'Beauty that lasts',
        'text' => 'From consultation to aftercare, the Lumiere experience is designed to feel calm, elevated, and restorative.',
        'image' => 'assets/images/about/vase.png',
        'alt' => 'Soft salon detail with vase and warm shadows',
    ],
];

$stats = [
    ['icon' => 'fa-scissors', 'value' => '12+', 'label' => 'Years of Experience'],
    ['icon' => 'fa-users', 'value' => '25K+', 'label' => 'Happy Clients'],
    ['icon' => 'fa-award', 'value' => '15+', 'label' => 'Certified Specialists'],
    ['icon' => 'fa-heart', 'value' => '5★', 'label' => 'Average Rating'],
];

include __DIR__ . '/includes/header.php';
?>

<main class="about-shell">
    <section class="about-book-section" aria-labelledby="about-book-title">
        <div class="container-fluid about-book-container">
            <div class="book-stage reveal">
                <div class="book-shadow" aria-hidden="true"></div>
                <article class="book" data-about-book>
                    <span class="book-page-edge book-page-edge-left" aria-hidden="true"></span>
                    <span class="book-page-edge book-page-edge-right" aria-hidden="true"></span>
                    <span class="book-spine" aria-hidden="true"></span>
                    <span class="book-page-stack book-page-stack-left" aria-hidden="true"></span>
                    <span class="book-page-stack book-page-stack-right" aria-hidden="true"></span>

                    <div class="page page-left">
                        <div class="page-content left-page-content">
                            <p class="book-kicker">Our Story</p>
                            <h1 id="about-book-title">Where artistry<br>meets expertise.<br><em>A story of passion,<br>people &amp; beauty.</em></h1>
                            <span class="book-title-line" aria-hidden="true"></span>
                            <p class="book-intro">
                                Salon was born from a simple belief, that every client deserves to feel confident, cared for, and completely themselves. Our journey is built on creativity, continuous learning, and genuine connection.
                            </p>
                            <button class="story-play" type="button" aria-label="Play our story">
                                <span><i class="fa-solid fa-play"></i></span>
                                <strong>Play Our Story</strong>
                            </button>
                        </div>
                        <div class="botanical-print" aria-hidden="true">
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>
                    </div>

                    <div class="page page-right">
                        <div class="chapter-stack" aria-live="polite">
                            <?php foreach ($chapters as $index => $chapter): ?>
                                <article class="chapter-panel <?= $index === 0 ? 'is-active' : ''; ?>" data-chapter-panel="<?= $index; ?>">
                                    <div class="chapter-copy">
                                        <p class="book-kicker"><?= htmlspecialchars($chapter['kicker'], ENT_QUOTES, 'UTF-8'); ?></p>
                                        <h2><?= htmlspecialchars($chapter['title'], ENT_QUOTES, 'UTF-8'); ?></h2>
                                        <p class="chapter-script"><?= htmlspecialchars($chapter['script'], ENT_QUOTES, 'UTF-8'); ?></p>
                                        <p><?= htmlspecialchars($chapter['text'], ENT_QUOTES, 'UTF-8'); ?></p>
                                    </div>
                                    <figure class="chapter-image">
                                        <img src="<?= htmlspecialchars($chapter['image'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?= htmlspecialchars($chapter['alt'], ENT_QUOTES, 'UTF-8'); ?>">
                                    </figure>
                                </article>
                            <?php endforeach; ?>
                        </div>
                        <div class="page-curl" data-page-curl aria-hidden="true"></div>
                    </div>

                    <div class="chapter-tabs" role="tablist" aria-label="About chapters">
                        <?php foreach ($chapters as $index => $chapter): ?>
                            <button class="chapter-tab <?= $index === 0 ? 'is-active' : ''; ?>" type="button" role="tab" aria-selected="<?= $index === 0 ? 'true' : 'false'; ?>" data-chapter-tab="<?= $index; ?>">
                                <span><?= htmlspecialchars($chapter['number'], ENT_QUOTES, 'UTF-8'); ?></span>
                                <strong><?= htmlspecialchars($chapter['tab'], ENT_QUOTES, 'UTF-8'); ?></strong>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </article>
            </div>

            <div class="book-controls reveal reveal-delay-1">
                <span></span>
                <p>Scroll or use arrows</p>
                <span></span>
                <button type="button" class="book-arrow" data-book-prev aria-label="Previous chapter">
                    <i class="fa-solid fa-arrow-left-long"></i>
                </button>
                <button type="button" class="book-arrow" data-book-next aria-label="Next chapter">
                    <i class="fa-solid fa-arrow-right-long"></i>
                </button>
            </div>
        </div>
</section>

    <section class="salon-experience">
        <div class="experience-copy reveal">
            <p class="services-kicker">The Salon Experience</p>
            <span class="services-title-line" aria-hidden="true"></span>
            <h2>More than a service,<br>it's your time.</h2>
            <p>
                From the moment you walk in, we focus on your comfort, your goals, and creating an experience that feels like it was made for you.
            </p>
            <a href="about.php">
                <span>Discover Our Approach</span>
                <i class="fa-solid fa-arrow-right-long"></i>
            </a>
        </div>
        <div class="experience-image reveal reveal-delay-1">
            <img src="assets/images/gallery/gallery2.png" alt="Warm salon studio interior">
        </div>
    </section>

    <section class="services-process-section">
        <div class="container">
            <div class="process-layout">
                <div class="process-intro reveal">
                    <p class="services-kicker">Our Process</p>
                    <span class="services-title-line" aria-hidden="true"></span>
                    <h2>Simple steps.<br>Beautiful results.</h2>
                </div>

                <div class="process-steps">
                    <article class="process-step reveal">
                        <span class="process-icon"><i class="fa-solid fa-people-arrows"></i></span>
                        <h3>Consult</h3>
                        <p>We listen to your needs, assess your hair, and understand your goals.</p>
                    </article>
                    <article class="process-step reveal">
                        <span class="process-icon"><i class="fa-solid fa-bezier-curve"></i></span>
                        <h3>Design</h3>
                        <p>We create a customized plan and recommend the best approach for you.</p>
                    </article>
                    <article class="process-step reveal">
                        <span class="process-icon"><i class="fa-solid fa-scissors"></i></span>
                        <h3>Create</h3>
                        <p>Our experts bring the plan to life with skill, precision, and care.</p>
                    </article>
                    <article class="process-step reveal">
                        <span class="process-icon"><i class="fa-solid fa-bottle-droplet"></i></span>
                        <h3>Maintain</h3>
                        <p>You leave with guidance and tips to keep your hair looking its best.</p>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <section class="about-numbers-section">
        <div class="container">
            <div class="numbers-card reveal">
                <div class="numbers-content">
                    <p class="book-kicker">Our Journey In Numbers</p>
                    <div class="numbers-grid">
                        <?php foreach ($stats as $stat): ?>
                            <article>
                                <i class="fa-solid <?= htmlspecialchars($stat['icon'], ENT_QUOTES, 'UTF-8'); ?>"></i>
                                <strong data-count-to="<?= preg_replace('/[^0-9]/', '', $stat['value']); ?>"><?= htmlspecialchars($stat['value'], ENT_QUOTES, 'UTF-8'); ?></strong>
                                <span><?= htmlspecialchars($stat['label'], ENT_QUOTES, 'UTF-8'); ?></span>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </div>
                <figure class="numbers-image">
                    <img src="assets/images/about/vase.png" alt="Vase and books in warm salon light">
                </figure>
            </div>
        </div>
    </section>

    <section class="founder-quote-section">
        <div class="container">
            <div class="founder-quote reveal">
                <div class="founder-copy">
                    <span aria-hidden="true">&ldquo;</span>
                    <h2>We don't just create looks,<br>we craft confidence that lasts.</h2>
                </div>
                <div class="founder-signature">
                    <img src="assets/images/about/signature.png" alt="Sophia Morgan signature">
                    <p>Founder &amp; Creative Director</p>
                </div>
                <figure class="founder-image">
                    <img src="assets/images/about/founder.png" alt="Sophia Morgan, founder and creative director">
                </figure>
            </div>
        </div>
    </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
