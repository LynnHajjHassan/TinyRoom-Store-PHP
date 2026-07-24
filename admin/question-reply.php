<?php
/*
This private form saves an administrator reply to a customer question.
The comments in this file use very easy English to explain the main steps.
*/
// This loads the common project setup before the page continues.
require_once dirname(__DIR__).'/includes/bootstrap.php';require_admin();$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT)?:filter_input(INPUT_POST,'id',FILTER_VALIDATE_INT);$statement=db()->prepare('SELECT q.*,u.first_name,u.last_name,u.email FROM questions q JOIN users u ON u.id=q.user_id WHERE q.id=?');$statement->execute([$id]);$question=$statement->fetch();if(!$question)exit('Question not found.');
// This part runs only after the user submits the form.
if ($_SERVER['REQUEST_METHOD'] === 'POST'){verify_csrf();$reply=trim($_POST['admin_reply']??'');$status=$_POST['status']??'Answered';if(mb_strlen($reply)<3){$errorMessage='Write a response before saving.';}else{$statement=db()->prepare('UPDATE questions SET admin_reply=?,status=?,answered_at=NOW() WHERE id=?');$statement->execute([$reply,in_array($status,['Open','Answered','Closed'],true)?$status:'Answered',$id]);set_flash('success','The customer response was saved.');redirect('admin/questions.php');}}
// These values are used in the page title and SEO meta tags.
$page_title ='Answer Question';$page_description='Administrator response form.';$page_keywords='admin customer response';$help_page='help/admin.php';require APP_ROOT.'/includes/header.php';
?>

<!-- This heading tells the user what this page does. -->
<header class="page-heading"><h1><?= e($question['subject']) ?></h1></header><div class="dashboard-layout"><?php require APP_ROOT.'/admin/_nav.php'; ?><div><?php if(!empty($errorMessage)): ?><div class="alert alert-error"><?= e($errorMessage) ?></div><?php endif; ?>
<!-- This section groups related page information. -->
<section class="panel"><h2>Customer message</h2><p><?= nl2br(e($question['message'])) ?></p><p>From <?= e($question['first_name'].' '.$question['last_name'].' ('.$question['email'].')') ?></p></section>
<!-- This form collects information from the user. -->
<form class="form-card" method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$id ?>"><label for="admin_reply">Administrator response</label><textarea id="admin_reply" name="admin_reply" rows="7" required><?= e($question['admin_reply']??'') ?></textarea><label for="status">Status</label><select id="status" name="status"><option<?= selected('Open',$question['status']) ?>>Open</option><option<?= selected('Answered',$question['status']) ?>>Answered</option><option<?= selected('Closed',$question['status']) ?>>Closed</option></select><div class="form-actions"><button type="submit">Save response</button></div></form></div></div>
<?php
// This closes the common page template and prints the footer.
require APP_ROOT.'/includes/footer.php';
?>
