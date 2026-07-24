<?php
/*
This private page shows the signed-in customer's saved shopping cart.
The comments in this file use very easy English to explain the main steps.
*/
// This loads the common project setup before the page continues.
require_once __DIR__.'/includes/bootstrap.php';
// This allows only signed-in users to continue.
require_login();
$items=cart_items((int)current_user()['id']); $subtotal=cart_subtotal($items);
// These values are used in the page title and SEO meta tags.
$page_title ='Shopping Cart'; $page_description='Review and update products in your private cart.'; $page_keywords='shopping cart, private customer area'; $help_page='help/cart.php';
// This opens the common page template and main menu.
require APP_ROOT.'/includes/header.php';
?>

<!-- This heading tells the user what this page does. -->
<header class="page-heading"><h1>Shopping Cart</h1><p>Your selected options and quantities are saved in MySQL.</p></header>
<?php if(!$items): ?><div class="empty-state"><h2>Your cart is empty</h2><a class="button" href="<?= e(url('catalogue.php')) ?>">Browse products</a></div>
<?php else: ?>

<!-- This form collects information from the user. -->
<form class="form-card" action="<?= e(url('actions/update-cart.php')) ?>" method="post"><?= csrf_field() ?>
<?php foreach($items as $item): $options=json_decode($item['selected_options'],true)?:[]; ?>
<div class="cart-item"><img src="<?= e(url($item['image'])) ?>" alt="Photo of <?= e($item['name']) ?>"><div><h2><?= e($item['name']) ?></h2><?php foreach($options as $option): ?><p class="small-text"><?= e($option['group'].': '.$option['label']) ?></p><?php endforeach; ?><p><?= money((float)$item['unit_price']) ?> each</p></div><div class="cart-actions"><label for="qty-<?= (int)$item['id'] ?>">Quantity</label><input id="qty-<?= (int)$item['id'] ?>" name="quantity[<?= (int)$item['id'] ?>]" type="number" min="1" max="20" value="<?= (int)$item['quantity'] ?>"><button class="button-danger button-small" name="remove_id" value="<?= (int)$item['id'] ?>" data-confirm="Remove this item?">Remove</button></div></div>
<?php endforeach; ?>
<div class="form-actions"><button type="submit">Update cart</button></div></form>

<!-- This section groups related page information. -->
<section class="cart-summary panel"><h2>Cart total</h2><p class="price"><?= money($subtotal) ?></p><p>Tax and delivery are calculated at checkout.</p><a class="button" href="<?= e(url('checkout.php')) ?>">Continue to checkout</a></section>
<?php endif; ?>
<?php
// This closes the common page template and prints the footer.
require APP_ROOT.'/includes/footer.php';
?>
