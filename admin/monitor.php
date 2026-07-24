<?php
/*
This private monitoring page checks the database, APIs, files, PHP, and website services.
The comments in this file use very easy English to explain the main steps.
*/
// This loads the common project setup before the page continues.
require_once dirname(__DIR__).'/includes/bootstrap.php';require_admin();

/*
This function completes one reusable job for the website.
*/
function service_check(string $url): array { if(!function_exists('curl_init'))return ['online'=>false,'message'=>'PHP cURL is not available.'];$curl=curl_init($url);curl_setopt_array($curl,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_TIMEOUT=>5,CURLOPT_NOBODY=>true,CURLOPT_FOLLOWLOCATION=>true]);curl_exec($curl);$code=(int)curl_getinfo($curl,CURLINFO_HTTP_CODE);$error=curl_error($curl);curl_close($curl);return ['online'=>$code>=200&&$code<500,'message'=>$error?:'HTTP '.$code]; }
$checks=[];
// This tries the database work and catches a problem safely.
try {$pdo=db();$pdo->query('SELECT 1');$checks[]=['name'=>'MySQL database','online'=>true,'message'=>'Connected to '.DB_NAME];$tableCount=(int)$pdo->query("SELECT COUNT(*) FROM information_schema.tables WHERE table_schema=DATABASE()")->fetchColumn();$checks[]=['name'=>'Database tables','online'=>$tableCount>=10,'message'=>$tableCount.' tables found'];$productCount=(int)$pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();$checks[]=['name'=>'Product records','online'=>$productCount>=20,'message'=>$productCount.' products found'];}catch(Throwable $error){$checks[]=['name'=>'MySQL database','online'=>false,'message'=>$error->getMessage()];}
$checks[]=['name'=>'PHP session','online'=>session_status()===PHP_SESSION_ACTIVE,'message'=>'Session ID is available'];
$checks[]=['name'=>'Password hashing','online'=>function_exists('password_hash'),'message'=>'password_hash() check'];
$checks[]=['name'=>'Product images','online'=>count(glob(APP_ROOT.'/images/product-*.jpg'))>=20,'message'=>count(glob(APP_ROOT.'/images/product-*.jpg')).' image files found'];
$checks[]=['name'=>'Showcase video','online'=>is_file(APP_ROOT.'/media/tinyroom-showcase.mp4'),'message'=>'MP4 file check'];
$weather=service_check('https://api.open-meteo.com/v1/forecast?latitude=42.3&longitude=-83.0&current=temperature_2m');$checks[]=['name'=>'Open-Meteo API']+$weather;
$currency=service_check('https://api.frankfurter.dev/v2/rate/CAD/USD');$checks[]=['name'=>'Frankfurter API']+$currency;
// These values are used in the page title and SEO meta tags.
$page_title ='Website Monitor';$page_description='Check the working condition of database, files and services.';$page_keywords='website monitoring, online offline status';$help_page='help/admin.php';require APP_ROOT.'/includes/header.php';
?>

<!-- This heading tells the user what this page does. -->
<header class="page-heading"><p><span class="badge">Online / offline report</span></p><h1>Website Service Monitor</h1><p>Checked at <?= e(date('F j, Y g:i:s A')) ?></p></header><div class="dashboard-layout"><?php require APP_ROOT.'/admin/_nav.php'; ?><div class="panel"><?php foreach($checks as $check): ?><div class="monitor-row"><div><strong><?= e($check['name']) ?></strong><br><span class="small-text"><?= e($check['message']) ?></span></div><span class="status-badge <?= $check['online']?'status-success':'status-error' ?>"><?= $check['online']?'ONLINE':'OFFLINE' ?></span></div><?php endforeach; ?></div></div>
<?php
// This closes the common page template and prints the footer.
require APP_ROOT.'/includes/footer.php';
?>
