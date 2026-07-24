<?php
/*
This private action enables or disables one customer account.
The comments in this file use very easy English to explain the main steps.
*/
// This loads the common project setup before the page continues.
require_once dirname(__DIR__).'/includes/bootstrap.php';
// This allows only the administrator to continue.
require_admin(); require_post(); verify_csrf();
$id=filter_input(INPUT_POST,'id',FILTER_VALIDATE_INT); if($id===(int)current_user()['id']){set_flash('error','You cannot disable your own admin account.');redirect('admin/users.php');}
$statement=db()->prepare('UPDATE users SET is_active=IF(is_active=1,0,1) WHERE id=?');$statement->execute([$id]);set_flash('success','The user account status was changed.');redirect('admin/users.php');
