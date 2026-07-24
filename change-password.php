<?php
/*
This private page lets a user replace a temporary password with a new password.
The comments in this file use very easy English to explain the main steps.
*/
// This loads the common project setup before the page continues.
require_once __DIR__.'/includes/bootstrap.php';
// This allows only signed-in users to continue.
require_login();
$errors=[];
// This part runs only after the user submits the form.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
 // This checks the hidden form security token.
 verify_csrf(); $current=$_POST['current_password']??''; $new=$_POST['new_password']??''; $confirm=$_POST['confirm_password']??'';
 $fresh=db()->prepare('SELECT password_hash FROM users WHERE id=?'); $fresh->execute([(int)current_user()['id']]); $hash=$fresh->fetchColumn();
 if (!password_verify($current,(string)$hash)) $errors[]='The current password is incorrect.';
 if (strlen($new)<10) $errors[]='The new password needs at least 10 characters.';
 if ($new!==$confirm) $errors[]='The new passwords do not match.';
 if (!$errors) { $statement=db()->prepare('UPDATE users SET password_hash=?,must_change_password=0 WHERE id=?'); $statement->execute([password_hash($new,PASSWORD_DEFAULT),(int)current_user()['id']]); set_flash('success','Your password was changed.'); redirect(is_admin()?'admin/index.php':'profile.php'); }
}
// These values are used in the page title and SEO meta tags.
$page_title ='Change Password'; $page_description='Change your private TinyRoom password.'; $page_keywords='change password, secure account'; $help_page='help/account.php';
// This opens the common page template and main menu.
require APP_ROOT.'/includes/header.php';
?>

<!-- This heading tells the user what this page does. -->
<header class="page-heading"><h1>Change Password</h1></header>
<?php foreach($errors as $error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endforeach; ?>

<!-- This form collects information from the user. -->
<form class="form-card form-grid" method="post"><?= csrf_field() ?>
<div class="full"><label for="current_password">Current password</label><input id="current_password" name="current_password" type="password" required></div>
<div><label for="new_password">New password</label><input id="new_password" name="new_password" type="password" minlength="10" required></div>
<div><label for="confirm_password">Confirm new password</label><input id="confirm_password" name="confirm_password" type="password" minlength="10" required></div>
<div class="form-actions"><button type="submit">Change password</button></div></form>
<?php
// This closes the common page template and prints the footer.
require APP_ROOT.'/includes/footer.php';
?>
