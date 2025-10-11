<?php
$page_title = 'Gallery | Stunning Property Images';
$active_page = 'gallery';
include 'partials/_header.php';
?>

<!-- Page Header -->
<section class="page-header-section" style="background-image: url('https://images.unsplash.com/photo-1600585152225-3579fe9d9ae9?w=1600');">
    <div class="container">
        <h1 class="luxury-title">Property <span class="gold-text">Gallery</span></h1>
        <p class="subtitle">Explore the elegance and comfort of our luxury properties.</p>
    </div>
</section>

<!-- Gallery Section -->
<section class="gallery-page-section">
    <div class="container">
        <!-- Filter Buttons -->
        <div class="gallery-filters">
            <button class="filter-btn active" data-filter="*">All</button>
            <button class="filter-btn" data-filter=".5bed">5-Bedroom</button>
            <button class="filter-btn" data-filter=".4bed">4-Bedroom</button>
        </div>

        <!-- Gallery Grid -->
        <div class="gallery-grid">
            <?php foreach ($products as $id => $product): ?>
                <?php foreach ($product['images'] as $image): ?>
                    <div class="gallery-item-wrapper <?= htmlspecialchars($id) ?>">
                        <a href="/pages/product-details.php?id=<?= htmlspecialchars($id) ?>" class="gallery-item">
                            <img src="<?= htmlspecialchars($image) ?>" alt="<?= htmlspecialchars($product['title']) ?>">
                            <div class="gallery-overlay">
                                <h4><?= htmlspecialchars($product['title']) ?></h4>
                                <p>Click to view details</p>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php
include 'partials/_footer.php';
?>