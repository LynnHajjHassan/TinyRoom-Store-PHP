<?php
/*
This help wiki page explains one part of the website in simple steps.
The comments in this file use very easy English to explain the main steps.
*/
// This loads the common project setup before the page continues.
require_once dirname(__DIR__) . '/includes/bootstrap.php';
// These values are used in the page title and SEO meta tags.
$page_title = 'Help: Getting Started';
$page_description = 'Learn the main parts of the TinyRoom website.';
$page_keywords = 'help wiki, user documentation, website instructions';
$help_page = 'help/start.php';
require APP_ROOT . '/includes/header.php';
?>

<!-- This menu helps the user open related pages. -->
<nav class="panel" aria-label="Help wiki menu"><strong>Help wiki:</strong> <a href="<?= e(url('help/start.php')) ?>">Start</a> · <a href="<?= e(url('help/catalogue.php')) ?>">Catalogue</a> · <a href="<?= e(url('help/account.php')) ?>">Accounts</a> · <a href="<?= e(url('help/cart.php')) ?>">Cart</a> · <a href="<?= e(url('help/checkout.php')) ?>">Checkout</a> · <a href="<?= e(url('help/orders.php')) ?>">Orders</a> · <a href="<?= e(url('help/tools.php')) ?>">Tools</a> · <a href="<?= e(url('help/media.php')) ?>">Media</a> · <a href="<?= e(url('help/admin.php')) ?>">Admin</a> · <a href="<?= e(url('help/update.php')) ?>">Update site</a></nav>

<!-- This heading tells the user what this page does. -->
<header class="page-heading"><h1><?= e($page_title) ?></h1><p><?= e($page_description) ?></p></header>

        
<!-- This section groups related page information. -->
<section class="help-grid">
            <article class="help-card"><h2>Public area</h2><p>Visitors can open Home, Catalogue, Product, About, Map, Weather, Currency and Media pages.</p></article>
            <article class="help-card"><h2>Private area</h2><p>Register or log in to use the profile, cart, checkout, orders, verified-purchase reviews and questions.</p></article>
            <article class="help-card"><h2>Administrator area</h2><p>The administrator can manage records, accounts, orders, reviews, themes, graphs and monitoring.</p></article>
            <article class="help-card"><h2>Theme selector</h2><p>Choose Regular, Cozy or Night Study. The choice is saved for the visitor or account.</p></article>
            <article class="help-card"><h2>Page help</h2><p>The Help link in the header opens the topic connected to the page you are using.</p></article>
        </section>
<?php
// This closes the common page template and prints the footer.
require APP_ROOT . '/includes/footer.php';
?>
