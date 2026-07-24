<?php
/*
This page gives the user an interactive step-by-step website tutorial.
The comments in this file use very easy English to explain the main steps.
*/
// This loads the common project setup before the page continues.
require_once __DIR__.'/includes/bootstrap.php'; $page_title='Interactive Training'; $page_description='Learn how to use the store one step at a time.'; $page_keywords='interactive user training, step-by-step guide'; $help_page='help/start.php';
// This opens the common page template and main menu.
require APP_ROOT.'/includes/header.php';
?>

<!-- This heading tells the user what this page does. -->
<header class="page-heading"><p><span class="badge">Interactive user training</span></p><h1>How to Use the Store</h1><p id="training-counter"></p></header>
<!-- This section groups related page information. -->
<section class="panel"><article class="training-step"><h2>1. Create an account</h2><p>Open Register, enter your information, and choose a password with at least ten characters.</p></article><article class="training-step"><h2>2. Search the catalogue</h2><p>Use the search box and category list to find a useful product.</p></article><article class="training-step"><h2>3. Choose options</h2><p>Open a product and choose one value from each option group.</p></article><article class="training-step"><h2>4. Use the cart</h2><p>Add the item, change its quantity, or remove it before checkout.</p></article><article class="training-step"><h2>5. Place an order</h2><p>Complete the demonstration checkout. Do not enter real card information because the site does not request it.</p></article><article class="training-step"><h2>6. Track and review</h2><p>Open Order History to track the status. Return to a product page to write a review.</p></article><div class="form-actions"><button id="training-back" type="button">Previous step</button><button id="training-next" type="button">Next step</button></div></section>
<?php
// This closes the common page template and prints the footer.
require APP_ROOT.'/includes/footer.php';
?>
