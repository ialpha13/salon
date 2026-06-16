<?php
$pageTitle = '500 - Server Error';
$pageDescription = 'Something went wrong on the server.';
$bodyClass = 'error-page error-page-500';
$activePage = '';
$extraCss = ['assets/css/errors.css'];

include __DIR__ . '/includes/header.php';
?>

<main class="error-shell">
    <div class="container">
        <section class="error-panel reveal">
            <div class="error-copy">
                <p class="eyebrow">Server Error</p>
                <h1>500</h1>
                <h2>Something interrupted the page.</h2>
                <p>
                    We’re working on it from our side. In the meantime, you can return to the homepage or reach out through the contact page.
                </p>
                <div class="error-actions">
                    <a href="index.php" class="btn btn-brand">Back to Home</a>
                    <a href="contact.php" class="btn btn-outline-brand">Contact Us</a>
                </div>
                <div class="error-details">Lumière Salon</div>
            </div>

            <div class="error-art" aria-hidden="true">
                <div class="error-number">500</div>
            </div>
        </section>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
