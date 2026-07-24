<?php
/*
This private page gives simple instructions for administrator tasks.
The comments in this file use very easy English to explain the main steps.
*/
// This loads the common project setup before the page continues.
require_once dirname(__DIR__).'/includes/bootstrap.php';require_admin();$page_title='Admin Documentation';$page_description='Learn how to manage TinyRoom Essentials.';$page_keywords='admin documentation';$help_page='help/admin.php';require APP_ROOT.'/includes/header.php';
?>

<!-- This heading tells the user what this page does. -->
<header class="page-heading"><h1>Administrator Documentation</h1></header><div class="dashboard-layout"><?php require APP_ROOT.'/admin/_nav.php'; ?><div class="help-grid"><article class="help-card"><h2>Products</h2><p>Open Products to add, edit, hide or show a product. Every new product form asks for two option groups.</p></article><article class="help-card"><h2>Users</h2><p>Open Users to disable or enable an account. A disabled user cannot log in.</p></article><article class="help-card"><h2>Orders</h2><p>Open Orders to change Pending, Confirmed, Preparing, Shipped, Delivered or Cancelled.</p></article><article class="help-card"><h2>Reviews</h2><p>Hide a review if it is not appropriate. It stays in the database for administration.</p></article><article class="help-card"><h2>Questions</h2><p>Read a customer message, write a response and change its status.</p></article><article class="help-card"><h2>Monitoring</h2><p>Use the monitor page to check MySQL, files, PHP features and the two public APIs.</p></article></div></div></div>
<?php
// This closes the common page template and prints the footer.
require APP_ROOT.'/includes/footer.php';
?>
