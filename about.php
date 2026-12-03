<?php
/*
 * about.php - About us and Frequently Asked Questions
 */

require_once 'includes/functions.php';

$faqs = [
    [
        'question' => 'What kinds of plants do you sell?',
        'answer'   => 'We offer sunlight-loving and shade-loving plants, trailing plants, shrubs and trees: Philodendrons, Ferns, Aglaonemas, Syngonium, Rubber trees, Caladiums, Peace lilies and much more.',
    ],
    [
        'question' => 'Where are you located?',
        'answer'   => 'Our garden is in ' . STORE_LOCATION . '. You are welcome to visit us, just send us a message first.',
    ],
    [
        'question' => 'How do I pay?',
        'answer'   => 'You can pay cash on delivery or through GCash. We will text you to confirm your order.',
    ],
    [
        'question' => 'How much is shipping?',
        'answer'   => 'Shipping is a flat ' . format_price(SHIPPING_FEE) . ' and free for orders of ' . format_price(FREE_SHIPPING_MIN) . ' or more.',
    ],
];

$pageTitle   = 'About us';
$activePage  = 'about';
$pageScripts = ['assets/js/about.js'];
include 'includes/header.php';
?>

<section class="hero hero-small">
    <div class="container hero-inner">
        <div class="hero-text">
            <span class="eyebrow">Since 2013</span>
            <h1>Plants that give a dramatic accent to your home.</h1>
            <p class="lead">
                Selloum Atbp. started as a small garden in Los Baños, Laguna. Today we bring affordable,
                healthy plants to homes and offices across the country.
            </p>
        </div>
        <div class="hero-image">
            <img src="assets/images/brand/hero-plant.png" alt="Selloum plant">
        </div>
    </div>
</section>

<section class="section">
    <div class="container about-grid">
        <div>
            <h2>Frequently asked questions</h2>
            <div class="faq-list">
                <?php foreach ($faqs as $faq): ?>
                    <div class="faq-item">
                        <button class="faq-question">
                            <?= e($faq['question']) ?>
                            <i class="fa-solid fa-plus"></i>
                        </button>
                        <div class="faq-answer"><p><?= e($faq['answer']) ?></p></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="video-card">
            <video src="assets/videos/faq-video.mp4" controls muted playsinline preload="metadata"></video>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
