<?php
/*
This action validates and saves a customer question in MySQL.
The comments in this file use very easy English to explain the main steps.
*/
// This loads the common project setup before the page continues.
require_once dirname(__DIR__) . '/includes/bootstrap.php';
// This allows only signed-in users to continue.
require_login();
// This action must come from a submitted form.
require_post();
// This checks the hidden form security token.
verify_csrf();

$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');
if (mb_strlen($subject) < 3 || mb_strlen($message) < 10) {
    set_flash('error', 'Please enter a subject and a message with at least ten characters.');
    redirect('questions.php');
}

$user = current_user();
$statement = db()->prepare(
    "INSERT INTO questions (user_id,subject,message,status) VALUES (?,?,?,'Open')"
);
$statement->execute([(int)$user['id'], $subject, $message]);
set_flash('success', 'Your question was sent to the administrator.');
redirect('questions.php');
