<?php
/*
This private page shows one order and all of its saved order items.
The comments in this file use very easy English to explain the main steps.
*/
// This loads the common project setup before the page continues.
require_once __DIR__.'/includes/bootstrap.php';
// This allows only signed-in users to continue.
require_login();
$orderId=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT); $user=current_user();
$sql='SELECT * FROM orders WHERE id=?'.($user['role']==='admin'?'':' AND user_id=?').' LIMIT 1'; $statement=db()->prepare($sql); $params=[$orderId]; if($user['role']!=='admin')$params[]=(int)$user['id']; $statement->execute($params); $order=$statement->fetch();
if(!$order){http_response_code(404); exit('The order could not be found.');}
$statement=db()->prepare('SELECT * FROM order_items WHERE order_id=? ORDER BY id'); $statement->execute([$orderId]); $items=$statement->fetchAll();
// These values are used in the page title and SEO meta tags.
$page_title ='Order '.$order['order_number']; $page_description='View order status and items.'; $page_keywords='order detail, order tracking'; $help_page='help/orders.php';
// This opens the common page template and main menu.
require APP_ROOT.'/includes/header.php';
?>

<!-- This heading tells the user what this page does. -->
<header class="page-heading"><p><span class="status-badge <?= e(order_status_class($order['status'])) ?>"><?= e($order['status']) ?></span></p><h1><?= e($order['order_number']) ?></h1><p>Placed <?= e(date('F j, Y \a\t g:i A',strtotime($order['created_at']))) ?></p></header>

<!-- This section groups related page information. -->
<section class="card-grid"><article class="card"><h2>Delivery</h2><p><?= e($order['customer_name']) ?><br><?= e($order['address_line']) ?><br><?= e($order['city'].', '.$order['province'].' '.$order['postal_code']) ?></p><p>Method: <?= e(ucfirst($order['delivery_method'])) ?></p></article><article class="card"><h2>Tracking</h2><p>Current status: <strong><?= e($order['status']) ?></strong></p><p>Last updated: <?= e(date('M j, Y g:i A',strtotime($order['updated_at']))) ?></p></article><article class="card"><h2>Total</h2><p>Subtotal: <?= money((float)$order['subtotal']) ?></p><p>Delivery: <?= money((float)$order['delivery_cost']) ?></p><p>Tax: <?= money((float)$order['tax']) ?></p><p class="price"><?= money((float)$order['total']) ?></p></article></section>
<h2 class="section-heading">Order items</h2><div class="table-wrap">
<!-- This table shows database records in rows and columns. -->
<table><thead><tr><th>Product</th><th>Options</th><th>Quantity</th><th>Price</th><th>Total</th></tr></thead><tbody><?php foreach($items as $item): $opts=json_decode($item['selected_options'],true)?:[]; ?><tr><td><?= e($item['product_name']) ?></td><td><?php foreach($opts as $opt): ?><?= e($opt['group'].': '.$opt['label']) ?><br><?php endforeach; ?></td><td><?= (int)$item['quantity'] ?></td><td><?= money((float)$item['unit_price']) ?></td><td><?= money((float)$item['line_total']) ?></td></tr><?php endforeach; ?></tbody></table></div>
<?php if($order['notes']): ?>
<!-- This section groups related page information. -->
<section class="panel"><h2>Order note</h2><p><?= nl2br(e($order['notes'])) ?></p></section><?php endif; ?>
<?php
// This closes the common page template and prints the footer.
require APP_ROOT.'/includes/footer.php';
?>
