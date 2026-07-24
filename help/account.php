<?php
/*
This help wiki page explains one part of the website in simple steps.
The comments in this file use very easy English to explain the main steps.
*/
// This loads the common project setup before the page continues.
require_once dirname(__DIR__) . '/includes/bootstrap.php';
// These values are used in the page title and SEO meta tags.
$page_title = 'Help: Accounts and Questions';
$page_description = 'Learn how registration, profiles and support requests work.';
$page_keywords = 'help wiki, user documentation, website instructions';
$help_page = 'help/start.php';
require APP_ROOT . '/includes/header.php';
?>

<!-- This menu helps the user open related pages. -->
<nav class="panel" aria-label="Help wiki menu"><strong>Help wiki:</strong> <a href="<?= e(url('help/start.php')) ?>">Start</a> · <a href="<?= e(url('help/catalogue.php')) ?>">Catalogue</a> · <a href="<?= e(url('help/account.php')) ?>">Accounts</a> · <a href="<?= e(url('help/cart.php')) ?>">Cart</a> · <a href="<?= e(url('help/checkout.php')) ?>">Checkout</a> · <a href="<?= e(url('help/orders.php')) ?>">Orders</a> · <a href="<?= e(url('help/tools.php')) ?>">Tools</a> · <a href="<?= e(url('help/media.php')) ?>">Media</a> · <a href="<?= e(url('help/admin.php')) ?>">Admin</a> · <a href="<?= e(url('help/update.php')) ?>">Update site</a></nav>

<!-- This heading tells the user what this page does. -->
<header class="page-heading"><h1><?= e($page_title) ?></h1><p><?= e($page_description) ?></p></header>

        
<!-- This section groups related page information. -->
<section class="help-grid"><article class="help-card"><h2>Register</h2><p>Enter your name, email and a password with at least ten characters.</p></article><article class="help-card"><h2>Log in</h2><p>Use the same email and password to open private pages.</p></article><article class="help-card"><h2>Profile</h2><p>Add phone, city, province and postal code to make checkout faster.</p></article><article class="help-card"><h2>Questions</h2><p>Send a private question and return later to read the administrator response.</p></article><article class="help-card"><h2>Disabled account</h2><p>A disabled account cannot log in. Contact the website administrator.</p></article></section>
<?php
// This closes the common page template and prints the footer.
require APP_ROOT . '/includes/footer.php';
?>
