<?php
/*
This action safely ends the current login session.
The comments in this file use very easy English to explain the main steps.
*/
// This loads the common project setup before the page continues.
require_once dirname(__DIR__) . '/includes/bootstrap.php';
// This action must come from a submitted form.
require_post();
// This checks the hidden form security token.
verify_csrf();
logout_user();
set_flash('success', 'You are now logged out.');
redirect('index.php');
