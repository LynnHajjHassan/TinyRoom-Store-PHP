<?php
/*
This private page lists customer service questions.
The comments in this file use very easy English to explain the main steps.
*/
// This loads the common project setup before the page continues.
require_once dirname(__DIR__).'/includes/bootstrap.php';
// This allows only the administrator to continue.
require_admin();
$questions=db()->query('SELECT q.*,u.first_name,u.last_name,u.email FROM questions q JOIN users u ON u.id=q.user_id ORDER BY q.created_at DESC')->fetchAll();
// These values are used in the page title and SEO meta tags.
$page_title ='Manage Questions'; $page_description='Read and answer customer service requests.'; $page_keywords='admin questions, service requests'; $help_page='help/admin.php';
// This opens the common page template and main menu.
require APP_ROOT.'/includes/header.php';
?>

<!-- This heading tells the user what this page does. -->
<header class="page-heading"><h1>Customer Questions</h1></header><div class="dashboard-layout"><?php require APP_ROOT.'/admin/_nav.php'; ?><div><div class="table-wrap">
<!-- This table shows database records in rows and columns. -->
<table><thead><tr><th>Subject</th><th>Customer</th><th>Status</th><th>Date</th><th>Reply</th></tr></thead><tbody><?php foreach($questions as $question): ?><tr><td><?= e($question['subject']) ?></td><td><?= e($question['first_name'].' '.$question['last_name']) ?></td><td><?= e($question['status']) ?></td><td><?= e(date('M j, Y',strtotime($question['created_at']))) ?></td><td><a class="button button-small" href="<?= e(url('admin/question-reply.php?id='.$question['id'])) ?>">Open</a></td></tr><?php endforeach; ?></tbody></table></div></div></div>
<?php
// This closes the common page template and prints the footer.
require APP_ROOT.'/includes/footer.php';
?>
