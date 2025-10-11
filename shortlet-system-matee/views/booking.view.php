<?php
$product_id = $_GET['id'] ?? '5bed';
$nights = $_GET['nights'] ?? 1;
$checkin_date = $_GET['checkin'] ?? '';

// This product data should ideally be loaded from a database or a shared config file
$products = [
    '5bed' => [
        'title' => '5-Bedroom Fully Detached Duplex',
        'price_single' => 300000,
        'price_multi' => 250000,
        'image' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=800',
    ],
    '4bed' => [
        'title' => '4-Bedroom Fully Detached Duplex',
        'price_single' => 250000,
        'price_multi' => 220000,
        'image' => 'https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?w=800',
    ]
];

$product = $products[$product_id] ?? $products['5bed'];

$page_title = 'Book Your Stay - ' . $product['title'];
$active_page = 'pricing'; // Keep pricing active as it's part of the flow
include 'partials/_header.php';
?>

<!-- Page Header -->
<section class="page-header-section" style="background-image: url('<?= htmlspecialchars($product['image']) ?>');">
    <div class="container">
        <h1 class="luxury-title">Confirm Your <span class="gold-text">Booking</span></h1>
        <p class="subtitle">You're just a few steps away from securing your luxury stay.</p>
    </div>
</section>

<!-- Booking Section -->
<section class="booking-section">
    <div class="container">
        <form id="bookingForm" action="/pages/payment.php" method="POST">
            <div class="row g-5">
                <!-- Booking Form -->
                <div class="col-lg-7">
                    <div class="booking-form-card">
                        <h3 class="feature-title mb-4">Guest Information</h3>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <input type="text" class="form-control" id="fullName" name="fullName" placeholder="Full Name" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="email" class="form-control" id="email" name="email" placeholder="Email Address" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="tel" class="form-control" id="phone" name="phone" placeholder="Phone Number" required>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <h3 class="feature-title mb-4">Booking Details</h3>
                        <input type="hidden" id="bookingRoomType" name="roomType" value="<?= htmlspecialchars($product_id) ?>">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="bookingCheckIn" class="form-label">Check-in Date</label>
                                    <input type="date" class="form-control" id="bookingCheckIn" name="checkInDate" value="<?= htmlspecialchars($checkin_date) ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="bookingNights" class="form-label">Number of Nights</label>
                                    <input type="number" class="form-control" id="bookingNights" name="nights" min="1" value="<?= htmlspecialchars($nights) ?>" required>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Additional Services (Optional)</label>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="bookingAirport" name="services[]" value="airport">
                                <label class="form-check-label" for="bookingAirport">Airport Pickup/Drop-off - ₦50,000</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="bookingCleaning" name="services[]" value="cleaning">
                                <label class="form-check-label" for="bookingCleaning">Extra Cleaning Service - ₦25,000</label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Booking Summary -->
                <div class="col-lg-5">
                    <div class="booking-summary-card">
                        <h3 class="feature-title mb-4">Booking Summary</h3>
                        <div class="summary-item">
                            <span>Property:</span>
                            <strong><?= htmlspecialchars($product['title']) ?></strong>
                        </div>
                        <div class="summary-item">
                            <span>Rate per night:</span>
                            <strong id="summaryRate">₦0</strong>
                        </div>
                        <hr>
                        <div class="summary-item">
                            <span>Accommodation Cost:</span>
                            <strong id="summaryAccommodation">₦0</strong>
                        </div>
                        <div class="summary-item">
                            <span>Additional Services:</span>
                            <strong id="summaryServices">₦0</strong>
                        </div>
                        <hr class="my-3">
                        <div class="summary-total">
                            <span>Total Amount</span>
                            <span class="total-price" id="summaryTotal">₦0</span>
                        </div>

                        <input type="hidden" id="totalAmountInput" name="totalAmount" value="">
                        <button type="submit" class="cta-button w-100 text-center mt-4">Proceed to Payment</button>
                        <p class="text-center small text-muted mt-3">You will be redirected to our secure payment gateway.</p>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>

<?php
include 'partials/_footer.php';
?>