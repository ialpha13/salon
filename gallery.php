<?php
$pageTitle = 'Gallery';
$pageDescription = 'Explore our curated lookbook of soft color, polished cuts, and signature salon moments.';
$bodyClass = 'gallery-page';
$activePage = 'gallery';
$extraCss = ['assets/css/gallery.css'];
$extraJs = ['assets/js/gallery.js'];

$galleryFiles = glob(__DIR__ . '/assets/images/gallery/*.{jpg,jpeg,png,webp}', GLOB_BRACE) ?: [];
sort($galleryFiles, SORT_NATURAL | SORT_FLAG_CASE);
$galleryImages = array_map(function ($file) {
    return 'assets/images/gallery/' . basename($file);
}, $galleryFiles);

$galleryLabels = [
    'Soft Golden Dimension',
    'Warm Brunette Glow',
    'Loose Editorial Waves',
    'Face-Framing Layers',
    'Dimensional Blonde Waves',
    'Healthy Shine Finish',
    'Salon Texture Study',
    'Polished Color Story',
    'Studio Hair Moment',
    'Effortless Movement',
    'Signature Salon Finish',
];

$galleryTags = ['Balayage', 'Color', 'Styling', 'Cuts', 'Signature Look', 'Treatments'];
$gallerySpans = ['lookbook-card-tall', 'lookbook-card-wide', '', '', 'lookbook-card-wide', '', '', 'lookbook-card-tall', '', 'lookbook-card-wide', ''];

$lookbookItems = [];
foreach ($galleryImages as $index => $image) {
    $lookbookItems[] = [
        'image' => $image,
        'title' => $galleryLabels[$index] ?? 'Salon Hair Moment',
        'tag' => $galleryTags[$index % count($galleryTags)],
        'span' => $gallerySpans[$index % count($gallerySpans)],
    ];
}

$instagramFolderFiles = glob(__DIR__ . '/assets/images/instagram/*.{jpg,jpeg,png,webp}', GLOB_BRACE) ?: [];
sort($instagramFolderFiles, SORT_NATURAL | SORT_FLAG_CASE);
$instagramImages = array_map(function ($file) {
    return 'assets/images/instagram/' . basename($file);
}, $instagramFolderFiles);

$facebookFolderFiles = glob(__DIR__ . '/assets/images/facebook/*.{jpg,jpeg,png,webp}', GLOB_BRACE) ?: [];
sort($facebookFolderFiles, SORT_NATURAL | SORT_FLAG_CASE);
$facebookImages = array_map(function ($file) {
    return 'assets/images/facebook/' . basename($file);
}, $facebookFolderFiles);

$facebookPosts = [
    [
        'image' => $facebookImages[0] ?? ($galleryImages[4] ?? ($galleryImages[0] ?? 'assets/images/gallery/gallery1.png')),
        'text' => 'Soft, lived-in texture with a finish that still feels polished and modern.',
        'meta' => '124 likes',
    ],
    [
        'image' => $facebookImages[1] ?? ($galleryImages[5] ?? ($galleryImages[1] ?? 'assets/images/gallery/gallery2.png')),
        'text' => 'Dimensional color can be bright without losing softness or depth.',
        'meta' => '98 likes',
    ],
    [
        'image' => $facebookImages[2] ?? ($galleryImages[6] ?? ($galleryImages[2] ?? 'assets/images/gallery/herocontact.webp')),
        'text' => 'Healthy shine and movement start with the right care before styling.',
        'meta' => '156 likes',
    ],
];

$instagramPosts = [
    ['type' => 'image', 'value' => $instagramImages[0] ?? ($galleryImages[0] ?? 'assets/images/gallery/gallery1.png')],
    ['type' => 'image', 'value' => $instagramImages[1] ?? ($galleryImages[1] ?? 'assets/images/gallery/gallery2.png')],
    ['type' => 'image', 'value' => $instagramImages[2] ?? ($galleryImages[2] ?? 'assets/images/gallery/salonheroimg1.webp')],
    ['type' => 'image', 'value' => $instagramImages[0] ?? ($galleryImages[3] ?? 'assets/images/gallery/salonheroimg2.webp')],
    ['type' => 'image', 'value' => $instagramImages[1] ?? ($galleryImages[4] ?? 'assets/images/gallery/gallery1.png')],
];

include __DIR__ . '/includes/header.php';
?>

<main class="gallery-shell">
    <section class="moving-gallery" aria-label="Salon lookbook gallery">
        <?php if (!empty($galleryImages)): ?>
            <div class="gallery-marquee gallery-marquee-forward">
                <div class="gallery-marquee-track">
                    <?php for ($loop = 0; $loop < 2; $loop++): ?>
                        <?php foreach ($galleryImages as $index => $image): ?>
                            <figure class="gallery-marquee-item">
                                <img src="<?= htmlspecialchars($image, ENT_QUOTES, 'UTF-8'); ?>" alt="<?= htmlspecialchars($galleryLabels[$index] ?? 'Salon gallery image', ENT_QUOTES, 'UTF-8'); ?>">
                            </figure>
                        <?php endforeach; ?>
                    <?php endfor; ?>
                </div>
            </div>

            <div class="gallery-marquee gallery-marquee-reverse">
                <div class="gallery-marquee-track">
                    <?php for ($loop = 0; $loop < 2; $loop++): ?>
                        <?php foreach (array_reverse($galleryImages) as $index => $image): ?>
                            <figure class="gallery-marquee-item gallery-marquee-item-small">
                                <img src="<?= htmlspecialchars($image, ENT_QUOTES, 'UTF-8'); ?>" alt="Salon gallery detail">
                            </figure>
                        <?php endforeach; ?>
                    <?php endfor; ?>
                </div>
            </div>
        <?php endif; ?>

        <div class="moving-gallery-title">
            <h1>Gallery</h1>
        </div>
    </section>

    <section class="gallery-lookbook">
        <div class="container">
            <div class="lookbook-grid">
                <?php foreach ($lookbookItems as $item): ?>
                    <article class="lookbook-card <?= $item['span']; ?> reveal">
                        <img src="<?= htmlspecialchars($item['image'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?= htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8'); ?>">
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="gallery-social-wall">
        <div class="container">
            <div class="social-section-grid social-instagram-row reveal">
                <div class="social-section-copy">
                    <h2>Instagram</h2>
                    <p>
                        Follow us @strands.studio for more hair inspiration and behind the scenes.
                    </p>
                    <a href="#" class="social-section-link">
                        <span>Follow Us</span>
                        <i class="fa-solid fa-arrow-right-long"></i>
                    </a>
                </div>

                <div class="social-instagram-grid">
                    <?php foreach ($instagramPosts as $post): ?>
                        <article class="social-instagram-card <?= $post['type'] === 'text' ? 'social-instagram-card-text' : ''; ?>">
                            <?php if ($post['type'] === 'text'): ?>
                                <div class="social-instagram-text">
                                    <span class="social-instagram-badge">#SalonStudio</span>
                                    <strong><?= htmlspecialchars($post['value'], ENT_QUOTES, 'UTF-8'); ?></strong>
                                </div>
                            <?php else: ?>
                                <img src="<?= $post['value']; ?>" alt="Instagram salon post">
                                <span class="social-instagram-icon"><i class="fa-brands fa-instagram"></i></span>
                            <?php endif; ?>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="social-section-grid social-facebook-row reveal">
                <div class="social-section-copy">
                    <h2>Facebook</h2>
                    <p>
                        Stay connected with our latest updates, offers, and customer love.
                    </p>
                    <a href="#" class="social-section-link">
                        <span>Follow Us</span>
                        <i class="fa-solid fa-arrow-right-long"></i>
                    </a>
                </div>

                <div class="social-facebook-grid">
                    <?php foreach ($facebookPosts as $post): ?>
                        <article class="social-facebook-card">
                            <div class="social-facebook-head">
                                <span class="social-avatar">S</span>
                                <div>
                                    <strong>Strands Studio</strong>
                                    <span>Yesterday at 11:30 AM</span>
                                </div>
                                <i class="fa-brands fa-facebook-f"></i>
                            </div>
                            <p class="social-facebook-status"><?= htmlspecialchars($post['text'], ENT_QUOTES, 'UTF-8'); ?></p>
                            <img src="<?= $post['image']; ?>" alt="Facebook salon post">
                            <div class="social-facebook-copy">
                                <span><?= htmlspecialchars($post['meta'], ENT_QUOTES, 'UTF-8'); ?> · 12 Comments</span>
                                <div class="social-facebook-actions">
                                    <span><i class="fa-regular fa-thumbs-up"></i> Like</span>
                                    <span><i class="fa-regular fa-comment"></i> Comment</span>
                                    <span><i class="fa-solid fa-share"></i> Share</span>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
