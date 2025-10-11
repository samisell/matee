<?php
// Contact form logic will go here
$page_title = 'Contact Us - Lekki Luxury Short-Let';
$active_page = 'contact';
include 'partials/_header.php';
?>

    <!-- Contact Section -->
    <section class="contact-page-section">
        <div class="container">
            <h2 class="section-title">Get In Touch</h2>
            <p class="section-subtitle">We'd love to hear from you. Please fill out the form below or use our contact details.</p>

            <div class="row g-5 mt-4">
                <!-- Contact Form -->
                <div class="col-lg-7">
                    <div class="contact-form-card">
                        <h4 class="mb-4" style="color: var(--secondary);">Send us a Message</h4>
                        <form action="" method="post">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <input type="text" class="form-control" name="name" placeholder="Your Name" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <input type="email" class="form-control" name="email" placeholder="Your Email" required>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <input type="text" class="form-control" name="subject" placeholder="Subject" required>
                            </div>
                            <div class="form-group">
                                <textarea class="form-control" name="message" rows="5" placeholder="Your Message" required></textarea>
                            </div>
                            <button type="submit" class="btn-submit w-100">Send Message</button>
                        </form>
                    </div>
                </div>

                <!-- Contact Info & Map -->
                <div class="col-lg-5">
                    <div class="contact-info-card">
                        <h4 class="mb-4" style="color: var(--secondary);">Contact Information</h4>
                        <ul class="contact-details-list">
                            <li><i class="fas fa-map-marker-alt"></i> <span>Lekki Conservation Road, Lagos, Nigeria</span></li>
                            <li><i class="fas fa-phone"></i> <span>+234 703 972 6375</span></li>
                            <li><i class="fas fa-envelope"></i> <span>info@lekkiluxury.com</span></li>
                        </ul>
                        <div class="map-container mt-4">
                            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3964.656335395995!2d3.539956315392936!3d6.43787892596598!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x103bf6b7a3a8a2e9%3A0x8822563a63344391!2sLekki%20Conservation%20Centre!5e0!3m2!1sen!2sng!4v1678886543210!5m2!1sen!2sng" width="100%" height="250" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php
include 'partials/_footer.php';
?>