<?php
/*
This page shows an interactive Leaflet map for the public pickup location.
The comments in this file use very easy English to explain the main steps.
*/
// This loads the common project setup before the page continues.
require_once __DIR__.'/includes/bootstrap.php';
// These values are used in the page title and SEO meta tags.
$page_title ='Interactive Map'; $page_description='Find the fictional TinyRoom pickup area near the University of Windsor.'; $page_keywords='interactive map, Leaflet, OpenStreetMap'; $help_page='help/tools.php';
$extra_head='<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"><script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" defer></script><script src="'.e(url('js/map.js')).'" defer></script>';
require APP_ROOT.'/includes/header.php';
?>

<!-- This heading tells the user what this page does. -->
<header class="page-heading"><p><span class="badge">Interactive Leaflet map</span></p><h1>Pickup Area Map</h1><p>This is a fictional class-project pickup location at the University of Windsor.</p></header><div id="map" aria-label="Interactive map showing University of Windsor"></div>
<!-- This section groups related page information. -->
<section class="panel"><h2>Location</h2><p>University of Windsor<br>401 Sunset Avenue<br>Windsor, Ontario</p><p>This project is not a real store and does not operate a real pickup service.</p></section>
<?php
// This closes the common page template and prints the footer.
require APP_ROOT.'/includes/footer.php';
?>
