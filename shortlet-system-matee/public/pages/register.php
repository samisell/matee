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

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirmation = $_POST['password_confirmation'] ?? '';

    // --- Basic Validation ---
    if (empty($name) || empty($email) || empty($password)) {
        $errors[] = 'All fields are required.';
    }
    if ($password !== $password_confirmation) {
        $errors[] = 'Passwords do not match.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email format.';
    }

    if (empty($errors)) {
        // For now, we'll simulate login and redirect
        $_SESSION['user'] = ['name' => $name, 'email' => $email, 'role' => 'guest'];
        header('Location: /pages/dashboard/user.php');
        exit();
    }
}