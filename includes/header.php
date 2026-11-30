<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$current_page = basename($_SERVER['PHP_SELF']);

$page_title = $page_title ?? 'AI Security Conference';

function isActivePage(string $page): string
{
    global $current_page;

    return $current_page === $page ? 'active' : '';
}

?>

<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description"
          content="AI Security Conference - Secure, Trusted and Responsible Artificial Intelligence">

    <meta name="theme-color" content="#f7f8f5">

    <title><?= htmlspecialchars($page_title) ?></title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;600;700&display=swap"
          rel="stylesheet">

    <!-- Main CSS -->
    <link rel="stylesheet" href="assets/css/main.css">

</head>


<body>

<header class="site-header">

    <nav class="navbar">

        <!-- BRAND -->

        <a href="index.php" class="brand">

            <span class="brand-icon">
                <span class="brand-inner">AI</span>
            </span>

            <span class="brand-name">
                AI Security
                <span>Conference</span>
            </span>

        </a>


        <!-- DESKTOP NAV -->

        <div class="nav-menu">

            <a href="index.php"    class="nav-link <?= isActivePage('index.php') ?>">Home</a>
            <a href="program.php"  class="nav-link <?= isActivePage('program.php') ?>">Program</a>
            <a href="speakers.php" class="nav-link <?= isActivePage('speakers.php') ?>">Speakers</a>
            <a href="venue.php"    class="nav-link <?= isActivePage('venue.php') ?>">Venue</a>
            <a href="faq.php"      class="nav-link <?= isActivePage('faq.php') ?>">FAQ</a>
            <a href="gallery.php"  class="nav-link <?= isActivePage('gallery.php') ?>">Gallery</a>
            <a href="contact.php"  class="nav-link <?= isActivePage('contact.php') ?>">Contact</a>

        </div>


        <!-- ACTIONS -->

        <div class="nav-actions">

            <button type="button" class="theme-btn" id="themeBtn" aria-label="Toggle dark mode">
                <span id="themeIcon">☾</span>
            </button>

            <a href="register.php" class="nav-register">
                Register Now
                <span class="arrow">→</span>
            </a>

            <button type="button" class="mobile-btn" id="mobileBtn"
                    aria-label="Open menu" aria-expanded="false">
                <span></span>
                <span></span>
                <span></span>
            </button>

        </div>

    </nav>


    <!-- MOBILE MENU -->

    <div class="mobile-menu" id="mobileMenu">

        <a href="index.php"    class="<?= isActivePage('index.php') ?>">Home</a>
        <a href="program.php"  class="<?= isActivePage('program.php') ?>">Program</a>
        <a href="speakers.php" class="<?= isActivePage('speakers.php') ?>">Speakers</a>
        <a href="venue.php"    class="<?= isActivePage('venue.php') ?>">Venue</a>
        <a href="faq.php"      class="<?= isActivePage('faq.php') ?>">FAQ</a>
        <a href="gallery.php"  class="<?= isActivePage('gallery.php') ?>">Gallery</a>
        <a href="contact.php"  class="<?= isActivePage('contact.php') ?>">Contact</a>

        <a href="register.php" class="mobile-register">Register Now →</a>

    </div>

</header>

<main>
