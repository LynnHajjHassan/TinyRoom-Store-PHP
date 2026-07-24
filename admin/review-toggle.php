<?php
/*
This private action hides or shows one review.
The comments in this file use very easy English to explain the main steps.
*/
// This loads the common project setup before the page continues.
require_once dirname(__DIR__).'/includes/bootstrap.php';require_admin();require_post();verify_csrf();$id=filter_input(INPUT_POST,'id',FILTER_VALIDATE_INT);$statement=db()->prepare('UPDATE reviews SET is_visible=IF(is_visible=1,0,1) WHERE id=?');$statement->execute([$id]);set_flash('success','The review visibility was changed.');redirect('admin/reviews.php');
