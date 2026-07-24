<?php
/*
This page has a dynamic JavaScript form that calculates an example product quote.
The comments in this file use very easy English to explain the main steps.
*/
// This loads the common project setup before the page continues.
require_once __DIR__.'/includes/bootstrap.php';
// These values are used in the page title and SEO meta tags.
$page_title ='Quote Calculator'; $page_description='Calculate a product quote with options, quantity and delivery.'; $page_keywords='dynamic quote form, JavaScript calculator'; $help_page='help/cart.php';
// This opens the common page template and main menu.
require APP_ROOT.'/includes/header.php';
?>

<!-- This heading tells the user what this page does. -->
<header class="page-heading"><p><span class="badge">Dynamic form 1</span></p><h1>Product Quote Calculator</h1><p>The form loads products from a PHP JSON endpoint and calculates the estimate with JavaScript.</p></header>

<!-- This form collects information from the user. -->
<form class="form-card form-grid" id="quote-form"><div class="full"><label for="quote-product">Product</label><select id="quote-product" required></select></div><div class="full form-grid" id="quote-options"></div><div><label for="quote-quantity">Quantity</label><input id="quote-quantity" type="number" min="1" max="20" value="1" required></div><div><label for="quote-delivery">Delivery</label><select id="quote-delivery"><option value="0">Pickup - free</option><option value="6.99">Standard - $6.99</option><option value="14.99">Express - $14.99</option></select></div><div class="form-actions"><button type="submit">Calculate quote</button></div></form>

<!-- This section groups related page information. -->
<section class="panel" id="quote-result" aria-live="polite"></section><script src="<?= e(url('js/store-tools.js')) ?>" defer></script>
<?php
// This closes the common page template and prints the footer.
require APP_ROOT.'/includes/footer.php';
?>
