<?php
/*
This private page validates delivery information and creates an order in MySQL.
The comments in this file use very easy English to explain the main steps.
*/
// This loads the common project setup before the page continues.
require_once __DIR__.'/includes/bootstrap.php';
// This allows only signed-in users to continue.
require_login();
$current=current_user(); $items=cart_items((int)$current['id']); if(!$items){ set_flash('info','Add a product before checkout.'); redirect('cart.php'); }
$errors=[];
// This part runs only after the user submits the form.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
 // This checks the hidden form security token.
 verify_csrf(); $name=trim($_POST['customer_name']??''); $phone=trim($_POST['phone']??''); $address=trim($_POST['address_line']??''); $city=trim($_POST['city']??''); $province=trim($_POST['province']??''); $postal=trim($_POST['postal_code']??''); $delivery=$_POST['delivery_method']??'standard'; $notes=trim($_POST['notes']??'');
 if(mb_strlen($name)<3||mb_strlen($address)<5||mb_strlen($city)<2||mb_strlen($province)<2||mb_strlen($postal)<3) $errors[]='Complete all required delivery fields.';
 if(!in_array($delivery,['pickup','standard','express'],true)) $delivery='standard';
 if(!$errors){
   $subtotal=cart_subtotal($items); $deliveryCost=match($delivery){'pickup'=>0.0,'express'=>14.99,default=>6.99}; $tax=($subtotal+$deliveryCost)*.13; $total=$subtotal+$deliveryCost+$tax; $orderNumber='TR-'.date('Ymd').'-'.strtoupper(bin2hex(random_bytes(3)));
   // This tries the database work and catches a problem safely.
   try { db()->beginTransaction(); $statement=db()->prepare('INSERT INTO orders (user_id,order_number,customer_name,email,phone,address_line,city,province,postal_code,delivery_method,status,subtotal,delivery_cost,tax,total,notes) VALUES (?,?,?,?,?,?,?,?,?,?,\'Pending\',?,?,?,?,?)'); $statement->execute([(int)$current['id'],$orderNumber,$name,$current['email'],$phone,$address,$city,$province,$postal,$delivery,$subtotal,$deliveryCost,$tax,$total,$notes]); $orderId=(int)db()->lastInsertId();
     $insert=db()->prepare('INSERT INTO order_items (order_id,product_id,product_name,quantity,selected_options,unit_price,line_total) VALUES (?,?,?,?,?,?,?)'); foreach($items as $item){$line=(float)$item['unit_price']*(int)$item['quantity']; $insert->execute([$orderId,(int)$item['product_id'],$item['name'],(int)$item['quantity'],$item['selected_options'],(float)$item['unit_price'],$line]); $stock=db()->prepare('UPDATE products SET stock_quantity=GREATEST(0,stock_quantity-?) WHERE id=?'); $stock->execute([(int)$item['quantity'],(int)$item['product_id']]);}
     $cartId=active_cart_id((int)$current['id'],false); $statement=db()->prepare("UPDATE carts SET status='converted' WHERE id=?"); $statement->execute([$cartId]); db()->commit(); set_flash('success','Your demonstration order was placed.'); redirect('order-detail.php?id='.$orderId);
   } catch(Throwable $error){ if(db()->inTransaction()) db()->rollBack(); $errors[]=database_message($error); }
 }
}
// These values are used in the page title and SEO meta tags.
$page_title ='Checkout'; $page_description='Complete a demonstration checkout and create an order.'; $page_keywords='checkout, PHP order, MySQL order'; $help_page='help/checkout.php';
// This opens the common page template and main menu.
require APP_ROOT.'/includes/header.php';
?>

<!-- This heading tells the user what this page does. -->
<header class="page-heading"><h1>Demonstration Checkout</h1><p>No real payment or card information is collected.</p></header>
<?php foreach($errors as $error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endforeach; ?>

<!-- This form collects information from the user. -->
<form class="form-card form-grid" method="post"><?= csrf_field() ?>
<div class="full"><label for="customer_name">Customer name</label><input id="customer_name" name="customer_name" value="<?= e($_POST['customer_name']??($current['first_name'].' '.$current['last_name'])) ?>" required></div>
<div><label for="phone">Phone</label><input id="phone" name="phone" value="<?= e($_POST['phone']??($current['phone']??'')) ?>"></div>
<div><label for="delivery_method">Delivery method</label><select id="delivery_method" name="delivery_method"><option value="pickup">Pickup - free</option><option value="standard" selected>Standard - $6.99</option><option value="express">Express - $14.99</option></select></div>
<div class="full"><label for="address_line">Delivery address</label><input id="address_line" name="address_line" value="<?= e($_POST['address_line']??'') ?>" required></div>
<div><label for="city">City</label><input id="city" name="city" value="<?= e($_POST['city']??($current['city']??'')) ?>" required></div>
<div><label for="province">Province</label><input id="province" name="province" value="<?= e($_POST['province']??($current['province']??'Ontario')) ?>" required></div>
<div><label for="postal_code">Postal code</label><input id="postal_code" name="postal_code" value="<?= e($_POST['postal_code']??($current['postal_code']??'')) ?>" required></div>
<div class="full"><label for="notes">Optional order note</label><textarea id="notes" name="notes" rows="4"><?= e($_POST['notes']??'') ?></textarea></div>
<div class="form-actions"><button type="submit" data-confirm="Place this demonstration order?">Place order</button><a class="button button-secondary" href="<?= e(url('cart.php')) ?>">Back to cart</a></div></form>
<?php
// This closes the common page template and prints the footer.
require APP_ROOT.'/includes/footer.php';
?>
