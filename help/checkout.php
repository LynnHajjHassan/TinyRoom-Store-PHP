<?php
/*
This help wiki page explains one part of the website in simple steps.
The comments in this file use very easy English to explain the main steps.
*/
// This loads the common project setup before the page continues.
require_once dirname(__DIR__) . '/includes/bootstrap.php';
// These values are used in the page title and SEO meta tags.
$page_title = 'Help: Checkout';
$page_description = 'Learn how the demonstration checkout works.';
$page_keywords = 'help wiki, user documentation, website instructions';
$help_page = 'help/start.php';
require APP_ROOT . '/includes/header.php';
?>

<!-- This menu helps the user open related pages. -->
<nav class="panel" aria-label="Help wiki menu"><strong>Help wiki:</strong> <a href="<?= e(url('help/start.php')) ?>">Start</a> · <a href="<?= e(url('help/catalogue.php')) ?>">Catalogue</a> · <a href="<?= e(url('help/account.php')) ?>">Accounts</a> · <a href="<?= e(url('help/cart.php')) ?>">Cart</a> · <a href="<?= e(url('help/checkout.php')) ?>">Checkout</a> · <a href="<?= e(url('help/orders.php')) ?>">Orders</a> · <a href="<?= e(url('help/tools.php')) ?>">Tools</a> · <a href="<?= e(url('help/media.php')) ?>">Media</a> · <a href="<?= e(url('help/admin.php')) ?>">Admin</a> · <a href="<?= e(url('help/update.php')) ?>">Update site</a></nav>

<!-- This heading tells the user what this page does. -->
<header class="page-heading"><h1><?= e($page_title) ?></h1><p><?= e($page_description) ?></p></header>

        
<!-- This section groups related page information. -->
<section class="panel"><ol><li>Review the cart.</li><li>Enter a delivery name and address.</li><li>Choose pickup, standard or express delivery.</li><li>Add an optional note.</li><li>Select Place order.</li></ol><p><strong>Important:</strong> The site never requests real card information. This is a class demonstration.</p></section>
<?php
// This closes the common page template and prints the footer.
require APP_ROOT . '/includes/footer.php';
?>
