<?php
/*
This public page explains how customers can ask questions after logging in.
The comments in this file use very easy English to explain the main steps.
*/
// This loads the common project setup before the page continues.
require_once __DIR__.'/includes/bootstrap.php'; $page_title='Contact'; $page_description='Contact TinyRoom Essentials through the private question service.'; $page_keywords='contact, customer service'; $help_page='help/account.php';
// This opens the common page template and main menu.
require APP_ROOT.'/includes/header.php';
?>

<!-- This heading tells the user what this page does. -->
<header class="page-heading"><h1>Contact and Support</h1></header>
<!-- This section groups related page information. -->
<section class="panel"><p>For privacy, customer questions are stored inside the user account instead of being sent by email.</p><?php if($user): ?><a class="button" href="<?= e(url('questions.php')) ?>">Open my questions</a><?php else: ?><a class="button" href="<?= e(url('login.php')) ?>">Log in to ask a question</a><?php endif; ?></section>
<?php
// This closes the common page template and prints the footer.
require APP_ROOT.'/includes/footer.php';
?>
