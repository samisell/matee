<?php
$page_title = 'My Dashboard';
include_once __DIR__ . '/../../../views/partials/_header.php';

// Protect this page: if user is not logged in, redirect to login
if (!isset($_SESSION['user'])) { // Protection is now handled in the DashboardController
    header('Location: /pages/auth/login.php');
    exit();
}

$user = $_SESSION['user'];
?>

<!-- Page Header -->
<section class="page-header-section" style="background-image: url('https://images.unsplash.com/photo-1505373877841-8d25f7d46678?w=1600');">
    <div class="container">
        <h1 class="luxury-title">My <span class="gold-text">Dashboard</span></h1>
        <p class="subtitle">Welcome back, <?= htmlspecialchars($user['name']) ?>!</p>
    </div>
</section>

<section class="dashboard-section">
    <div class="container">
        <div class="dashboard-grid">
            <main class="main-content">
                <div class="greeting-card">
                    <h4 class="mb-3">Hello, <?= htmlspecialchars($user['name']) ?>!</h4>
                    <p class="mb-0">From here you can manage your bookings and view your profile.</p>
                </div>
                <div class="grid">
                    <div class="card">
                        <h4 class="feature-title"><i class="fas fa-suitcase-rolling" style="color: var(--primary);"></i> Upcoming Bookings</h4>
                        <p>You have <strong>2</strong> upcoming bookings.</p>
                        <a href="#" class="btn btn-sm btn-outline-dark mt-2">View Bookings</a>
                    </div>
                    <div class="card">
                        <h4 class="feature-title"><i class="fas fa-history" style="color: var(--primary);"></i> Booking History</h4>
                        <p>You have stayed with us <strong>5</strong> times.</p>
                        <a href="#" class="btn btn-sm btn-outline-dark mt-2">View History</a>
                    </div>
                    <div class="card">
                        <h4 class="feature-title"><i class="fas fa-envelope" style="color: var(--primary);"></i> Messages</h4>
                        <p>You have <strong>3</strong> unread messages.</p>
                        <a href="#" class="btn btn-sm btn-outline-dark mt-2">Read Messages</a>
                    </div>
                </div>
            </main>
        </div>
    </div>
</section>

<?php
include_once __DIR__ . '/../../../views/partials/_footer.php';
?>