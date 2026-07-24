<?php
/*
This private action hides or shows one product record.
The comments in this file use very easy English to explain the main steps.
*/
// This loads the common project setup before the page continues.
require_once dirname(__DIR__).'/includes/bootstrap.php';
// This allows only the administrator to continue.
require_admin(); require_post(); verify_csrf();
$id=filter_input(INPUT_POST,'id',FILTER_VALIDATE_INT); $statement=db()->prepare('UPDATE products SET is_active=IF(is_active=1,0,1) WHERE id=?'); $statement->execute([$id]); set_flash('success','The product visibility was changed.'); redirect('admin/products.php');
