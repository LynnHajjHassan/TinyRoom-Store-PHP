<?php
/*
This private page lists product records and gives the administrator editing controls.
The comments in this file use very easy English to explain the main steps.
*/
// This loads the common project setup before the page continues.
require_once dirname(__DIR__).'/includes/bootstrap.php';
// This allows only the administrator to continue.
require_admin();
$products=db()->query('SELECT * FROM products ORDER BY id')->fetchAll();
// These values are used in the page title and SEO meta tags.
$page_title ='Manage Products'; $page_description='Add, edit and hide MySQL product records.'; $page_keywords='admin products, CRUD'; $help_page='help/admin.php';
// This opens the common page template and main menu.
require APP_ROOT.'/includes/header.php';
?>

<!-- This heading tells the user what this page does. -->
<header class="page-heading"><h1>Manage Products</h1></header><div class="dashboard-layout"><?php require APP_ROOT.'/admin/_nav.php'; ?><div><p><a class="button" href="<?= e(url('admin/product-edit.php')) ?>">Add a product</a></p><div class="table-wrap">
<!-- This table shows database records in rows and columns. -->
<table><thead><tr><th>ID</th><th>Product</th><th>Category</th><th>Price</th><th>Stock</th><th>Status</th><th>Actions</th></tr></thead><tbody><?php foreach($products as $product): ?><tr><td><?= (int)$product['id'] ?></td><td><?= e($product['name']) ?></td><td><?= e($product['category']) ?></td><td><?= money((float)$product['price']) ?></td><td><?= (int)$product['stock_quantity'] ?></td><td><?= (bool)$product['is_active']?'Visible':'Hidden' ?></td><td class="actions"><a class="button button-small" href="<?= e(url('admin/product-edit.php?id='.$product['id'])) ?>">Edit</a>
<!-- This form collects information from the user. -->
<form class="inline-form" action="<?= e(url('admin/product-toggle.php')) ?>" method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$product['id'] ?>"><button class="button-small button-secondary" type="submit"><?= (bool)$product['is_active']?'Hide':'Show' ?></button></form></td></tr><?php endforeach; ?></tbody></table></div></div></div>
<?php
// This closes the common page template and prints the footer.
require APP_ROOT.'/includes/footer.php';
?>
