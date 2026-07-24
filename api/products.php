<?php
/*
This small PHP API returns active product records as JSON for JavaScript.
The comments in this file use very easy English to explain the main steps.
*/
// This loads the common project setup before the page continues.
require_once dirname(__DIR__).'/includes/bootstrap.php';
header('Content-Type: application/json; charset=utf-8');
// This tries the database work and catches a problem safely.
try {
 $products=db()->query('SELECT id,name,category,price,description,image FROM products WHERE is_active=1 ORDER BY name')->fetchAll();
 foreach($products as &$product){$product['image']=url($product['image']);$product['options']=product_options((int)$product['id']);}
 echo json_encode($products,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR);
} catch(Throwable $error){http_response_code(500);echo json_encode(['error'=>database_message($error)]);}
