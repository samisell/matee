<?php
// Login logic will go here
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Matee Shortlet System</title>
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
            <a href="/pages/auth/register.php"><button class="signup">Register</button></a>
        </div>
    </header>

    <div class="container auth-container">
        <div class="card auth-card">
            <h2>Login to Your Account</h2>
            <form action="" method="post">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required>
                    <i class="fas fa-envelope form-icon"></i>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                    <i class="fas fa-lock form-icon"></i>
                </div>
                <div class="form-group-inline">
                    <input type="checkbox" id="remember" name="remember">
                    <label for="remember">Remember Me</label>
                </div>
                <button type="submit" class="btn-submit">Login</button>
                <div class="forgot-password">
                    <a href="reset-password.php">Forgot Password?</a>
                </div>
            </form>
        </div>
    </div>

    <footer class="footer">
        <p>&copy; 2024 Matee Shortlet System. All rights reserved.</p>
    </footer>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="/js/main.js"></script>
    <script>
        // Add form icon functionality
        document.querySelectorAll('.form-group').forEach(group => {
            const input = group.querySelector('input');
            const icon = document.createElement('i');
            icon.className = 'form-icon fas fa-eye-slash';
            icon.style.position = 'absolute';
            icon.style.right = '15px';
            icon.style.top = '50%';
            icon.style.transform = 'translateY(-50%)';
            icon.style.cursor = 'pointer';
            icon.style.color = '#777';
            group.appendChild(icon);

            if (input.type === 'password') {
                icon.addEventListener('click', () => {
                    if (input.type === 'password') {
                        input.type = 'text';
                        icon.classList.remove('fa-eye-slash');
                        icon.classList.add('fa-eye');
                    } else {
                        input.type = 'password';
                        icon.classList.remove('fa-eye');
                        icon.classList.add('fa-eye-slash');
                    }
                });
            }
        });
    </script>
</body>
</html>
