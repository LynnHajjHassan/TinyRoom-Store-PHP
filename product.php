<?php
/*
This dynamic page shows one product, its option choices, stock, cart form, and customer reviews.
The comments in this file use very easy English to explain the main steps.
*/
// This loads the common project setup before the page continues.
require_once __DIR__ . '/includes/bootstrap.php';
$productId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$product = null; $groups = []; $reviews = []; $myReview = null; $canReview = false; $errorMessage = '';
// This tries the database work and catches a problem safely.
try {
    $statement = db()->prepare('SELECT * FROM products WHERE id=? AND is_active=1 LIMIT 1');
    $statement->execute([$productId]);
    $product = $statement->fetch();
    if (!$product) { http_response_code(404); throw new RuntimeException('The product could not be found.'); }
    $groups = product_options((int)$product['id']);
    $statement = db()->prepare(
        "SELECT r.*, u.first_name, u.last_name,
                EXISTS (
                    SELECT 1
                    FROM orders o
                    JOIN order_items oi ON oi.order_id = o.id
                    WHERE o.user_id = r.user_id
                      AND oi.product_id = r.product_id
                      AND o.status <> 'Cancelled'
                ) AS verified_purchase
         FROM reviews r
         JOIN users u ON u.id = r.user_id
         WHERE r.product_id = ?
           AND r.is_visible = 1
         ORDER BY r.created_at DESC"
    );
    $statement->execute([$productId]); $reviews=$statement->fetchAll();
    if (current_user()) {
        $currentUserId = (int)current_user()['id'];

        // This reads the customer's older review when one exists.
        $statement = db()->prepare(
            'SELECT * FROM reviews WHERE user_id = ? AND product_id = ? LIMIT 1'
        );
        $statement->execute([$currentUserId, $productId]);
        $myReview = $statement->fetch() ?: null;

        /*
        This checks if the customer has a non-cancelled order
        containing the open product.
        */
        $statement = db()->prepare(
            "SELECT 1
             FROM orders o
             JOIN order_items oi ON oi.order_id = o.id
             WHERE o.user_id = ?
               AND oi.product_id = ?
               AND o.status <> 'Cancelled'
             LIMIT 1"
        );
        $statement->execute([$currentUserId, $productId]);
        $canReview = (bool)$statement->fetchColumn();
    }
} catch (Throwable $error) { $errorMessage = $error->getMessage(); }
// These values are used in the page title and SEO meta tags.
$page_title = $product['name'] ?? 'Product';
$page_description = $product['description'] ?? 'Product details.';
$page_keywords = 'product details, product options, reviews, shopping cart';
$help_page = 'help/catalogue.php';
require APP_ROOT . '/includes/header.php';
?>
<?php if ($errorMessage): ?><div class="alert alert-error"><?= e($errorMessage) ?></div>
<?php else: ?>
<article class="product-detail">
    <img class="product-image" src="<?= e(url($product['image'])) ?>" alt="Photo of <?= e($product['name']) ?>">
    <div>
        <p><span class="badge"><?= e($product['category']) ?></span></p>
        <h1><?= e($product['name']) ?></h1>
        <p class="price">Starting at <?= money((float)$product['price']) ?></p>
        <p><?= e($product['description']) ?></p>
        <p><strong>Stock:</strong> <?= (int)$product['stock_quantity'] ?> available</p>

        
<!-- This form collects information from the user. -->
<form class="form-card" action="<?= e(url('actions/add-to-cart.php')) ?>" method="post">
            <?= csrf_field() ?><input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
            <?php foreach ($groups as $group): ?>
                <div class="option-group">
                    <label for="option-<?= (int)$group['id'] ?>"><?= e($group['name']) ?></label>
                    <select id="option-<?= (int)$group['id'] ?>" name="option_<?= (int)$group['id'] ?>" required>
                        <?php foreach ($group['values'] as $value): ?>
                            <option value="<?= (int)$value['id'] ?>"><?= e($value['label']) ?><?= (float)$value['extra_price'] > 0 ? ' (+' . money((float)$value['extra_price']) . ')' : '' ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <?php endforeach; ?>
            <label for="quantity">Quantity</label><input id="quantity" name="quantity" type="number" min="1" max="<?= max(1,(int)$product['stock_quantity']) ?>" value="1" required>
            <div class="form-actions">
                <?php if ($user): ?><button type="submit">Add to cart</button><?php else: ?><a class="button" href="<?= e(url('login.php')) ?>">Log in to add to cart</a><?php endif; ?>
                <a class="button button-secondary" href="<?= e(url('quote.php')) ?>">Calculate a quote</a>
            </div>
        </form>
    </div>
</article>


<!-- This section groups related page information. -->
<section id="reviews">
    <h2 class="section-heading">Customer reviews</h2>
    <?php if ($user && $canReview): ?>

<!-- This form collects information from a verified customer. -->
<form class="form-card form-grid" action="<?= e(url('actions/save-review.php')) ?>" method="post">
        <?= csrf_field() ?><input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
        <div><label for="rating">Rating</label><select id="rating" name="rating" required><?php for($i=5;$i>=1;$i--): ?><option value="<?= $i ?>"<?= selected($i,$myReview['rating']??5) ?>><?= $i ?> star<?= $i===1?'':'s' ?></option><?php endfor; ?></select></div>
        <div class="full"><label for="comment">Written review</label><textarea id="comment" name="comment" rows="4" required><?= e($myReview['comment']??'') ?></textarea></div>
        <div class="form-actions"><button type="submit">Save my verified review</button></div>
    </form>
    <?php elseif ($user): ?>
        <div class="alert alert-info">
            You can review this product after placing a non-cancelled order that contains it.
        </div>
    <?php else: ?>
        <p><a href="<?= e(url('login.php')) ?>">Log in</a> to review a product you ordered.</p>
    <?php endif; ?>

    <?php if (!$reviews): ?><div class="empty-state">There are no public reviews yet.</div><?php endif; ?>
    <?php foreach ($reviews as $review): ?>
        <article class="review">
            <p class="stars"><?= str_repeat('★',(int)$review['rating']) . str_repeat('☆',5-(int)$review['rating']) ?></p>
            <?php if ((bool)$review['verified_purchase']): ?>
                <p><span class="badge">Verified purchase</span></p>
            <?php endif; ?>
            <p><?= nl2br(e($review['comment'])) ?></p>
            <p class="small-text">By <?= e($review['first_name'].' '.$review['last_name']) ?> on <?= e(date('M j, Y',strtotime($review['created_at']))) ?></p>
        </article>
    <?php endforeach; ?>
</section>
<?php endif; ?>
<?php
// This closes the common page template and prints the footer.
require APP_ROOT . '/includes/footer.php';
?>
