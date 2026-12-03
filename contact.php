<?php
/*
 * contact.php - Contact page with a message form
 * The form is sent with AJAX to ajax/send-message.php (see assets/js/contact.js).
 */

require_once 'includes/functions.php';

$pageTitle   = 'Contact us';
$activePage  = 'contact';
$pageScripts = ['assets/js/contact.js'];
include 'includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <h1>Contact us</h1>
        <p>Questions about a plant or your order? Send us a message.</p>
    </div>
</section>

<section class="section section-tight">
    <div class="container contact-grid">
        <div class="contact-info">
            <img src="assets/images/brand/contact-banner.png" alt="Selloum Atbp. contact details" class="contact-banner">

            <ul class="contact-list">
                <li>
                    <i class="fa-solid fa-phone"></i>
                    <div><small>Call or text</small><strong><?= e(STORE_PHONE) ?></strong></div>
                </li>
                <li>
                    <i class="fa-solid fa-location-dot"></i>
                    <div><small>Visit us</small><strong><?= e(STORE_LOCATION) ?></strong></div>
                </li>
                <li>
                    <i class="fa-brands fa-facebook"></i>
                    <div><small>Message us</small><a href="<?= e(STORE_FACEBOOK) ?>" target="_blank" rel="noopener">facebook.com/SelloumAtbp</a></div>
                </li>
            </ul>
        </div>

        <form id="contactForm" class="form-card" novalidate>
            <h3>Send a message</h3>
            <div class="form-row">
                <div class="form-group">
                    <label for="name">Your name</label>
                    <input type="text" id="name" name="name" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required>
                </div>
            </div>
            <div class="form-group">
                <label for="subject">Subject</label>
                <input type="text" id="subject" name="subject" required>
            </div>
            <div class="form-group">
                <label for="message">Message</label>
                <textarea id="message" name="message" rows="5" required></textarea>
            </div>
            <div class="form-message"></div>
            <button type="submit" class="btn btn-primary">Send message</button>
        </form>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
