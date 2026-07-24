<?php
/*
This page explains the TinyRoom Essentials business case and the main purpose of the project.
The comments in this file use very easy English to explain the main steps.
*/
// This loads the common project setup before the page continues.
require_once __DIR__.'/includes/bootstrap.php'; $page_title='About'; $page_description='Read the TinyRoom Essentials business case.'; $page_keywords='business case, student store, about'; $help_page='help/start.php';
// This opens the common page template and main menu.
require APP_ROOT.'/includes/header.php';
?>

<!-- This heading tells the user what this page does. -->
<header class="page-heading"><p><span class="badge">Business case</span></p><h1>About TinyRoom Essentials</h1></header>
<!-- This section groups related page information. -->
<section class="panel"><h2>Project description</h2><p>TinyRoom Essentials is an online store designed for students who live in a dorm, rented room, or small studio. Students often have limited space and a limited budget, so the store focuses on compact products for cooking, studying, storage, sleep, bathroom organization, and daily comfort. Visitors can search twenty products and read product information. Registered customers can choose options, save a shopping cart, complete a demonstration checkout, track orders, write ratings and reviews, update a profile, and send questions to an administrator. The administrator can manage products, orders, users, reviews, questions, themes, graphs, and website monitoring through a private dashboard. PHP creates the dynamic pages and MySQL stores the records.</p></section><section class="card-grid"><article class="card"><h2>Frontend</h2><p>HTML5, CSS, JavaScript, responsive menus, forms, APIs, a map, graphs and multimedia.</p></article><article class="card"><h2>Backend</h2><p>PHP sessions, authentication, prepared statements and a MySQL database.</p></article><article class="card"><h2>Safety</h2><p>Passwords are hashed, queries use prepared statements, and checkout does not collect real payment.</p></article></section>
<?php
// This closes the common page template and prints the footer.
require APP_ROOT.'/includes/footer.php';
?>
