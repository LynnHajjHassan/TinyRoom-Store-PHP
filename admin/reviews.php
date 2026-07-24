<?php
/*
This private page lists product reviews for moderation.
The comments in this file use very easy English to explain the main steps.
*/
// This loads the common project setup before the page continues.
require_once dirname(__DIR__).'/includes/bootstrap.php';
// This allows only the administrator to continue.
require_admin();
$reviews=db()->query('SELECT r.*,p.name AS product_name,u.first_name,u.last_name FROM reviews r JOIN products p ON p.id=r.product_id JOIN users u ON u.id=r.user_id ORDER BY r.created_at DESC')->fetchAll();
// These values are used in the page title and SEO meta tags.
$page_title ='Manage Reviews'; $page_description='Administrator review moderation.'; $page_keywords='review moderation'; $help_page='help/admin.php';
// This opens the common page template and main menu.
require APP_ROOT.'/includes/header.php';
?>

<!-- This heading tells the user what this page does. -->
<header class="page-heading"><h1>Manage Reviews</h1></header><div class="dashboard-layout"><?php require APP_ROOT.'/admin/_nav.php'; ?><div><?php foreach($reviews as $review): ?><article class="panel"><p class="stars"><?= str_repeat('★',(int)$review['rating']).str_repeat('☆',5-(int)$review['rating']) ?></p><h2><?= e($review['product_name']) ?></h2><p><?= nl2br(e($review['comment'])) ?></p><p class="small-text">By <?= e($review['first_name'].' '.$review['last_name']) ?> · <?= (bool)$review['is_visible']?'Visible':'Hidden' ?></p>
<!-- This form collects information from the user. -->
<form action="<?= e(url('admin/review-toggle.php')) ?>" method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$review['id'] ?>"><button class="button-small" type="submit"><?= (bool)$review['is_visible']?'Hide review':'Show review' ?></button></form></article><?php endforeach; ?><?php if(!$reviews): ?><div class="empty-state">There are no reviews yet.</div><?php endif; ?></div></div>
<?php
// This closes the common page template and prints the footer.
require APP_ROOT.'/includes/footer.php';
?>
