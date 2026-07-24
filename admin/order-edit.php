<?php
/*
This private form changes the status of one order.
The comments in this file use very easy English to explain the main steps.
*/
// This loads the common project setup before the page continues.
require_once dirname(__DIR__).'/includes/bootstrap.php';
// This allows only the administrator to continue.
require_admin();
$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT)?:filter_input(INPUT_POST,'id',FILTER_VALIDATE_INT);$statement=db()->prepare('SELECT * FROM orders WHERE id=?');$statement->execute([$id]);$order=$statement->fetch();if(!$order)exit('Order not found.');
// This part runs only after the user submits the form.
if ($_SERVER['REQUEST_METHOD'] === 'POST'){verify_csrf();$status=$_POST['status']??'Pending';if(!in_array($status,['Pending','Confirmed','Preparing','Shipped','Delivered','Cancelled'],true))$status='Pending';$statement=db()->prepare('UPDATE orders SET status=? WHERE id=?');$statement->execute([$status,$id]);set_flash('success','The order status was updated.');redirect('admin/orders.php');}
// These values are used in the page title and SEO meta tags.
$page_title ='Update Order'; $page_description='Change the status of a customer order.'; $page_keywords='order status admin'; $help_page='help/admin.php';
// This opens the common page template and main menu.
require APP_ROOT.'/includes/header.php';
?>

<!-- This heading tells the user what this page does. -->
<header class="page-heading"><h1>Update <?= e($order['order_number']) ?></h1></header><div class="dashboard-layout"><?php require APP_ROOT.'/admin/_nav.php'; ?><div>
<!-- This form collects information from the user. -->
<form class="form-card" method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$id ?>"><label for="status">Order status</label><select id="status" name="status"><?php foreach(['Pending','Confirmed','Preparing','Shipped','Delivered','Cancelled'] as $item): ?><option<?= selected($item,$order['status']) ?>><?= e($item) ?></option><?php endforeach; ?></select><div class="form-actions"><button type="submit">Save status</button><a class="button button-secondary" href="<?= e(url('order-detail.php?id='.$id)) ?>">View full order</a></div></form></div></div>
<?php
// This closes the common page template and prints the footer.
require APP_ROOT.'/includes/footer.php';
?>
