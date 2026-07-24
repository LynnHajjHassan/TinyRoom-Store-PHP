<?php
/*
This page shows the original video and audio files used by the project.
The comments in this file use very easy English to explain the main steps.
*/
// This loads the common project setup before the page continues.
require_once __DIR__.'/includes/bootstrap.php'; $page_title='Video and Sounds'; $page_description='Watch an original product video and play three original sounds.'; $page_keywords='HTML video, HTML audio, multimedia'; $help_page='help/media.php';
// This opens the common page template and main menu.
require APP_ROOT.'/includes/header.php';
?>

<!-- This heading tells the user what this page does. -->
<header class="page-heading"><h1>Video and Room Sounds</h1><p>The user controls every file with a Play button. Nothing starts automatically.</p></header>
<!-- This section groups related page information. -->
<section class="media-card"><h2>Product showcase video</h2>
<!-- This player lets the user start the video. -->
<video controls preload="metadata" poster="<?= e(url('images/product-12.jpg')) ?>"><source src="<?= e(url('media/tinyroom-showcase.mp4')) ?>" type="video/mp4">Your browser does not support video.</video></section><h2 class="section-heading">Original audio</h2><section class="media-grid"><article class="media-card"><h3>Welcome Tone</h3>
<!-- This player lets the user start the audio file. -->
<audio controls><source src="<?= e(url('media/welcome-tone.wav')) ?>" type="audio/wav"></audio></article><article class="media-card"><h3>Study Focus</h3><audio controls><source src="<?= e(url('media/study-focus.wav')) ?>" type="audio/wav"></audio></article><article class="media-card"><h3>Cozy Evening</h3><audio controls><source src="<?= e(url('media/cozy-evening.wav')) ?>" type="audio/wav"></audio></article></section>
<?php
// This closes the common page template and prints the footer.
require APP_ROOT.'/includes/footer.php';
?>
