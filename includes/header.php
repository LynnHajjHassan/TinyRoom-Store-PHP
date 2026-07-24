<?php
/*
This common template prints the SEO head, logo, menu, theme selector, and page opening.
The comments in this file use very easy English to explain the main steps.
*/

// These values are used in the page title and SEO meta tags.

$page_title = $page_title ?? 'Page';
$page_description = $page_description ?? 'TinyRoom Essentials student store.';
$page_keywords = $page_keywords ?? 'student store, small room, PHP, MySQL';
$help_page = $help_page ?? 'help/start.php';
$extra_head = $extra_head ?? '';
$user = current_user();
$theme = current_theme();
$flashes = take_flashes();
?>
<!DOCTYPE html>
<html lang="en" data-theme="<?= e($theme) ?>">
<head>
    <!-- This tells the browser how to read the page. -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- These tags help search engines understand this page. -->
    <title><?= e($page_title) ?> | <?= e(APP_NAME) ?></title>
    <meta name="description" content="<?= e($page_description) ?>">
    <meta name="keywords" content="<?= e($page_keywords) ?>">
    <meta name="author" content="Lynn">
    <meta name="robots" content="index, follow">
    <meta property="og:title" content="<?= e($page_title) ?> | <?= e(APP_NAME) ?>">
    <meta property="og:description" content="<?= e($page_description) ?>">
    <meta property="og:type" content="website">

    <link rel="icon" href="<?= e(url('images/favicon.svg')) ?>" type="image/svg+xml">
    <link rel="stylesheet" href="<?= e(url('css/base.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('css/theme-' . $theme . '.css')) ?>">
    <?= $extra_head ?>
    <script src="<?= e(url('js/site.js')) ?>" defer></script>
</head>
<body>
<a class="skip-link" href="#main-content">Skip to main content</a>


<!-- This heading tells the user what this page does. -->
<header class="site-header">
    <div class="header-inner">
        <a class="brand" href="<?= e(url('index.php')) ?>" aria-label="TinyRoom Essentials home">
            <img src="<?= e(url('images/logo.svg')) ?>" alt="TinyRoom Essentials">
        </a>

        <button class="menu-button" id="menu-button" type="button"
                aria-expanded="false" aria-controls="main-navigation">Menu</button>

        
<!-- This menu helps the user open related pages. -->
<nav class="main-nav" id="main-navigation" aria-label="Main menu">
            <a<?= page_is('index.php') ? ' class="active"' : '' ?> href="<?= e(url('index.php')) ?>">Home</a>
            <a<?= page_is('catalogue.php') || page_is('product.php') ? ' class="active"' : '' ?> href="<?= e(url('catalogue.php')) ?>">Catalogue</a>
            <a<?= page_is('quote.php') ? ' class="active"' : '' ?> href="<?= e(url('quote.php')) ?>">Quote</a>
            <a<?= page_is('recommender.php') ? ' class="active"' : '' ?> href="<?= e(url('recommender.php')) ?>">Find a Product</a>
            <a<?= page_is('map.php') ? ' class="active"' : '' ?> href="<?= e(url('map.php')) ?>">Map</a>
            <a<?= page_is('about.php') ? ' class="active"' : '' ?> href="<?= e(url('about.php')) ?>">About</a>
        </nav>

        <div class="header-tools">
            
<!-- This form collects information from the user. -->
<form class="theme-form" action="<?= e(url('actions/set-theme.php')) ?>" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="return_to" value="<?= e(ltrim($_SERVER['REQUEST_URI'] ?? 'index.php', '/')) ?>">
                <label class="visually-hidden" for="theme-select">Website theme</label>
                <select id="theme-select" name="theme" aria-label="Choose website theme" data-auto-submit>
                    <option value="regular"<?= selected('regular', $theme) ?>>Regular</option>
                    <option value="cozy"<?= selected('cozy', $theme) ?>>Cozy</option>
                    <option value="night"<?= selected('night', $theme) ?>>Night Study</option>
                </select>
            </form>

            <?php if ($user): ?>
                <a href="<?= e(url('cart.php')) ?>">Cart (<?= cart_count() ?>)</a>
                <a href="<?= e(url('profile.php')) ?>">Profile</a>
                <?php if ($user['role'] === 'admin'): ?>
                    <a class="admin-link" href="<?= e(url('admin/index.php')) ?>">Admin</a>
                <?php endif; ?>
                
<!-- This form collects information from the user. -->
<form class="inline-form" action="<?= e(url('actions/logout.php')) ?>" method="post">
                    <?= csrf_field() ?>
                    <button class="link-button" type="submit">Log out</button>
                </form>
            <?php else: ?>
                <a href="<?= e(url('login.php')) ?>">Log in</a>
                <a href="<?= e(url('register.php')) ?>">Register</a>
            <?php endif; ?>

            <a class="help-link" href="<?= e(url($help_page)) ?>">Help</a>
        </div>
    </div>
</header>

<main id="main-content" class="site-main">
    <?php if (!db_is_configured()): ?>
        <div class="alert alert-warning">
            The database password is not set yet. Follow INSTALLATION.md, then edit
            <code>config/config.php</code>.
        </div>
    <?php endif; ?>

    <?php foreach ($flashes as $flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
    <?php endforeach; ?>
