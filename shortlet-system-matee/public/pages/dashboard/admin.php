<?php
// Admin dashboard logic will go here
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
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
        <h1>Admin Dashboard</h1>
        <div class="dashboard-container">
            <aside class="sidebar">
                <h3>Admin Menu</h3>
                <ul>
                    <li><a href="#admin-dashboard" class="active">Dashboard</a></li>
                    <li><a href="#manage-users">Manage Users</a></li>
                    <li><a href="#manage-properties">Manage Properties</a></li>
                    <li><a href="#manage-bookings">Manage Bookings</a></li>
                    <li><a href="#reports">Reports</a></li>
                    <li><a href="#settings">Settings</a></li>
                </ul>
            </aside>
            <main class="main-content">
                <div class="grid">
                    <div class="card">
                        <h4>Total Users</h4>
                        <p>1,250</p>
                    </div>
                    <div class="card">
                        <h4>Total Properties</h4>
                        <p>5,600</p>
                    </div>
                    <div class="card">
                        <h4>Pending Approvals</h4>
                        <p>15 properties</p>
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