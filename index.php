<?php
/*
 * index.php - Home page
 */

require_once 'includes/functions.php';

// Featured products (chosen by the admin with the "Featured" checkbox)
$featuredResult   = mysqli_query($conn, 'SELECT * FROM products WHERE is_featured = 1 ORDER BY id LIMIT 4');
$featuredProducts = mysqli_fetch_all($featuredResult, MYSQLI_ASSOC);

// Newest products
$latestResult   = mysqli_query($conn, 'SELECT * FROM products ORDER BY created_at DESC, id DESC LIMIT 4');
$latestProducts = mysqli_fetch_all($latestResult, MYSQLI_ASSOC);

// The ceramic pot promo uses the first product in the "Pots" category
$potResult = mysqli_query($conn, "SELECT * FROM products WHERE category = 'Pots' ORDER BY id LIMIT 1");
$promoPot  = mysqli_fetch_assoc($potResult);

$testimonials = [
    ['name' => 'Jhon Rañises', 'photo' => 'jhon-ranises.jpg'],
    ['name' => 'Erika Saldi',  'photo' => 'erika-saldi.jpg'],
    ['name' => 'Mark Perjes',  'photo' => 'mark-perjes.jpg'],
];

$pageTitle  = 'Home';
$activePage = 'home';
include 'includes/header.php';
?>

<!-- Hero -->
<section class="hero">
    <div class="container hero-inner">
        <div class="hero-text">
            <span class="eyebrow">Plants from Los Baños, Laguna</span>
            <h1>Purify, beautify and freshen your spaces.</h1>
            <p class="lead">Affordable, healthy plants potted and delivered to your door by Selloum Atbp.</p>
            <a href="products.php" class="btn btn-primary">
                Shop plants <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>
        <div class="hero-image">
            <img src="assets/images/brand/hero-plant.png" alt="Selloum plant">
        </div>
    </div>
</section>

<!-- Categories -->
<section class="section">
    <div class="container">
        <div class="category-grid">
            <a href="products.php?category=Plant+Sets" class="category-card">
                <img src="assets/images/banners/category-1.jpg" alt="Plant sets">
            </a>
            <a href="products.php?category=Plants" class="category-card">
                <img src="assets/images/banners/category-2.jpg" alt="Plants">
            </a>
            <a href="products.php?category=Pots" class="category-card">
                <img src="assets/images/banners/category-3.jpg" alt="Pots">
            </a>
        </div>
    </div>
</section>

<!-- Featured products -->
<section class="section">
    <div class="container">
        <div class="section-heading">
            <h2>Featured products</h2>
            <a href="products.php" class="link-arrow">View all <i class="fa-solid fa-arrow-right"></i></a>
        </div>
        <div class="product-grid">
            <?php foreach ($featuredProducts as $product): ?>
                <?php include 'includes/product-card.php'; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Latest products -->
<section class="section">
    <div class="container">
        <div class="section-heading">
            <h2>Just arrived</h2>
            <a href="products.php?sort=newest" class="link-arrow">View all <i class="fa-solid fa-arrow-right"></i></a>
        </div>
        <div class="product-grid">
            <?php foreach ($latestProducts as $product): ?>
                <?php include 'includes/product-card.php'; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Ceramic pot promo -->
<?php if ($promoPot): ?>
<section class="section">
    <div class="container">
        <div class="promo">
            <div class="promo-image">
                <img src="<?= e($promoPot['image']) ?>" alt="<?= e($promoPot['name']) ?>">
            </div>
            <div class="promo-text">
                <span class="eyebrow">Only at Selloum Atbp.</span>
                <h2>Ceramic plant pots</h2>
                <p><?= e($promoPot['description']) ?></p>
                <a href="product.php?id=<?= (int) $promoPot['id'] ?>" class="btn btn-primary">
                    Buy now for <?= format_price($promoPot['price']) ?>
                </a>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Testimonials -->
<section class="section">
    <div class="container">
        <div class="section-heading">
            <h2>What our customers say</h2>
        </div>
        <div class="testimonial-grid">
            <?php foreach ($testimonials as $testimonial): ?>
                <figure class="testimonial">
                    <div class="stars">
                        <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star-half-stroke"></i>
                    </div>
                    <blockquote>
                        “These arrived and I'm so pleasantly surprised. I figured you get what you pay for, but no.
                        These are beautiful and perfect and I'm so glad I stumbled on them.”
                    </blockquote>
                    <figcaption>
                        <img src="assets/images/testimonials/<?= e($testimonial['photo']) ?>" alt="">
                        <span><?= e($testimonial['name']) ?></span>
                    </figcaption>
                </figure>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
