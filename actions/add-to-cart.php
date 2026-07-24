<?php
/*
This action checks product options and adds one item to the signed-in customer's cart.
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

$productId = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
$quantity = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT) ?: 1;
$quantity = max(1, min(20, $quantity));

// This tries the database work and catches a problem safely.

try {
    $statement = db()->prepare('SELECT * FROM products WHERE id = ? AND is_active = 1 LIMIT 1');
    $statement->execute([$productId]);
    $product = $statement->fetch();

    if (!$product) {
        throw new RuntimeException('The selected product is not available.');
    }

    if ($quantity > (int)$product['stock_quantity']) {
        throw new RuntimeException('The requested quantity is larger than the available stock.');
    }

    $groups = product_options((int)$product['id']);
    $selected = [];
    $extraTotal = 0.0;

    foreach ($groups as $group) {
        $field = 'option_' . $group['id'];
        $valueId = filter_input(INPUT_POST, $field, FILTER_VALIDATE_INT);
        $choice = null;
        foreach ($group['values'] as $value) {
            if ((int)$value['id'] === (int)$valueId) {
                $choice = $value;
                break;
            }
        }
        if (!$choice) {
            throw new RuntimeException('Please choose one value for every product option.');
        }
        $selected[] = [
            'group' => $group['name'],
            'label' => $choice['label'],
            'extra_price' => (float)$choice['extra_price'],
        ];
        $extraTotal += (float)$choice['extra_price'];
    }

    $user = current_user();
    $cartId = active_cart_id((int)$user['id']);
    $unitPrice = (float)$product['price'] + $extraTotal;
    $selectedJson = json_encode($selected, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);

    $statement = db()->prepare(
        'INSERT INTO cart_items (cart_id,product_id,quantity,selected_options,unit_price)
         VALUES (?,?,?,?,?)'
    );
    $statement->execute([$cartId, $product['id'], $quantity, $selectedJson, $unitPrice]);

    set_flash('success', $product['name'] . ' was added to your cart.');
    redirect('cart.php');
} catch (Throwable $error) {
    set_flash('error', $error->getMessage());
    redirect('product.php?id=' . (int)$productId);
}
