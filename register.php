<?php
/*
This page creates a new customer account and safely hashes the password.
The comments in this file use very easy English to explain the main steps.
*/
// This loads the common project setup before the page continues.
require_once __DIR__ . '/includes/bootstrap.php';
if (is_logged_in()) redirect('profile.php');
$errors = [];
// This part runs only after the user submits the form.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // This checks the hidden form security token.
    verify_csrf();
    $first = trim($_POST['first_name'] ?? '');
    $last = trim($_POST['last_name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['password_confirm'] ?? '';
    if (mb_strlen($first) < 2) $errors[] = 'Enter your first name.';
    if (mb_strlen($last) < 2) $errors[] = 'Enter your last name.';
    if (!filter_var($email,FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
    if (strlen($password) < 10) $errors[] = 'The password must have at least 10 characters.';
    if ($password !== $confirm) $errors[] = 'The two passwords do not match.';
    if (!$errors) {
        // This tries the database work and catches a problem safely.
        try {
            $statement = db()->prepare('INSERT INTO users (first_name,last_name,email,password_hash,role) VALUES (?,?,?,?,\'customer\')');
            $statement->execute([$first,$last,$email,password_hash($password,PASSWORD_DEFAULT)]);
            login_user((int)db()->lastInsertId());
            set_flash('success','Your account was created.');
            redirect('profile.php');
        } catch (PDOException $error) {
            $errors[] = $error->getCode()==='23000' ? 'That email already has an account.' : database_message($error);
        }
    }
}
// These values are used in the page title and SEO meta tags.
$page_title ='Register'; $page_description='Create a private TinyRoom Essentials customer account.'; $page_keywords='register, customer account, PHP authentication'; $help_page='help/account.php';
require APP_ROOT.'/includes/header.php';
?>

<!-- This heading tells the user what this page does. -->
<header class="page-heading"><h1>Create an Account</h1><p>Your password is stored as a secure hash, not readable text.</p></header>
<?php foreach($errors as $error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endforeach; ?>

<!-- This form collects information from the user. -->
<form class="form-card form-grid" method="post"><?= csrf_field() ?>
<div><label for="first_name">First name</label><input id="first_name" name="first_name" value="<?= e($_POST['first_name']??'') ?>" required></div>
<div><label for="last_name">Last name</label><input id="last_name" name="last_name" value="<?= e($_POST['last_name']??'') ?>" required></div>
<div class="full"><label for="email">Email</label><input id="email" name="email" type="email" value="<?= e($_POST['email']??'') ?>" required></div>
<div><label for="password">Password</label><input id="password" name="password" type="password" minlength="10" required></div>
<div><label for="password_confirm">Confirm password</label><input id="password_confirm" name="password_confirm" type="password" minlength="10" required></div>
<div class="form-actions"><button type="submit">Register</button><a class="button button-secondary" href="<?= e(url('login.php')) ?>">I already have an account</a></div>
</form>
<?php
// This closes the common page template and prints the footer.
require APP_ROOT.'/includes/footer.php';
?>
