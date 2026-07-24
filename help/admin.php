<?php
/*
This help wiki page explains one part of the website in simple steps.
The comments in this file use very easy English to explain the main steps.
*/
// This loads the common project setup before the page continues.
require_once dirname(__DIR__) . '/includes/bootstrap.php';
// These values are used in the page title and SEO meta tags.
$page_title = 'Help: Administrator';
$page_description = 'Learn how to manage the website.';
$page_keywords = 'help wiki, user documentation, website instructions';
$help_page = 'help/start.php';
require APP_ROOT . '/includes/header.php';
?>

<!-- This menu helps the user open related pages. -->
<nav class="panel" aria-label="Help wiki menu"><strong>Help wiki:</strong> <a href="<?= e(url('help/start.php')) ?>">Start</a> · <a href="<?= e(url('help/catalogue.php')) ?>">Catalogue</a> · <a href="<?= e(url('help/account.php')) ?>">Accounts</a> · <a href="<?= e(url('help/cart.php')) ?>">Cart</a> · <a href="<?= e(url('help/checkout.php')) ?>">Checkout</a> · <a href="<?= e(url('help/orders.php')) ?>">Orders</a> · <a href="<?= e(url('help/tools.php')) ?>">Tools</a> · <a href="<?= e(url('help/media.php')) ?>">Media</a> · <a href="<?= e(url('help/admin.php')) ?>">Admin</a> · <a href="<?= e(url('help/update.php')) ?>">Update site</a></nav>

<!-- This heading tells the user what this page does. -->
<header class="page-heading"><h1><?= e($page_title) ?></h1><p><?= e($page_description) ?></p></header>

        
<!-- This section groups related page information. -->
<section class="help-grid"><article class="help-card"><h2>Dashboard</h2><p>See totals and interactive Chart.js graphs.</p></article><article class="help-card"><h2>Products</h2><p>Add, edit, hide and show records stored in MySQL.</p></article><article class="help-card"><h2>Users</h2><p>Disable or enable accounts.</p></article><article class="help-card"><h2>Orders</h2><p>Update customer tracking status.</p></article><article class="help-card"><h2>Reviews and questions</h2><p>Moderate reviews and answer private messages.</p></article><article class="help-card"><h2>Monitor</h2><p>Check database, PHP, files, images, video and API status.</p></article></section>
<?php
// This closes the common page template and prints the footer.
require APP_ROOT . '/includes/footer.php';
?>
