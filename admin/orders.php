<?php
/*
This private page lists all customer orders.
The comments in this file use very easy English to explain the main steps.
*/
// This loads the common project setup before the page continues.
require_once dirname(__DIR__).'/includes/bootstrap.php';
// This allows only the administrator to continue.
require_admin();
$status=trim($_GET['status']??'');$sql='SELECT o.*,u.first_name,u.last_name FROM orders o JOIN users u ON u.id=o.user_id';$params=[];if($status!==''){$sql.=' WHERE o.status=?';$params[]=$status;}$sql.=' ORDER BY o.created_at DESC';$statement=db()->prepare($sql);$statement->execute($params);$orders=$statement->fetchAll();
// These values are used in the page title and SEO meta tags.
$page_title ='Manage Orders'; $page_description='Administrator order status management.'; $page_keywords='admin orders, update order status'; $help_page='help/admin.php';
// This opens the common page template and main menu.
require APP_ROOT.'/includes/header.php';
?>

<!-- This heading tells the user what this page does. -->
<header class="page-heading"><h1>Manage Orders</h1></header><div class="dashboard-layout"><?php require APP_ROOT.'/admin/_nav.php'; ?><div>
<!-- This form collects information from the user. -->
<form class="filter-bar" method="get"><div><label for="status">Status</label><select id="status" name="status"><option value="">All statuses</option><?php foreach(['Pending','Confirmed','Preparing','Shipped','Delivered','Cancelled'] as $item): ?><option<?= selected($item,$status) ?>><?= e($item) ?></option><?php endforeach; ?></select></div><div class="form-actions"><button type="submit">Filter</button></div></form><div class="table-wrap">
<!-- This table shows database records in rows and columns. -->
<table><thead><tr><th>Order</th><th>Customer</th><th>Status</th><th>Total</th><th>Date</th><th>Manage</th></tr></thead><tbody><?php foreach($orders as $order): ?><tr><td><?= e($order['order_number']) ?></td><td><?= e($order['first_name'].' '.$order['last_name']) ?></td><td><span class="status-badge <?= e(order_status_class($order['status'])) ?>"><?= e($order['status']) ?></span></td><td><?= money((float)$order['total']) ?></td><td><?= e(date('M j, Y',strtotime($order['created_at']))) ?></td><td><a class="button button-small" href="<?= e(url('admin/order-edit.php?id='.$order['id'])) ?>">Update</a></td></tr><?php endforeach; ?></tbody></table></div></div></div>
<?php
// This closes the common page template and prints the footer.
require APP_ROOT.'/includes/footer.php';
?>
