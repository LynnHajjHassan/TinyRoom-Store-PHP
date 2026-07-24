<?php
/*
This private page shows one customer question and its current status.
The comments in this file use very easy English to explain the main steps.
*/
// This loads the common project setup before the page continues.
require_once __DIR__.'/includes/bootstrap.php';
// This allows only signed-in users to continue.
require_login();
$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT); $user=current_user(); $sql='SELECT q.*,u.first_name,u.last_name,u.email FROM questions q JOIN users u ON u.id=q.user_id WHERE q.id=?'.($user['role']==='admin'?'':' AND q.user_id=?').' LIMIT 1'; $statement=db()->prepare($sql); $params=[$id]; if($user['role']!=='admin')$params[]=(int)$user['id']; $statement->execute($params); $question=$statement->fetch(); if(!$question){http_response_code(404);exit('The question could not be found.');}
// These values are used in the page title and SEO meta tags.
$page_title =$question['subject']; $page_description='View a customer question and reply.'; $page_keywords='customer support, admin response'; $help_page='help/account.php';
// This opens the common page template and main menu.
require APP_ROOT.'/includes/header.php';
?>

<!-- This heading tells the user what this page does. -->
<header class="page-heading"><p><span class="status-badge"><?= e($question['status']) ?></span></p><h1><?= e($question['subject']) ?></h1></header>

<!-- This section groups related page information. -->
<section class="panel"><h2>Customer message</h2><p><?= nl2br(e($question['message'])) ?></p><p class="small-text">Sent by <?= e($question['first_name'].' '.$question['last_name']) ?> on <?= e(date('M j, Y g:i A',strtotime($question['created_at']))) ?></p></section>
<section class="panel"><h2>Administrator response</h2><?php if($question['admin_reply']): ?><p><?= nl2br(e($question['admin_reply'])) ?></p><p class="small-text">Answered <?= e(date('M j, Y g:i A',strtotime($question['answered_at']))) ?></p><?php else: ?><p>The administrator has not answered yet.</p><?php endif; ?></section>
<?php
// This closes the common page template and prints the footer.
require APP_ROOT.'/includes/footer.php';
?>
