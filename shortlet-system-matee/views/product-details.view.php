<?php
$page_title = $product['title'];
$active_page = 'pricing';
include 'partials/_header.php';
?>

<!-- Product Details Section -->
<section class="product-details-section">
    <div class="container">
        <!-- Product Header -->
        <div class="text-center mb-5">
            <h1 class="luxury-title"><?= htmlspecialchars($product['title']) ?></h1>
            <p class="subtitle" style="color: #555;"><?= htmlspecialchars($product['subtitle']) ?></p>
        </div>

        <div class="row g-5">
            <!-- Gallery -->
            <div class="col-lg-7">
                <div class="main-image-container mb-3">
                    <img src="<?= htmlspecialchars($product['main_image']) ?>" alt="Main view of <?= htmlspecialchars($product['title']) ?>" class="img-fluid">
                </div>
                <div class="thumbnail-grid">
                    <?php foreach ($product['gallery'] as $image): ?>
                    <div class="thumbnail-item">
                        <img src="<?= htmlspecialchars($image) ?>" alt="Thumbnail view" class="img-fluid">
                    </div>
                    <?php endforeach; ?>
                    <div class="thumbnail-item video-thumbnail">
                        <a href="https://www.youtube.com/watch?v=<?= htmlspecialchars($product['video_id']) ?>" target="_blank">
                            <i class="fab fa-youtube"></i>
                            <span>Watch Video</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Details and Booking -->
            <div class="col-lg-5">
                <div class="product-info-card">
                    <h3 class="feature-title">Key Features & Amenities</h3>
                    <ul class="amenities-list">
                        <?php foreach ($product['amenities'] as $amenity): ?>
                        <li><i class="fas fa-check-circle"></i> <?= htmlspecialchars($amenity) ?></li>
                        <?php endforeach; ?>
                    </ul>

                    <hr class="my-4">

                    <h3 class="feature-title">Pricing</h3>
                    <div class="price-display">
                        <span class="price">₦<?= number_format($product['price_single']) ?></span>
                        <span class="price-detail">/ night</span>
                    </div>
                    <div class="discount-badge mb-4">2+ Nights: ₦<?= number_format($product['price_multi']) ?>/night</div>

                    <a href="/booking?property_id=<?= htmlspecialchars($product_id) ?>" class="cta-button w-100 text-center">Book Now</a>
                </div>
            </div>
        </div>

        <div class="row mt-5">
            <div class="col-12">
                <div class="product-description-card">
                    <h3 class="feature-title">Property Description</h3>
                    <p><?= htmlspecialchars($product['description']) ?></p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
include 'partials/_footer.php';
?>