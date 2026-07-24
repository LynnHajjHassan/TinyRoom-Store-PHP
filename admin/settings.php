<?php
/*
This private page changes the default website theme stored in MySQL.
The comments in this file use very easy English to explain the main steps.
*/
// This loads the common project setup before the page continues.
require_once dirname(__DIR__).'/includes/bootstrap.php';require_admin();
// This part runs only after the user submits the form.
if ($_SERVER['REQUEST_METHOD'] === 'POST'){verify_csrf();$theme=$_POST['default_theme']??'regular';if(!in_array($theme,['regular','cozy','night'],true))$theme='regular';set_setting('default_theme',$theme);set_flash('success','The default website theme was changed.');redirect('admin/settings.php');}
$default=get_setting('default_theme','regular');$page_title='Theme Settings';$page_description='Administrator site template settings.';$page_keywords='three templates, admin theme';$help_page='help/admin.php';require APP_ROOT.'/includes/header.php';
?>

<!-- This heading tells the user what this page does. -->
<header class="page-heading"><h1>Site Template Settings</h1><p>Visitors can choose their own theme. This setting controls the starting theme.</p></header><div class="dashboard-layout"><?php require APP_ROOT.'/admin/_nav.php'; ?><div>
<!-- This form collects information from the user. -->
<form class="form-card" method="post"><?= csrf_field() ?><label for="default_theme">Default template</label><select id="default_theme" name="default_theme"><option value="regular"<?= selected('regular',$default) ?>>Regular</option><option value="cozy"<?= selected('cozy',$default) ?>>Cozy</option><option value="night"<?= selected('night',$default) ?>>Night Study</option></select><div class="form-actions"><button type="submit">Save default theme</button></div></form></div></div>
<?php
// This closes the common page template and prints the footer.
require APP_ROOT.'/includes/footer.php';
?>
