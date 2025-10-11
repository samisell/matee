<?php
// This file is now a "view" and is included by AuthController@showLoginForm
$page_title = 'Login - Lekki Luxury Short-Let';
include_once __DIR__ . '/../../../views/partials/_header.php';
?>

    <div class="auth-page-wrapper">
        <div class="container auth-container">
            <div class="card auth-card">
                <h2 class="section-title mb-4">Welcome Back</h2>
                <?php if (isset($error) && $error): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>
                <form action="/login" method="post">
                    <div class="form-group">
                        <i class="fas fa-envelope form-icon"></i>
                        <input type="email" id="email" name="email" placeholder="Email Address" required>
                    </div>
                    <div class="form-group">
                        <i class="fas fa-lock form-icon"></i>
                        <input type="password" id="password" name="password" placeholder="Password" required>
                    </div>
                    <div class="form-group-inline">
                        <input type="checkbox" id="remember" name="remember">
                        <label for="remember">Remember Me</label>
                    </div>
                    <button type="submit" class="btn-submit mt-3">Login</button>
                    <div class="forgot-password">
                        <a href="/pages/auth/reset-password.php">Forgot Password?</a>
                    </div>
                    <div class="text-center mt-4">
                        <p>Don't have an account? <a href="/register" style="color: var(--primary); font-weight: 600;">Sign Up</a></p>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
    <script src="/js/main.js"></script>
<?php include_once __DIR__ . '/../../../views/partials/_footer.php'; ?>
</body>
</html>