<?php
/*
 * footer.php
 * The bottom part of every page.
 *
 * A page can set $pageScripts before including this file
 * to load extra JavaScript files, for example:
 *   $pageScripts = ['assets/js/cart.js'];
 */

$pageScripts = $pageScripts ?? [];
?>
</main>

<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-brand">
            <img src="assets/images/brand/logo.png" alt="<?= e(SITE_NAME) ?>" class="footer-logo">
            <p>Affordable plants that purify, beautify and freshen your spaces. Shop from the comfort of your home.</p>
        </div>

        <div>
            <h4>Shop</h4>
            <ul>
                <li><a href="products.php">All products</a></li>
                <li><a href="products.php?category=Plant+Sets">Plant sets</a></li>
                <li><a href="products.php?category=Plants">Plants</a></li>
                <li><a href="products.php?category=Pots">Pots</a></li>
            </ul>
        </div>

        <div>
            <h4>Help</h4>
            <ul>
                <li><a href="about.php">About us &amp; FAQ</a></li>
                <li><a href="contact.php">Contact us</a></li>
                <li><a href="account.php">My account</a></li>
                <li><a href="cart.php">My cart</a></li>
            </ul>
        </div>

        <div>
            <h4>Visit us</h4>
            <ul>
                <li><i class="fa-solid fa-location-dot"></i> <?= e(STORE_LOCATION) ?></li>
                <li><i class="fa-solid fa-phone"></i> <?= e(STORE_PHONE) ?></li>
                <li><a href="<?= e(STORE_FACEBOOK) ?>" target="_blank" rel="noopener"><i class="fa-brands fa-facebook"></i> Facebook</a></li>
            </ul>
        </div>
    </div>

    <div class="container footer-bottom">
        <p>&copy; <?= date('Y') ?> <?= e(SITE_NAME) ?> All rights reserved.</p>
    </div>
</footer>

<!-- Small pop-up message used by our JavaScript -->
<div class="toast" id="toast"></div>

<!-- jQuery -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<!-- Our scripts -->
<script src="assets/js/main.js"></script>
<?php foreach ($pageScripts as $script): ?>
    <script src="<?= e($script) ?>"></script>
<?php endforeach; ?>
</body>
</html>
