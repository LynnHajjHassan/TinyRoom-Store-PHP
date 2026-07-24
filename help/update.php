<?php
/*
This help wiki page explains one part of the website in simple steps.
The comments in this file use very easy English to explain the main steps.
*/
// This loads the common project setup before the page continues.
require_once dirname(__DIR__) . '/includes/bootstrap.php';
// These values are used in the page title and SEO meta tags.
$page_title = 'Help: Updating Website Content';
$page_description = 'Simple instructions for a non-programmer to update products and media.';
$page_keywords = 'help wiki, user documentation, website instructions';
$help_page = 'help/start.php';
require APP_ROOT . '/includes/header.php';
?>

<!-- This menu helps the user open related pages. -->
<nav class="panel" aria-label="Help wiki menu"><strong>Help wiki:</strong> <a href="<?= e(url('help/start.php')) ?>">Start</a> · <a href="<?= e(url('help/catalogue.php')) ?>">Catalogue</a> · <a href="<?= e(url('help/account.php')) ?>">Accounts</a> · <a href="<?= e(url('help/cart.php')) ?>">Cart</a> · <a href="<?= e(url('help/checkout.php')) ?>">Checkout</a> · <a href="<?= e(url('help/orders.php')) ?>">Orders</a> · <a href="<?= e(url('help/tools.php')) ?>">Tools</a> · <a href="<?= e(url('help/media.php')) ?>">Media</a> · <a href="<?= e(url('help/admin.php')) ?>">Admin</a> · <a href="<?= e(url('help/update.php')) ?>">Update site</a></nav>

<!-- This heading tells the user what this page does. -->
<header class="page-heading"><h1><?= e($page_title) ?></h1><p><?= e($page_description) ?></p></header>

        
<!-- This section groups related page information. -->
<section class="panel">
            <h2>Update a product</h2><ol><li>Log in as administrator.</li><li>Open Admin, then Products.</li><li>Select Edit.</li><li>Change the record and two option groups.</li><li>Select Save product.</li></ol>
            <h2>Add a product</h2><ol><li>Put its copyright-free image in the images folder.</li><li>Open Admin, Products and Add a product.</li><li>Enter the image path, such as <code>images/new-product.jpg</code>.</li><li>Enter two option groups with two choices each.</li></ol>
            <h2>Replace video or audio</h2><ol><li>Upload the replacement file into the media folder.</li><li>Keep the same file name, or update <code>media.php</code>.</li><li>Use MP4 for video and WAV, MP3 or OGG for audio.</li></ol>
            <h2>Database backup</h2><p>Use phpMyAdmin Export before making a large change.</p>
        </section>
<?php
// This closes the common page template and prints the footer.
require APP_ROOT . '/includes/footer.php';
?>
