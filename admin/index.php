<?php
/*
This private dashboard shows live MySQL totals and two fixed-size Chart.js graphs.
The comments in this file use very easy English to explain the main steps.
*/
// This loads the common project setup before the page continues.
require_once dirname(__DIR__).'/includes/bootstrap.php';
// This allows only the administrator to continue.
require_admin();
$counts=['users'=>0,'products'=>0,'orders'=>0,'questions'=>0,'revenue'=>0]; $categories=[]; $statuses=[];
// This tries the database work and catches a problem safely.
try {
 $counts['users']=(int)db()->query("SELECT COUNT(*) FROM users WHERE role='customer'")->fetchColumn();
 $counts['products']=(int)db()->query('SELECT COUNT(*) FROM products')->fetchColumn();
 $counts['orders']=(int)db()->query('SELECT COUNT(*) FROM orders')->fetchColumn();
 $counts['questions']=(int)db()->query("SELECT COUNT(*) FROM questions WHERE status='Open'")->fetchColumn();
 $counts['revenue']=(float)db()->query("SELECT COALESCE(SUM(total),0) FROM orders WHERE status<>'Cancelled'")->fetchColumn();
 $categories=db()->query('SELECT category,COUNT(*) AS total FROM products GROUP BY category ORDER BY category')->fetchAll();
 $statuses=db()->query('SELECT status,COUNT(*) AS total FROM orders GROUP BY status ORDER BY status')->fetchAll();
} catch(Throwable $error){$errorMessage=database_message($error);}
$categoryLabels=array_column($categories,'category'); $categoryValues=array_map('intval',array_column($categories,'total')); $orderLabels=array_column($statuses,'status'); $orderValues=array_map('intval',array_column($statuses,'total'));
// These values are used in the page title and SEO meta tags.
$page_title ='Admin Dashboard'; $page_description='Administrator statistics and data graphs.'; $page_keywords='admin dashboard, data visualization, Chart.js'; $help_page='help/admin.php';
$extra_head='<script src="https://cdn.jsdelivr.net/npm/chart.js@4.5.1/dist/chart.umd.min.js" defer></script><script>window.tinyRoomCharts='.json_encode(['categories'=>['labels'=>$categoryLabels,'values'=>$categoryValues],'orders'=>['labels'=>$orderLabels,'values'=>$orderValues]]).';</script><script src="'.e(url('js/admin-charts.js')).'" defer></script>';
require APP_ROOT.'/includes/header.php';
?>

<!-- This heading tells the user what this page does. -->
<header class="page-heading">
    <p><span class="badge">Private administrator area</span></p>
    <h1>Admin Dashboard</h1>
    <p>Use this page to see quick database totals and simple store graphs.</p>
</header>

<div class="dashboard-layout">
    <?php require APP_ROOT.'/admin/_nav.php'; ?>

    <!-- This is the main dashboard information beside the admin menu. -->
    <div class="dashboard-content">
        <?php if (!empty($errorMessage)): ?>
            <div class="alert alert-error"><?= e($errorMessage) ?></div>
        <?php endif; ?>

        <!-- These cards show live totals from the MySQL database. -->
        
<!-- This section groups related page information. -->
<section class="stat-grid dashboard-stat-grid" aria-label="Website totals">
            <article class="stat-card"><strong><?= $counts['users'] ?></strong>Customers</article>
            <article class="stat-card"><strong><?= $counts['products'] ?></strong>Products</article>
            <article class="stat-card"><strong><?= $counts['orders'] ?></strong>Orders</article>
            <article class="stat-card"><strong><?= $counts['questions'] ?></strong>Open questions</article>
            <article class="stat-card"><strong><?= money($counts['revenue']) ?></strong>Demo revenue</article>
        </section>

        <h2 class="section-heading">Data visualization</h2>

        <!-- Each graph has a fixed responsive area so it cannot grow forever. -->
        <section class="dashboard-charts" aria-label="Administrator graphs">
            <article class="card chart-box">
                <h3>Products by category</h3>
                <div class="chart-area">
                    <canvas id="category-chart" aria-label="Bar graph of products by category"></canvas>
                </div>
            </article>

            <article class="card chart-box">
                <h3>Orders by status</h3>
                <div class="chart-area">
                    <canvas id="order-chart" aria-label="Doughnut graph of orders by status"></canvas>
                </div>
            </article>
        </section>
    </div>
</div>
<?php
// This closes the common page template and prints the footer.
require APP_ROOT.'/includes/footer.php';
?>
