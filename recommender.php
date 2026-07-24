<?php
/*
This page has a dynamic form that recommends products from the MySQL catalogue.
The comments in this file use very easy English to explain the main steps.
*/
// This loads the common project setup before the page continues.
require_once __DIR__.'/includes/bootstrap.php';
// These values are used in the page title and SEO meta tags.
$page_title ='Product Finder'; $page_description='Use an interactive form to find a matching student product.'; $page_keywords='product recommendation form, MySQL products'; $help_page='help/catalogue.php';
// This opens the common page template and main menu.
require APP_ROOT.'/includes/header.php';
?>

<!-- This heading tells the user what this page does. -->
<header class="page-heading"><p><span class="badge">Dynamic form 2</span></p><h1>Find My Product</h1><p>Choose a category, budget and main need.</p></header>

<!-- This form collects information from the user. -->
<form class="form-card form-grid" id="recommendation-form"><div><label for="need-category">Category</label><select id="need-category"><option value="Any">Any category</option><option>Kitchen</option><option>Study</option><option>Storage</option><option>Bedroom</option><option>Bathroom</option><option>Comfort</option></select></div><div><label for="need-budget">Maximum budget</label><select id="need-budget"><option value="25">$25</option><option value="40">$40</option><option value="60">$60</option><option value="100">$100</option></select></div><div class="full"><label for="main-priority">Main need</label><select id="main-priority"><option value="organization">Organization</option><option value="comfort">Comfort</option><option value="cooking">Cooking</option><option value="study">Studying</option></select></div><div class="form-actions"><button type="submit">Show matches</button></div></form>

<!-- This section groups related page information. -->
<section class="product-grid" id="recommendation-result" aria-live="polite"></section><script src="<?= e(url('js/store-tools.js')) ?>" defer></script>
<?php
// This closes the common page template and prints the footer.
require APP_ROOT.'/includes/footer.php';
?>
