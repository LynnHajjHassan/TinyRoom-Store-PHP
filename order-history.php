<?php
/*
This private page lists the signed-in customer's previous orders.
The comments in this file use very easy English to explain the main steps.
*/
// This loads the common project setup before the page continues.
require_once __DIR__.'/includes/bootstrap.php';
// This allows only signed-in users to continue.
require_login();
$statement=db()->prepare('SELECT * FROM orders WHERE user_id=? ORDER BY created_at DESC'); $statement->execute([(int)current_user()['id']]); $orders=$statement->fetchAll();
// These values are used in the page title and SEO meta tags.
$page_title ='Order History'; $page_description='View and track private TinyRoom orders.'; $page_keywords='order history, order tracking'; $help_page='help/orders.php';
// This opens the common page template and main menu.
require APP_ROOT.'/includes/header.php';
?>

<!-- This heading tells the user what this page does. -->
<header class="page-heading"><h1>Order History</h1><p>Open an order to see its items and current status.</p></header>
<?php if(!$orders): ?><div class="empty-state">You have not placed an order yet. <a href="<?= e(url('catalogue.php')) ?>">Browse the catalogue.</a></div>
<?php else: ?><div class="table-wrap">
<!-- This table shows database records in rows and columns. -->
<table><thead><tr><th>Order</th><th>Date</th><th>Status</th><th>Total</th><th>Open</th></tr></thead><tbody><?php foreach($orders as $order): ?><tr><td><?= e($order['order_number']) ?></td><td><?= e(date('M j, Y g:i A',strtotime($order['created_at']))) ?></td><td><span class="status-badge <?= e(order_status_class($order['status'])) ?>"><?= e($order['status']) ?></span></td><td><?= money((float)$order['total']) ?></td><td><a href="<?= e(url('order-detail.php?id='.$order['id'])) ?>">View details</a></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?>
<?php
// This closes the common page template and prints the footer.
require APP_ROOT.'/includes/footer.php';
?>
