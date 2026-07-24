<?php
/*
This action validates and saves a product rating and written review.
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
$rating = filter_input(INPUT_POST, 'rating', FILTER_VALIDATE_INT);
$comment = trim($_POST['comment'] ?? '');

if (!$productId || !$rating || $rating < 1 || $rating > 5 || mb_strlen($comment) < 5) {
    set_flash('error', 'Choose 1 to 5 stars and write at least five characters.');
    redirect('product.php?id=' . (int)$productId);
}

$user = current_user();

/*
This database check confirms that the customer placed an order
containing this product. A cancelled order does not count.
The same rule is checked here even if somebody changes the HTML form.
*/
$purchaseCheck = db()->prepare(
    "SELECT 1
     FROM orders o
     JOIN order_items oi ON oi.order_id = o.id
     WHERE o.user_id = ?
       AND oi.product_id = ?
       AND o.status <> 'Cancelled'
     LIMIT 1"
);
$purchaseCheck->execute([(int)$user['id'], $productId]);

if (!$purchaseCheck->fetchColumn()) {
    set_flash(
        'error',
        'You can review this product after placing a non-cancelled order that contains it.'
    );
    redirect('product.php?id=' . $productId . '#reviews');
}

// This creates the review or updates the customer's older review.
$statement = db()->prepare(
    'INSERT INTO reviews (user_id,product_id,rating,comment,is_visible)
     VALUES (?,?,?,?,1)
     ON DUPLICATE KEY UPDATE rating=VALUES(rating), comment=VALUES(comment), is_visible=1'
);
$statement->execute([(int)$user['id'], $productId, $rating, $comment]);

set_flash('success', 'Your verified-purchase review was saved.');
redirect('product.php?id=' . $productId . '#reviews');
