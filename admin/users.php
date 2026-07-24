<?php
/*
This private page lists customer accounts and their active status.
The comments in this file use very easy English to explain the main steps.
*/
// This loads the common project setup before the page continues.
require_once dirname(__DIR__).'/includes/bootstrap.php';
// This allows only the administrator to continue.
require_admin();
$users=db()->query('SELECT id,first_name,last_name,email,role,is_active,created_at FROM users ORDER BY created_at DESC')->fetchAll();
// These values are used in the page title and SEO meta tags.
$page_title ='Manage Users'; $page_description='Administrator user account management.'; $page_keywords='admin users, disable accounts'; $help_page='help/admin.php';
// This opens the common page template and main menu.
require APP_ROOT.'/includes/header.php';
?>

<!-- This heading tells the user what this page does. -->
<header class="page-heading"><h1>User Accounts</h1></header><div class="dashboard-layout"><?php require APP_ROOT.'/admin/_nav.php'; ?><div><div class="table-wrap">
<!-- This table shows database records in rows and columns. -->
<table><thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Created</th><th>Action</th></tr></thead><tbody><?php foreach($users as $record): ?><tr><td><?= e($record['first_name'].' '.$record['last_name']) ?></td><td><?= e($record['email']) ?></td><td><?= e($record['role']) ?></td><td><?= (bool)$record['is_active']?'Enabled':'Disabled' ?></td><td><?= e(date('M j, Y',strtotime($record['created_at']))) ?></td><td><?php if((int)$record['id']!==(int)current_user()['id']): ?>
<!-- This form collects information from the user. -->
<form action="<?= e(url('admin/user-toggle.php')) ?>" method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$record['id'] ?>"><button class="button-small <?= (bool)$record['is_active']?'button-danger':'button-secondary' ?>" type="submit" data-confirm="Change this account status?"><?= (bool)$record['is_active']?'Disable':'Enable' ?></button></form><?php else: ?>Current admin<?php endif; ?></td></tr><?php endforeach; ?></tbody></table></div></div></div>
<?php
// This closes the common page template and prints the footer.
require APP_ROOT.'/includes/footer.php';
?>
