<?php
$page_title = 'Pricing | Affordable Luxury';
$active_page = 'pricing';
include 'partials/_header.php';
?>

<!-- Page Header -->
<section class="page-header-section" style="background-image: url('https://images.unsplash.com/photo-1582268611958-ebfd161ef9cf?w=1600');">
    <div class="container">
        <h1 class="luxury-title">Our <span class="gold-text">Pricing</span></h1>
        <p class="subtitle">Transparent and competitive rates for an unforgettable luxury experience.</p>
    </div>
</section>

<!-- Pricing Section -->
<section id="pricing" class="pricing-section">
    <div class="container">
        <h2 class="section-title">Select Your Ideal Residence</h2>
        <p class="section-subtitle">Competitive pricing with exclusive discounts for extended stays. Click a card for more details.</p>

        <div class="row">
            <div class="col-lg-6 fade-in">
                <a href="/product-details?id=5bed" class="pricing-card-link">
                    <div class="pricing-card h-100">
                        <div class="room-type">🛏 5-Bedroom Duplex</div>
                        <div class="price">₦300,000</div>
                        <div class="price-detail">per night</div>
                        <div class="discount-badge">2+ Nights: ₦250K/night 🔥</div>
                        <p style="color: #666; margin-top: 20px;">
                            The epitome of spacious luxury, perfect for large families, groups, or executive retreats.
                        </p>
                        <div class="view-details-btn">View Details <i class="fas fa-arrow-right"></i></div>
                    </div>
                </a>
            </div>

            <div class="col-lg-6 fade-in">
                <a href="/product-details?id=4bed" class="pricing-card-link">
                    <div class="pricing-card h-100">
                        <div class="room-type">🛏 4-Bedroom Duplex</div>
                        <div class="price">₦250,000</div>
                        <div class="price-detail">per night</div>
                        <div class="discount-badge">2+ Nights: ₦220K/night 🔥</div>
                        <p style="color: #666; margin-top: 20px;">
                            An elegant and comfortable haven, ideal for families, small groups, or discerning business travelers.
                        </p>
                        <div class="view-details-btn">View Details <i class="fas fa-arrow-right"></i></div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>

<?php
include 'partials/_footer.php';
?>