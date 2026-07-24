<?php
/*
This page checks an email and password and opens the correct private area.
The comments in this file use very easy English to explain the main steps.
*/
// This loads the common project setup before the page continues.
require_once __DIR__ . '/includes/bootstrap.php';
if (is_logged_in()) redirect('profile.php');
$errorMessage='';
// This part runs only after the user submits the form.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // This checks the hidden form security token.
    verify_csrf();
    $email=strtolower(trim($_POST['email']??'')); $password=$_POST['password']??'';
    // This tries the database work and catches a problem safely.
    try {
        $statement=db()->prepare('SELECT * FROM users WHERE email=? LIMIT 1'); $statement->execute([$email]); $record=$statement->fetch();
        if (!$record || !password_verify($password,$record['password_hash'])) $errorMessage='The email or password is incorrect.';
        elseif (!(bool)$record['is_active']) $errorMessage='This account is disabled. Please contact the administrator.';
        else {
            login_user((int)$record['id']);
            $after=$_SESSION['after_login']??null; unset($_SESSION['after_login']);
            set_flash('success','Welcome back, '.$record['first_name'].'!');
            if ((bool)$record['must_change_password']) redirect('change-password.php');
            if ($after && str_starts_with($after,APP_BASE_PATH)) { header('Location: '.$after); exit; }
            redirect($record['role']==='admin'?'admin/index.php':'profile.php');
        }
    } catch(Throwable $error) { $errorMessage=database_message($error); }
}
// These values are used in the page title and SEO meta tags.
$page_title ='Log In'; $page_description='Log in to the TinyRoom Essentials private customer or admin area.'; $page_keywords='login, authentication, private area'; $help_page='help/account.php';
require APP_ROOT.'/includes/header.php';
?>

<!-- This heading tells the user what this page does. -->
<header class="page-heading"><h1>Log In</h1><p>Open your cart, orders, profile, reviews and private questions.</p></header>
<?php if($errorMessage): ?><div class="alert alert-error"><?= e($errorMessage) ?></div><?php endif; ?>

<!-- This form collects information from the user. -->
<form class="form-card form-grid" method="post"><?= csrf_field() ?>
<div class="full"><label for="email">Email</label><input id="email" name="email" type="email" required></div>
<div class="full"><label for="password">Password</label><input id="password" name="password" type="password" required></div>
<div class="form-actions"><button type="submit">Log in</button><a class="button button-secondary" href="<?= e(url('register.php')) ?>">Create an account</a></div>
</form>
<div class="alert alert-info">Use your customer account or the private administrator test account provided in the assignment submission notes.</div>
<?php
// This closes the common page template and prints the footer.
require APP_ROOT.'/includes/footer.php';
?>
