<?php
$page_title = 'House Rules & Instructions';
$active_page = 'instructions';
include_once __DIR__ . '/../../views/partials/_header.php';
?>

<!-- Page Header -->
<section class="page-header-section" style="background-image: url('https://images.unsplash.com/photo-1556742502-ec7c0e9f34b1?w=1600');">
    <div class="container">
        <h1 class="luxury-title">House <span class="gold-text">Rules</span></h1>
        <p class="subtitle">To ensure a pleasant stay for everyone, please observe the following guidelines.</p>
    </div>
</section>

<!-- Instructions Section -->
<section class="instructions-section">
    <div class="container">
        <div class="row g-5">
            <!-- The Dos -->
            <div class="col-lg-6">
                <div class="rules-card dos-card">
                    <div class="rules-header">
                        <i class="fas fa-check-circle"></i>
                        <h3>The Do's</h3>
                    </div>
                    <ul class="rules-list">
                        <li><strong>Conserve Energy:</strong> Please turn off lights, air conditioners, and other appliances when not in use or when leaving the property.</li>
                        <li><strong>Report Issues Promptly:</strong> If you notice any damage or malfunction, please report it to the agent immediately.</li>
                        <li><strong>Respect Quiet Hours:</strong> Please keep noise levels to a minimum between 10:00 PM and 8:00 AM.</li>
                        <li><strong>Use Appliances as Instructed:</strong> Please follow the provided instructions for all kitchen and home appliances.</li>
                        <li><strong>Dispose of Trash Properly:</strong> Use the designated bins for trash and recycling.</li>
                        <li><strong>Secure the Property:</strong> Always lock doors and windows when you leave the apartment.</li>
                    </ul>
                </div>
            </div>

            <!-- The Don'ts -->
            <div class="col-lg-6">
                <div class="rules-card donts-card">
                    <div class="rules-header">
                        <i class="fas fa-times-circle"></i>
                        <h3>The Don'ts</h3>
                    </div>
                    <ul class="rules-list">
                        <li><strong>No Smoking:</strong> Smoking is strictly prohibited inside the property. A designated smoking area is available outside.</li>
                        <li><strong>No Unregistered Guests:</strong> Only registered guests are permitted to stay overnight. Please get prior approval for any visitors.</li>
                        <li><strong>No Parties or Events:</strong> Hosting parties or large gatherings is not allowed without explicit prior permission.</li>
                        <li><strong>No Pets:</strong> For the comfort of all our guests, pets are not permitted on the premises.</li>
                        <li><strong>Do Not Move Furniture:</strong> Please do not rearrange or move any furniture or large items.</li>
                        <li><strong>Do Not Flush Foreign Objects:</strong> Please avoid flushing anything other than toilet paper to prevent plumbing issues.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
include_once __DIR__ . '/../../views/partials/_footer.php';
?>