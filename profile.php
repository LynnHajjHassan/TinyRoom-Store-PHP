<?php
/*
This private page lets a customer view and update personal profile information.
The comments in this file use very easy English to explain the main steps.
*/
// This loads the common project setup before the page continues.
require_once __DIR__.'/includes/bootstrap.php';
// This allows only signed-in users to continue.
require_login();
$current=current_user(); $errors=[];
// This part runs only after the user submits the form.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
 // This checks the hidden form security token.
 verify_csrf();
 $fields=['first_name','last_name','phone','city','province','postal_code']; $data=[]; foreach($fields as $field) $data[$field]=trim($_POST[$field]??'');
 if (mb_strlen($data['first_name'])<2 || mb_strlen($data['last_name'])<2) $errors[]='First and last name are required.';
 if (!$errors) { $statement=db()->prepare('UPDATE users SET first_name=?,last_name=?,phone=?,city=?,province=?,postal_code=? WHERE id=?'); $statement->execute([$data['first_name'],$data['last_name'],$data['phone'],$data['city'],$data['province'],$data['postal_code'],(int)$current['id']]); set_flash('success','Your profile was updated.'); redirect('profile.php'); }
} else $data=$current;
// These values are used in the page title and SEO meta tags.
$page_title ='My Profile'; $page_description='View and update your private TinyRoom customer profile.'; $page_keywords='user profile, private area'; $help_page='help/account.php';
// This opens the common page template and main menu.
require APP_ROOT.'/includes/header.php';
?>

<!-- This heading tells the user what this page does. -->
<header class="page-heading"><h1>My Profile</h1><p>Signed in as <?= e($current['email']) ?>.</p></header>
<?php foreach($errors as $error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endforeach; ?>

<!-- This section groups related page information. -->
<section class="card-grid">
<article class="card"><h2>Shopping</h2><p><a href="<?= e(url('cart.php')) ?>">My cart</a></p><p><a href="<?= e(url('order-history.php')) ?>">Order history</a></p></article>
<article class="card"><h2>Support</h2><p><a href="<?= e(url('questions.php')) ?>">My questions</a></p><p><a href="<?= e(url('change-password.php')) ?>">Change password</a></p></article>
<article class="card"><h2>Account status</h2><p>Role: <?= e(ucfirst($current['role'])) ?></p><p>Theme: <?= e(ucfirst($current['preferred_theme'])) ?></p></article>
</section>
<h2 class="section-heading">Edit profile</h2>

<!-- This form collects information from the user. -->
<form class="form-card form-grid" method="post"><?= csrf_field() ?>
<div><label for="first_name">First name</label><input id="first_name" name="first_name" value="<?= e($data['first_name']) ?>" required></div>
<div><label for="last_name">Last name</label><input id="last_name" name="last_name" value="<?= e($data['last_name']) ?>" required></div>
<div><label for="phone">Phone</label><input id="phone" name="phone" value="<?= e($data['phone']??'') ?>"></div>
<div><label for="city">City</label><input id="city" name="city" value="<?= e($data['city']??'') ?>"></div>
<div><label for="province">Province</label><input id="province" name="province" value="<?= e($data['province']??'Ontario') ?>"></div>
<div><label for="postal_code">Postal code</label><input id="postal_code" name="postal_code" value="<?= e($data['postal_code']??'') ?>"></div>
<div class="form-actions"><button type="submit">Save profile</button></div></form>
<?php
// This closes the common page template and prints the footer.
require APP_ROOT.'/includes/footer.php';
?>
