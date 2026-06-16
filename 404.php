<?php
$pageTitle = '404 - Page Not Found';
$pageDescription = 'The page you are looking for could not be found.';
$bodyClass = 'error-page error-page-404';
$activePage = '';
$extraCss = ['assets/css/errors.css'];

include __DIR__ . '/includes/header.php';
?>

<main class="error-shell">
    <div class="container">
        <section class="error-panel reveal">
            <div class="error-copy">
                <p class="eyebrow">Page Not Found</p>
                <h1>404</h1>
                <h2>We could not find that page.</h2>
                <p>
                    The link may be outdated or the page may have moved. Let’s get you back to the salon experience that is still waiting for you.
                </p>
                <div class="error-actions">
                    <a href="index.php" class="btn btn-brand">Back to Home</a>
                    <a href="contact.php" class="btn btn-outline-brand">Contact Us</a>
                </div>
                <div class="error-details">Lumière Salon</div>
            </div>

            <div class="error-art" aria-hidden="true">
                <div class="error-number">404</div>
            </div>
        </section>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
