<?php
/*
This reusable administrator menu links to every private management page.
The comments in this file use very easy English to explain the main steps.
*/
?>
<aside class="admin-nav panel" aria-label="Administrator menu">
    <h2>Administrator</h2>
    <a href="<?= e(url('admin/index.php')) ?>">Dashboard</a>
    <a href="<?= e(url('admin/products.php')) ?>">Products</a>
    <a href="<?= e(url('admin/users.php')) ?>">Users</a>
    <a href="<?= e(url('admin/orders.php')) ?>">Orders</a>
    <a href="<?= e(url('admin/reviews.php')) ?>">Reviews</a>
    <a href="<?= e(url('admin/questions.php')) ?>">Questions</a>
    <a href="<?= e(url('admin/settings.php')) ?>">Theme settings</a>
    <a href="<?= e(url('admin/monitor.php')) ?>">Website monitor</a>
    <a href="<?= e(url('admin/documentation.php')) ?>">Admin help</a>
</aside>
