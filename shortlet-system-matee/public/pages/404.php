<?php
$page_title = 'Page Not Found';
include __DIR__ . '/../../views/partials/_header.php';
?>

<section class="page-header-section" style="background-image: url('https://images.unsplash.com/photo-1578328819058-b69f3a3b0f6b?w=1600');">
    <div class="container">
        <h1 class="luxury-title">404</h1>
        <p class="subtitle">Page Not Found</p>
    </div>
</section>

<section style="padding: 80px 0; text-align: center;">
    <div class="container">
        <h2>Oops! The page you're looking for doesn't exist.</h2>
        <p>It might have been moved or deleted.</p>
        <a href="/" class="btn btn-primary">Go to Homepage</a>
    </div>
</section>

<?php
include __DIR__ . '/../../views/partials/_footer.php';
?>