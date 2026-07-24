<?php
/*
This dynamic page searches and filters the product records stored in MySQL.
The comments in this file use very easy English to explain the main steps.
*/
// This loads the common project setup before the page continues.
require_once __DIR__ . '/includes/bootstrap.php';
// These values are used in the page title and SEO meta tags.
$page_title = 'Catalogue';
$page_description = 'Search twenty products stored in the TinyRoom Essentials MySQL database.';
$page_keywords = 'product catalogue, MySQL products, student essentials';
$help_page = 'help/catalogue.php';

$search = trim($_GET['search'] ?? '');
$category = trim($_GET['category'] ?? '');
$products = [];
$categories = [];
$errorMessage = '';

// This tries the database work and catches a problem safely.

try {
    $categories = db()->query("SELECT DISTINCT category FROM products WHERE is_active=1 ORDER BY category")->fetchAll(PDO::FETCH_COLUMN);
    $sql = 'SELECT p.*,
              (SELECT COALESCE(AVG(r.rating),0) FROM reviews r WHERE r.product_id=p.id AND r.is_visible=1) AS average_rating,
              (SELECT COUNT(*) FROM reviews r WHERE r.product_id=p.id AND r.is_visible=1) AS review_count
            FROM products p WHERE p.is_active=1';
    $params = [];
    if ($search !== '') {
        $sql .= ' AND (p.name LIKE ? OR p.description LIKE ? OR p.category LIKE ?)';
        $term = '%' . $search . '%';
        array_push($params, $term, $term, $term);
    }
    if ($category !== '') {
        $sql .= ' AND p.category = ?';
        $params[] = $category;
    }
    $sql .= ' ORDER BY p.name';
    $statement = db()->prepare($sql);
    $statement->execute($params);
    $products = $statement->fetchAll();
} catch (Throwable $error) {
    $errorMessage = database_message($error);
}
require APP_ROOT . '/includes/header.php';
?>

<!-- This heading tells the user what this page does. -->
<header class="page-heading">
    <p><span class="badge">Dynamic MySQL catalogue</span></p>
    <h1>Product Catalogue</h1>
    <p>Search by product name or choose a category. Only products enabled by the administrator appear here.</p>
</header>


<!-- This form collects information from the user. -->
<form class="filter-bar" method="get" action="<?= e(url('catalogue.php')) ?>">
    <div><label for="search">Search products</label><input id="search" name="search" value="<?= e($search) ?>" placeholder="Example: lamp, storage, kettle"></div>
    <div><label for="category">Category</label><select id="category" name="category"><option value="">All categories</option><?php foreach ($categories as $item): ?><option value="<?= e($item) ?>"<?= selected($item,$category) ?>><?= e($item) ?></option><?php endforeach; ?></select></div>
    <div class="form-actions"><button type="submit">Search</button><a class="button button-secondary" href="<?= e(url('catalogue.php')) ?>">Clear</a></div>
</form>

<?php if ($errorMessage): ?><div class="alert alert-error"><?= e($errorMessage) ?></div>
<?php elseif (!$products): ?><div class="empty-state">No products matched your search.</div>
<?php else: ?>

<!-- This section groups related page information. -->
<section class="product-grid">
<?php foreach ($products as $product): ?>
    <article class="product-card">
        <img src="<?= e(url($product['image'])) ?>" alt="Photo of <?= e($product['name']) ?>">
        <p><span class="badge"><?= e($product['category']) ?></span></p>
        <h2><?= e($product['name']) ?></h2>
        <p><?= e($product['description']) ?></p>
        <p class="stars" aria-label="Average rating <?= number_format((float)$product['average_rating'],1) ?> out of 5">★★★★★</p>
        <p class="small-text"><?= number_format((float)$product['average_rating'],1) ?> from <?= (int)$product['review_count'] ?> review(s)</p>
        <p class="price">From <?= money((float)$product['price']) ?></p>
        <a class="button" href="<?= e(url('product.php?id=' . $product['id'])) ?>">View product</a>
    </article>
<?php endforeach; ?>
</section>
<?php endif; ?>
<?php
// This closes the common page template and prints the footer.
require APP_ROOT . '/includes/footer.php';
?>
