<?php
/*
This page shows the currency form. JavaScript calls the Frankfurter API.
The comments in this file use very easy English to explain the main steps.
*/
// This loads the common project setup before the page continues.
require_once __DIR__.'/includes/bootstrap.php'; $page_title='Currency Converter'; $page_description='Convert Canadian dollars using Frankfurter.'; $page_keywords='currency API, CAD conversion'; $help_page='help/tools.php';
// This opens the common page template and main menu.
require APP_ROOT.'/includes/header.php';
?>

<!-- This heading tells the user what this page does. -->
<header class="page-heading"><p><span class="badge">Frankfurter service</span></p><h1>CAD Currency Converter</h1></header>
<!-- This form collects information from the user. -->
<form class="form-card form-grid" id="currency-form"><div><label for="currency-amount">Amount in CAD</label><input id="currency-amount" type="number" min=".01" step=".01" value="50" required></div><div><label for="currency-target">Target currency</label><select id="currency-target"><option>USD</option><option>EUR</option><option>GBP</option><option>JPY</option><option>KRW</option></select></div><div class="form-actions"><button type="submit">Convert</button></div></form>
<!-- This section groups related page information. -->
<section class="panel" id="currency-result" aria-live="polite"></section><script src="<?= e(url('js/apis.js')) ?>" defer></script>
<?php
// This closes the common page template and prints the footer.
require APP_ROOT.'/includes/footer.php';
?>
