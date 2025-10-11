<?php

// In a real application, this would be a method in an AuthController.

// Start session if not already started.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// If user is already logged in, redirect to dashboard
if (isset($_SESSION['user'])) {
    header('Location: /pages/dashboard/user.php');
    exit();
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // For now, we'll simulate with a hardcoded user
    if ($email === 'guest@example.com' && $password === 'password') {
        $_SESSION['user'] = ['name' => 'John Doe', 'email' => $email, 'role' => 'guest'];
        header('Location: /pages/dashboard/user.php');
        exit();
    } else {
        $error = 'Invalid email or password.';
    }
}