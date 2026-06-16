<?php
$pageTitle = $pageTitle ?? 'Lumiere Salon';
$pageDescription = $pageDescription ?? 'A premium hair salon for modern cuts, soft color, and healthy hair.';
$bodyClass = $bodyClass ?? '';
$activePage = $activePage ?? '';
$extraCss = $extraCss ?? [];
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?php echo htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8'); ?>">
    <title><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?> | LUMIERE SALON</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@500;600;700&family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="assets/css/global.css" rel="stylesheet">
    <?php foreach ($extraCss as $cssFile): ?>
        <link href="<?php echo htmlspecialchars($cssFile, ENT_QUOTES, 'UTF-8'); ?>" rel="stylesheet">
    <?php endforeach; ?>
    <link href="assets/css/navbar.css" rel="stylesheet">
    <link href="assets/css/footer.css" rel="stylesheet">
</head>
<body class="<?php echo htmlspecialchars($bodyClass, ENT_QUOTES, 'UTF-8'); ?>">
    <header class="site-header fixed-top">
        <nav class="navbar navbar-expand-lg">
            <div class="container">
                <a class="navbar-brand logo-brand" href="index.php" aria-label="Lumiere Salon home">
                    <img src="assets/images/salonlogo.png" alt="Salon logo" class="site-logo">
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="mainNavbar">
                    <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                        <li class="nav-item"><a class="nav-link <?php echo $activePage === 'about' ? 'active' : ''; ?>" href="about.php">About</a></li>
                        <li class="nav-item"><a class="nav-link <?php echo $activePage === 'services' ? 'active' : ''; ?>" href="services.php">Services</a></li>
                        <li class="nav-item"><a class="nav-link <?php echo $activePage === 'gallery' ? 'active' : ''; ?>" href="gallery.php">Gallery</a></li>
                        <li class="nav-item"><a class="nav-link <?php echo $activePage === 'team' ? 'active' : ''; ?>" href="team.php">Team</a></li>
                        <li class="nav-item"><a class="nav-link <?php echo $activePage === 'contact' ? 'active' : ''; ?>" href="contact.php">Contact</a></li>
                        <li class="nav-item ms-lg-3 mt-3 mt-lg-0">
                            <a class="btn btn-header" href="tel:+16254562240">+1 625 456 2240</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>
