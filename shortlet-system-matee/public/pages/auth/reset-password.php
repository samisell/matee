<?php
// Password reset logic will go here
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Matee Shortlet System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>

    <header class="navbar">
        <div class="logo">Matee</div>
        <nav>
            <a href="/">Home</a>
        </nav>
        <div class="auth-buttons">
            <a href="/pages/auth/login.php"><button class="login">Login</button></a>
        </div>
    </header>

    <div class="container auth-container">
        <div class="card auth-card">
            <h2>Reset Your Password</h2>
            <form action="" method="post">
                <div class="form-group">
                    <label for="email">Enter your email address</label>
                    <input type="email" id="email" name="email" required>
                    <i class="fas fa-envelope form-icon"></i>
                </div>
                <button type="submit" class="btn-submit">Send Password Reset Link</button>
            </form>
        </div>
    </div>

    <footer class="footer">
        <p>&copy; 2024 Matee Shortlet System. All rights reserved.</p>
    </footer>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="/js/main.js"></script>
</body>
</html>