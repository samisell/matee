<?php
// User dashboard logic will go here
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <link rel="stylesheet" href="../../css/style.css">
</head>
<body>

    <header class="navbar">
        <div class="logo">Matee</div>
        <nav>
            <a href="../home.php">Home</a>
        </nav>
        <div class="auth-buttons">
            <button class="login">Logout</button>
        </div>
    </header>

    <div class="container">
        <h1>User Dashboard</h1>
        <div class="dashboard-container">
            <aside class="sidebar">
                <h3>Menu</h3>
                <ul>
                    <li><a href="#dashboard" class="active">Dashboard</a></li>
                    <li><a href="#my-bookings">My Bookings</a></li>
                    <li><a href="#my-properties">My Properties</a></li>
                    <li><a href="#profile">Profile</a></li>
                    <li><a href="#logout">Logout</a></li>
                </ul>
            </aside>
            <main class="main-content">
                <div class="grid">
                    <div class="card">
                        <h4>Upcoming Bookings</h4>
                        <p>You have 2 upcoming bookings.</p>
                    </div>
                    <div class="card">
                        <h4>Listed Properties</h4>
                        <p>You have 5 properties listed.</p>
                    </div>
                    <div class="card">
                        <h4>Recent Messages</h4>
                        <p>3 new messages.</p>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <footer class="footer">
        <p>&copy; 2024 Matee Shortlet System. All rights reserved.</p>
    </footer>

</body>
</html>