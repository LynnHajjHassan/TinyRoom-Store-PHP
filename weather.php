<?php
/*
This page shows the weather form. JavaScript calls the Open-Meteo API.
The comments in this file use very easy English to explain the main steps.
*/
// This loads the common project setup before the page continues.
require_once __DIR__.'/includes/bootstrap.php'; $page_title='Weather Tool'; $page_description='Check weather with Open-Meteo.'; $page_keywords='weather API, Open-Meteo'; $help_page='help/tools.php';
// This opens the common page template and main menu.
require APP_ROOT.'/includes/header.php';
?>

<!-- This heading tells the user what this page does. -->
<header class="page-heading"><p><span class="badge">Open-Meteo service</span></p><h1>Student Room Weather</h1></header>
<!-- This form collects information from the user. -->
<form class="form-card" id="weather-form"><label for="weather-city">City, province or country</label><input id="weather-city" value="Windsor, Ontario" required><div class="form-actions"><button type="submit">Get weather</button></div></form>
<!-- This section groups related page information. -->
<section class="panel" id="weather-result" aria-live="polite"></section><script src="<?= e(url('js/apis.js')) ?>" defer></script>
<?php
// This closes the common page template and prints the footer.
require APP_ROOT.'/includes/footer.php';
?>
