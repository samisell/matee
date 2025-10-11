<?php
$page_title = 'Payment - Lekki Luxury Short-Let';
include 'partials/_header.php';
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
                            <strong><?= $settings['account_name'] ?? '' ?></strong>
                        </div>
                        <div class="summary-item">
                            <span>Account Number:</span>
                            <strong><?= $settings['account_number'] ?? '' ?></strong>
                        </div>
                        <div class="summary-item">
                            <span>Bank:</span>
                            <strong><?= $settings['bank_name'] ?? '' ?></strong>
                        </div>
                        <hr>
                        <div class="summary-total">
                            <span>Amount to Pay:</span>
                            <span class="total-price">&#8358;<?= number_format($total_amount) ?></span>
                        </div>
                    </div>

                    <hr>

                    <h3 class="feature-title mt-5 mb-4">Upload Receipt</h3>
                    <p class="text-muted">After making the payment, please upload a screenshot of your transaction receipt below. Your booking will be confirmed once we verify the payment.</p>
                    <form action="/payment/upload" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="booking_id" value="<?= $booking->id ?>">
                        <div class="mb-3">
                            <input class="form-control" type="file" name="receipt" id="receipt" required>
                        </div>
                        <button type="submit" class="btn-submit">Upload & Confirm</button>
                    </form>
                </div>
            </div>

            <!-- Booking Summary -->
            <div class="col-lg-5">
                <div class="booking-summary-card">
                    <h3 class="feature-title mb-4">Booking Summary</h3>
                    <div class="summary-item">
                        <span>Property:</span>
                        <strong><?= htmlspecialchars($booking->property->title) ?></strong>
                    </div>
                    <div class="summary-item">
                        <span>Check-in:</span>
                        <strong><?= date('F j, Y', strtotime($booking->start_date)) ?></strong>
                    </div>
                    <div class="summary-item">
                        <span>Check-out:</span>
                        <strong><?= date('F j, Y', strtotime($booking->end_date)) ?></strong>
                    </div>
                    <hr>
                    <div class="summary-total">
                        <span>Total:</span>
                        <span class="total-price">&#8358;<?= number_format($total_amount) ?></span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<?php
include 'partials/_footer.php';
?>