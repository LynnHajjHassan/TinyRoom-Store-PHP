<?php
/*
This is the public home page. It loads product records from MySQL and shows the main store features.
The comments in this file use very easy English to explain the main steps.
*/
// This loads the common project setup before the page continues.
require_once __DIR__ . '/includes/bootstrap.php';
// These values are used in the page title and SEO meta tags.
$page_title = 'Home';
$page_description = 'A full PHP and MySQL store for useful products in student rooms and small studios.';
$page_keywords = 'student store, PHP MySQL, small room products, dorm essentials';
$help_page = 'help/start.php';
require APP_ROOT . '/includes/header.php';

$featured = [];
// This tries the database work and catches a problem safely.
try {
    $featured = db()->query(
        'SELECT p.*,
            (SELECT COALESCE(AVG(r.rating),0) FROM reviews r WHERE r.product_id=p.id AND r.is_visible=1) AS average_rating
         FROM products p WHERE p.is_active=1 ORDER BY p.id LIMIT 6'
    )->fetchAll();
} catch (Throwable $error) {
    $databaseError = database_message($error);
}
?>

<!-- This section groups related page information. -->
<section class="hero">
    <div>
        <p><span class="badge">PHP + MySQL online store</span></p>
        <h1>Make a small room easier to live in.</h1>
        <p>
            TinyRoom Essentials helps students find compact products for cooking,
            studying, storage, sleep and daily comfort. Create an account to use the
            cart, checkout, order history, reviews and customer questions.
        </p>
        <div class="hero-actions">
            <a class="button" href="<?= e(url('catalogue.php')) ?>">Shop 20 products</a>
            <?php if (!$user): ?>
                <a class="button button-secondary" href="<?= e(url('register.php')) ?>">Create an account</a>
            <?php else: ?>
                <a class="button button-secondary" href="<?= e(url('order-history.php')) ?>">View my orders</a>
            <?php endif; ?>
        </div>
    </div>
    <img src="<?= e(url('images/product-08.jpg')) ?>" alt="Photo of a fabric storage basket">
</section>

<h2 class="section-heading">Interactive website features</h2>

<!-- This section groups related page information. -->
<section class="card-grid">
    <article class="card"><h3>Private shopping cart</h3><p>Registered users can choose product options, save items and complete a demonstration checkout.</p></article>
    <article class="card"><h3>Reviews and questions</h3><p>Customers can rate products and send private questions to an administrator.</p></article>
    <article class="card"><h3>Map, graph and multimedia</h3><p>The site includes an interactive map, administrator graphs, a video and three audio files.</p></article>
</section>

<h2 class="section-heading">Featured products</h2>
<?php if (!empty($databaseError)): ?>
    <div class="alert alert-error"><?= e($databaseError) ?></div>
<?php elseif (!$featured): ?>
    <div class="empty-state">No products are available yet.</div>
<?php else: ?>
    
<!-- This section groups related page information. -->
<section class="product-grid">
        <?php foreach ($featured as $product): ?>
            <article class="product-card">
                <img src="<?= e(url($product['image'])) ?>" alt="Photo of <?= e($product['name']) ?>">
                <p><span class="badge"><?= e($product['category']) ?></span></p>
                <h3><?= e($product['name']) ?></h3>
                <p><?= e($product['description']) ?></p>
                <p class="price"><?= money((float)$product['price']) ?></p>
                <a class="button" href="<?= e(url('product.php?id=' . $product['id'])) ?>">View product</a>
            </article>
        <?php endforeach; ?>
    </section>
<?php endif; ?>

<h2 class="section-heading">Product showcase video</h2>

<!-- This section groups related page information. -->
<section class="media-card">
    
<!-- This player lets the user start the video. -->
<video controls preload="metadata" poster="<?= e(url('images/product-12.jpg')) ?>">
        <source src="<?= e(url('media/tinyroom-showcase.mp4')) ?>" type="video/mp4">
        Your browser does not support video.
    </video>
    <p>This original slideshow explains the main features of the PHP and MySQL store.</p>
</section>
<?php
// This closes the common page template and prints the footer.
require APP_ROOT . '/includes/footer.php';
?>
