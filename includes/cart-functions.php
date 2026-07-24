<?php
/*
This file has reusable MySQL functions for carts, cart items, and product options.
The comments in this file use very easy English to explain the main steps.
*/

function active_cart_id(int $userId, bool $create = true): ?int
{
    $statement = db()->prepare(
        "SELECT id FROM carts WHERE user_id = ? AND status = 'active' ORDER BY id DESC LIMIT 1"
    );
    $statement->execute([$userId]);
    $cartId = $statement->fetchColumn();

    if ($cartId !== false) {
        return (int)$cartId;
    }

    if (!$create) {
        return null;
    }

    $statement = db()->prepare("INSERT INTO carts (user_id,status) VALUES (?, 'active')");
    $statement->execute([$userId]);
    return (int)db()->lastInsertId();
}


/*
This reads all items in one customer's active cart.
*/
function cart_items(int $userId): array
{
    $cartId = active_cart_id($userId, false);
    if (!$cartId) {
        return [];
    }

    $statement = db()->prepare(
        'SELECT ci.*, p.name, p.image, p.stock_quantity
         FROM cart_items ci
         JOIN products p ON p.id = ci.product_id
         WHERE ci.cart_id = ?
         ORDER BY ci.id DESC'
    );
    $statement->execute([$cartId]);
    return $statement->fetchAll();
}


/*
This counts the total quantity shown beside the Cart menu link.
*/
function cart_count(): int
{
    $user = current_user();
    if (!$user) {
        return 0;
    }

    // This tries the database work and catches a problem safely.

    try {
        $cartId = active_cart_id((int)$user['id'], false);
        if (!$cartId) {
            return 0;
        }

        $statement = db()->prepare('SELECT COALESCE(SUM(quantity),0) FROM cart_items WHERE cart_id = ?');
        $statement->execute([$cartId]);
        return (int)$statement->fetchColumn();
    } catch (Throwable $error) {
        return 0;
    }
}


/*
This adds the price of every cart item before tax and delivery.
*/
function cart_subtotal(array $items): float
{
    $total = 0.0;
    foreach ($items as $item) {
        $total += (float)$item['unit_price'] * (int)$item['quantity'];
    }
    return $total;
}


/*
This reads product option groups and choices from MySQL.
*/
function product_options(int $productId): array
{
    $statement = db()->prepare(
        'SELECT g.id AS group_id, g.name AS group_name,
                v.id AS value_id, v.label, v.extra_price
         FROM product_option_groups g
         JOIN product_option_values v ON v.group_id = g.id
         WHERE g.product_id = ?
         ORDER BY g.sort_order, g.id, v.sort_order, v.id'
    );
    $statement->execute([$productId]);

    $groups = [];
    foreach ($statement->fetchAll() as $row) {
        $groupId = (int)$row['group_id'];
        if (!isset($groups[$groupId])) {
            $groups[$groupId] = [
                'id' => $groupId,
                'name' => $row['group_name'],
                'values' => [],
            ];
        }
        $groups[$groupId]['values'][] = [
            'id' => (int)$row['value_id'],
            'label' => $row['label'],
            'extra_price' => (float)$row['extra_price'],
        ];
    }

    return array_values($groups);
}
