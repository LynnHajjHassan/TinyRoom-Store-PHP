<?php
/*
This action changes quantities or removes items from the shopping cart.
The comments in this file use very easy English to explain the main steps.
*/
// This loads the common project setup before the page continues.
require_once dirname(__DIR__) . '/includes/bootstrap.php';
// This allows only signed-in users to continue.
require_login();
// This action must come from a submitted form.
require_post();
// This checks the hidden form security token.
verify_csrf();

$user = current_user();
$cartId = active_cart_id((int)$user['id'], false);
if (!$cartId) {
    redirect('cart.php');
}

$removeId = filter_input(INPUT_POST, 'remove_id', FILTER_VALIDATE_INT);
if ($removeId) {
    $statement = db()->prepare('DELETE FROM cart_items WHERE id = ? AND cart_id = ?');
    $statement->execute([$removeId, $cartId]);
    set_flash('success', 'The item was removed from your cart.');
    redirect('cart.php');
}

$quantities = $_POST['quantity'] ?? [];
if (is_array($quantities)) {
    $statement = db()->prepare('UPDATE cart_items SET quantity = ? WHERE id = ? AND cart_id = ?');
    foreach ($quantities as $itemId => $quantity) {
        $quantity = max(1, min(20, (int)$quantity));
        $statement->execute([$quantity, (int)$itemId, $cartId]);
    }
}

set_flash('success', 'Your cart was updated.');
redirect('cart.php');
