<?php
/*
This private page lists the customer's service questions and administrator replies.
The comments in this file use very easy English to explain the main steps.
*/
// This loads the common project setup before the page continues.
require_once __DIR__.'/includes/bootstrap.php';
// This allows only signed-in users to continue.
require_login();
$statement=db()->prepare('SELECT * FROM questions WHERE user_id=? ORDER BY created_at DESC'); $statement->execute([(int)current_user()['id']]); $questions=$statement->fetchAll();
// These values are used in the page title and SEO meta tags.
$page_title ='Customer Questions'; $page_description='Submit a private service request and see admin replies.'; $page_keywords='customer questions, service requests, private history'; $help_page='help/account.php';
// This opens the common page template and main menu.
require APP_ROOT.'/includes/header.php';
?>

<!-- This heading tells the user what this page does. -->
<header class="page-heading"><h1>Customer Questions</h1><p>Ask a product or order question. The administrator can answer it privately.</p></header>

<!-- This form collects information from the user. -->
<form class="form-card form-grid" action="<?= e(url('actions/save-question.php')) ?>" method="post"><?= csrf_field() ?><div class="full"><label for="subject">Subject</label><input id="subject" name="subject" required></div><div class="full"><label for="message">Question</label><textarea id="message" name="message" rows="5" required></textarea></div><div class="form-actions"><button type="submit">Send question</button></div></form>
<h2 class="section-heading">My question history</h2>
<?php if(!$questions): ?><div class="empty-state">You have not submitted a question.</div><?php else: ?><div class="table-wrap">
<!-- This table shows database records in rows and columns. -->
<table><thead><tr><th>Subject</th><th>Status</th><th>Date</th><th>Open</th></tr></thead><tbody><?php foreach($questions as $question): ?><tr><td><?= e($question['subject']) ?></td><td><span class="status-badge <?= $question['status']==='Answered'?'status-success':'status-neutral' ?>"><?= e($question['status']) ?></span></td><td><?= e(date('M j, Y',strtotime($question['created_at']))) ?></td><td><a href="<?= e(url('question-detail.php?id='.$question['id'])) ?>">View</a></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?>
<?php
// This closes the common page template and prints the footer.
require APP_ROOT.'/includes/footer.php';
?>
