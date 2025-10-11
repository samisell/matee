<?php
// In a real application, you would validate and sanitize this POST data.
$booking_details = $_POST;

// For display purposes, ensure totalAmount is set.
$total_amount = isset($booking_details['totalAmount']) ? (float)$booking_details['totalAmount'] : 0;
$product_id = $booking_details['roomType'] ?? '5bed';

$page_title = 'Complete Your Payment';
$active_page = 'pricing';
include_once __DIR__ . '/../../views/partials/_header.php';
?>

<!-- Page Header -->
<section class="page-header-section" style="background-image: url('https://images.unsplash.com/photo-1518709268805-6ab62757a33a?w=1600');">
    <div class="container">
        <h1 class="luxury-title">Offline <span class="gold-text">Payment</span></h1>
        <p class="subtitle">Please complete the bank transfer and upload your receipt to confirm your booking.</p>
    </div>
</section>

<!-- Payment Section -->
<section class="payment-section">
    <div class="container">
        <div class="row g-5">

            <!-- Bank Details & Instructions -->
            <div class="col-lg-7">
                <div class="payment-instructions-card">
                    <h3 class="feature-title mb-4">Payment Instructions</h3>
                    <p class="text-muted">To finalize your booking, please transfer the total amount to the bank account below. Use your phone number as the payment reference.</p>

                    <div class="bank-details-card">
                        <div class="summary-item">
                            <span>Account Name:</span>
                            <strong>Lekki Luxury Stays Ltd.</strong>
                        </div>
                        <div class="summary-item">
                            <span>Account Number:</span>
                            <strong>1234567890</strong>
                        </div>
                        <div class="summary-item">
                            <span>Bank:</span>
                            <strong>Zenith Bank</strong>
                        </div>
                        <hr>
                        <div class="summary-total">
                            <span>Amount to Pay:</span>
                            <span class="total-price">₦<?= number_format($total_amount) ?></span>
                        </div>
                    </div>

                    <h3 class="feature-title mt-5 mb-4">Upload Receipt</h3>
                    <p class="text-muted">After making the payment, please upload a screenshot or photo of your transaction receipt below.</p>

                    <form action="/path/to/final-booking-handler.php" method="post" enctype="multipart/form-data">
                        <!-- Pass all booking data through hidden fields -->
                        <?php foreach ($booking_details as $key => $value): ?>
                            <?php if (is_array($value)): ?>
                                <?php foreach ($value as $item): ?>
                                    <input type="hidden" name="<?= htmlspecialchars($key) ?>[]" value="<?= htmlspecialchars($item) ?>">
                                <?php endforeach; ?>
                            <?php else: ?>
                                <input type="hidden" name="<?= htmlspecialchars($key) ?>" value="<?= htmlspecialchars($value) ?>">
                            <?php endif; ?>
                        <?php endforeach; ?>

                        <div class="form-group">
                            <label for="receiptUpload" class="file-upload-label">
                                <i class="fas fa-cloud-upload-alt"></i>
                                <span id="fileName">Choose a file...</span>
                            </label>
                            <input type="file" class="form-control d-none" id="receiptUpload" name="receipt" accept="image/png, image/jpeg, image/gif, application/pdf" required>
                        </div>

                        <button type="submit" class="cta-button w-100 text-center mt-4">Complete Booking</button>
                    </form>
                </div>
            </div>

            <!-- Image -->
            <div class="col-lg-5 d-none d-lg-block">
                <div class="payment-image-card" style="background-image: url('https://images.unsplash.com/photo-1600585152225-3579fe9d9ae9?w=800');">
                </div>
            </div>

        </div>
    </div>
</section>

<?php
include_once __DIR__ . '/../../views/partials/_footer.php';
?>