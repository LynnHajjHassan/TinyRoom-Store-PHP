<?php
/*
This private form creates or edits a product and its two option groups.
The comments in this file use very easy English to explain the main steps.
*/
// This loads the common project setup before the page continues.
require_once dirname(__DIR__).'/includes/bootstrap.php';
// This allows only the administrator to continue.
require_admin();
$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT); $product=['name'=>'','slug'=>'','category'=>'','price'=>'','description'=>'','image'=>'images/product-01.jpg','stock_quantity'=>20,'is_active'=>1]; $groups=[]; $errors=[];
if($id){$statement=db()->prepare('SELECT * FROM products WHERE id=?');$statement->execute([$id]);$product=$statement->fetch();if(!$product)exit('Product not found.');$groups=product_options($id);}
while(count($groups)<2)$groups[]=['name'=>'Option '.(count($groups)+1),'values'=>[['label'=>'Choice A','extra_price'=>0],['label'=>'Choice B','extra_price'=>0]]];
// This part runs only after the user submits the form.
if ($_SERVER['REQUEST_METHOD'] === 'POST'){
 // This checks the hidden form security token.
 verify_csrf(); $id=filter_input(INPUT_POST,'id',FILTER_VALIDATE_INT); $product=['name'=>trim($_POST['name']??''),'slug'=>trim($_POST['slug']??''),'category'=>trim($_POST['category']??''),'price'=>(float)($_POST['price']??0),'description'=>trim($_POST['description']??''),'image'=>trim($_POST['image']??''),'stock_quantity'=>(int)($_POST['stock_quantity']??0),'is_active'=>isset($_POST['is_active'])?1:0];
 if(mb_strlen($product['name'])<3||mb_strlen($product['slug'])<3||mb_strlen($product['category'])<2||$product['price']<=0||mb_strlen($product['description'])<10)$errors[]='Complete all product fields.';
 $newGroups=[]; for($g=1;$g<=2;$g++){ $group=['name'=>trim($_POST["group_{$g}_name"]??''),'values'=>[]]; for($v=1;$v<=2;$v++)$group['values'][]=['label'=>trim($_POST["group_{$g}_value_{$v}"]??''),'extra_price'=>(float)($_POST["group_{$g}_price_{$v}"]??0)]; if($group['name']===''||$group['values'][0]['label']===''||$group['values'][1]['label']==='')$errors[]='Every option group needs a name and two choices.'; $newGroups[]=$group; }
 if(!$errors){try{db()->beginTransaction(); if($id){$statement=db()->prepare('UPDATE products SET name=?,slug=?,category=?,price=?,description=?,image=?,stock_quantity=?,is_active=? WHERE id=?');$statement->execute([$product['name'],$product['slug'],$product['category'],$product['price'],$product['description'],$product['image'],$product['stock_quantity'],$product['is_active'],$id]);$statement=db()->prepare('DELETE FROM product_option_groups WHERE product_id=?');$statement->execute([$id]);}else{$statement=db()->prepare('INSERT INTO products (name,slug,category,price,description,image,stock_quantity,is_active) VALUES (?,?,?,?,?,?,?,?)');$statement->execute([$product['name'],$product['slug'],$product['category'],$product['price'],$product['description'],$product['image'],$product['stock_quantity'],$product['is_active']]);$id=(int)db()->lastInsertId();}
 $insertGroup=db()->prepare('INSERT INTO product_option_groups (product_id,name,sort_order) VALUES (?,?,?)');$insertValue=db()->prepare('INSERT INTO product_option_values (group_id,label,extra_price,sort_order) VALUES (?,?,?,?)');foreach($newGroups as $gi=>$group){$insertGroup->execute([$id,$group['name'],$gi+1]);$groupId=(int)db()->lastInsertId();foreach($group['values'] as $vi=>$value)$insertValue->execute([$groupId,$value['label'],$value['extra_price'],$vi+1]);}db()->commit();set_flash('success','The product record was saved.');redirect('admin/products.php');}catch(Throwable $error){if(db()->inTransaction())db()->rollBack();$errors[]=$error->getMessage();}}
 $groups=$newGroups;
}
// These values are used in the page title and SEO meta tags.
$page_title =$id?'Edit Product':'Add Product'; $page_description='Administrator product editing form.'; $page_keywords='product CRUD, admin edit'; $help_page='help/admin.php';
// This opens the common page template and main menu.
require APP_ROOT.'/includes/header.php';
?>

<!-- This heading tells the user what this page does. -->
<header class="page-heading"><h1><?= $id?'Edit Product':'Add Product' ?></h1></header><div class="dashboard-layout"><?php require APP_ROOT.'/admin/_nav.php'; ?><div><?php foreach($errors as $error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endforeach; ?>
<!-- This form collects information from the user. -->
<form class="form-card form-grid" method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$id ?>"><div><label for="name">Name</label><input id="name" name="name" value="<?= e($product['name']) ?>" required></div><div><label for="slug">Slug</label><input id="slug" name="slug" value="<?= e($product['slug']) ?>" required></div><div><label for="category">Category</label><input id="category" name="category" value="<?= e($product['category']) ?>" required></div><div><label for="price">Base price</label><input id="price" name="price" type="number" min=".01" step=".01" value="<?= e((string)$product['price']) ?>" required></div><div><label for="stock_quantity">Stock</label><input id="stock_quantity" name="stock_quantity" type="number" min="0" value="<?= (int)$product['stock_quantity'] ?>"></div><div><label for="image">Image path</label><input id="image" name="image" value="<?= e($product['image']) ?>"></div><div class="full"><label for="description">Description</label><textarea id="description" name="description" rows="5" required><?= e($product['description']) ?></textarea></div><div class="full"><label><input type="checkbox" name="is_active" value="1"<?= checked((bool)$product['is_active']) ?>> Visible in catalogue</label></div>
<?php for($g=1;$g<=2;$g++): $group=$groups[$g-1]; ?><fieldset class="full"><legend>Option group <?= $g ?></legend><label for="group-<?= $g ?>">Group name</label><input id="group-<?= $g ?>" name="group_<?= $g ?>_name" value="<?= e($group['name']) ?>" required><div class="form-grid"><?php for($v=1;$v<=2;$v++): $value=$group['values'][$v-1]??['label'=>'','extra_price'=>0]; ?><div><label>Choice <?= $v ?></label><input name="group_<?= $g ?>_value_<?= $v ?>" value="<?= e($value['label']) ?>" required></div><div><label>Extra price</label><input name="group_<?= $g ?>_price_<?= $v ?>" type="number" step=".01" min="0" value="<?= e((string)$value['extra_price']) ?>"></div><?php endfor; ?></div></fieldset><?php endfor; ?><div class="form-actions"><button type="submit">Save product</button><a class="button button-secondary" href="<?= e(url('admin/products.php')) ?>">Cancel</a></div></form></div></div>
<?php
// This closes the common page template and prints the footer.
require APP_ROOT.'/includes/footer.php';
?>
