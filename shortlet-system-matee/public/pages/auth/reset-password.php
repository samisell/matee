<?php
// Password reset logic will go here
$page_title = 'Reset Password - Lekki Luxury Short-Let';
include_once __DIR__ . '/../../../views/partials/_header.php';
?>

    <div class="auth-page-wrapper">
        <div class="container auth-container">
            <div class="card auth-card">
                <h2 class="section-title mb-4">Reset Password</h2>
                <p class="text-center text-muted mb-4">Enter your email and we'll send you a link to get back into your account.</p>
                <form action="" method="post">
                    <div class="form-group">
                        <i class="fas fa-envelope form-icon"></i>
                        <input type="email" id="email" name="email" placeholder="Enter your email address" required>
                    </div>
                    <button type="submit" class="btn-submit mt-3">Send Password Reset Link</button>
                </form>
            </div>
        </div>
    </div>

    <?php
include_once __DIR__ . '/../../../views/partials/_footer.php';
?>