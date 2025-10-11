<?php
$page_title = 'FAQ | Frequently Asked Questions';
$active_page = 'faq';
include 'partials/_header.php';
?>

<!-- Page Header -->
<section class="page-header-section" style="background-image: url('https://images.unsplash.com/photo-1555854877-bab0e564b8d5?w=1600');">
    <div class="container">
        <h1 class="luxury-title">Frequently Asked <span class="gold-text">Questions</span></h1>
        <p class="subtitle">Find answers to common questions about our property and services.</p>
    </div>
</section>

<!-- FAQ Section -->
<section class="faq-page-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="accordion" id="faqAccordion">
                    <!-- FAQ Item 1 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                What's included in the rental?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                All utilities (24/7 power supply), high-speed WiFi, Smart TVs with Netflix, a fully equipped kitchen, toiletries, fresh linens, towels, and access to all amenities within the secure estate.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ Item 2 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                What is the check-in/check-out time?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Check-in is from 2:00 PM and check-out is by 12:00 PM. Early check-in or late check-out can be arranged subject to availability and may incur additional charges.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ Item 3 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                Is there a security deposit?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Yes, a refundable security deposit is required. The amount varies based on the length of stay and will be fully refunded within 24-48 hours after a satisfactory property inspection upon checkout.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ Item 4 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                Can I host events or parties at the property?
                            </button>
                        </h2>
                        <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Small, intimate gatherings can be arranged with prior approval. However, large parties or events are not permitted to ensure the comfort and security of the estate. Please contact us to discuss your requirements.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ Item 5 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5">
                                What is your cancellation policy?
                            </button>
                        </h2>
                        <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                We offer a full refund for cancellations made at least 7 days before the check-in date. For cancellations made within 7 days of check-in, a partial refund may be applicable. Please refer to our booking terms for detailed information.
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

<?php
include 'partials/_footer.php';
?>