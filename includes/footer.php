<?php
/*
This common template prints the footer, JavaScript files, and page closing tags.
The comments in this file use very easy English to explain the main steps.
*/
?>
</main>

<footer class="site-footer">
    <div class="footer-grid">
        
<!-- This section groups related page information. -->
<section>
            <h2>TinyRoom Essentials</h2>
            <p>A PHP and MySQL student store for useful small-room products.</p>
            <p class="small-text">Created by Lynn · 2026</p>
        </section>
        <section>
            <h2>Shop</h2>
            <p><a href="<?= e(url('catalogue.php')) ?>">Catalogue</a></p>
            <p><a href="<?= e(url('quote.php')) ?>">Quote calculator</a></p>
            <p><a href="<?= e(url('media.php')) ?>">Video and sounds</a></p>
        </section>
        <section>
            <h2>Account</h2>
            <p><a href="<?= e(url('profile.php')) ?>">Profile</a></p>
            <p><a href="<?= e(url('order-history.php')) ?>">Order history</a></p>
            <p><a href="<?= e(url('questions.php')) ?>">Customer questions</a></p>
        </section>
        <section>
            <h2>Documentation</h2>
            <p><a href="<?= e(url('training.php')) ?>">Interactive training</a></p>
            <p><a href="<?= e(url('help/start.php')) ?>">Help wiki</a></p>
            <p><a href="<?= e(url('docs/user-guide.html')) ?>">User guide</a></p>
        </section>
    </div>
</footer>
</body>
</html>
